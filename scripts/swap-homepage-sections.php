<?php

declare(strict_types=1);

use Drupal\node\Entity\Node;

$confirmation = 'APPLY_LOCAL_HOMEPAGE_SECTION_SWAP';
$execute = getenv('TRITONLED_HOMEPAGE_SWAP_CONFIRM') === $confirmation;
$nodeId = 1;
$nodeUuid = '2cbaad44-dff6-4cd1-9a99-7298b69898ae';
$layoutField = 'layout_builder__layout';

$node = Node::load($nodeId);
if (!$node || $node->uuid() !== $nodeUuid || $node->bundle() !== 'page') {
  throw new RuntimeException('Homepage identity does not match the expected local data.');
}
if ($node->getFieldDefinition($layoutField)->isTranslatable()) {
  throw new RuntimeException('Expected the homepage layout to be shared between translations.');
}
foreach (['sv', 'en'] as $langcode) {
  if (!isset($node->getTranslationLanguages()[$langcode])) {
    throw new RuntimeException("Homepage is missing the {$langcode} translation.");
  }
}

$items = $node->get($layoutField)->getValue();
if (count($items) !== 4) {
  throw new RuntimeException('Expected exactly four homepage sections.');
}

$signature = static function (array $item): array {
  $section = $item['section'] ?? NULL;
  if (!$section) {
    throw new RuntimeException('Homepage layout item is missing its section.');
  }
  $plugins = [];
  foreach ($section->toArray()['components'] as $component) {
    $plugins[] = $component['configuration']['id'] ?? '';
  }
  sort($plugins);
  return $plugins;
};

$hero = ['views_block:hero_case-block_1'];
$benefits = [
  'block_content:2e276d30-0c63-416a-9805-6b9e0dc3ef5c',
  'block_content:6f0281fc-e427-4cd5-9af1-641991bb0e8b',
  'block_content:b017a809-f105-4b69-aec4-dc6c61fb90b2',
];
$products = [
  'views_block:featured_products-block_max',
  'views_block:featured_products-block_opti',
  'views_block:featured_products-block_srow',
];
$cases = ['views_block:customer_cases-block_1'];
sort($hero);
sort($benefits);
sort($products);
sort($cases);

$current = array_map($signature, $items);
$before = [$hero, $benefits, $products, $cases];
$after = [$hero, $products, $benefits, $cases];
if ($current !== $before && $current !== $after) {
  throw new RuntimeException('Homepage sections are not in an expected order.');
}

$changeNeeded = $current === $before;
$summary = [
  'mode' => $execute ? 'execute' : 'dry-run',
  'node_id' => $nodeId,
  'shared_between_languages' => TRUE,
  'change_needed' => $changeNeeded,
  'target_order' => ['hero', 'product_cards', 'benefits', 'customer_cases'],
];

if (!$execute) {
  $summary['next_step'] = "Set TRITONLED_HOMEPAGE_SWAP_CONFIRM={$confirmation} to execute locally.";
  print json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL;
  return;
}

if ($changeNeeded) {
  $node->set($layoutField, [$items[0], $items[2], $items[1], $items[3]]);
  $node->save();
}

$summary['updated'] = $changeNeeded;
print json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL;
