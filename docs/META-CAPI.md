# Meta-pixel och Conversions API (CAPI)

Senast uppdaterad: 2026-12-06

## Status

**Live på tritonled.se sedan 2026-12-06.** Sajten skickar `Lead` till Meta både
från webbläsaren (pixel) och från servern (Conversions API) med samma
`event_id`, och Meta deduplicerar. Allt kräver samtycke till tjänsten
`meta_pixel` i Klaro.

## Var koden finns

| Vad | Fil |
|---|---|
| CAPI-modul | `web/modules/custom/tritonled_meta_capi/` |
| – hook som skickar Lead vid formulärinskick | `tritonled_meta_capi.module` |
| – HTTP-klient, samtyckeskontroll, hashning | `src/MetaCapiClient.php` |
| Pixel, GTM, ViewContent, Lead-flöde, noindex bekräftelsesidor | `web/themes/custom/tritonled_radix/tritonled_radix.theme` |
| Lead till pixel/GTM (med `eventID`) | `web/themes/custom/tritonled_radix/js/lead-event.js` |
| ViewContent på produktsidor | `web/themes/custom/tritonled_radix/js/view-content.js` |
| Bibliotek | `tritonled_radix.libraries.yml` (`lead-event`, `view-content`) |
| Klaro-tjänst | `config/sync/klaro.klaro_app.meta_pixel.yml` |
| Modulen aktiverad | **inte** i `config/sync` – aktiverad med `drush en` |

Historik: pixel, GTM, Klaro och lead-flödet kom i PR #18–#25. CAPI-modulen och
`event_id` kom i PR #26; PR #27 tog bort modulen ur `core.extension.yml` så att
deploy-skriptet släppte igenom driftsättningen.

## Flöde

1. Besökaren skickar `contact` eller `project_estimate`.
2. `hook_webform_submission_insert()` kontrollerar Klaro-cookien `klaro`
   (`{"meta_pixel":true}`). Utan samtycke: inget skickas.
3. Ett UUID skapas som `event_id`, sparas i sessionen
   (`tritonled_lead_event_id`) och `Lead` skickas till
   `graph.facebook.com/<version>/<pixel>/events`.
4. På nästa sida läser temat event-ID:t och `lead-event.js` kör
   `fbq('track','Lead',…,{eventID})`.

Skickad kundinformation: e-post, telefon (normaliseras till `46…`), förnamn,
efternamn (SHA-256), IP, user agent, `_fbp`, `_fbc`. `content_name` = formulär-ID.
`contact` har inget telefonfält; `project_estimate` har det.
Fel loggas i kanalen `tritonled_meta_capi` utan token; formuläret påverkas aldrig
(timeout 4 s).

## Inställningar (ej i git)

| Miljö | Fil |
|---|---|
| Lokalt (DDEV) | `web/sites/default/settings.local.php` |
| Live | `web/sites/default/settings.php` (det finns ingen `settings.local.php` på servern; filen ignoreras av git) |

```php
$settings['tritonled_meta_pixel_id'] = '718029773447681';   // TritonLed Sverige webb
$settings['tritonled_meta_capi_token'] = '…';                // Events Manager > Inställningar
// Endast vid test – ta bort efteråt, annars hamnar leads bara i testvyn:
// $settings['tritonled_meta_capi_test_code'] = 'TEST…';
// valfri: $settings['tritonled_meta_capi_api_version'] = 'v23.0';
```

Utan token skickar modulen ingenting. Samma token gäller lokalt och live.

## Drift på servern

- Driftsättning: GitHub Actions "Deploy production" (manuell, från `main`).
  Skriptet tar backup, kör `git merge --ff-only`, `composer install`,
  `updatedb` och `cache:rebuild` – **inte** `drush cim`. Det stoppar om
  `config/sync` ändrats sedan förra driftsättningen.
- **Kör aldrig `drush cim` på live.** Live-databasen har ~135 config-objekt som
  inte finns i `config/sync` (fält, Paragraphs-typer m.m.) och de skulle raderas.
  Aktivera moduler med `drush en`.
- Kör drush som sajtens användare:
  `sudo -u tritonled bash -c 'cd /home/tritonled/htdocs/tritonled.se && vendor/bin/drush cr'`

## Meta-sidan

- Business: Tritonled Sverige (1169016250475306)
- Datauppsättning som sajten använder: **TritonLed Sverige webb, 718029773447681**
- *Aqtiled* (1211936626100332) är en annan datauppsättning och har inget med
  tritonled.se att göra.
- "Testa händelser" visar serverhändelser med testkod. Det finns inget fält för
  att öppna sajten i testläge i nuvarande gränssnitt; webbläsarhändelser syns
  ändå när testkoden är aktiv.

## Verifierat

**2026-12-05, lokalt (DDEV):** `Lead` från servern mottagen. IP saknades –
väntat lokalt (Docker-adress).

**2026-12-06, live:** formulär `project_estimate` (inskick 9829):

| Källa | Händelse-ID | Status |
|---|---|---|
| Server | `912709b0-…` | Avduplicerad |
| Webbläsare | `912709b0-…` | Behandlad |

Nycklar från servern: e-post, webbläsar-id (`fbp`), förnamn, efternamn,
telefon, IP-adress, user agent. IP följer med på live – ingen
`reverse_proxy`-inställning behövs. Testkoden togs bort samma dag.

## Öppet

1. `event_source_url` blir `https://tritonled.se/` i stället för formulärsidan
   (`getSourceUrl()` på submission). Påverkar inte matchning.
2. Exportera config som bara finns på live till git, så att en framtida
   `cim` inte raderar den.
3. Läs varningen under fliken Diagnostik i Events Manager.
4. Följ "Händelsematchningskvalitet" och "Dedupliceringsfrekvens" under
   Översikt när det finns data.
