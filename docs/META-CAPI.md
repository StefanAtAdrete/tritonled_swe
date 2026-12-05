# Meta-pixel och Conversions API (CAPI) – status och handoff

Senast uppdaterad: 2026-12-05

## Sammanfattning

tritonled.se skickar `Lead` till Meta både från webbläsaren (pixel) och från
servern (Conversions API), med samma `event_id` så att Meta deduplicerar.
Allt kräver samtycke till tjänsten `meta_pixel` i Klaro. Verifierat lokalt i
DDEV; **inte driftsatt på tritonled.se än**.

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
| Modulen aktiverad | **inte** i `config/sync` – aktiveras med `drush en` (se nedan) |

Git: gren `feature/meta-capi`, byggd på GitHubs `main` (`origin/main`).
Pixel, GTM, Klaro och lead-flödet fanns redan där (PR #23–#25); grenen lägger
till modulen och `event_id` i temat.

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
Fel loggas i kanalen `tritonled_meta_capi` utan token; formuläret påverkas aldrig
(timeout 4 s).

## Inställningar (`web/sites/default/settings.local.php`, ej i git)

```php
$settings['tritonled_meta_pixel_id'] = '718029773447681';   // TritonLed Sverige webb
$settings['tritonled_meta_capi_token'] = '…';                // Events Manager > Inställningar
$settings['tritonled_meta_capi_test_code'] = 'TEST57806';    // ta bort i live
// valfri: $settings['tritonled_meta_capi_api_version'] = 'v23.0';
```

Utan token skickar modulen ingenting.

## Meta-sidan

- Business: Tritonled Sverige (1169016250475306)
- Datauppsättning som sajten använder: **TritonLed Sverige webb, 718029773447681**
- Obs: CAPI-guiden som först öppnades gällde *Aqtiled* (1211936626100332) –
  den har inget med tritonled.se att göra.

## Verifierat 2026-12-05 (lokalt, DDEV)

- Testanrop direkt mot API:t: `events_received: 1`.
- Riktigt formulär (`project_estimate`, sid 9): `Lead` från servern mottagen,
  händelse-ID `adfde97a-…`, nycklar: e-post, fbp, förnamn, efternamn, telefon,
  user agent.
- IP saknades – väntat lokalt (Docker-adress).
- Pixelns `Lead` och dedupliceringen är **inte** verifierade i "Testa händelser"
  (kräver att sajten öppnas via testverktygets "Öppna webbplats").

## Öppet / nästa steg

1. **Git-historik:** lokal `main` och `origin/main` har *orelaterade historiker*.
   GitHubs `main` är den som gäller. Lokal `main` bör återställas till
   `origin/main` när inget ocommittat arbete längre behövs från den.
2. **Driftsätt** via GitHub Actions "Deploy production" och aktivera sedan
   modulen med `vendor/bin/drush en tritonled_meta_capi -y`.
   **Kör aldrig `drush cim` på live:** live-databasen har ~135 config-objekt
   som inte finns i `config/sync` (fält, Paragraphs-typer m.m.) och de skulle
   raderas. Deploy-skriptet stoppar dessutom om `config/sync` ändras.
3. Lägg token + testkod i serverns `settings.local.php`.
4. Skicka testformulär live; kontrollera att **IP-adress** finns bland nycklarna.
   Saknas den: sätt `reverse_proxy` / `reverse_proxy_addresses` i settings.php.
5. Verifiera deduplicering via "Testa webbläsarhändelser".
6. Ta bort `tritonled_meta_capi_test_code` lokalt och på servern.
7. Samma ändringar finns ocommittade i huvudmappen på grenen
   `codex/booking-bridge-integration` – rensa där när grenen är sammanslagen.
