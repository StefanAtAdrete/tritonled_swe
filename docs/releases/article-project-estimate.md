# Artikel och projektformulär

## Förkontroll

- Exportera och verifiera produktionsdatabasen med Backup and Migrate.
- Kontrollera att produktionsarbetskopian är ren och följer `origin/main`.

## Driftsättning

```bash
cd /home/tritonled/htdocs/tritonled.se
git pull --ff-only origin main
composer install --no-dev --optimize-autoloader --no-interaction
vendor/bin/drush updatedb --yes
vendor/bin/drush config:import --partial --source=/home/tritonled/htdocs/tritonled.se/config/releases/article-project-estimate --yes
vendor/bin/drush scr scripts/import_article_release_translation.php
vendor/bin/drush cache:rebuild
```

Partialimporten används eftersom produktionen har aktiv config som ännu inte är helt synkroniserad med `config/sync`. Releasekatalogen innehåller endast artikeltypens, Paragraphs och projektformulärets config.

## Efterkontroll

- Kontrollera att `/form/project-estimate` svarar och visar rätt fält.
- Kontrollera att intern e-post går till `laurits@tritonled.se` med kopia till `stefan@tritonled.se`.
- Skapa artikeln i Drupal som opublicerad, lägg in bilder och FAQ och kontrollera mobil/desktop.
- Publicera artikeln först efter godkänt skarptest.
