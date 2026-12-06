# CURRENT TASK

Tavla över vad som pågår. Alla agenter läser den vid start och uppdaterar den vid handoff (se `AGENTS.md`).

Regler för tavlan:
- En rad per task under rätt rubrik: nummer, kort namn, branch, status och nästa konkreta steg.
- Detaljer hör hemma i task-filen (`docs/tasks/`), inte här.
- Avslutade tasks flyttas bort härifrån. Historiken finns i `docs/WORKLOG.md`.
- Status: `Ej påbörjad` · `DEFINE` · `PLAN` · `IMPLEMENT` · `VERIFY` · `Väntar på beslut` · `Pausad`.

**Senast uppdaterad:** 2026-12-06

---

## Aktiv

| Task | Branch | Status | Nästa steg |
|---|---|---|---|
| TASK-062 Systematisk sidgranskning ([fil](tasks/task-062-site-page-review.md)) | `codex/lead-flow-review` | IMPLEMENT (granskning) | 1. Beslut om startsidans åtgärder: H1, meta description, SROW-text, mobil overflow, alias. 2. Granska mobilmenyn. 3. Kontrollerat testinskick av formulär (mottagare, kopia, kvitto). 4. Granska artiklar enligt checklistan. |

Ej verifierat i TASK-062: sidvikt/Core Web Vitals/LCP, alla interna länkar och engelska motsvarigheter, skarpt formulärflöde.

## Parallella spår

| Task | Branch | Status | Nästa steg |
|---|---|---|---|
| TASK-057 wall_light ([fil](tasks/task-057-wall-light.md)) | – | IMPLEMENT | CSV-datainmatning, testimport, view-sida (delas med bollard). |
| TASK-058 bollard ([fil](tasks/task-058-bollard.md)) | `codex/booking-bridge-integration` ⚠️ | Oklar | Commit `1d890b5ee` finns på en branch utan gemensam historik med `main`. Behöver flyttas till en ny branch från `main` innan arbetet fortsätter. |
| TASK-044 Kundkonton + företagsprofil (master TASK-043) | – | DEFINE | 5 obesvarade frågor i task-filen. |
| TASK-059 linear_led / Batten DB218 (master TASK-056) | – | Ej påbörjad | – |
| TASK-060 Övriga UpShine (master TASK-056) | – | Ej påbörjad | – |
| Tjänstevallgrav/masterlistor ([strategi](strategy/tritonled-service-moat.md)) | – | Väntar på beslut | Välj kundsegment för manuell pilot, fem verkliga förfrågningar, vem som godkänner teknisk data/prisbok. |

## Inte TritonLED

- TASK-061 Booking Bridge: tidigare test för Bryngels.se av bokningsbara tider via Microsoft Outlook. Ersatt av Hubhus. Ingen fortsättning här. Modulen och branchen `codex/booking-bridge-integration` tas inte bort utan Stefans OK.

## Teknisk skuld (prioriterad)

1. Reconcila Drupal config-drift mellan prod och `config/sync` i en separat, backupad task.
2. Fördjupad säkerhetsgranskning av deploykedjan.
3. Testa rollback kontrollerat innan deploy får starta automatiskt vid merge.

## Backlog

- TASK-040 Robot/AI-agentoptimering
- TASK-041 SEO och innehåll
- TASK-042 Devel/config_split-fix

## Nyligen avslutat (se WORKLOG)

- 2026-12-06 Meta CAPI live (PR #28)
- 2026-10-22 Akut PHP- och Drupal-säkerhetsuppdatering
- 2026-10-18 Deploy- och LLM-standardisering
