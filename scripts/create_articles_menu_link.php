<?php

declare(strict_types=1);

use Drupal\menu_link_content\Entity\MenuLinkContent;

$storage = \Drupal::entityTypeManager()->getStorage('menu_link_content');
$ids = $storage->getQuery()
  ->accessCheck(FALSE)
  ->condition('menu_name', 'main')
  ->condition('link.uri', 'internal:/artiklar')
  ->execute();

$link = $ids ? $storage->load(reset($ids)) : MenuLinkContent::create([
  'menu_name' => 'main',
  'langcode' => 'en',
]);
$link->set('title', 'Articles');
$link->set('link', ['uri' => 'internal:/artiklar']);
$link->set('enabled', TRUE);
$link->set('weight', -47);
$link->save();

if ($link->hasTranslation('sv')) {
  $swedish = $link->getTranslation('sv');
  $swedish->set('title', 'Artiklar');
  $swedish->set('link', ['uri' => 'internal:/artiklar']);
}
else {
  $link->addTranslation('sv', [
    'title' => 'Artiklar',
    'link' => ['uri' => 'internal:/artiklar'],
    'enabled' => TRUE,
    'weight' => -47,
  ]);
}
$link->save();

// Keep deterministic ordering after inserting the new top-level link.
foreach ([10 => -46, 6 => -45] as $id => $weight) {
  if ($existing = MenuLinkContent::load($id)) {
    $existing->set('weight', $weight);
    $existing->save();
  }
}

print "Saved Articles/Artiklar menu link {$link->id()}.\n";
