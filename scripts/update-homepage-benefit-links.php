<?php

declare(strict_types=1);

use Drupal\node\Entity\Node;

$confirmation = 'APPLY_HOMEPAGE_BENEFIT_LINKS';
$execute = getenv('TRITONLED_HOMEPAGE_LINKS_CONFIRM') === $confirmation;
$sourceBase = 'https://preview.affarsfabriken.se/node/12';

$target = Node::load(12);
if (!$target || $target->uuid() !== 'eacd56aa-6581-45de-bcae-3f2c220b2886' || !$target->isPublished()) {
  throw new RuntimeException('Benefit link target does not match the expected published page.');
}

$definitions = [
  '6f0281fc-e427-4cd5-9af1-641991bb0e8b' => 'kostnad',
  'b017a809-f105-4b69-aec4-dc6c61fb90b2' => 'modulart',
  '2e276d30-0c63-416a-9805-6b9e0dc3ef5c' => 'installation',
];
$languages = [
  'sv' => '/node/12',
  'en' => '/en/node/12',
];

foreach ($languages as $langcode => $path) {
  if (!isset($target->getTranslationLanguages()[$langcode])) {
    throw new RuntimeException("Target page is missing the {$langcode} translation.");
  }
  $body = $target->getTranslation($langcode)->get('body')->value ?? '';
  foreach ($definitions as $anchor) {
    if (!preg_match('/\\bid=["\']?' . preg_quote($anchor, '/') . '(?:["\'\\s>])/', $body)) {
      throw new RuntimeException("Target page {$langcode} is missing anchor #{$anchor}.");
    }
  }
}

$storage = Drupal::entityTypeManager()->getStorage('block_content');
$plans = [];
foreach ($definitions as $uuid => $anchor) {
  $matches = $storage->loadByProperties(['uuid' => $uuid]);
  $block = reset($matches);
  if (!$block) {
    throw new RuntimeException("Benefit block {$uuid} was not found.");
  }
  foreach ($languages as $langcode => $path) {
    if (!isset($block->getTranslationLanguages()[$langcode])) {
      throw new RuntimeException("Benefit block {$uuid} is missing {$langcode}.");
    }
    $translation = $block->getTranslation($langcode);
    $current = $translation->get('body')->value ?? '';
    $source = $sourceBase . '#' . $anchor;
    $destination = $path . '#' . $anchor;
    preg_match_all('/href=["\']([^"\']+)["\']/', $current, $hrefMatches);
    if (count($hrefMatches[1]) !== 1 || !in_array($hrefMatches[1][0], [$source, $destination], TRUE)) {
      throw new RuntimeException("Unexpected {$langcode} link state in benefit block {$uuid}.");
    }
    $plans[] = [
      'block' => $block,
      'langcode' => $langcode,
      'source' => $source,
      'destination' => $destination,
      'change_needed' => $hrefMatches[1][0] === $source,
    ];
  }
}

$changes = array_values(array_filter($plans, static fn(array $plan): bool => $plan['change_needed']));
$summary = [
  'mode' => $execute ? 'execute' : 'dry-run',
  'target' => ['sv' => '/node/12', 'en' => '/en/node/12'],
  'changes_needed' => array_map(
    static fn(array $plan): string => $plan['block']->uuid() . ':' . $plan['langcode'],
    $changes,
  ),
];

if (!$execute) {
  $summary['next_step'] = "Set TRITONLED_HOMEPAGE_LINKS_CONFIRM={$confirmation} to execute.";
  print json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL;
  return;
}

$changedBlocks = [];
foreach ($changes as $plan) {
  $translation = $plan['block']->getTranslation($plan['langcode']);
  $item = $translation->get('body')->first();
  $item->value = str_replace($plan['source'], $plan['destination'], $item->value);
  $changedBlocks[$plan['block']->uuid()] = $plan['block'];
}
foreach ($changedBlocks as $block) {
  $block->save();
}

$summary['updated'] = array_keys($changedBlocks);
print json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL;
