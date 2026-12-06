<?php

declare(strict_types=1);

use Drupal\commerce_product\Entity\Product;

$confirmation = 'APPLY_LOCAL_LINEAR_INTROS';
$execute = getenv('TRITONLED_LINEAR_INTROS_CONFIRM') === $confirmation;
$textFormat = 'basic_html';
$maxOptiBundle = 'led_luminaire_max_opti';
$srowBundle = 'led_luminaire_srow';
$maxOptiDisplayName = 'core.entity_view_display.commerce_product.led_luminaire_max_opti.default';
$srowDisplayName = 'core.entity_view_display.commerce_product.led_luminaire_srow.default';
$maxOptiBodyPlugin = 'field_block:commerce_product:led_luminaire_max_opti:body';
$srowBodyPlugin = 'field_block:commerce_product:led_luminaire_srow:body';
$bodyRegion = 'blb_region_col_2';
$maxOptiBodyWeight = 1;
$srowBodyWeight = -1;
$srowBodyUuid = '83b7be04-b544-4163-88fb-0b8f6dfca4d9';

$texts = [
  15 => [
    'uuids' => ['5ea92ae0-920f-4e3b-982f-4b38e180a96c'],
    'bundle' => $maxOptiBundle,
    'title' => 'Triton MAX',
    'sv' => [
      'lead' => 'Upp till 174 lm/W och optik med upp till 95 % verkningsgrad och låg bländning. MAX ger mycket ljus per watt, vilket kan minska antalet armaturer som behövs.',
      'description' => 'MAX bygger på Vossloh-Schwabes LED-modul Comfort-B Gen. 3 med upp till 209 lm/W på modulnivå. I det aktuella webbsortimentet når armaturen 161–174 lm/W beroende på konfiguration. Linsoptiken har individuella linser och finns med ljusspridning för både smala lagergångar och öppna produktionsytor.',
    ],
    'en' => [
      'lead' => 'Up to 174 lm/W with optics offering up to 95% efficiency and low glare. MAX delivers high light output per watt, which can reduce the number of luminaires required.',
      'description' => 'MAX is based on Vossloh-Schwabe’s Comfort-B Gen. 3 LED module, rated up to 209 lm/W at module level. In the current web range, the luminaire achieves 161–174 lm/W depending on configuration. Individual-lens optics provide light distributions for both narrow warehouse aisles and open production areas.',
    ],
  ],
  20 => [
    'uuids' => [
      'd17559c4-e91d-4650-b4c0-bc831d887e8b',
      'c627254f-8683-4674-b588-1335ebd40fb2',
    ],
    'bundle' => $maxOptiBundle,
    'title' => 'Triton OPTI ',
    'sv' => [
      'lead' => 'Utbytbar optik och upp till 183 lm/W. OPTI är framtagen för höga tak och applikationer där ljusbilden behöver kunna anpassas.',
      'description' => 'OPTI kombinerar hög ljuseffektivitet med utbytbara linser och valbara drivdon. I det aktuella webbsortimentet når armaturen 165–183 lm/W beroende på konfiguration. Den passar lager, industri och andra miljöer där monteringshöjd och ljusfördelning ställer höga krav. Anslutning kan väljas som förskruvning, Wago eller Ensto och kapslingen är IP20/IP43 med IK07.',
    ],
    'en' => [
      'lead' => 'Replaceable optics and up to 183 lm/W. OPTI is designed for high ceilings and applications where the light distribution needs to be adapted.',
      'description' => 'OPTI combines high luminous efficacy with replaceable lenses and selectable drivers. In the current web range, the luminaire achieves 165–183 lm/W depending on configuration. It suits warehouses, industrial facilities and other environments with demanding mounting heights and light distributions. Connections are available as cable gland, Wago or Ensto, with IP20/IP43 and IK07.',
    ],
  ],
  24 => [
    'uuids' => ['7afec4c0-46cd-4360-91b0-88384b8fda4b'],
    'bundle' => $srowBundle,
    'title' => 'Triton SROW IP54/IP65',
    'sv' => [
      'lead' => 'Tät linjär armatur för garage, fuktiga utrymmen och dammiga miljöer. SROW ger upp till 183 lm/W och finns i IP54 eller IP65.',
      'description' => 'SROW kombinerar en robust IK08-kapsling med valbara ljusbilder och drivdon för Av/På, DALI2 eller B2L (D4i). I det aktuella webbsortimentet når armaturen 174–183 lm/W beroende på konfiguration. Den publika konfiguratorn erbjuder längderna 1,2 och 1,8 meter; 0,6 meter finns kvar i källunderlaget men erbjuds inte.',
    ],
    'en' => [
      'lead' => 'A sealed linear luminaire for garages, humid spaces and dusty environments. SROW delivers up to 183 lm/W and is available in IP54 or IP65.',
      'description' => 'SROW combines a robust IK08 enclosure with selectable light distributions and On/Off, DALI2 or B2L (D4i) drivers. In the current web range, the luminaire achieves 174–183 lm/W depending on configuration. The public configurator offers 1.2 and 1.8 metre lengths; 0.6 metres remains in the source data but is not offered.',
    ],
  ],
];

$format = Drupal::entityTypeManager()->getStorage('filter_format')->load($textFormat);
if (!$format || !$format->status()) {
  throw new RuntimeException("Required text format {$textFormat} is unavailable.");
}

$configFactory = Drupal::configFactory();
$displayPlans = [];

$validateBodyComponent = static function (array $components, string $pluginId, array $allowedPositions): array {
  $matches = [];
  foreach ($components as $uuid => $component) {
    if (($component['configuration']['id'] ?? NULL) === $pluginId) {
      $matches[$uuid] = $component;
    }
  }
  if (count($matches) !== 1) {
    throw new RuntimeException("Expected exactly one {$pluginId} component.");
  }
  $uuid = array_key_first($matches);
  $position = [
    'region' => $matches[$uuid]['region'],
    'weight' => (int) $matches[$uuid]['weight'],
  ];
  if (!in_array($position, $allowedPositions, TRUE)) {
    throw new RuntimeException("Unexpected position for {$pluginId}.");
  }
  return [$uuid, $position];
};

$maxConfig = $configFactory->getEditable($maxOptiDisplayName);
$componentsPath = 'third_party_settings.layout_builder.sections.0.components';
$maxComponents = $maxConfig->get($componentsPath);
[$maxBodyUuid, $maxPosition] = $validateBodyComponent($maxComponents, $maxOptiBodyPlugin, [
  ['region' => 'blb_region_col_1', 'weight' => 7],
  ['region' => $bodyRegion, 'weight' => $maxOptiBodyWeight],
]);
$maxComponents[$maxBodyUuid]['region'] = $bodyRegion;
$maxComponents[$maxBodyUuid]['weight'] = $maxOptiBodyWeight;
$displayPlans[$maxOptiDisplayName] = [
  'config' => $maxConfig,
  'components' => $maxComponents,
  'change_needed' => $maxPosition !== ['region' => $bodyRegion, 'weight' => $maxOptiBodyWeight],
];

$srowConfig = $configFactory->getEditable($srowDisplayName);
$srowComponents = $srowConfig->get($componentsPath);
$srowMatches = array_filter($srowComponents, static fn(array $component): bool => ($component['configuration']['id'] ?? NULL) === $srowBodyPlugin);
if (count($srowMatches) > 1) {
  throw new RuntimeException('SROW default layout contains duplicate Body components.');
}
$srowChangeNeeded = FALSE;
if ($srowMatches === []) {
  $srowComponents[$srowBodyUuid] = [
    'uuid' => $srowBodyUuid,
    'region' => $bodyRegion,
    'configuration' => [
      'id' => $srowBodyPlugin,
      'label_display' => '0',
      'context_mapping' => ['entity' => 'layout_builder.entity'],
      'formatter' => [
        'type' => 'text_default',
        'label' => 'hidden',
        'settings' => [],
        'third_party_settings' => [
          'fences' => [
            'fences_field_tag' => 'div',
            'fences_field_classes' => '',
            'fences_field_items_wrapper_tag' => 'none',
            'fences_field_items_wrapper_classes' => '',
            'fences_field_item_tag' => 'div',
            'fences_field_item_classes' => '',
            'fences_label_tag' => 'div',
            'fences_label_classes' => '',
          ],
        ],
      ],
    ],
    'weight' => $srowBodyWeight,
    'additional' => [],
  ];
  $srowChangeNeeded = TRUE;
}
else {
  [, $srowPosition] = $validateBodyComponent($srowComponents, $srowBodyPlugin, [
    ['region' => $bodyRegion, 'weight' => 1],
    ['region' => $bodyRegion, 'weight' => $srowBodyWeight],
  ]);
  $srowChangeNeeded = $srowPosition !== ['region' => $bodyRegion, 'weight' => $srowBodyWeight];
  $existingSrowUuid = array_key_first($srowMatches);
  $srowComponents[$existingSrowUuid]['weight'] = $srowBodyWeight;
}

$srowConfiguratorMatches = [];
foreach ($srowComponents as $uuid => $component) {
  if (($component['configuration']['id'] ?? NULL) === 'tritonled_configurator_block') {
    $srowConfiguratorMatches[$uuid] = $component;
  }
}
if (count($srowConfiguratorMatches) !== 1) {
  throw new RuntimeException('SROW default layout must contain exactly one configurator block.');
}
$srowConfiguratorUuid = array_key_first($srowConfiguratorMatches);
$currentSrowConfiguratorWeight = (int) $srowComponents[$srowConfiguratorUuid]['weight'];
if (!in_array($currentSrowConfiguratorWeight, [1, 2], TRUE)) {
  throw new RuntimeException('SROW configurator is in an unexpected position.');
}
$srowComponents[$srowConfiguratorUuid]['weight'] = 1;
$srowChangeNeeded = $srowChangeNeeded || $currentSrowConfiguratorWeight !== 1;
$currentSrowDependencies = $srowConfig->get('dependencies.module') ?? [];
$srowDependencies = array_values(array_unique(array_merge($currentSrowDependencies, ['fences', 'text'])));
sort($srowDependencies);
$srowChangeNeeded = $srowChangeNeeded || $currentSrowDependencies !== $srowDependencies;
$displayPlans[$srowDisplayName] = [
  'config' => $srowConfig,
  'components' => $srowComponents,
  'dependencies' => $srowDependencies,
  'change_needed' => $srowChangeNeeded,
];

$storage = Drupal::entityTypeManager()->getStorage('commerce_product');
$maxOptiIds = Drupal::entityQuery('commerce_product')
  ->accessCheck(FALSE)
  ->condition('type', $maxOptiBundle)
  ->sort('product_id')
  ->execute();
$maxOptiProducts = $storage->loadMultiple($maxOptiIds);
$overrideChanges = [];
foreach ($maxOptiProducts as $product) {
  $matches = 0;
  $changeNeeded = FALSE;
  foreach ($product->get('layout_builder__layout') as $item) {
    foreach ($item->section->getComponents() as $component) {
      if ($component->getPluginId() !== $maxOptiBodyPlugin) {
        continue;
      }
      $matches++;
      $position = ['region' => $component->getRegion(), 'weight' => $component->getWeight()];
      if (!in_array($position, [
        ['region' => 'blb_region_col_1', 'weight' => 7],
        ['region' => $bodyRegion, 'weight' => $maxOptiBodyWeight],
      ], TRUE)) {
        throw new RuntimeException("Product {$product->id()} has Body in an unexpected position.");
      }
      if ($position !== ['region' => $bodyRegion, 'weight' => $maxOptiBodyWeight]) {
        $component->setRegion($bodyRegion)->setWeight($maxOptiBodyWeight);
        $changeNeeded = TRUE;
      }
    }
  }
  if ($matches !== 1) {
    throw new RuntimeException("Product {$product->id()} must contain exactly one Body component.");
  }
  $overrideChanges[(int) $product->id()] = $changeNeeded;
}

$bodyChanges = [];
foreach ($texts as $productId => $definition) {
  $product = Product::load($productId);
  if (!$product || !in_array($product->uuid(), $definition['uuids'], TRUE) || $product->bundle() !== $definition['bundle'] || $product->label() !== $definition['title']) {
    throw new RuntimeException("Product {$productId} identity does not match the expected local data.");
  }
  foreach (['sv', 'en'] as $langcode) {
    if (!isset($product->getTranslationLanguages()[$langcode])) {
      throw new RuntimeException("Product {$productId} is missing {$langcode} translation.");
    }
    $translation = $product->getTranslation($langcode);
    $value = '<p><strong>' . $definition[$langcode]['lead'] . '</strong></p><p>' . $definition[$langcode]['description'] . '</p>';
    $current = $translation->get('body')->value ?? '';
    if ($current !== '' && $current !== $value) {
      throw new RuntimeException("Product {$productId} {$langcode} Body already contains different content.");
    }
    $bodyChanges["{$productId}:{$langcode}"] = $current !== $value;
  }
}

$summary = [
  'mode' => $execute ? 'execute' : 'dry-run',
  'display_changes_needed' => array_map(static fn(array $plan): bool => $plan['change_needed'], $displayPlans),
  'max_opti_override_count' => count($maxOptiProducts),
  'max_opti_override_changes_needed' => count(array_filter($overrideChanges)),
  'body_changes_needed' => array_keys(array_filter($bodyChanges)),
];

if (!$execute) {
  $summary['next_step'] = "Set TRITONLED_LINEAR_INTROS_CONFIRM={$confirmation} to execute locally.";
  print json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL;
  return;
}

foreach ($displayPlans as $plan) {
  $plan['config']->set($componentsPath, $plan['components']);
  if (isset($plan['dependencies'])) {
    $plan['config']->set('dependencies.module', $plan['dependencies']);
  }
  $plan['config']->save(TRUE);
}
foreach ($maxOptiProducts as $product) {
  if ($overrideChanges[(int) $product->id()]) {
    $product->save();
  }
}
foreach ($texts as $productId => $definition) {
  $product = Product::load($productId);
  foreach (['sv', 'en'] as $langcode) {
    $value = '<p><strong>' . $definition[$langcode]['lead'] . '</strong></p><p>' . $definition[$langcode]['description'] . '</p>';
    $product->getTranslation($langcode)->set('body', [
      'value' => $value,
      'format' => $textFormat,
      'summary' => '',
    ]);
  }
  $product->save();
}

$summary['updated_max_opti_overrides'] = array_keys(array_filter($overrideChanges));
$summary['updated_bodies'] = array_keys(array_filter($bodyChanges));
print json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL;
