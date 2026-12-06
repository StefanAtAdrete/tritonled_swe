# PRD – Produktdata-pipeline & Single Point of Truth

**Status:** Aktiv – import- och automationsflöde preciserat 2026-10-25
**Skapad:** 2026-06-09
**Ägare:** Stefan
**Relaterat:** `ENVIRONMENT-STRATEGY.md`, `docs/skills/category-c-setup/`, `docs/skills/category-c-product-import/`

---

## 1. Bakgrund & problem

Produktdata (Excel, PDF, mail, bilder) skrapas ihop lokalt och importeras till sajten via Commerce Feeds + CSV. Över tid har detta vuxit organiskt och blivit rörigt:

- Ingen tydlig källa till sanning för produktdata.
- `private/feeds/` innehöll ~50 CSV-filer, varav många auto-versionerade av Drupal (`_0`, `_1`, `master_0..4` osv).
- Parallella, delvis tomma stagingmappar i repot (`docs/produkter`, `docs/product-data`, `docs/product-assets`).
- Oklart vad som ska deployas till prod och vad som bara är lokalt arbetsmaterial.

## 2. Mål & icke-mål

**Mål**
- Kliniskt rena Drupal-installationer med ordning och full duplicerbarhet.
- En tydlig, repeterbar rutin för att samla produktdata och föda sajten med produkter, priser och media.
- Eliminera versioneringsskräp och dubbletter.
- Tydlig gräns mellan arbetsmaterial (oversionerat, når aldrig prod) och deploybar config/kod.

**Icke-mål**
- Publik prissättning/checkout (kvarstår offert-baserat, se TASK-043+).
- Automatiserad scraping (manuell insamling tills vidare).

## 3. Single Point of Truth-modell

### 3.1 Beslutad riktning 2026-10-22

TritonLED ska arbeta med ett **kuraterat och godkänt sortiment**. Egna armaturer prioriteras, men den slutliga prioriteringen ska även vägas mot faktisk offertfrekvens, erbjudet antal, vunna affärer, marginal och dokumentationsgrad.

**Prod-databasen är sanningskälla för det publicerade läget på tritonled.se, men inte för all affärs- och källdata.** Den normaliserade produktmastern ska hållas frikopplad från Drupal. Drupal Commerce är publicerings-, variant- och offertlager.

Excel- och leverantörsfiler är källor och arbetsmaterial. De får aldrig skapa, uppdatera eller avaktivera produkter direkt på sajten. CSV-filer är **importfordon**, inte sanningskälla, och versioneras inte i git. Pris, lager, dokumentversioner och projektspecifika val hålls separata från produktidentiteten.

Flödet är:

`rå källa → normaliserad produkt/variant → mänskligt godkänt sortiment → publiceringsdiff → Drupal → offert/utfall`

Varje tekniskt värde ska kunna märkas med källa och granskningsstatus, exempelvis `supplier_claimed`, `verified`, `derived`, `expired` eller `conflict`.

**Riktningar (duplicerbarhet):**
- **Kod + config** → versioneras i git → deploy av exakt verifierad commit enligt den skyddade produktionsrutinen.
- **Filer (CSV, media)** → SFTP till `private://feeds/inbox/<batch-id>/` → validering och godkännande → `approved/`.
- **DB-innehåll** → hämtas prod → dev (Backup & Migrate).
- **Nya produkter** skapas och testas **i dev först** via CSV-import, därefter samma CSV på prod.

### 3.2 Datadomäner

1. **Produktfamilj** – publik produktsida, serie, användningsområden, media och dokument.
2. **Variant/SKU** – ett entydigt beställningsbart utförande med typade tekniska värden.
3. **Prisbok** – SKU, kundsegment/avtal, valuta, belopp och giltighetsperiod.
4. **Lager** – separat lagerstatus och tidpunkt.
5. **Publicering** – kanal, status, godkänd version och senaste synkresultat.
6. **Projekt/offert** – antal, kundpris, arbetsmoment och frysta källversioner.

Webbkategori, produktserie och teknisk Drupal-produkttyp är olika begrepp. Exempelvis ska MAX, OPTI och SROW normalt vara produktserier, medan `Industriarmatur` kan vara en publik webbkategori. En `TYPE`-kolumn i Excel får därför inte ensam styra Drupal-bundle.

### 3.3 Livscykel och synkregler

Rekommenderad livscykel:

`draft → needs_review → approved → published → inactive/replaced`

- Ny godkänd SKU skapas som opublicerat utkast.
- Ändrad godkänd data skapar en granskningsbar uppdatering.
- En SKU som saknas i en ny fil flaggas, men avaktiveras inte automatiskt.
- Avpublicering kräver explicit `inactive` eller `replaced` och mänskligt godkännande.
- Produkter raderas inte automatiskt. Ersättningsprodukt och befintlig URL ska kunna bevaras.
- Matchning sker på stabilt produkt-/variant-ID och SKU, aldrig på radnummer eller visningsnamn.

### 3.4 Aktuellt arbetsunderlag 2026-10-22

Den granskade arbetsboken `TritonLED PRISLISTA Alla 2026-10-21.xlsx` är ett värdefullt konsolideringsunderlag men inte publiceringsklar:

- 507 rader har artikelnummer och motsvarar 498 unika artikelnummer.
- 7 artikelnummer förekommer flera gånger; 5 av dem har motstridiga tekniska uppgifter.
- `BA10-5100W` används bland annat för 30 W, 100 W och 150 W.
- 37 prisrader har uttrycklig osäkerhetsmarkering `(?)`.
- TYPE-sammanställning, detaljmappning och huvudtabell har mindre radskillnader som måste stämmas av.

Arbetsbokens TYPE-förslag används tills vidare som underlag för webbkategorisering. Det är inte godkänt som Drupal-datamodell eller publiceringsbeslut.

### 3.5 Preliminär offertanalys 2026-10-22

I summeringsfilen `_Sum TritonLed 2026-10 CS-LE.xlsx` finns 45 numrerade, aktuella offertrader. Av de rader där produktfamilj framgår kan följande läsas ut efter deduplicering på offertnummer:

- **MAX:** minst 14 offerter och minst 633 uttryckligen angivna armaturer.
- **OPTI:** 5 offerter, men flera avser samma Härryda Arena-projekt via olika kunder; därför ska 844 synliga armaturer inte summeras som tre oberoende projekt.
- **SROW:** minst 4 offerter och minst 57 uttryckligen angivna armaturer.
- **TriProof:** 1 identifierbar offert med 38 armaturer.

Preliminär slutsats: **MAX är hittills den mest återkommande egna produktfamiljen i identifierbara offerter. OPTI är den tydligaste volymfamiljen i stora idrottshallsprojekt.** Underlaget är inte komplett eftersom flera offertrader bara anger "mix av produkter" eller saknar produktbeskrivning. För slutlig rangordning ska de enskilda Excel-offerterna normaliseras och samma projekt, kundalternativ samt PDF-/Excel-versioner slås ihop.

### 3.6 Beslutad importmodell 2026-10-25

SharePoint/Teams är arbets- och källmiljö. Laurits kan fortsätta arbeta i egna arbetsflikar, men endast en särskild och strukturerad **WEBB-tabell** får gå vidare till importflödet. Drupal ska inte läsa eller publicera direkt från en arbetsbok som fortfarande bearbetas.

Minsta datakontrakt:

- En rad per beställningsbar variant/SKU.
- Stabilt `external_product_id` för produktfamiljen och globalt unik `sku` för varianten.
- Produkt, variant och pris levereras som separata datamängder.
- `max_watt` är ett obligatoriskt numeriskt fält på varianten och den primära filtrerbara effektegenskapen.
- För fast effekt är `max_watt` samma som märkeffekten. För en ställbar produkt, exempelvis `25/40 W`, är `max_watt = 40`.
- Effektstegen kan bevaras i ett presentationsfält som `watt_display` och beskrivas i produkttexten, men används inte som primärt numeriskt filter.
- AI får formulera text utifrån verifierade fält, men får inte själv fastställa eller ändra SKU, pris, status, produktrelation eller `max_watt`.
- Ny produkt skapas opublicerad. Saknad rad innebär inte avpublicering eller radering.

Kanoniska leveranser:

1. `products.csv` – produktfamilj, titel, serie, varumärke, kategori, publiceringsstatus och redaktionella fält.
2. `variations.csv` – SKU, `external_product_id`, `max_watt`, visningstext för effekt och övriga typade tekniska värden. Första skapandeimporten innehåller även ett giltigt Commerce-grundpris.
3. `prices.csv` – efterföljande prisuppdateringar per SKU, med belopp, valuta, godkännandestatus, giltighetsdatum och vid behov leveransprofil/prislista.

AI är ett frivilligt beriknings- och granskningslager, inte importmotor. Feeds eller Migrate ska utföra deterministiska och repeterbara skrivningar. En AI-agent får läsa källor, föreslå normalisering, texter och kategorisering samt förklara publiceringsdiffen. Den får inte publicera, radera eller göra auktoritativa pris- och identitetsändringar.

## 4. Två zoner + drop-zon

### 4.1 Datafabriken (extern, oversionerad)

Ligger **utanför** sajt-repot: `~/Projekt/tritonled-datafabrik/`. Inget git. Når aldrig prod (prod hämtar bara sajt-repot). Här samlas råmaterial, normaliseras data och redigeras bilder.

```
~/Projekt/tritonled-datafabrik/
├── 0-arkiv/             # gammalt material som inte raderas direkt
├── 1-inbox/             # råmaterial in: Excel, PDF, mail-dumpar, bildoriginal
├── 2-source/            # normaliserad källdata per familj/kategori
├── 3-assets/<SKU>/      # editerade bilder/media per SKU
├── 4-import-ready/      # färdig batch: products, variations, prices + manifest
├── _templates/          # CSV-header-mallar per feed
└── README.md            # rutinen
```

Fabriken producerar två leveranser som går vidare i det kontrollerade flödet:
1. Importbatch med CSV och manifest → levereras till `private://feeds/inbox/<batch-id>/` och promoveras först efter validering och godkännande.
2. Bearbetad media → laddas upp på prod.

### 4.2 Sajt-repot (i git)

Det som deployas: kod, config (inklusive **feed-typer med mappningar**), JSON-scheman (`docs/product-schemas/`), dokumentation. `private/` och produktarbetsmaterial är gitignorerat.

### 4.3 Kontrollerad drop-zon: `private://feeds/`

Drupals egen mark delas i tre lägen. Synk från SharePoint landar alltid i `inbox/`; Feeds får endast läsa från `approved/`. Därmed kan en halvskriven, ofullständig eller ännu ej godkänd fil inte importeras.

```
private/feeds/
├── inbox/
│   └── <batch-id>/
│       ├── products.csv
│       ├── variations.csv
│       ├── prices.csv
│       └── manifest.json
├── approved/
│   ├── products.csv
│   ├── variations.csv
│   └── prices.csv
└── archive/
    └── <batch-id>/
```

`manifest.json` ska minst ange källfil/SharePoint-version, exporttid, antal rader, kontrollsummor och batch-ID. Promotion från `inbox/` till `approved/` sker först efter schema- och affärsvalidering samt mänskligt godkännande. Filbytet ska vara atomiskt eller tidsmässigt separerat från importen så att Feeds aldrig läser en pågående överföring.

## 5. Vad reser till prod – och hur

| Artefakt | Drupal-typ | Når prod via |
|---|---|---|
| Produkttyp, variation type, fält | Config | git → `cim --partial` |
| Feed-**typer** (inkl. mappningar) | Config | git → `cim --partial` |
| Feed-**instanser** | Content (DB-entitet, numeriskt ID) | Skapas på prod (drush/UI) – reser INTE via `cex` |
| Taxonomitermer | Content | Skapas på prod (drush/UI) eller via DB-snapshot |
| Kandidat-CSV + manifest | Filer (gitignored) | SharePoint/Power Automate → SFTP → `private://feeds/inbox/<batch-id>/` |
| Godkänd CSV | Filer (gitignored) | Kontrollerad promotion → `private://feeds/approved/` |
| Media | Filer | Synkas/laddas upp på prod |
| Produkter & varianter (datan) | Content | Skapas av feeds-importen på prod |

## 6. Feeds-mekanik & fetcher-val

### 6.1 Varför `_0/_1`-versioner uppstår (nuläge)

Feed-typerna använder fetchern **`upload`**. Vid uppladdning via feedens formulär sparas CSV:n som en *managed file* i `private://feeds`. Krockar filnamnet med en befintlig fysisk fil döper Drupal om kopian till `_0`, `_1` … (`EXISTS_RENAME`). Den gamla filen ligger kvar → mappen växer.

Att bara klicka "Import" på en befintlig feed skapar **ingen** ny version – versioneringen kommer enbart från uppladdning via formuläret.

### 6.2 Rekommendation: byt till `DirectoryFetcher`

| | `upload` (nuvarande) | `DirectoryFetcher` (mål) |
|---|---|---|
| Källa | Uppladdad managed file | Fast sökväg `private://feeds/approved/<fil>.csv` |
| Vid ny data | Ny `_N`-kopia | Skriv över filen på plats |
| Skräp | Ackumuleras | Inget |
| Dev vs prod | Olika fid | Identiskt – lägg fil + kör import |

Byte av fetcher är en config-ändring per feed-typ (`cex`/`cim`). Bör göras kontrollerat och testas. Tills dess: **återanvänd inte uppladdningsformuläret** – skriv över filen på plats och kör import.

### 6.3 SharePoint-synk och cron

Drupal-cron ska inte autentisera direkt mot SharePoint. Transport och import är två separata steg:

1. Power Automate exporterar den godkända WEBB-tabellen till CSV och levererar ett versionsmärkt batchpaket via SFTP till `private://feeds/inbox/<batch-id>/`.
2. Batchen valideras och jämförs med publicerat Drupal-läge.
3. En människa godkänner publiceringsdiffen.
4. Exakt de godkända filerna flyttas till de kanoniska filnamnen i `private://feeds/approved/`.
5. Feeds importerar via `DirectoryFetcher`.

`private://` är en Drupal stream wrapper. Den fysiska produktionssökvägen bestäms av `$settings['file_private_path']` och ska verifieras innan SFTP-målet konfigureras; den får inte antas från lokal DDEV-konfiguration.

Servercron bör köra `drush cron` regelbundet. De aktuella ordinarie feed-typerna har `import_period: -1`, vilket betyder att cron inte importerar dem automatiskt. Produkt- och variationsimport ska tills vidare vara manuellt/godkännandestyrd. Prisimport kan schemaläggas först när upprepade testkörningar har bevisat idempotens, validering och stoppregler.

## 7. Prisflöde

Priser uppdateras oftast; struktur/media sällan. Därför separata pris-CSV:er och dedikerade pris-feeds (finns redan som `*_prices`-feed-typer, t.ex. `tritonled_wall_light_prices`, `tritonled_bollard_prices`, `tritonled_linear_led_prices`).

- Prisfil: `private://feeds/approved/prices.csv` – nyckel på SKU, endast pris- och prisstatusfält.
- En prisuppdatering rör därför aldrig produktstruktur.
- Spårbarhet via DB-snapshot före/efter prisimport.

## 8. Mediaflöde

Media kopplas efter produktimport (dedikerade `*_media`-feeds finns för floodlight, linear_led, wl_media). Bildoriginal och redigerade filer bor i fabriken (`3-assets/<SKU>/`); färdig media synkas/laddas upp på prod.

## 9. Taxonomi

Ny kategori kräver en taxonomi-term om den saknas. Skapas enligt `docs/skills/category-c-setup/`. Kontrollera alltid befintliga termer först för att undvika dubbletter.

## 10. CSV-namnkonvention

- Batchar i `inbox/` och `archive/` versionsmärks med batch-ID i mappnamnet.
- Godkänd zon använder alltid de fasta filnamnen `products.csv`, `variations.csv` och `prices.csv`.
- Inga versionssuffix (`-v1`, `_0`) används i `approved/`; spårbarheten ligger i manifest och arkiverad batch.
- Om kategorivisa paket senare behövs ska samma princip behållas: versionsmärkt batch, fasta godkända namn och entydig feed-sökväg.

## 11. Repeterbar rutin (dev → prod)

1. Samla råmaterial i SharePoint och/eller fabrikens `1-inbox/`.
2. Produktansvarig färdigställer WEBB-tabellen; data och media normaliseras utan att ändra källmaterialet.
3. Exportera `products.csv`, `variations.csv`, `prices.csv` och `manifest.json` som en versionsmärkt batch.
4. Leverera batchen till dev `private://feeds/inbox/<batch-id>/`; validera schema, unika nycklar, produkt–variantrelationer, prisintervall och obligatoriska fält som `max_watt`.
5. Visa diff mot aktuellt Drupal-läge. Efter mänskligt godkännande promoveras batchen till `approved/`.
6. Importera i ordningen produkter → varianter → priser. Kör om samma batch och verifiera idempotens, relationer, språk, alias, media och priser.
7. Vid ny kategori: skapa produkttyp, variationstyp, fält och feed-typ enligt `category-c-setup`; exportera och versionshantera konfigurationen.
8. Deploya den verifierade konfigurationen med den etablerade, skyddade produktionsrutinen.
9. Leverera exakt samma godkända batch till prod, visa produktionsdiff och promovera först efter nytt godkännande.
10. Kör produkt- och variationsimport explicit. Schemalägg endast prisimport när stoppregler och idempotens är verifierade.
11. Verifiera produktionsresultatet, arkivera batch och manifest samt ta DB-snapshot enligt driftens återställningsrutin.

## 12. Genomförd upprensning (2026-06)

- Källmaterial flyttat ut ur repot till fabriken: `docs/product-assets` → `3-assets/`, `docs/product-data` → `2-source/`, `docs/produkter` → `1-inbox/`, `private/feeds/templates/*` → `_templates/`.
- 35 ej-refererade CSV:er arkiverade → `0-arkiv/feeds-2026-06/`.
- Legacy MAX-import (kombinerad master-fil) identifierad och avvecklad: `master_3/4` arkiverade, feed-instanser fid 1,2 borttagna (ersatta av dedikerade MAX-feeds fid 5,6).
- 12 kvarvarande live-filer omdöpta till kanoniska namn; feed-instanser ompekade.
- Tomma scaffolding-mappar (`archive/checksums/failed/logs/templates`) borttagna. `incoming/` behållen (live).
- `docs/product-schemas/` kvar i repot (versionerad källkod).

## 13. Öppna punkter

- Verifiera den fysiska produktionssökvägen bakom `$settings['file_private_path']` innan SFTP konfigureras.
- Bestäm hur godkänd batch promoveras atomiskt från `inbox/` till `approved/` utan en separat egen integrationsapplikation.
- Fastställ exakta CSV-scheman, inklusive datatyp och valideringsregler för `max_watt` och `watt_display`.
- Definiera stoppregler för stora prisförändringar, dubbletter, saknade relationer och oväntat antal rader.
- Genomför en första Power Automate/SFTP-pilot med ett litet, mänskligt granskat sortiment.
- Byt fetcher `upload` → `DirectoryFetcher` på alla feed-typer (kontrollerat, med test).
- Uppdatera path-referenser i `category-c-product-import`-skillet till fabriksstrukturen + kanoniska namn.
- Förenkla `.gitignore` (de utflyttade `docs/`-mapparna behövs inte längre i ignore).
- Integration mot offertsystemet (TASK-043+) när priser ska snapshotas vid offert.
- Skriv fabrikens `README.md` med rutinen.
- Fastställ vilka produkter som räknas som TritonLEDs egna armaturer och vem som produktgodkänner dem.
- Analysera historiska offerter per produktfamilj och SKU: antal offerter, erbjudet antal, vunnet antal, marginal och senaste offertdatum.
- Välj en pilot om cirka 20–30 produkter från egna armaturer och historiskt mest offererade familjer innan hela råsortimentet behandlas.
