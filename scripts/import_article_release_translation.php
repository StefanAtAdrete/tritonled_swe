<?php

declare(strict_types=1);

use Symfony\Component\Yaml\Yaml;

$config_name = 'views.view.tritonled_contact_button';
$source = dirname(__DIR__) . '/config/releases/article-project-estimate/language/sv/' . $config_name . '.yml';

if (!is_file($source)) {
  throw new RuntimeException("Språkconfig saknas: {$source}");
}

$data = Yaml::parseFile($source);
if (!is_array($data)) {
  throw new RuntimeException("Språkconfig är ogiltig: {$source}");
}

$override = \Drupal::languageManager()->getLanguageConfigOverride('sv', $config_name);
$override->setData($data)->save();

echo "Importerade svensk CTA-override från {$source}.\n";
