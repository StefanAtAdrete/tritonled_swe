# Innehålls- och kampanjsidor

**Uppdaterad:** 2026-12-04  
**Status:** Publicerat och verifierat på `https://tritonled.se`

## Syfte

Detta dokument beskriver den publicerade strukturen för artiklar, MAX-kampanjen och vägen från innehåll till projektförfrågan. Lösningen följer Drupal-flödet: innehåll i entiteter, listning i Views, konfiguration i `config/sync` och temakod i det aktiva Radix-temat.

## Publicerade sidor

| Funktion | URL | Drupal-lösning |
|---|---|---|
| Artikelöversikt | `/artiklar` | View `articles` |
| MAX-kampanj för elektriker | `/max-for-elektriker` | Basic Page |
| Projektunderlag | `/form/project-estimate` | Webform `project_estimate` |
| Tack-sida | `/tack-for-ditt-meddelande` | Basic Page |

## Artikelöversikten

### View

- Config: `config/sync/views.view.articles.yml`
- Sökväg: `/artiklar`
- CSS-klass i View: `container`
- Filter: publicerade svenska noder av typen `article`
- Sortering: senaste först
- Pager: 9 artiklar per sida
- Den äldre sidan `Om oss` ligger historiskt i innehållstypen `article` och utesluts därför uttryckligen.

### Artikelkort

- View mode: `node.article.teaser`
- Config: `config/sync/core.entity_view_display.node.article.teaser.yml`
- Template: `web/themes/custom/tritonled_radix/templates/content/node--article--teaser.html.twig`
- Styling: `web/themes/custom/tritonled_radix/css/style.css`

Korten återanvänder startsidans Card-struktur:

- `card triton-family-card`
- `card-img-wrap`
- `card-body`
- `btn btn-outline-primary stretched-link`

Varje kort visar:

1. första bilden i `field_hero_media`, annars första bilden i det äldre `field_image`;
2. artikelns taggar från `field_tags` som badges;
3. rubrik;
4. `field_intro`, annars en trimmad version av `body`;
5. länken `Läs mer`.

Bildformatet visas med `object-fit: contain` så att text och grafik i artikelbilder inte beskärs. Grid: en kolumn på mobil, två på surfplatta och tre på desktop.

### Taggar

Taggarna är vanliga Drupal-taxonomitermer i vokabulären `tags`. De administreras på artikeln och visas automatiskt på kortet. Publicerade exempel är `TritonLED` och `Överspänningsskydd`.

## MAX-kampanjen

Sidan `/max-for-elektriker` är riktad till små och mellanstora elinstallationsföretag. Den innehåller:

- kort budskap om linjär LED och Triton MAX;
- liggande projektbild från en verklig installation;
- projektdata, beräkning och offertunderlag som kundnytta;
- tre steg från underlag till förslag;
- fem relevanta kundcase;
- direktval till Christer och Laurits;
- CTA till projektformuläret.

CTA-länken förifyller:

- `product_context=Triton MAX`
- `source_context=meta-max-landing`

## Projektformuläret

Webform `project_estimate` samlar minst:

- företag och kontaktperson;
- e-post och telefon;
- önskad hjälp;
- projekttyp och projektort;
- omfattning, takhöjd, montage och styrning;
- frivillig projektstart, befintlig belysning och filer.

Mottagare är Laurits och kopia skickas till Stefan. Formuläret erbjuder även direktlänkar för att ringa Christer eller Laurits.

## Huvudmeny

Publicerad svensk ordning:

1. Produkter
2. Produktvideos
3. Artiklar
4. Om oss
5. Integritetspolicy

`Artiklar` är en översatt `menu_link_content`-entitet som pekar på `internal:/artiklar`.

## Config och innehåll

Följande är config och ska deployas via Git samt avgränsad config-import:

- View `articles`
- view display `node.article.teaser`
- Twig-template och CSS

Följande är innehåll och följer inte med config-import:

- artiklar, ingresser, bilder och taggar;
- huvudmenyns `menu_link_content`;
- kampanj- och tack-sidor;
- Webform-inskick.

Ta Backup and Migrate-backup före produktionsändringar. Använd partial config-import när produktionen har annan legitim config än lokalmiljön.

## Verifiering

Senast verifierat 2026-12-04:

- `/artiklar` svarar 200;
- fyra kort visas på svenska;
- samtliga bilder laddas på mobil och desktop;
- taggbadges, rubriker, ingresser och `Läs mer` visas;
- ingen horisontell overflow;
- menyordningen är korrekt i desktop- och mobilmenyn;
- `/max-for-elektriker` svarar 200;
- CTA, produktlänk och båda telefonlänkarna fungerar;
- formuläret får rätt produkt- och kampanjkontext.

## Releaser

- PR #14: MAX-kampanjens styling
- PR #15: artikelöversikt i Views
- PR #16: borttagning av oavsiktligt ärvd RSS-display
- PR #17: artikelkort enligt startsidans Card-design och synliga taggar

## Kända uppföljningar

- Ge alla artiklar specifika redaktionella taggar; `TritonLED` är för generell som ensam tagg.
- Skapa rena alias för sidor som fortfarande använder `/node/...`.
- Granska svensk och engelsk navigation separat.
- Genomför sidgranskningen i `docs/tasks/task-062-site-page-review.md`.

