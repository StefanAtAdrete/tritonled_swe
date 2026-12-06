# Kundcase – innehållsrevision 2026-12-05

## Omfattning

- Livegranskning av samtliga åtta publicerade svenska kundcase på tritonled.se.
- Jämförelse mot order, offerter, kalkyler och webbutkast i SharePoint.
- Kontroll av svenska och engelska Drupal-översättningar samt ort-, land- och partnerfält.
- Ingen produktionstext har ändrats.

## Sammanfattning

Fem case har sakuppgifter som måste rättas eller bekräftas innan publicering av nya texter: ELCOM, Appelgrens/Swemaint, Kv. Mars, Saab Motionshall och C-hallen. Tingstad behöver teknisk och språklig rättning. Fortiva och AEL ligger närmast underlagen men bör kompletteras och få bättre metadata.

## Genomförda produktionsändringar

### 2026-12-05 – Fortiva (node 4, revision 305)

- Ny svensk titel: `Fortiva: energieffektiv industribelysning med DALI-2`.
- Ny engelsk titel: `Fortiva: energy-efficient industrial lighting with DALI-2`.
- Svenska och engelska brödtexter omskrivna med verifierade orderdata: 33 TM20, 11 TM15 och 3 separata nödljusarmaturer.
- Obestyrkta formuleringar om individuell styrning och exakt överensstämmelse med ljusberäkningen borttagna.
- SEO-anpassade ingresser, mellanrubriker och sammanfattningar tillagda utan att upprepa sökord onaturligt.
- Svenska fält kompletterade med Trollhättan, Sverige och Granitor. Engelska fält verifierade och normaliserade.
- Svenska URL-aliaset ändrat till `/kundcase/fortiva-industribelysning-dali-2`.
- Engelska URL-aliaset ändrat till `/customercases/fortiva-industrial-lighting-dali-2`.
- Canonical, hreflang, sidtitel och metabeskrivning verifierade live.
- Databasbackup före ändringen: `/home/tritonled/backups/pre-customer-cases-20261205-fortiva.sql.gz` (gzip och nodtabell verifierade).

### 2026-12-05 – AEL, modern verkstad och lager (node 10, revision 306)

- Ny svensk titel: `AEL: snabb installation av industribelysning med Triton MAX`.
- Ny engelsk titel: `AEL: fast installation of industrial lighting with Triton MAX`.
- Svenska och engelska texter omskrivna utifrån SharePoint-utkastet `Text Kardanaxel 260419.docx`.
- DALI-2, WAGO-snabbkopplingar och färdiga kabellängder beskrivs som levererad lösning.
- B2L, sensorer och appstyrning förtydligas som framtida kompletteringar, inte installerade funktioner.
- Ny partnerterm `Alf Ericson El` skapad och kopplad till båda språken.
- Landfältet i den engelska översättningen rättat från `Sverige` till `Sweden`; Göteborg och partnerfält verifierade.
- Svenska URL-aliaset ändrat till `/kundcase/ael-snabb-installation-industribelysning-triton-max`.
- Engelska URL-aliaset ändrat till `/customercases/ael-fast-installation-industrial-lighting-triton-max`.
- Intern länk till MAX-produkten och svensk projektförfrågan tillagda.
- Canonical, hreflang, sidtitel, metabeskrivning och full brödtext verifierade live.
- Databasbackup före ändringen: `/home/tritonled/backups/pre-customer-cases-20261205-ael.sql.gz` (gzip och nodtabell verifierade).

### 2026-12-05 – Tingstad huvudlager (node 5, revision 307)

- Ny svensk titel: `Tingstad: smart lagerbelysning med B2L och OPTI`.
- Ny engelsk titel: `Tingstad: smart warehouse lighting with B2L and OPTI`.
- Produktdata rättade till levererade OPTI TO20 (142 W, 23 600 lm) och TOS20 (139 W, 22 500 lm).
- Oklara uppgifter om 25 400 lm, antal armaturer per rad och cirka 30 procent sensorer borttagna.
- Automation, B2L mesh, fjärrkonfiguration och EnstoNet förklarade i enklare språk.
- Svenska och engelska språkfel rättade, inklusive `Vossloh-Schwabe`, `OPTI` och den avbrutna engelska ingressen.
- Partnerfält ändrade till AJ Elteknik och Vossloh-Schwabe; landsfält normaliserade till Sverige/Sweden.
- Svenska URL-aliaset ändrat till `/kundcase/tingstad-smart-lagerbelysning-b2l-opti`.
- Engelska URL-aliaset ändrat till `/customercases/tingstad-smart-warehouse-lighting-b2l-opti`.
- Intern länk till OPTI-produkten och svensk projektförfrågan tillagda.
- Canonical, hreflang, sidtitel, metabeskrivning, nyckeldata och full brödtext verifierade live.
- Databasbackup före ändringen: `/home/tritonled/backups/pre-customer-cases-20261205-tingstad.sql.gz` (gzip och nodtabell verifierade).

### 2026-12-05 – C-hallen, Slättbergshallen (node 6, revision 308)

- Ny svensk titel: `C-hallen i Trollhättan: smart ishallsbelysning med B2L`.
- Ny engelsk titel: `C-hallen, Trollhättan: smart ice rink lighting with B2L`.
- Motstridiga påståenden om 700 respektive 900 lux ersatta med den uppdaterade DIALux-rapportens värden: 613 lux i medel, 453 lux minimum och U0 0,74.
- Värdena märks uttryckligen som projekterade beräkningsresultat, inte eftermätning.
- Obelagt påstående om 60 procents energireduktion borttaget.
- Produktnamnet `XP10` ersatt med orderns `TX Power Surge`; sex ljuslinjer, B2L-zoner och nödljus beskrivs utifrån order och casestudie.
- Svenska fält kompletterade med Trollhättan och Sverige; engelska fält normaliserade till samma ort och Granitor som partner.
- Svenska URL-aliaset ändrat till `/kundcase/c-hallen-trollhattan-ishallsbelysning-b2l`.
- Engelska URL-aliaset ändrat till `/customercases/c-hallen-trollhattan-ice-rink-lighting-b2l`.
- Canonical, hreflang, sidtitel, metabeskrivning och DIALux-värden verifierade live.
- Databasbackup före ändringen: `/home/tritonled/backups/pre-customer-cases-20261205-c-hallen.sql.gz` (gzip och nodtabell verifierade).

### 2026-12-05 – ELCOM/Hällarydskolan (node 19, revision 309)

- Ny svensk titel: `ELCOM: LED-belysning i Hällarydskolans idrottshall`.
- Ny engelsk titel: `ELCOM: LED lighting for Hällarydskolan sports hall`.
- Projektdata rättade till orderns 12 MAX TM15 (87 W, 14 760 lm), två ME07-nödljusarmaturer och två XP03-överspänningsskydd.
- Obelagda uppgifter om 67 W, 12 850 lm, 800 lux, B2L och 25 procents dimring borttagna.
- Generisk MAX-produktdata som inte beskrev den levererade installationen borttagen.
- Ny ortterm `Karlshamn` skapad. Felaktiga ortfältet `Kristinehamn` ersatt på båda språken; engelska landsfältet rättat till `Sweden`.
- Sex bilders alt-texter rättade från Kristinehamn till Hällarydskolan/Karlshamn. Livekontroll visar inga kvarvarande förekomster av Kristinehamn på sidan.
- Svenska URL-aliaset ändrat till `/kundcase/elcom-ledbelysning-hallarydskolans-idrottshall`.
- Engelska URL-aliaset ändrat till `/customercases/elcom-led-lighting-hallarydskolan-sports-hall`.
- Canonical, hreflang, sidtitel, metabeskrivning, projektdata och bildtexter verifierade live.
- Databasbackup före ändringen: `/home/tritonled/backups/pre-customer-cases-20261205-elcom.sql.gz` (gzip och nodtabell verifierade).

### 2026-12-05 – Appelgrens El/Swemaint (node 18, revision 310)

- Ny svensk titel: `Appelgrens El: LED-belysning i Swemaints industrihall`.
- Ny engelsk titel: `Appelgrens El: LED lighting for Swemaint's industrial hall`.
- Resultat rättade enligt senaste SharePoint-utkastet: cirka 300 till 600 lux och cirka 30 procents energireduktion.
- Projektdata rättade till TM20 118 W/cirka 19 600 lm och TM15 87 W/cirka 14 700 lm, cirka 178 lm/W för levererade projektversioner.
- Felaktiga uppgifter om 60 procent, 165–195 lm/W och att alla MAX-modeller har DALI-2 borttagna.
- Inklistrade Claude-gränssnittsklasser och onödig tabell-HTML borttagna; sidan använder ren semantisk HTML.
- Saknad engelsk översättning skapad och publicerad.
- Ny partnerterm `Appelgrens El` skapad. Göteborg och Sverige/Sweden tillagda på båda språken.
- Svenska URL-aliaset ändrat till `/kundcase/appelgrens-ledbelysning-swemaint-industrihall`.
- Engelska URL-aliaset ändrat till `/customercases/appelgrens-led-lighting-swemaint-industrial-hall`.
- Canonical, hreflang, sidtitel, metabeskrivning, publiceringsstatus och frånvaro av gamla felvärden verifierade live.
- Databasbackup före ändringen: `/home/tritonled/backups/pre-customer-cases-20261205-appelgrens.sql.gz` (gzip och nodtabell verifierade).

### 2026-12-05 – Parkeringsgarage Kv. Mars (node 17, revision 311)

- Ny svensk titel: `Kv. Mars: LED-belysning i parkeringsgarage med SROW`.
- Ny engelsk titel: `Kv. Mars: LED lighting for a parking garage with SROW`.
- Projektdata rättade till den ursprungliga huvudleveransen: 36 TS17 99 W/18 180 lm/145°/5000 K, 16 TS17 99 W/18 180 lm/90°/4000 K och 6 TS06 33 W/6 050 lm/90°/4000 K.
- Senare kompletteringsbeställningar av TS17 förklaras utan att ange ett osäkert slutantal.
- Felaktiga uppgifter om S17 på 34–40 W och S12 på 30 W borttagna.
- Obelagda uppgifter om 10 procents besparing, 250–400 lux, fem års livslängd för tidigare armaturer, 80 procent utbytbara delar och ESPR borttagna.
- Projektets verifierade DALI-2, IP54, IK08 samt 90°/145° optik förklaras i läsvänlig form.
- Trollhättan tillagt som ort; engelska landsfältet rättat till `Sweden`; Granitor verifierat som partner.
- Svenska URL-aliaset ändrat till `/kundcase/kv-mars-parkeringsgarage-ledbelysning-srow`.
- Engelska URL-aliaset ändrat till `/customercases/kv-mars-parking-garage-led-lighting-srow`.
- Canonical, hreflang, sidtitel, metabeskrivning, metadata och frånvaro av gamla felvärden verifierade live.
- Databasbackup före ändringen: `/home/tritonled/backups/pre-customer-cases-20261205-kv-mars.sql.gz` (gzip och nodtabell verifierade).

### 2026-12-05 – Saab Motionshall (node 14, revision 312)

- Ny svensk titel: `Saab Motionshall: LED-belysning med OPTI och B2L`.
- Ny engelsk titel: `Saab Motionshall: LED lighting with OPTI and B2L`.
- Motstridiga påståenden om 67/82 procents energireduktion, 175 procent mer ljus och 400–1 100 lux borttagna.
- Dokumenterad senare ersättningsleverans förklaras tydligt: 46 OPTI TO20 på 162 W/25 340 lm samt fyra separata XL-sensorboxar.
- DALI-2, WAGO W2, 4000 K, Ra 80, 80° optik, B2L och trefas/DALI-överspänningsskydd beskrivs enligt ordern.
- Språkfel som `Motionshalls`, `aktivitetter` och `Trestad, energi` borttagna.
- Engelska landsfältet rättat från `Sverige` till `Sweden`; Trollhättan och Granitor behållna.
- Svenska URL-aliaset ändrat till `/kundcase/saab-motionshall-ledbelysning-opti-b2l`.
- Engelska URL-aliaset ändrat till `/customercases/saab-motionshall-led-lighting-opti-b2l`.
- Canonical, hreflang, sidtitel, metabeskrivning och frånvaro av gamla procentsiffror/luxvärden verifierade live.
- Databasbackup före ändringen: `/home/tritonled/backups/pre-customer-cases-20261205-saab.sql.gz` (gzip och nodtabell verifierade).

| Prio | Kundcase | Bedömning | Viktigaste avvikelse |
|---|---|---|---|
| Klart | ELCOM/Hällarydskolan | Rättad 2026-12-05 | Orderdata, ort, bildtexter, SEO och båda språken |
| Klart | Appelgrens/Swemaint | Rättad 2026-12-05 | Energidata, ren HTML, engelsk version, metadata och SEO |
| Klart | Garage Kv. Mars | Rättad 2026-12-05 | Orderdata, optik, metadata, SEO och båda språken |
| Klart | Saab Motionshall | Rättad 2026-12-05 | Motstridiga resultat borttagna; orderdata, språk, SEO och båda språken |
| Klart | C-hallen | Rättad 2026-12-05 | DIALux-värden, produkter, metadata, SEO och båda språken |
| Klart | Tingstad | Rättad 2026-12-05 | Projektdata, språk, partners, SEO och båda språken |
| Klart | Fortiva | Rättad 2026-12-05 | Verifierad projektdata, metadata, SEO och båda språken |
| Klart | AEL/modern verkstad | Rättad 2026-12-05 | Projektidentitet, B2L-förtydligande, metadata, SEO och båda språken |

## Avvikelser per kundcase

### ELCOM – Hällarydskolan, Karlshamn (node 19)

Live anger cirka 67 W, 12 850 lm, cirka 195 lm/W, DALI2 + B2L, cirka 800 lux och MAX-E. Ordern visar i stället 12 MAX-armaturer av typen TM15, 87 W, 14 760 lm, DALI2 och WAGO, samt två XP03-överspänningsskydd och två ME07-nödljusarmaturer. B2L och 800 lux framgår inte av ordern.

Dessutom pekar Drupal-fältet `Cities` fortfarande på **Kristinehamn**, trots att titel, text och SharePoint anger Hällarydskolan/Karlshamn. Generisk produktdata i caset (`72 000 h @ 49 °C`, `IK08`) motsäger SharePoints beslutade MAX-data (`IK06` och temperaturberoende livslängd).

Åtgärd: skriv om driftdata efter ordern, ta bort obestyrkta B2L-/luxpåståenden eller styrk dem med mätprotokoll, ändra ortfältet och använd konsekvent `DALI-2`.

Källa: [ORDER ELCOM Hällarydskolan 250929](<https://tritonledswedenab.sharepoint.com/sites/TritonLEDSwednAB637/Delade dokument/Agents/01. Christer S/ELCOM/Hällaryds Idrottshall/06. FINAL Hällaryds/ORDER ELCOM Hällarydskolan 250929.pdf?web=1>).

### Appelgrens El / Swemaint (node 18)

Live anger över 600 lux och 60 % lägre energiförbrukning. Det äldre SharePoint-utkastet anger 40–60 % beroende på användning. Det senast uppdaterade webbutkastet anger cirka 300 till cirka 600 lux och cirka 30 % energireduktion. Live anger dessutom 165–195 lm/W, medan det senaste utkastet anger 178 lm/W för de levererade TM20/TM15.

FAQ-påståendet att alla MAX-modeller har DALI-2 är fel; MAX finns även med Av/På och B2L. Live-HTML innehåller också inklistrade Claude-gränssnittsklasser och bör saneras. Engelsk översättning saknas.

Åtgärd: använd senaste godkända webbutkastet som bas, men bekräfta 30 % med Laurits/Christer innan publicering. Lägg till engelsk version och ren HTML.

Källor: [senaste webbutkastet](<https://tritonledswedenab.sharepoint.com/sites/TritonLEDSwednAB637/Delade dokument/Agents/01. Christer S/DEFERO, Göteborg/APPELGRENS El/SWEMAINT, Gtbrg/Appelgrens El – SWEMAINT Web-01 26-03.docx?web=1>) och [äldre WebText](<https://tritonledswedenab.sharepoint.com/sites/TritonLEDSwednAB637/Delade dokument/Agents/01. Christer S/DEFERO, Göteborg/APPELGRENS El/SWEMAINT, Gtbrg/01 Photos/Appelgrens El – SWEMAINT WebText.docx?web=1>).

### Parkeringsgarage Kv. Mars (node 17)

Live beskriver S17 på 34–40 W, S12 på 30 W, 5000 K samt 174–193 lm/W. Projektets offerter och order visar i stället främst:

- SROW TS17, 99 W, 18 180 lm, 145°/5000 K eller 90°/4000 K.
- SROW TS06, 33 W, 6 050 lm, 90°/4000 K.
- DALI2, kabelgenomföring, IP54 och IK08.

S12 förekommer inte i det kontrollerade projektunderlaget. Påståenden om 10 % besparing, 250–400 lux, fem års livslängd för tidigare armaturer och 80 % utbytbara komponenter behöver separat belägg.

Åtgärd: bygg om teknikdelen från slutlig orderhistorik. Skilj projektets levererade Gen. 2/äldre data från dagens SROW-sortiment.

Källor: [ursprunglig offert](<https://tritonledswedenab.sharepoint.com/sites/TritonLEDSwednAB637/Delade dokument/Agents/01. Christer S/01. Granitor AB/G - TROLLHÄTTAN/01. Order Granitor/Garage Kv. Mars/Final Garage Kv. Mars/Offert - Granitor - Garage Kv Mars01.pdf?web=1>) och `Offert Garage2504.xlsx` i samma projektmapp (ordrar till och med 2026-06-08).

### Saab Motionshall, Trollhättan (node 14)

Live anger 50 OPTI 158 W, cirka 25 300 lm, fyra sensorer och 67 % energireduktion. Ordern visar 46 OPTI TO20 på 162 W/25 340 lm samt fyra separata sensorboxar; ordersammanställningen benämner ändå gruppen som 50 armaturer. Energikalkylen räknar på 50 × 164 W och anger 82 % energibesparing. Livevärdena 400 till 1 100 lux och 175 % ökning har inte kunnat verifieras i de kontrollerade filerna.

Språkfel: `Motionshalls`, `aktivitetter` och `Granitor Electro AB Trestad, energi`.

Åtgärd: bekräfta slutligt installerat antal, verklig effekt och uppmätt energibesparing. Använd inte 67 %, 82 % eller 175 % förrän mätmetod och period är dokumenterade.

Källor: [order 2025-10-21](<https://tritonledswedenab.sharepoint.com/sites/TritonLEDSwednAB637/Delade dokument/Agents/01. Christer S/01. Granitor AB/G - TROLLHÄTTAN/01. Order Granitor/SAAB Motionshall/ORDER G-Saab Motionshall 25-10-21.pdf?web=1>) och [energikalkyl 2025-09-17](<https://tritonledswedenab.sharepoint.com/sites/TritonLEDSwednAB637/Delade dokument/Agents/01. Christer S/01. Granitor AB/G - TROLLHÄTTAN/01. Order Granitor/SAAB Motionshall/Energikalkyl G-Saab Motionshall 25-09.pdf?web=1>).

### C-hallen/Slättbergshallen, Trollhättan (node 6)

Live anger cirka 700 lux, jämnhet cirka 0,70 och 60 % energireduktion. SharePoints casestudie anger 900 lux och cirka 0,80. Den uppdaterade DIALux-rapporten anger 613 lux i medel, 453 lux minimum och U0 0,74. Det finns därför ingen entydig källa för livevärdena. Live använder dessutom produktnamnet XP10, medan order/casestudie använder TX-P/TX Power Surge.

Åtgärd: välj uttryckligen om texten ska använda beräknat värde, projekterat mål eller uppmätt slutvärde. Ta bort 60 % tills en energikalkyl eller mätning hittas. Fyll i svenska ort-/landfält och skapa läsbar URL-alias.

Källor: [casestudie](<https://tritonledswedenab.sharepoint.com/sites/TritonLEDSwednAB637/Delade dokument/Agents/01. Christer S/01. Granitor AB/G - TROLLHÄTTAN/01. Order Granitor/C-hallen Is/06. After Photos and Case Study/C-Hallen Case Study Thomas L variant.docx?web=1>), [order](<https://tritonledswedenab.sharepoint.com/sites/TritonLEDSwednAB637/Delade dokument/Agents/01. Christer S/01. Granitor AB/G - TROLLHÄTTAN/01. Order Granitor/C-hallen Is/ORDER Granitor - C-Hallen_hockey 250317.pdf?web=1>) och [uppdaterad DIALux](<https://tritonledswedenab.sharepoint.com/sites/TritonLEDSwednAB637/Delade dokument/Agents/01. Christer S/01. Granitor AB/G - TROLLHÄTTAN/01. Order Granitor/C-hallen Is/Dialux-Slättbergshallen C-hallen (UPDATED WITH EXTRA FIXTURES).pdf?web=1>).

### Tingstad huvudlager (node 5)

Projektunderlaget visar OPTI TO20 på 142 W/23 600 lm och TOS20 på 139 W/22 500 lm, 60°, DALI2/B2L och EnstoNet. Live anger cirka 25 400 lm/166 lm/W och blandar namn som `Triton Option Sensor-serien`. Orderraderna ligger oftast på 15–17 armaturer, medan live anger 16–20. Andelen sensorer bör räknas från slutlig leverans innan `cirka 30 %` behålls.

Språkfel: `maximerad energieffektiviteten`, `bygger OPTI Serien`, `samtintegrerade`, `Vossloh-Schwades` och `det intelligenta ryggraden`. Engelska ingressen slutar ofullständigt med `Vossloh-Schwab`, och rubriken `Components::` har dubbla kolon.

Åtgärd: rätta mot levererade TO20/TOS20-värden och gör full svensk/engelsk språkgranskning.

Källa: [TINGSTAD SUMMERING T3–T6](<https://tritonledswedenab.sharepoint.com/sites/TritonLEDSwednAB637/Delade dokument/Agents/01. Christer S/02. AJ Elteknik/Tingstad (12m - 600pcs)/TINGSTAD SUMMERING T3-T6 240704LE.pdf?web=1>).

### Fortiva (node 4)

Ordern stödjer kärnan: Granitor, DALI2, kabelgenomföring/IP43 samt MAX TM20 och TM15. Slutlig order visar 33 TM20, 8 TM15 och 3 TM15 tillsammans med nödljus, totalt 44 MAX-armaturer. Live saknar dessa konkreta fakta och hävdar i stället att varje armatur styrdes individuellt och att slutresultatet exakt matchade beräkningarna; det framgår inte av ordern.

Åtgärd: lägg in verifierade antal och modeller. Behåll påståenden om individuellt styrt resultat endast om DALI-protokoll eller slutmätning finns. Fyll i svenska ort-/landfält och skapa URL-alias.

Källa: [ORDER G-FORTIVA 38x TM20](<https://tritonledswedenab.sharepoint.com/sites/TritonLEDSwednAB637/Delade dokument/Agents/01. Christer S/01. Granitor AB/G - TROLLHÄTTAN/01. Order Granitor/Fortiva/ORG +EMAIL/ORDER G-FORTIVA 38x TM20.xlsx?web=1>).

### AEL – modern verkstad och lager (node 10)

Live ligger nära SharePoint-utkastet: MAX, DALI-2, WAGO i båda ändar, färdiga kabellängder och förberedelse för B2L/sensorer. Utkastet beskriver projektet som `Modern Verkstad och Lager` och installatören som Alf Ericson El i Lerum; detta bör framgå tydligare på sidan. Bluetooth är en framtida möjlighet, inte dokumenterat som aktivt installerad funktion.

Åtgärd: förtydliga projektnamn/installatör, skriv `förberett för B2L` konsekvent, lägg in partnerfält och skapa URL-alias.

Källa: [Text Kardanaxel 260419](<https://tritonledswedenab.sharepoint.com/sites/TritonLEDSwednAB637/Delade dokument/Agents/01. Christer S/AEL LERUM, Molly, Roger/AEL - Arbotech (Kardanaxel)/Foto Cardanaxel/Text Kardanaxel 260419.docx?web=1>).

## Gemensamma fel

- Fyra äldre case använder fortfarande `/node/4`, `/node/5`, `/node/6` och `/node/10` i stället för läsbara alias.
- Svenska metadatafält saknas på Fortiva, Tingstad och C-hallen trots att motsvarande engelska fält delvis finns.
- Landtaxonomin innehåller både `Sweden` och `Sverige`; språköversättningar bör användas i stället för dubbla termer.
- Produktnamn varierar: `Triton MAX`, `TritonMAX`, `TM`, `Option Sensor` och `OPTI-S` används om vartannat.
- Skriv konsekvent `DALI-2`, `WAGO`, `B2L`, `lm`, `lm/W`, `lux`, `IP43` och `IK06`.
- Skilj alltid på **levererad projektversion** och **dagens sortiment**. Historiska projektdata ska inte skrivas om till nuvarande produktdata.

## Föreslagen arbetsordning

1. Bekräfta fem öppna nyckeltal: ELCOM (lux/B2L), Appelgrens (30 eller 40–60 %), Saab (67 eller 82 %), C-hallen (613/700/900 lux) och Kv. Mars (slutlig leveranslista).
2. Skriv om svenska originaltexter med endast verifierade projektvärden.
3. Godkänn svenska texter med Laurits/Christer.
4. Uppdatera eller skapa engelska översättningar.
5. Rätta taxonomi, partnerfält och URL-alias.
6. Publicera först efter separat godkännande och kontrollera startsidans kundcasekort.
