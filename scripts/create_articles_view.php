<?php

declare(strict_types=1);

use Drupal\Core\Entity\Entity\EntityViewDisplay;
use Drupal\node\Entity\Node;
use Drupal\views\Entity\View;

// Reuse Drupal core's proven front-page View structure, then scope it to
// published articles in the current content language.
$source = View::load('frontpage')->toArray();
unset($source['uuid'], $source['_core']);
$source['id'] = 'articles';
$source['label'] = 'Artiklar';
$source['description'] = 'Publik samlingssida med artikelkort.';
$source['tag'] = 'TritonLED';
unset($source['display']['feed_1']);

$default = &$source['display']['default']['display_options'];
$default['title'] = 'Artiklar';
$default['css_class'] = 'container';
$default['pager']['options']['items_per_page'] = 9;
$default['sorts'] = [
  'created' => $default['sorts']['created'],
];
$default['filters'] = [
  'status' => $default['filters']['status'],
  'type' => [
    'id' => 'type',
    'table' => 'node_field_data',
    'field' => 'type',
    'entity_type' => 'node',
    'entity_field' => 'type',
    'plugin_id' => 'bundle',
    'operator' => 'in',
    'value' => ['article' => 'article'],
    'group' => 1,
    'exposed' => FALSE,
    'expose' => [
      'operator_id' => '',
      'label' => '',
      'description' => '',
      'use_operator' => FALSE,
      'operator' => '',
      'operator_limit_selection' => FALSE,
      'operator_list' => [],
      'identifier' => '',
      'required' => FALSE,
      'remember' => FALSE,
      'multiple' => FALSE,
      'remember_roles' => ['authenticated' => 'authenticated'],
      'reduce' => FALSE,
    ],
    'is_grouped' => FALSE,
    'group_info' => [
      'label' => '',
      'description' => '',
      'identifier' => '',
      'optional' => TRUE,
      'widget' => 'select',
      'multiple' => FALSE,
      'remember' => FALSE,
      'default_group' => 'All',
      'default_group_multiple' => [],
      'group_items' => [],
    ],
  ],
  'langcode' => $default['filters']['langcode'],
  'nid' => [
    'id' => 'nid',
    'table' => 'node_field_data',
    'field' => 'nid',
    'relationship' => 'none',
    'group_type' => 'group',
    'admin_label' => 'Uteslut den äldre Om oss-sidan',
    'entity_type' => 'node',
    'entity_field' => 'nid',
    'plugin_id' => 'numeric',
    'operator' => '!=',
    'value' => ['min' => '', 'max' => '', 'value' => '9'],
    'group' => 1,
    'exposed' => FALSE,
    'expose' => [
      'operator_id' => '',
      'label' => '',
      'description' => '',
      'use_operator' => FALSE,
      'operator' => '',
      'operator_limit_selection' => FALSE,
      'operator_list' => [],
      'identifier' => '',
      'required' => FALSE,
      'remember' => FALSE,
      'multiple' => FALSE,
      'remember_roles' => ['authenticated' => 'authenticated'],
      'min_placeholder' => '',
      'max_placeholder' => '',
      'placeholder' => '',
    ],
    'is_grouped' => FALSE,
    'group_info' => [
      'label' => '',
      'description' => '',
      'identifier' => '',
      'optional' => TRUE,
      'widget' => 'select',
      'multiple' => FALSE,
      'remember' => FALSE,
      'default_group' => 'All',
      'default_group_multiple' => [],
      'group_items' => [],
    ],
  ],
];
$default['filters']['langcode']['value'] = ['sv' => 'sv'];
$default['empty'] = [
  'area_text_custom' => [
    'id' => 'area_text_custom',
    'table' => 'views',
    'field' => 'area_text_custom',
    'relationship' => 'none',
    'group_type' => 'group',
    'admin_label' => '',
    'plugin_id' => 'text_custom',
    'label' => '',
    'empty' => TRUE,
    'content' => 'Det finns inga publicerade artiklar ännu.',
    'tokenize' => FALSE,
  ],
];
$source['display']['page_1']['display_options']['path'] = 'artiklar';

if ($existing = View::load('articles')) {
  $source['uuid'] = $existing->uuid();
  $existing->delete();
}
View::create($source)->save();

// Use a compact teaser display. The Twig template chooses the first hero image
// and falls back to the legacy image field.
$display = EntityViewDisplay::load('node.article.teaser');
$display->setThirdPartySetting('layout_builder', 'enabled', FALSE);
$display->setThirdPartySetting('layout_builder', 'allow_custom', FALSE);
foreach (array_keys($display->getComponents()) as $component) {
  $display->removeComponent($component);
}
$display->setComponent('field_hero_media', [
  'type' => 'entity_reference_entity_view',
  'label' => 'hidden',
  'settings' => [
    'view_mode' => 'card',
    'link' => FALSE,
  ],
  'third_party_settings' => [],
  'weight' => 0,
]);
$display->setComponent('field_image', [
  'type' => 'responsive_image',
  'label' => 'hidden',
  'settings' => [
    'responsive_image_style' => 'card',
    'image_link' => '',
    'image_loading' => ['attribute' => 'lazy'],
  ],
  'third_party_settings' => [],
  'weight' => 1,
]);
$display->setComponent('field_intro', [
  'type' => 'basic_string',
  'label' => 'hidden',
  'settings' => [],
  'third_party_settings' => [],
  'weight' => 2,
]);
$display->setComponent('body', [
  'type' => 'text_summary_or_trimmed',
  'label' => 'hidden',
  'settings' => ['trim_length' => 220],
  'third_party_settings' => [],
  'weight' => 3,
]);
$display->save();

// The older transient-filter article has no image. Reuse the relevant SURGYS
// product image so every card has meaningful editorial artwork.
if ($article = Node::load(16)) {
  if ($article->get('field_hero_media')->isEmpty()) {
    $article->set('field_hero_media', [['target_id' => 129]]);
    $article->save();
  }
}

print "Saved View articles at /artiklar and updated article teasers.\n";
