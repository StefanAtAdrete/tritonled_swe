# Research: hållbar dygnssynk av produktdata till Drupal Commerce

**Datum:** 2026-10-26  
**Status:** Beslutsunderlag, ingen implementation  
**Scope:** Drupal 11, Commerce 3 och produktdata som levereras en gång per dygn

## Sammanfattad rekommendation

Bygg den framtida dygnssynken med **Drupal core Migrate API** och stabila, säkerhetstäckta moduler:

- `drupal/migrate_plus:^6.0`
- `drupal/migrate_tools:^6.1`
- `drupal/migrate_source_csv:^3.8`

Kör migrationerna från serverns schemaläggare via Drush. Använd inte trafikstyrd Automated Cron eller Migrate Scheduler för den kritiska dygnskörningen.

Migrate ska vara den **enda långsiktiga importmotorn**. Befintliga Feeds-flöden får endast finnas kvar som en tidsbegränsad övergång medan motsvarande Migrate-flöde verifieras på en produktionskopia. Varje godkänd Migrate-ersättning ska följas av att motsvarande Feeds-instans avvecklas; de två lösningarna ska inte förvaltas parallellt. **Feeds 3.2 är stabil och väl använd, men Commerce Feeds saknar stabil release och Feeds Tamper saknar stabil release.**

Migrate-konfiguration i YAML är projektspecifik konfiguration, inte en egen importmotor. Egen PHP-kod ska bara införas om ett verifierat krav inte kan lösas med befintliga source-, process- och destination-plugins.

AI- och administrationsgränssnitt behandlas separat i [Research: AI-integration och guardrails för Drupal](./drupal-ai-integration-guardrails-2026-10-26.md). De får inte bli en andra importmotor eller en genväg runt produktflödets validering och godkännande.

## Varför Migrate bör vara målarkitekturen

| Kriterium | Feeds + Commerce Feeds | Migrate API |
|---|---|---|
| Redaktionell UI-import | Stark | Sekundär |
| Schemalagd, reproducerbar drift | Möjlig | Stark via Drush och OS-scheduler |
| Commerce-stöd | `commerce_feeds` alpha | Generiska entity-destinationer i core |
| Stabil säkerhetstäckning | Feeds ja; Commerce Feeds/Feeds Tamper nej för nuvarande pre-releases | Core samt rekommenderade tillägg har stabila releaser |
| Spårning av källrad till Drupal-entitet | `feeds_item` | Migrate map-tabeller |
| Selektiv uppdatering | Feeds-mappning | `track_changes` och `overwrite_properties` |
| Beroenden och körordning | Flera separata feeds | `migration_dependencies` och grupper |
| Felsökning | Feeds-loggar | status-, map-, message- och rollbackverktyg |
| TritonLED-specifik belastning | Kräver idag workaround för `feeds_item` | Skapar inte `feeds_item` |

Drupal Commerce-dokumentationen säger uttryckligen att Commerce Feeds endast har alpha-releaser och ska testas noggrant. Drupals Migrate API kan skriva till Commerce-entiteter via exempelvis `entity:commerce_product_variation`. Migrate map-tabeller sparar stabil koppling mellan käll-ID och destinations-ID samt hash för förändringsspårning.

## Rekommenderad modulpolicy

### Behåll under övergången

- Drupal core och Commerce 3 på stödda, stabila patchreleaser.
- Feeds 3.2 endast för ännu inte ersatta, verifierade flöden.
- Befintliga Feeds-definitioner oförändrade tills ersättaren klarar acceptanstester.

### Inför för pilot

- Migrate Plus för versionsstyrda migrationer och grupper.
- Migrate Tools för Drush-körning, status, meddelanden och kontrollerad rollback.
- Migrate Source CSV för stabil CSV-läsning och `private://`-stöd.

### Inför inte nu

- **Migrate Scheduler:** endast RC och ingen stödd stabil release. Använd servercron/systemd timer.
- **Commerce Migrate:** nuvarande stabila release anger stöd till Drupal 10, inte Drupal 11. Generiska Migrate-destinationer räcker för pilot.
- Nya små CSV-/Commerce-importmoduler utan säkerhetstäckning eller tydlig användarbas.
- Egen Drupal-modul för schemaläggning, filtransport eller grundläggande fältmappning.

## Målflöde

```text
SharePoint/leverantörskälla
  -> export till versionsmärkt batch i private://feeds/inbox/<batch-id>/
  -> schema- och affärsvalidering
  -> publiceringsdiff och mänskligt godkännande
  -> atomisk promotion till private://feeds/approved/<batch-id>/
  -> låst Drush-körning: attribut -> variationer -> produkter -> priser -> media
  -> efterkontroller, loggning och arkivering
```

Transport och Drupal-import ska vara separata jobb. Drupal ska aldrig läsa en arbetsbok medan den skrivs och ska inte autentisera direkt mot SharePoint.

## Datakontrakt och ägarskap

- `external_product_id` är stabil identitet för produktfamiljen.
- `sku` är globalt unik identitet för en beställningsbar variation.
- Matcha aldrig på titel, radnummer, Drupal-ID eller filposition.
- Produkt, variation, pris och media är separata leveranser/migrationer.
- Store-koppling ska sättas explicit och valideras.
- Produkt och variation ska skapas opublicerade/inaktiva tills hela relationen är giltig.
- Källägda tekniska fält får uppdateras automatiskt.
- Redaktionella fält, URL-alias och manuellt innehåll ska lämnas orörda om de inte uttryckligen ingår i importkontraktet.
- Använd Migrate-destinationens `overwrite_properties` för att ange exakt vilka fält källan äger.
- Aktivera `validate: true` i piloten och lös valideringsfel; kringgå inte obligatoriska fält.
- Använd `track_changes: true` för CSV-snapshotar. Det uppdaterar bara nya eller ändrade rader; `--update` tvingar annars ombearbetning av alla rader.

För flerspråkighet ska språk och översättningar vara uttryckliga migrationer med stabil identitet. Produkter och variationer ska inte dupliceras per språk.

## Saknade rader, radering och orderhistorik

- Kör inte Migrate med `--sync` i ordinarie dygnsflöde.
- I Feeds ska `update_non_existent` fortsätta vara `_keep`.
- En saknad SKU ska ge en avvikelse, inte automatisk radering eller avpublicering.
- Inaktivering kräver explicit källstatus, exempelvis `inactive` eller `replaced`, och mänskligt godkännande.
- Radera aldrig automatiskt en produkt eller variation som kan vara refererad från order, offert, länk eller historik.
- Bevara Drupal-entitets-ID och URL vid uppdatering. Skapa inte om en variation för att uppdatera pris eller tekniska värden.

## Schemaläggning och samtidighet

- Kör vanlig Drupal-cron separat och regelbundet via servern.
- Kör produktimporten vid en fast tid med Drush och servercron/systemd timer.
- Använd ett exklusivt lås, exempelvis `flock`, så att två importer aldrig överlappar.
- Avbryt om föregående körning inte är färdig, batchen redan är behandlad eller valideringen misslyckas.
- Använd inte `--continue-on-failure` i produktionens normala dygnskörning.
- Importordningen ska styras av migrationsberoenden, inte av mänskligt minne.
- Schemalägg efter att backupen är verifierat klar och utanför backup-/deployfönster.

## Säkerhet

- Lägg inbox, approved, archive och loggar i `private://` utanför publik webbrot.
- Ett separat SFTP-konto får endast skriva till inbox, aldrig till kod, approved eller archive.
- Webbserveranvändaren får skriva till privata filer men inte till körbar kod.
- Begränsa Drupal-behörigheter för att köra, ändra och återställa importer.
- Versionsstyr migrationer och modulberoenden; ändra inte mappning direkt i produktion.
- Tillåt endast förväntade filnamn, teckenkodning, MIME/extension och storlekar.
- Validera manifest och SHA-256 innan promotion.
- CSV-innehåll ska behandlas som data: ingen PHP, mallkod eller godtycklig callback från filen.
- Behåll hemligheter och anslutningsuppgifter utanför repo och CSV.
- Kör `composer audit` och Drupal update-status i underhållsrutinen. Säkerhetsråd täcker endast stödda stabila releaser, inte dev/alpha/beta/RC.

## Valideringsgrind före varje produktionimport

Importera inte om någon av dessa kontroller faller:

1. Batch-ID, källversion, exporttid och checksummor stämmer.
2. CSV-header och datatyper matchar versionerat schema.
3. `external_product_id` och `sku` är ifyllda och unika.
4. Alla variationer pekar på en produkt i batchen eller en känd befintlig produkt.
5. Valuta, prisformat, status, språk och referensvärden är tillåtna.
6. Antal rader och förändringsprocent ligger inom beslutade trösklar.
7. Ingen oavsiktlig massinaktivering, tom fil eller stor prisförändring förekommer.
8. Publiceringsdiffen är godkänd.
9. Senaste backup är verifierad och återställningsvägen är känd.

## Efterkontroll och observabilitet

Varje körning ska ge en maskinläsbar rapport med:

- batch-ID och checksummor,
- start/slut, körtid och exitkod,
- antal lästa, skapade, uppdaterade, oförändrade, hoppade över och felaktiga rader,
- Migrate-status och meddelanden per migration,
- stickprov på produkt–variation–store–pris–media,
- antal publicerade produkter och aktiva variationer före/efter,
- larm vid fel, låsning, utebliven körning eller oväntad differens.

En grön Drush-exit räcker inte. Relationer, språk, media, produktvisning och befintliga orderreferenser ska verifieras.

## Rollback

Migrate rollback är användbart under utveckling men ska inte vara enda återställningsplanen för dygnssynk. En import kan trigga sidoeffekter och flera beroende migrationer.

- Produktion: verifierad databasbackup/snapshot före riskfylld första körning och före strukturella ändringar.
- Normal dygnskörning: kör endast efter verifierad färsk backup enligt beslutad RPO.
- Arkivera exakt batch och rapport som hör till körningen.
- Vid fel: stoppa kedjan, publicera inte resterande steg och återställ enligt dokumenterad körbok.
- Testa faktisk återställning på staging innan automatiken aktiveras.

## Nuläge i lokal arbetskopia 2026-10-26

Detta är **inte liveverifiering** och arbetskopian innehåller många befintliga ändringar.

- Låsta paket som observerades: Drupal core 11.3.14, Commerce 3.3.6, Feeds 3.2.0, Commerce Feeds 1.0.0-alpha5 och Feeds Tamper 2.0.0-rc1.
- `composer.json` tillåter fortfarande `drupal/feeds:^3.0@dev`, `drupal/commerce_feeds:^1.0@alpha` och `drupal/feeds_tamper:^2.0@RC`.
- 25 feed-typfiler syns i arbetskopian: 19 använder upload-fetcher och 6 directory-fetcher.
- Ordinarie feeds har i huvudsak `import_period: -1`, `_keep` för saknade poster och hashkontroll aktiverad.
- `tritonled_variations_test` har däremot `import_period: 3600` samtidigt som Automated Cron är aktiverad i exporterad config. Den ska betraktas som en blockerande granskningspunkt före automatisering.
- `tritonled_compat` rensar `feeds_item` efter import och byter fältklass för att hantera Feeds-relaterade AJAX-/Layout Builder-problem. Den delen är en lokal workaround som bör kunna avvecklas först när Migrate-flödet är verifierat. Modulen innehåller även annan funktionalitet och får därför inte tas bort som helhet.
- Tidigare feed 21 har orsakat dubbletter när stabil unik nyckel saknades. Feed 21 ska förbli inaktiv tills dess funktion ersatts och verifierats; feed 20 ska lämnas orörd.

## Föreslagen införandeordning

1. **Inventera live read-only:** versioner, feed-instanser, cron, privata sökvägar, produkt-/variationsrelationer och vilka fält respektive källa äger.
2. **Frys kontrakt v1:** products, variations och prices med schemas, exempel och tröskelregler.
3. **Bygg en Migrate-pilot lokalt:** en produktfamilj, inga raderingar, opublicerad output.
4. **Kör på produktionskopia:** två identiska körningar ska vara idempotenta; en kontrollerad ändring ska bara röra avsett fält.
5. **Verifiera specialfallen:** svenska/engelska, attribut, media, store, pris, alias, Layout Builder, befintliga order och inaktiv produkt.
6. **Skuggkör:** generera diff dagligen utan att skriva till produktion.
7. **Godkänn avgränsad produktionpilot:** en familj eller enbart priser, med backup och rollback.
8. **Migrera stegvis:** avveckla motsvarande Feeds-instans efter verifierad driftperiod; slutläget ska vara Migrate utan parallell Feeds-förvaltning.

## Acceptanskriterier för målarkitekturen

- Endast stabila säkerhetstäckta moduler i den schemalagda importkärnan.
- Ingen egen PHP-plugin behövs för pilotfamiljen.
- Två identiska körningar ger noll innehållsändringar andra gången.
- En ändrad SKU uppdaterar samma variation och samma produktrelation.
- Redaktionella fält, URL-alias och orderreferenser är oförändrade.
- Saknad SKU raderas eller avpubliceras inte.
- Felaktig batch ger noll produktionsskrivningar.
- Samtidig körning blockeras.
- Körning och återställning är dokumenterade och testade.
- Daglig rapport och larm kan kopplas till exakt källbatch.

## Beslutspunkt

Rekommenderat nästa beslut är att godkänna en **read-only liveinventering och därefter en lokal Migrate-pilot för en enda produktfamilj**. Ingen modulinstallation, feed-ändring eller produktionsskrivning ingår i detta researchunderlag.

## Primärkällor

- [Drupal Commerce: Product Management](https://docs.drupalcommerce.org/v2/developer-guide/products/product-management/)
- [Drupal Commerce: Product Information Structure](https://docs.drupalcommerce.org/v2/developer-guide/products/product-information-structure/)
- [Drupal Commerce Core project](https://www.drupal.org/project/commerce)
- [Feeds project](https://www.drupal.org/project/feeds)
- [Commerce Feeds project](https://www.drupal.org/project/commerce_feeds)
- [Feeds Tamper project](https://www.drupal.org/project/feeds_tamper)
- [Migrate API overview](https://www.drupal.org/docs/drupal-apis/migrate-api/migrate-api-overview)
- [Migrate entity destination options](https://api.drupal.org/api/drupal/core%21modules%21migrate%21src%21Plugin%21migrate%21destination%21EntityContentBase.php/class/EntityContentBase/11.x)
- [Migrating Commerce product variations](https://www.drupal.org/docs/drupal-apis/migrate-api/migrate-destination-plugins-examples/migrating-commerce-2-product-variations)
- [Migrate Plus project](https://www.drupal.org/project/migrate_plus)
- [Migrate Tools project](https://www.drupal.org/project/migrate_tools)
- [Migrate Source CSV project](https://www.drupal.org/project/migrate_source_csv)
- [Migrate Scheduler project](https://www.drupal.org/project/migrate_scheduler)
- [Drupal cron overview](https://www.drupal.org/docs/administering-a-drupal-site/cron-automated-tasks/cron-automated-tasks-overview)
- [Drupal security advisory coverage](https://www.drupal.org/drupal-security-team/security-advisory-process-and-permissions-policy)
- [Drupal file permissions and ownership](https://www.drupal.org/docs/administering-a-drupal-site/security-in-drupal/securing-file-permissions-and-ownership)
