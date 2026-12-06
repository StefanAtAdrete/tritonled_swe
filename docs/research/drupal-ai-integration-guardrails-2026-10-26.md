# Research: AI-integration och guardrails för Drupal

**Datum:** 2026-10-26  
**Status:** Beslutsunderlag, ingen implementation eller liveverifiering  
**Scope:** Refactoring av TritonLEDs Drupal/Commerce-installation och säkra gränssnitt för AI

## Slutsats

Det finns stabila Drupal-verktyg för AI-assisterad interaktion, men ingen helt stabil MCP-kedja för produktionsskrivning ännu.

Rekommenderad målarkitektur:

1. **Migrate är enda importmotor** för den dygnsvisa produktuppdateringen.
2. **Core JSON:API** är första valet för avgränsad, maskinell läsning. Börja read-only med ett separat servicekonto.
3. **Git, exporterad konfiguration, staging och vanlig deploy** används för kod- och konfigurationsändringar. AI ska inte administrera produktion direkt.
4. **Drupal AI och AI Agents** kan användas för förslag och analyser efter versionsuppdatering och stagingtest, men endast med allowlistade verktyg.
5. **MCP Server-kedjan utvärderas read-only på lokal miljö/staging.** Den är ännu beta/alpha och ska inte ges generell skrivbehörighet i produktion.
6. AI får skapa en föreslagen batch eller diff. Den deterministiska Migrate-kedjan skriver först efter validering och mänskligt godkännande.

Detta är en lösning med olika kontrollerade gränssnitt, inte flera konkurrerande importlösningar.

## Stabilitetsbedömning

| Lager | Bedömning 2026-10-26 | Rekommendation |
|---|---|---|
| Drupal core JSON:API | Stabil core-modul | Ja, read-only först |
| Simple OAuth | Stabil och säkerhetstäckt; lokal 6.1.0 behöver uppgraderas | Ja efter uppdatering och test |
| Drupal AI | Stabil och säkerhetstäckt; lokal 1.3.8 är gammal | Ja, uppgradera till stödd gren |
| AI Agents | Stabil och säkerhetstäckt; lokal 1.2.5 är gammal | Möjlig, med mycket smal verktygslista |
| ECA | Stabil och säkerhetstäckt | Ja för kö, logg, notifiering och approval-state om behov finns |
| Äldre `drupal/mcp` | Stabil, men projektet hänvisar vidare till MCP Server | Avvecklingskandidat, bygg inte vidare på det |
| MCP Server | Beta | Endast lokal/staging-pilot |
| Tool API | Beta | Endast lokal/staging-pilot |
| MCP Server Tool Bridge | Beta | Endast lokal/staging-pilot |
| MCP Server OAuth | Alpha | Inte produktionsgrund ännu |
| MCP Tools | Beta och inte säkerhetstäckt | Inte i produktion |
| Tool Belt / Agent Access | Alpha/pre-release | Inte i produktion |

## Vad de stabila delarna ger

### JSON:API som säker bas

Drupal core JSON:API använder Drupals Entity- och Field API. Entity access, field access och valideringsregler gäller fortfarande. Modulen har read-only som standardläge, men lägger inte till en egen säkerhetsmodell. Det gör JSON:API lämpligt för:

- läsning av publicerad produktdata,
- kontrollerad inventering från ett servicekonto,
- tydliga och testbara entitets- och fältbehörigheter,
- ett stabilt integrationskontrakt utan egen endpoint-kod.

Om skrivning senare behövs ska den begränsas till ett särskilt arbetsflöde och exakt definierade entiteter/fält. Ett administratörskonto eller UID 1 får aldrig användas.

### Drupal AI, AI Agents och ECA

Drupal AI har stabila releaser, observability och guardrails. AI Agents kan exponera valda verktyg för en agent. ECA kan modellera händelser, villkor och åtgärder som exporterbar konfiguration.

De löser dock olika problem:

- AI Guardrails granskar promptar och svar.
- Drupal permissions/access avgör vad kontot får göra.
- Validering skyddar datamodellen.
- Ett godkännandeflöde avgör vad som får publiceras.
- Migrate sköter den reproducerbara produktsynken.

En LLM-baserad guardrail är probabilistisk och får därför inte användas som behörighetskontroll. ECA får inte bli en alternativ importmotor.

## MCP: stöd finns, men produktionsmognaden saknas

Den nya Drupal-riktningen är:

```text
MCP-klient
  -> MCP Server
  -> MCP Server Tool Bridge
  -> Tool API
  -> allowlistat Drupal-verktyg
  -> Drupal access + validation
```

Arkitekturen är lovande:

- Tool API beskriver typade in- och utdata med JSON Schema.
- Tool Bridge låter administratören välja exakt vilka verktyg som exponeras.
- Åtkomst ska bedömas som det Drupal-konto som gör MCP-anropet.
- MCP Server stöder HTTP/STDIO och arbetar mot OAuth 2.1 och verktygsspecifika scopes.

Men de centrala delarna är fortfarande beta eller alpha. `mcp_server_oauth` anger dessutom att dess scope-policy bara täcker konfigurationsentitetsbaserade verktyg; direktregistrerade kodverktyg får inte automatiskt samma skydd. Därför är en lyckad Composer-installation inte bevis för en säker end-to-end-lösning.

### Tillåten MCP-pilot

- endast lokal miljö eller staging,
- separat icke-administrativt konto,
- inga produktionshemligheter,
- explicit allowlist av namngivna läsverktyg,
- inga verktyg för create/update/delete/publish, konfiguration, moduler eller användare,
- logga identitet, verktyg, indata, resultat och korrelations-ID,
- negativa tester som bevisar att förbjudna verktyg och fält nekas.

Först när hela kedjan har stabila säkerhetstäckta releaser och testerna klaras kan en avgränsad produktionspilot omprövas.

## Guardrails i rätt ordning

1. **Miljögräns:** utveckling, staging och produktion separeras.
2. **Identitet:** eget servicekonto, kortlivade tokens och minsta behörighet.
3. **Verktygsgräns:** deny-by-default och explicit allowlist.
4. **Drupal access:** entity- och field access testas för varje operation.
5. **Datakontrakt:** schema, validering, stabila ID:n och ägda fält.
6. **Affärsgräns:** AI får inte själv ändra SKU, pris, status eller relationer.
7. **Publiceringsgräns:** diff och mänskligt godkännande före Migrate-körning.
8. **Driftgräns:** lås, kvoter, tidsgränser, idempotens och stop-regler.
9. **Spårbarhet:** auditlogg och AI Observability utan hemligheter/persondata.
10. **Innehållsfilter:** deterministiska och eventuellt LLM-baserade AI Guardrails som extra lager.

Promptinstruktioner är inte en säkerhetsgräns. Ingen agent ska ha en kombination av allmän läsning, generell skrivning, publicering och konfigurationsåtkomst.

## Lokalt nuläge i arbetskopian

Detta är verifierat i den lokala arbetskopian, inte på live:

- Låst: `drupal/ai` 1.3.8, `ai_agents` 1.2.5, `eca` 3.1.4, äldre `mcp` 1.2.3, `mcp_tools` beta7, `simple_oauth` 6.1.0 och `tool` beta1.
- Exporterad konfiguration aktiverar `ai`, `eca`, `jsonapi` och `workflows`.
- `ai_agents`, `mcp`, `mcp_tools`, `simple_oauth`, `tool` och `workspaces` syns inte som aktiverade i exporterad `core.extension.yml`.
- Composer constraints tillåter flera gamla beta/alpha-grenar. De bör stramas åt eller tas bort efter beroendeinventering.
- Den egna modulen `tritonled_commerce_agent` finns men syns inte aktiverad i exporterad konfiguration.
- Dess verktyg skapar och sparar Commerce-produkter/variationer direkt. De synliga skrivvägarna har ingen uttrycklig accesskontroll, obligatorisk diff eller mänsklig approval-grind.
- Skrivverktygen anger inte uttryckligen att nya entiteter ska vara opublicerade/inaktiva.

Den egna Commerce-agenten bör därför **inte aktiveras**. Den ska granskas för avveckling eller reduceras till read-only analys. Drupal Commerce-produkter och variationer ska inte antas få revisions-/moderationsskydd från vanliga content moderation-flöden.

## Refactoringmål

### Behåll och standardisera

- core JSON:API i read-only-läge,
- Migrate som enda produktsynk,
- Git/config export/staging/deploy för sajtändringar,
- Drupal AI/AI Agents endast där ett verifierat behov finns,
- ECA bara för tydligt avgränsad orkestrering.

### Inventera och avveckla kontrollerat

- alla Feeds-definitioner efter godkänd Migrate-ersättning,
- Commerce Feeds och Feeds Tamper när sista beroendet är borta,
- äldre `drupal/mcp`, `mcp_tools` och onödiga Tool API-paket,
- direkt skrivande funktioner i `tritonled_commerce_agent`,
- gamla Composer constraints och installerade men oanvända moduler.

Avinstallation får ske först efter en beroendekarta och stagingtest. Det är inte säkert att ta bort paket enbart för att modulen ser inaktiv ut i exporterad konfiguration.

## Föreslagen verifieringsordning

1. Read-only inventering av live: aktiva moduler, versioner, roller, permissions, API-rutter, cron, köer och loggar.
2. Skapa beroendekarta: Composer-paket -> aktiverad modul -> konfiguration -> faktisk användning.
3. Definiera vilka AI-användningsfall som verkligen behövs och klassificera dem som read, propose eller write.
4. Uppdatera stabila AI/OAuth-paket i isolerad branch och kör Composer audit, update status och test på produktionskopia.
5. Etablera JSON:API read-only med ett separat servicekonto och negativa behörighetstester.
6. Testa eventuell MCP-kedja separat på staging med högst tre namngivna läsverktyg.
7. Ta bort dubbletter och döda integrationer i små, reversibla steg.
8. Öppna ingen AI-skrivväg förrän diff, approval, loggning och rollback har demonstrerats.

## Beslutspunkt

Nästa säkra åtgärd är en **read-only liveinventering och beroendekarta**. Den ska ge en konkret behåll/uppdatera/avveckla-lista innan några paket, moduler, behörigheter eller API-inställningar ändras.

## Primärkällor

- [Drupal core JSON:API](https://www.drupal.org/docs/core-modules-and-themes/core-modules/jsonapi-module)
- [JSON:API security considerations](https://www.drupal.org/docs/core-modules-and-themes/core-modules/jsonapi-module/security-considerations)
- [Simple OAuth](https://www.drupal.org/project/simple_oauth)
- [Drupal AI](https://www.drupal.org/project/ai)
- [AI Agents](https://www.drupal.org/project/ai_agents)
- [Drupal AI guardrails](https://project.pages.drupalcode.org/ai/1.5.x/developers/guardrails/)
- [AI Agents security](https://project.pages.drupalcode.org/ai/1.4.x/agents/security/)
- [ECA](https://www.drupal.org/project/eca)
- [Legacy MCP module](https://www.drupal.org/project/mcp)
- [MCP Server](https://www.drupal.org/project/mcp_server)
- [Tool API](https://www.drupal.org/project/tool)
- [MCP Server Tool Bridge](https://www.drupal.org/project/mcp_server_tool_bridge)
- [MCP Server OAuth](https://www.drupal.org/project/mcp_server_oauth)
- [MCP Tools](https://www.drupal.org/project/mcp_tools)
- [Tool Belt](https://www.drupal.org/project/tool_belt)
- [Agent Access recipe](https://www.drupal.org/project/agent_access)
