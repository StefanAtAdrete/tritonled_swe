# Meta-annons: linjär LED direkt (december 2026)

## Syfte i den här fasen
1. Göra TritonLED känt hos elinstallatörer och inköpare.
2. Få trafik till tritonled.se.
3. Samla data om vilka som agerar och vilken målgrupp och vilket budskap som fungerar.
Formulärleads och samtal tas med som händelser vi mäter, men de optimeras inte på ännu.

## Fem annonser i samma annonsgrupp (fyra aktiva, nr 4 pausad)
Bilden har bara rubrik och TritonLED. All övrig text ligger i annonsens brödtext.
Gemensamt för alla fem: knappen "Läs mer", länk med UTM (se nedan), och sista stycket med telefonnummer.

Sista stycket (samma i alla):
> Beskriv projektet på tritonled.se, eller ring. Christer (offert) 073-386 30 25 · Laurits (teknik) 070-331 49 76.

### 1 – Direkt, utan grossist
Bild: 1-direkt-* (lager) · Rubrik i bild: Köp linjärt direkt. Inte ur grossistens katalog.
Brödtext:
Hos oss köper du linjär LED direkt från leverantören. Som elinstallatör får du eget inloggat pris, och du pratar med samma personer från förfrågan till leverans.
MAX, OPTI och SROW är våra egna serier från europeisk produktion.
Länkrubrik: Linjär LED direkt, utan grossist

### 2 – Egna armaturer, kvalitet
Bild: 2-egna-* (höglager) · Rubrik i bild: TritonLEDs linjära. Byggda för att sitta kvar. (Laurits 2026-12-05)
Brödtext:
MAX, OPTI och SROW är våra egna linjära serier, från europeisk produktion.
– MAX: 95 000 h vid ~25 °C (L80, B10)
– OPTI: 80 000 h vid ~40 °C (L80, B10)
– SROW: för varma miljöer och parkeringshus
Modulära, med utbytbar optik och DALI-2. Går något sönder byter du en del, inte armaturen.
Länkrubrik: Linjära armaturer med livslängd angiven vid temperatur

### 3 – Belysningsförslag
Bild: 3-dialux-* (lager) · Rubrik i bild: Skicka ritningen. Få DIALux och offert tillbaka.
Brödtext:
Du skickar det du har: ritning, eller bara mått och takhöjd. Ofullständigt underlag går bra.
Tillbaka får du DIALux-beräkning, armaturlista, placeringsritning, matningsförslag och offert per position. Plus en folder utan priser som du kan visa din beställare.
Länkrubrik: Belysningsförslag med DIALux

### 4 – Montage (PAUSAD 2026-12-06: väntar på riktigt foto av en sammanhängande MAX-linje. Bilderna ligger i pausad/)
Bild: 4-montage-* (idrottshall, beskuren på de långa ljuslinjerna) · Rubrik i bild: 60 meter ljuslinje. Utan verktyg.
Laurits 2026-12-05: "upp till 60 m" blir missvisande. En hel ljuslinje med W3 är 60 m. Med mellankablar kan anläggningen bli längre, men det begränsas av säkringen (16 A ≈ 3 600 W ≈ 31 st MAX 116 W). Bilden ska visa en sammanhängande ljuslinje.
Brödtext:
MAX kopplas ihop med Wago W3-snabbkoppling till en hel ljuslinje på 60 meter. Inga verktyg behövs för att koppla.
DALI-2 och utbytbar optik ingår i systemet, så samma linje passar både lager, produktion och verkstad.
Länkrubrik: MAX – linjärt för lager och produktion

### 5 – Plastarmaturen (utmanaren)
Bild: 5-plast-* (höglager) · Rubrik i bild: Samma plastarmatur som i alla andra offerter?
Brödtext:
I många linjära projekt landar alla offerter på samma plastarmatur från grossisten. Vill du räkna på något annat finns MAX, OPTI och SROW: egna serier från europeisk produktion, modulära och med DALI-2.
Du köper direkt från oss, med eget inloggat pris som elinstallatör.
Länkrubrik: Ett alternativ till grossistens linjära

## Länkar (UTM, en per annons, så att varje annons går att följa i GA4)
https://tritonled.se/form/project-estimate?utm_source=meta&utm_medium=paid_social&utm_campaign=linjar-direkt-2026-12&utm_content=<bild>-<format>
utm_content = annonsens nummer, till exempel 1-direkt, 3-dialux. Formatet syns ändå i Metas uppdelning per placering.
Om sajten har en landningssida för linjära armaturer kan en andra länk gå dit, så att landningssidorna kan jämföras.

## Kampanjupplägg
- **Kampanjmål:** Trafik, optimerat på visningar av landningssidan. Det ger mer data för pengarna än leadoptimering i början.
- **Placeringar:** Advantage+ med Facebook och Instagram, flöde, Stories och Reels.
- **Budget:** lika fördelning per annonsgrupp. Låt testet gå 2–3 veckor och ändra inget de första 7 dagarna.

### Annonsgrupper = målgruppstest
| Grupp | Målgrupp |
|---|---|
| 1. Bred Sverige | 25–60 år, inga intressen. Meta hittar själv vilka som klickar |
| 2. Elbranschen | Intressen och jobbtitlar: elinstallation, elektriker, elinstallatör, inköpare, projektledare bygg och el |
| 3. Fastighet och industri | Fastighetsförvaltning, facility management, lager och logistik, produktionschef |
| 4. Retargeting (från vecka 2) | Besökare på sajten de senaste 30 dagarna och de som interagerat med sidan eller Instagram |

### Annonser per grupp
Samma fem annonser i varje annonsgrupp. Varje annons laddas upp med alla tre format (1:1, 4:5, 9:16) via placeringsanpassning, så att Meta väljer rätt format per placering.
Slå av Advantage+-textvarianter, annars blandar Meta texterna och det går inte att se vilken som vann.
Om budgeten är liten: börja med grupp 1 och 2 och låt de fem annonserna konkurrera. Vinnande budskap syns oftast efter cirka 1 000 klick totalt.

## Mätning – detta måste vara på plats före start
- Meta-pixel och helst Conversions API på tritonled.se.
- Händelser: PageView, ViewContent (produktsidor), Lead (formuläret skickat, alltså tacksidan) och Contact (klick på tel:-länkarna i formuläret).
- GA4 tar emot UTM-taggarna.
- Telefonsamtal: be Christer och Laurits fråga "hur hittade du oss?" och för en enkel lista. Samtal syns annars inte i någon data.

## Vad vi tittar på efter 2–3 veckor
- CTR och kostnad per besök på landningssidan, per annonsgrupp.
- Demografi och placering i Metas uppdelning: ålder, Facebook eller Instagram, flöde eller Reels.
- Vilken bild som drar mest.
- Lead- och Contact-händelser, även om de är få.
Därefter: flytta budget till de bästa grupperna, bygg lookalike-målgrupper på besökare och leads, och byt till optimering på leads när det finns cirka 30–50 leadhändelser per månad.

## Utelämnat med flit (bevisbanken)
- "Monopol" och namn på grossister: inget belägg.
- SROW:s livslängd: två motstridiga uppgifter. Laurits behöver bekräfta vilken som gäller.
- Kundnamn och kundsiffror: kunden ska inte nämnas.
- Logotyp: temats logo.svg är Drupals standardlogga. En riktig TritonLED-logotyp behövs.
