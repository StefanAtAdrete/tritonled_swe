# Arbetslogg

Append-only logg för arbete som faktiskt har genomförts. Planer och idéer hör hemma i `CURRENT-TASK.md`; bestående beslut hör hemma i `DECISIONS.md`.

## Postformat

```text
## YYYY-MM-DD – Kort rubrik
- Agent/modell:
- Task/PR:
- Commit:
- Miljö: lokal | staging | produktion
- Utfört:
- Verifierat:
- Återstår:
- Ej verifierat:
```

## 2026-10-18 – Produktionsrepo reconcilerat

- Agent/modell: Codex
- Task/PR: PR #2 och #3
- Commit: `8872391404cf965a3a619e83dfb89b5713f8b9a8`
- Miljö: GitHub och produktion
- Utfört: GitHub `main` och produktionscheckout synkroniserades. Composer-genererade Drupal-beroenden slutade versionshanteras. En exponerad historisk token ersattes med redigerad text.
- Verifierat: ren Git-status på produktion, samma HEAD som `origin/main`, Drupal 11.4.10, inga väntande databasuppdateringar, inga Composer-advisories och fem centrala URL:er med HTTP 200.
- Återstår: standardiserad deploykedja samt reconciliation av Drupal config-drift.
- Ej verifierat: automatiserad återställning i skarp incident.

## 2026-10-18 – Deploy- och LLM-standard påbörjad

- Agent/modell: Codex
- Task/PR: deploy-standardisering
- Commit: se associerad PR för `codex/deploy-standardization`
- Miljö: ren worktree från GitHub `main`
- Utfört: gemensamma agentregler, arbetslogg, beslutslogg, projektvalidering och manuell produktionsworkflow skapades.
- Verifierat: fylls i efter test.
- Återstår: konfigurera GitHub Environment och SSH-hemligheter; verifiera första manuella deployen.
- Ej verifierat: deployworkflowen mot produktion.

## 2026-10-18 – Första standardiserade produktionsdeployen verifierad

- Agent/modell: Codex
- Task/PR: PR #4, PR #5, Actions run `39129837094`
- Commit: `2d91ffc61076b668e0ff632c5980702430889758`
- Miljö: GitHub Actions och produktion
- Utfört: GitHub Environment `production` konfigurerades med en dedikerad SSH-nyckel. Nyckeln begränsades till `deploy <commit-SHA>` och commits som ingår i `origin/main`. Första manuella deployen kördes.
- Verifierat: Actions-resultat success; produktions-HEAD matchar commit; Git-status ren; underhållsläge av; inga väntande databasuppdateringar; backupens Git-bundle och databasdump godkända; fem centrala URL:er svarar HTTP 200; DB218 har en produkt och fem skyddade variationer; feed 21 är inaktiv.
- Återstår: reconcila Drupal config-drift i en separat, backupad uppgift och senare utföra fördjupad säkerhetsgranskning.
- Ej verifierat: skarp rollback efter ett verkligt deployfel; endast rollbacklogik och backupunderlag är verifierade.

## 2026-10-19 – Tjänstevallgrav och masterlistestrategi dokumenterad

- Agent/modell: Codex
- Task/PR: strategidokumentation
- Commit: se associerad PR för `codex/document-service-moat`
- Miljö: dokumentation
- Utfört: affärspositionering, tjänstepaketet Match/Verify/Ready/Care, masterlistans datalager, webbkonsekvenser, manuell pilot, mätetal och öppna beslut dokumenterades.
- Verifierat: omvärldspremisser kontrollerades mot Elsäkerhetsverket, Naturvårdsverket, Upphandlingsmyndigheten och EU-kommissionen 2026-10-19.
- Återstår: verksamhetsbeslut om målgrupp, erbjudande, ansvar, prissättning och pilotfall.
- Ej verifierat: kundernas betalningsvilja, leveranslöften, serviceekonomi och faktisk konvertering.

## 2026-10-22 – Akuta PHP- och Drupal-säkerhetsuppdateringar förberedda

- Agent/modell: Codex
- Task/PR: PR #8 och #9, Actions run `39727105022`
- Commit: `e6ace3b5abace494bc53549bda1cc30eff41c862`
- Miljö: VPS, GitHub Actions och produktion
- Utfört: Hostinger-snapshot skapades. PHP 8.4 uppdaterades till 8.4.27 och PHP 8.3 till 8.3.36. Drupal core uppdaterades till 11.4.11, `media_bulk_upload` till 3.0.6 och `simple_oauth` till 6.1.3. Ett första deployförsök stoppades av saknad Git-metadata i source-installerade Composer-paket och återställdes automatiskt; deploykedjan kompletterades med riktad ominstallation och nästa körning lyckades.
- Verifierat: ren produktionscheckout på angiven commit, underhållsläge av, PHP-FPM och nginx aktiva, databas ansluten, inga väntande databasuppdateringar, Composer-audit utan säkerhetsråd och fem centrala URL:er med HTTP 200.
- Återstår: ingen akut säkerhetsåtgärd för den här incidenten.
- Ej verifierat: separat intrångsanalys av historiska loggar; uppdateringen och kontrollerna visar inte i sig om tidigare exploatering skett.

## 2026-12-04 – Innehållssidor dokumenterade och sidgranskning påbörjad

- Agent/modell: Codex
- Task/PR: TASK-062, se associerad PR för `codex/content-pages-documentation`
- Commit: se associerad PR
- Miljö: dokumentation och skrivskyddad produktionsgranskning
- Utfört: MAX-kampanjen, projektformuläret, artikelöversikten, Card-designen, taggarna och menylänken dokumenterades. En inventering av publika svenska noder, produkter, Views, formulär och produktkategorier skapades. Startsidan granskades på mobil och desktop.
- Verifierat: startsidan svarar, bilder laddas, CTA och meny finns, canonical är korrekt och webbkonsolen saknar fel. Dokumenterade brister: saknad H1 och meta description, cirka 12 px mobil overflow, flera `/node/...`-länkar och en intern SROW-kommentar i publik text.
- Återstår: fortsätta TASK-062 enligt checklistan och besluta om startsidans föreslagna åtgärder.
- Ej verifierat: faktisk överförd sidvikt, Core Web Vitals/LCP och återstående publika sidor.

## 2026-12-04 – Globala desktopdelar och leadflöde granskade

- Agent/modell: Codex
- Task/PR: TASK-062, se associerad PR för `codex/lead-flow-review`
- Commit: se associerad PR
- Miljö: skrivskyddad produktionsgranskning
- Utfört: desktopmeny, sidfot, MAX-kampanj, projektformulär och tack-sida granskades. Resultatet lades till i TASK-062.
- Verifierat: kampanjens H1, CTA, produkt- och källkontext, telefonlänkar och formulärfält. Formuläret skickades inte.
- Återstår: mobilmeny, separat kontrollerat testinskick samt fortsättning med artikelöversikt och artiklar.
- Ej verifierat: formulärets produktionsmottagare, kopia och e-postkvitto.

## 2026-12-06 – Agentdokumentation verktygsneutral

- Agent/modell: Claude Code (Opus 5.5)
- Task/PR: ingen task, branch `docs/agents-md`
- Commit: se branchen
- Miljö: lokal (endast dokumentation)
- Utfört: `AGENTS.md` utökad med projektfakta, config:status-tolkning, branchkonvention, Drupal-ordning, hårda regler (push, delete, config, secrets) och handoff. `CLAUDE.md` och `GEMINI.md` reducerade till pekare. `CURRENT-TASK.md` omgjord till tavla. `00-START-HERE.md` ersatt med pekare. `session-sop.md` v3.0 utan push till main och utan `cim` på prod. `CLAUDE-FILESYSTEM-RULES.md` markerad arkiverad.
- Verifierat: `bash scripts/validate-project.sh` passerade.
- Återstår: flytta TASK-058-arbetet från `codex/booking-bridge-integration` (saknar gemensam historik med `main`); avgöra vad som ska hända med Booking Bridge-modulen (avslutat Bryngels-test); städa roten och gamla brancher.
- Ej verifierat: att Codex läser `AGENTS.md` som förväntat i praktiken.
