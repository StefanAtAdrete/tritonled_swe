# TritonLED – gemensamma agentregler

Den här filen är projektets enda kanoniska instruktion för alla LLM-agenter (Codex, Claude, Gemini m.fl.) och för människor. Verktygsspecifika filer (`CLAUDE.md`, `GEMINI.md`) pekar hit och får inte lägga till egna regler. Vid konflikt med annan dokumentation gäller denna fil.

## Projektet i korthet

- B2B-sajt för LED-armaturer (installatörer, elektriker, projektledare). Offertbaserad Commerce: inga priser och inget direktköp i frontend.
- Drupal 11, Drupal Commerce, DDEV lokalt, tema Radix/Bootstrap 5.3, sidlayout med Layout Builder + Bootstrap Layout Builder.
- Produktdata: CSV in via Feeds, JSON ut till partner-API.
- Produktion: VPS, deploy manuellt via GitHub Actions från `main`.

## Starta alltid här

1. Läs `AGENTS.md` (denna fil).
2. Läs `docs/CURRENT-TASK.md` och senaste posten i `docs/WORKLOG.md`.
3. Kontrollera `git status --short`, aktuell branch och commit. Kontrollera att branchen utgår från `main`: `git merge-base main HEAD` måste ge en commit. Ger den inget delar branchen inte historik med `main` och ska inte byggas vidare på.
4. Arbeta aldrig i en smutsig checkout utan att först skilja användarens ändringar från uppgiften. Vid osäkerhet: skapa en ren worktree från `main`.
5. Före configarbete: `ddev drush status` och `ddev drush config:status`. Tolka resultatet:
   - `No differences` → säkert att börja.
   - `Only in sync dir` → YAML har config som saknas i DB. Kör **inte** `cex` (det raderar YAML-filerna). Fråga först.
   - `Only in active` → DB har config som saknas i YAML. Förklara vad det är innan `cex`.
   - `Different` → stoppa och redovisa för Stefan.
6. Presentera läge och förslag på nästa steg innan du ändrar något.

## Sanningskällor

| Vad | Var |
|---|---|
| Kod, Composer-låsning, Drupal YAML-config, dokumentation | GitHub `main` |
| Innehåll, översättningar, Layout Builder-overrides, ordrar, blockinnehåll | Produktionsdatabasen |
| Uppladdade filer (ej i Git) | `web/sites/default/files` |
| Vad som pågår nu | `docs/CURRENT-TASK.md` |
| Verifierad historik (append-only) | `docs/WORKLOG.md` |
| Bestående beslut | `docs/DECISIONS.md` |
| Detaljer per uppgift | `docs/tasks/task-NNN-*.md` |
| Tidigare lösta problem | `docs/03-solutions/` |
| Beslutsträd för Drupal-val | `docs/DRUPAL-DECISION-TREE.md`, `docs/01-decision-trees/` |

Övriga filer i `docs/` är referens- eller historikmaterial. Instruktioner riktade till en specifik AI ("Claude ska…") i äldre filer gäller alla agenter i den mån de inte motsäger denna fil.

## Arbetsflöde per uppgift

1. Varje uppgift har ett nummer (`TASK-NNN`) och en fil i `docs/tasks/` (mall: `docs/tasks/TASK-TEMPLATE.md`).
2. **DEFINE** → vänta på Stefans OK. **PLAN** → vänta på OK. Koda inte innan godkänd plan.
3. **IMPLEMENT** i små steg på en egen branch: `<agent>/<kort-namn>`, t.ex. `codex/wall-light-import` eller `claude/agents-md`. Branchen skapas från aktuell `main`.
4. Commits: `[TASK-NNN] Beskrivning` (utan task-nummer: konventionellt prefix som `docs:`, `fix:`).
5. **VERIFY** mot acceptanskriterierna i task-filen.
6. Merge till `main` via pull request. Agenten pushar och öppnar PR endast efter Stefans godkännande.

## Drupal-ordning (config före kod)

Lös i denna ordning och gå bara vidare när föregående nivå inte räcker:

1. Innehålls-/mediatyp och fält
2. Image styles, view modes, field formatters
3. Views (med contrib-plugins)
4. Layout Builder-placering
5. Bootstrap-klasser
6. Minimal CSS i temats `css/components/`
7. Preprocess, Twig-template, SDC, custom modul

| Åtgärd | Kräver Stefans godkännande |
|---|---|
| Config i admin/YAML, image styles, view modes, Views, Bootstrap-klasser | Nej (men följer godkänd plan) |
| Ny contrib-modul (`composer require`) | Ja |
| Custom CSS-fil, preprocess hook | Ja |
| Twig-template, SDC-komponent, custom modul | Ja, uttryckligen |

Commerce-produktsidor: templates får aldrig blockera AJAX-bytet av variationsfält. Se `docs/03-solutions/commerce-ajax-solution.md`.

## Hårda regler

- **Main:** ändra aldrig direkt på `main`. Ingen force-push.
- **Push:** pusha inte utan uttryckligt OK. Visa först branch, ahead/behind mot `origin/main`, fillista och kort riskbedömning.
- **Delete:** ta inte bort filer, brancher eller data utan uttryckligt OK. Lista exakta sökvägar, skäl och påverkan först.
- **Config:** kör aldrig `drush config:import` (`cim`) på produktion. Lokalt bara när `config:status` är förstådd. Kör aldrig `cex` när status visar `Only in sync dir`.
- **Deploy:** endast via den manuella GitHub Actions-workflowen och endast från `main`. Workflowen får inte kringgå spärren för `config/sync`. Deploynyckeln är command-begränsad och får inte ersättas med en personlig nyckel.
- **Secrets:** skriv aldrig ut hemligheter i klartext. Rapportera som `SET`/`MISSING`/`REDACTED`. Hittas en hemlighet i en versionsspårad fil: flagga hög risk och föreslå rotation.
- **Data:** destruktiva databasåtgärder kräver aktuell backup (`ddev snapshot` lokalt, VPS-snapshot i prod) och uttryckligt OK.
- **Scope:** kör kommandon endast inom `/Users/steffes/Projekt` om inget annat godkänts. Rör inte användarens orelaterade ändringar.
- **Feeds:** feed 21 (`tritonled_linled_products`) ska vara inaktiv tills importen har korrigerats och verifierats.
- **Gissa inte.** Säg vad som är verifierat och vad som är antaget. Fråga hellre.

## Vanliga kommandon

```bash
ddev start
ddev drush status
ddev drush config:status
ddev drush cr
ddev drush cex -y          # endast efter config:status-kontroll
ddev drush watchdog:show --severity=Error
ddev snapshot              # före riskabla ändringar
bash scripts/validate-project.sh
```

## Minimiverifiering

- `composer validate --strict`
- `composer audit --locked`
- `bash scripts/validate-project.sh`
- Relevanta funktions- och språkflöden testas lokalt (svenska och engelska).
- Efter deploy: HTTP 200 på startsida, svensk produktsida, engelsk produktsida, kontaktformulär och login.

## Handoff (innan sessionen avslutas)

1. Uppdatera `docs/CURRENT-TASK.md`: status, branch och nästa konkreta steg för berörd task.
2. Lägg till en post i `docs/WORKLOG.md` (format finns i filen).
3. Uppdatera `docs/DECISIONS.md` om ett bestående beslut tagits.
4. Uppdatera task-filen i `docs/tasks/`.
5. Redovisa för Stefan: utfört, verifierat, återstående, ej verifierat.

## Språk

- Frontend och projektdokumentation: svenska.
- Kod, variabelnamn och kodkommentarer: engelska.
- Admin/backend: Drupal-standard på engelska.
