# TASK-062 — Systematisk sidgranskning

**Skapad:** 2026-12-04  
**Status:** Inventering klar, startsidan granskad

## Mål

Granska varje publik sidtyp och varje viktig publik URL på TritonLED. Varje sida bedöms på:

- innehåll och begriplighet;
- tydlig nästa åtgärd/CTA;
- mobil och desktop;
- bildkvalitet och beskärning;
- navigation och interna länkar;
- SEO: title, H1, meta description, canonical och strukturerad data;
- tillgänglighet: rubrikhierarki, alt-texter, fokus och kontrast;
- prestanda och tekniska fel;
- mätning av relevanta CTA-händelser.

## Prioriterad ordning

1. Globala delar och startsida
2. Leadflöde: MAX-kampanj → formulär → tack-sida
3. Artikelöversikt och samtliga artiklar
4. Produktöversikt och produktkategorier
5. Produktfamiljer och produktsidor
6. Kundcase
7. Om oss, kontakt, integritet och felsidor
8. Engelska motsvarigheter

## Checklista

### Globalt och leadflöde

- [x] `/` — startsida, granskad 2026-12-04; åtgärder öppna nedan
- [x] Global desktopmeny — granskad 2026-12-04
- [ ] Global mobilmeny
- [x] Sidfot — granskad 2026-12-04
- [x] `/max-for-elektriker` — granskad 2026-12-04
- [x] `/form/project-estimate` — granskad utan skarpt inskick 2026-12-04
- [x] `/tack-for-ditt-meddelande` — granskad 2026-12-04
- [ ] `/form/contact`

### Artiklar

- [ ] `/artiklar`
- [ ] `/artikel/den-dyraste-armaturen-ar-den-som-tar-lang-tid-att-montera`
- [ ] `/artikel/overspanningsskydd-och-transientfilter-varfor-bada-behovs`
- [ ] `/artikel/skydda-styrningen-inte-bara-armaturen`
- [ ] `/node/12` — behöver rent alias

### Produktöversikt och kategorier

- [ ] `/produkter`
- [ ] `/produkter/max`
- [ ] `/produkter/opti`
- [ ] `/produkter/srow`
- [ ] `/produkter/linjar-led`
- [ ] `/produkter/overspanningsskydd`
- [ ] `/produkter/industriarmatur`
- [ ] `/produkter/hoghallsbelysning`
- [ ] `/produkter/gatu-omradesbelysning`
- [ ] `/produkter/stralkastare`
- [ ] `/produkter/explosionsskyddad`
- [ ] `/produkter/vaggarmatur`
- [ ] `/produkter/tillbehor`

### MAX, OPTI och SROW

- [ ] `/produkt/triton-max`
- [ ] `/produkt/triton-max-pro`
- [ ] `/produkt/triton-max-s-gen-3-sensor`
- [ ] `/produkt/triton-max-e-gen-3-emergency`
- [ ] `/produkt/triton-max-ed-daylight-gen-3`
- [ ] `/produkt/triton-opti`
- [ ] `/produkt/triton-opti-s-gen-4-sensor`
- [ ] `/produkt/triton-opti-e-gen-4-emergency`
- [ ] `/produkt/triton-opti-ed-daylight-gen-4`
- [ ] `/produkt/triton-srow-ip54ip65`
- [ ] `/produkt/triton-srow-e-gen-3-emergency`
- [ ] `/produkt/triton-srow-ed-gen-3-emergency-daylight`

### Övriga produkter

- [ ] `/produkt/db218-linjar-led-armatur`
- [ ] `/produkt/mastarmatur-light-sniper-serien`
- [ ] `/produkt/gatubelysning-meta-series`
- [ ] `/produkt/explosionssaker-hallbelysning`

### Kundcase

- [ ] `/node/10` — behöver rent alias
- [ ] `/kundcase/saab-motionshalls-trollhattan-67-energireduktion-175-mer-ljus`
- [ ] `/kundcase/parkeringsgarage-uppgraderar-med-triton-srow-och-dali-2`
- [ ] `/kundcase/appelgrens-el-bytte-lysror-mot-led-dubbelt-sa-mycket-ljus-60-lagre-energiforbrukning`
- [ ] `/kundcase/elcom-renoverar-idrottshall-i-karlshamn-max-armaturer-med-overspanningsskydd-och-dali2`
- [ ] Kontrollera om en publik kundcaseöversikt behöver skapas

### Företag och juridik

- [ ] `/node/9` / Om oss
- [ ] `/privacy-policy`
- [ ] 403-sida
- [ ] 404-sida

## Första kända åtgärder

- [ ] Skapa alias för artikel `/node/12`.
- [ ] Skapa alias för kundcase `/node/10`.
- [ ] Bedöm om äldre `/node/13` ska avpubliceras, få alias eller ersättas.
- [ ] Säkerställ specifika taggar för samtliga artiklar.
- [ ] Kontrollera om kundcase behöver en egen Views-översikt.

## Granskningsresultat

### Startsida — 2026-12-04

**Fungerar bra**

- HTTP 200, canonical `https://tritonled.se/` och korrekt språkväxling.
- Tydlig primär CTA: `Räkna på ditt projekt`.
- Produktfamiljekorten fungerar responsivt och bilderna laddas.
- Menylänken `Artiklar` finns på rätt plats.
- Inga trasiga bilder eller fel/varningar i webbläsarkonsolen vid testet.

**Åtgärder**

- [ ] **Hög:** Lägg till en tydlig H1. Startsidan saknar H1 helt; hero-rubrikerna är H3.
- [ ] **Hög:** Skriv en unik meta description. Fältet är tomt.
- [ ] **Hög:** Ta bort den publika SROW-kommentaren om att `0,6 m finns i Excelunderlaget men erbjuds inte i konfiguratorn`.
- [ ] **Medel:** Åtgärda cirka 12 px horisontell overflow på 390 px viewport. Orsaken är Bootstrap-rader med negativa gutters utanför viewporten.
- [ ] **Medel:** Byt interna länkar från `/node/4`, `/node/5`, `/node/9`, `/node/10` och `/node/12` till rena alias.
- [ ] **Medel:** Förbättra sidtiteln `Startsida | TritonLED` till en sökintention som beskriver industriell och linjär LED-belysning.
- [ ] **Låg:** Komplettera den enda bilden som saknar meningsfull alt-text.
- [ ] **Mät:** Startsidan innehåller 58 bild-element och 3 video-element i DOM. Mät faktisk överförd vikt och LCP innan beslut om reducering/lazy loading.

**Testad viewport**

- Mobil: 390 × 844 px
- Desktop: 1280 × 720 px

### Globala delar — 2026-12-04

**Fungerar bra**

- Desktopmenyn är tydlig och innehåller `Artiklar` på beslutad plats.
- Sidfoten samlar företag, offertkontakt, support, faktura och sociala kanaler.

**Åtgärder**

- [ ] **Medel:** Byt menylänken `Om oss` från `/node/9` till ett rent alias.
- [ ] **Medel:** Gör telefonnummer och e-postadresser i sidfoten klickbara med `tel:` och `mailto:`.
- [ ] **Låg:** Normalisera skrivsättet för telefonnummer och ta bort dubbla mellanslag i kontaktuppgifterna.
- [ ] **Ej testat:** Mobilmenyn granskas separat.

### MAX-kampanj och projektformulär — 2026-12-04

**Fungerar bra**

- Kampanjsidan har en tydlig H1, relevant projektbild, konkret erbjudande och primär CTA.
- Länken till formuläret för med sig `product_context=Triton MAX` och `source_context=meta-max-landing`.
- Både kampanjsidan och formuläret erbjuder direktval till Christer och Laurits.
- Formuläret samlar kontakt, behov, projekttyp, ort, omfattning, takhöjd, montage, styrning och frivilliga filer.
- Integritetspolicyn är länkad innan inskick.

**Åtgärder**

- [ ] **Hög:** Lägg till en synlig H1 på formulärsidan; första synliga rubriken är nu H2 `Kontaktuppgifter`.
- [ ] **Medel:** Byt kundcaselänkarna `/node/4`, `/node/5`, `/node/6` och `/node/10` på kampanjsidan till rena alias.
- [ ] **Medel:** Sätt ett uttryckligt maxantal och en total storleksgräns för filuppladdningar. Hjälptexten säger nu att obegränsat antal filer kan laddas upp, med 20 MB per fil.
- [ ] **Låg:** Ange förväntad svarstid i anslutning till formulärets skicka-knapp.
- [ ] **Ej testat:** Inget skarpt formulär skickades under den skrivskyddade granskningen.

### Tack-sida — 2026-12-04

**Fungerar bra**

- Bekräftar mottaget meddelande och ger relevant vägledning inför montagetidsberäkning.

**Åtgärder**

- [ ] **Hög:** Lägg till en synlig H1; bekräftelsetexten är vanlig text och nästa rubrik är H2.
- [ ] **Medel:** Lägg till direktval till Christer och Laurits samt en relevant väg tillbaka till MAX/projektflödet.
- [ ] **Verifiera separat:** Tack-sidans löfte om e-postkvitto behöver bekräftas med ett kontrollerat testinskick.

## Arbetsmetod per sida

1. Läs innehåll och metadata.
2. Testa anonymt på 390 px och 1440 px.
3. Kontrollera alla primära länkar och formulär utan att skicka skarpa testleads.
4. Kontrollera bilder, rubriknivåer och overflow.
5. Notera problem och rekommenderad prioritet.
6. Ändra först efter avgränsat beslut; testa separat efter ändring.

