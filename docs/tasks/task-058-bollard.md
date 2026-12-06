# TASK-058 — Produkttyp: bollard

**Created**: 2026-06-02
**Status**: In Progress — DEFINE + PLAN redo
**Last Updated**: 2026-06-02
**Related Tasks**: TASK-056 (master), TASK-057 (wall_light)

---

## 1. DEFINE

### Mål
Skapa produkttypen `bollard` med tillhörande taxonomy term, fältstruktur, feeds och CSV-import. Första produkt: NL196 Bollard (UpShine).

### Produktserier (UpShine)
| Serie | Typ | Notering |
|---|---|---|
| NL196 | Bollard | Utomhus, URL: /en/product/nl196-bollard |

### Acceptanskriterier
- [ ] Taxonomy term `Bollard` (EN) / `Pollare` (SV) skapad
- [ ] Product type `bollard` + variation type `bollard_variation` skapad
- [ ] Fält tilldelade (19 produkt + 31 variation — samma uppsättning som wall_light)
- [ ] `field_cable` dold i adminformulär
- [ ] Feed-typer klonade: `tritonled_bollard_products` + `tritonled_bollard_variations`
- [ ] Feed-instanser skapade (ID tilldelas vid körning)
- [ ] CSV skapad: `private://feeds/bollard.csv`
- [ ] NL196 importerad och verifierbar på /en/product/nl196-bollard
- [ ] Svensk översättning på taxonomy term (Pollare)
- [ ] View-sida skapad (wall_light + bollard tillsammans) — delas med TASK-057

**Godkänt av Stefan**: ✅

---

## 2. PLAN

### Approach
Exakt samma mönster som `wall_light` (TASK-057). Taxonomy-term `bollard` finns redan definierad i SKILL.md.

**Fält på produkt (19 st):**
field_brand, field_cable (dold), field_datasheet, field_dimming, field_driver,
field_features, field_hero_media, field_installation_environment, field_ip_class,
field_lumen_range, field_producers, field_product_categories, field_product_media,
field_product_sku, field_series, field_short_description, field_show_in_hero,
field_warranty, field_watt_range

**Fält på variation (31 st):**
field_ambient_temp, field_beam_angle, field_case_temp, field_cct,
field_ce_marking, field_control_system, field_cri, field_current,
field_dimension_height, field_dimension_length, field_dimension_width,
field_dimmable, field_dimming_protocol, field_efficacy, field_enec,
field_energy_class, field_frequency, field_housing_color, field_ik_rating,
field_installation_notes, field_lumens, field_material, field_mounting_type,
field_operating_temp_max, field_operating_temp_min, field_power_factor,
field_rated_life, field_rohs, field_variation_media, field_warranty_years, field_weight

**CSV-fil:** `private://feeds/bollard.csv`
**Taxonomy term ID:** tilldelas vid körning (notera!)
**Producers term ID (UpShine):** 52 (samma som wall_light)

**Landningssida:**
View-sida som filtrerar `product_categories` IN (wall_light TID + bollard TID).
Skapas i detta task efter bollard är importerad.

**Godkänt av Stefan**: ✅

---

## 3. IMPLEMENT

### Steg 1 — Taxonomy term

```bash
ddev drush php:eval "
\$term = \Drupal\taxonomy\Entity\Term::create([
  'vid' => 'product_categories',
  'name' => 'Bollard',
]);
\$term->save();
echo 'Term ID: ' . \$term->id() . PHP_EOL;
"
```

Notera term ID → används i CSV (field_product_categories).

Lägg till svensk översättning manuellt:
`/admin/structure/taxonomy/manage/product_categories/overview`
→ Redigera Bollard → Translate → Svenska → "Pollare"

---

### Steg 2 — Product type

```bash
ddev drush php:eval "
\$product_type = \Drupal\commerce_product\Entity\ProductType::create([
  'id' => 'bollard',
  'label' => 'Bollard',
  'variationType' => 'bollard_variation',
  'injectVariationFields' => TRUE,
]);
\$product_type->save();
echo 'Product type skapad.' . PHP_EOL;
"
```

---

### Steg 3 — Variation type

```bash
ddev drush php:eval "
\$variation_type = \Drupal\commerce_product\Entity\ProductVariationType::create([
  'id' => 'bollard_variation',
  'label' => 'Bollard Variation',
  'orderItemType' => 'quote',
  'generateTitle' => TRUE,
]);
\$variation_type->save();
echo 'Variation type skapad.' . PHP_EOL;
"
```

---

### Steg 4 — Produktfält (19 st)

```bash
ddev drush php:eval "
\$product_fields = [
  'field_brand' => 'Brand',
  'field_cable' => 'Cable',
  'field_datasheet' => 'Datasheet',
  'field_dimming' => 'Dimming',
  'field_driver' => 'Driver',
  'field_features' => 'Features',
  'field_hero_media' => 'Hero Media',
  'field_installation_environment' => 'Installation Environment',
  'field_ip_class' => 'IP Class',
  'field_lumen_range' => 'Lumen Range',
  'field_producers' => 'Producers',
  'field_product_categories' => 'Product Categories',
  'field_product_media' => 'Product Media',
  'field_product_sku' => 'Product SKU',
  'field_series' => 'Series',
  'field_short_description' => 'Short Description',
  'field_show_in_hero' => 'Show in Hero',
  'field_warranty' => 'Warranty',
  'field_watt_range' => 'Watt Range',
];
foreach (\$product_fields as \$field_name => \$label) {
  \Drupal\field\Entity\FieldConfig::create([
    'field_name' => \$field_name,
    'entity_type' => 'commerce_product',
    'bundle' => 'bollard',
    'label' => \$label,
  ])->save();
  echo \$field_name . ' tillagd.' . PHP_EOL;
}
"
```

---

### Steg 5 — Variationsfält (31 st)

```bash
ddev drush php:eval "
\$variation_fields = [
  'field_ambient_temp' => 'Ambient Temp',
  'field_beam_angle' => 'Beam Angle',
  'field_case_temp' => 'Case Temp',
  'field_cct' => 'CCT',
  'field_ce_marking' => 'CE Marking',
  'field_control_system' => 'Control System',
  'field_cri' => 'CRI',
  'field_current' => 'Current',
  'field_dimension_height' => 'Height',
  'field_dimension_length' => 'Length',
  'field_dimension_width' => 'Width',
  'field_dimmable' => 'Dimmable',
  'field_dimming_protocol' => 'Dimming Protocol',
  'field_efficacy' => 'Efficacy',
  'field_enec' => 'ENEC',
  'field_energy_class' => 'Energy Class',
  'field_frequency' => 'Frequency',
  'field_housing_color' => 'Housing Color',
  'field_ik_rating' => 'IK Rating',
  'field_installation_notes' => 'Installation Notes',
  'field_lumens' => 'Lumens',
  'field_material' => 'Material',
  'field_mounting_type' => 'Mounting Type',
  'field_operating_temp_max' => 'Operating Temp Max',
  'field_operating_temp_min' => 'Operating Temp Min',
  'field_power_factor' => 'Power Factor',
  'field_rated_life' => 'Rated Life',
  'field_rohs' => 'RoHS',
  'field_variation_media' => 'Variation Media',
  'field_warranty_years' => 'Warranty Years',
  'field_weight' => 'Weight',
];
foreach (\$variation_fields as \$field_name => \$label) {
  \Drupal\field\Entity\FieldConfig::create([
    'field_name' => \$field_name,
    'entity_type' => 'commerce_product_variation',
    'bundle' => 'bollard_variation',
    'label' => \$label,
  ])->save();
  echo \$field_name . ' tillagd.' . PHP_EOL;
}
"
```

---

### Steg 6 — Dölj field_cable i adminformulär

```bash
ddev drush php:eval "
\$display = \Drupal::service('entity_display.repository')
  ->getFormDisplay('commerce_product', 'bollard', 'default');
\$display->removeComponent('field_cable');
\$display->save();
echo 'field_cable dold.' . PHP_EOL;
"
```

---

### Steg 7 — cex + commit

```bash
ddev drush config:status
ddev drush cex -y
git add config/sync/
git commit -m "[TASK-058] Add bollard product type, variation type, all fields, hide field_cable"
```

---

### Steg 8 — Klona feed-typer

```bash
# Products feed-typ
ddev drush php:eval "
use Drupal\feeds\Entity\FeedType;
\$source = FeedType::load('tritonled_wall_light_products');
\$array = \$source->toArray();
unset(\$array['uuid']);
\$array['id'] = 'tritonled_bollard_products';
\$array['label'] = 'TritonLED Bollard Products';
\$array['processor_configuration']['values']['type'] = 'bollard';
\$new = FeedType::create(\$array);
\$new->save();
echo 'Skapad: ' . \$new->id() . PHP_EOL;
"

# Variations feed-typ
ddev drush php:eval "
use Drupal\feeds\Entity\FeedType;
\$source = FeedType::load('tritonled_wall_light_variations');
\$array = \$source->toArray();
unset(\$array['uuid']);
\$array['id'] = 'tritonled_bollard_variations';
\$array['label'] = 'TritonLED Bollard Variations';
\$array['processor_configuration']['values']['type'] = 'bollard_variation';
\$new = FeedType::create(\$array);
\$new->save();
echo 'Skapad: ' . \$new->id() . PHP_EOL;
"
```

---

### Steg 9 — Skapa feed-instanser

```bash
ddev drush php:eval "
\$feed = \Drupal::entityTypeManager()->getStorage('feeds_feed')->create([
  'type' => 'tritonled_bollard_products',
  'title' => 'TritonLED Bollard Products Import',
  'source' => 'private://feeds/bollard.csv',
  'status' => 1,
]);
\$feed->save();
echo 'Products feed ID: ' . \$feed->id() . PHP_EOL;
"

ddev drush php:eval "
\$feed = \Drupal::entityTypeManager()->getStorage('feeds_feed')->create([
  'type' => 'tritonled_bollard_variations',
  'title' => 'TritonLED Bollard Variations Import',
  'source' => 'private://feeds/bollard.csv',
  'status' => 1,
]);
\$feed->save();
echo 'Variations feed ID: ' . \$feed->id() . PHP_EOL;
"
```

---

### Steg 10 — Skapa bollard.csv

CSV-strukturen är identisk med `wall-light.csv`.
**OBS:** `field_product_categories` ska vara taxonomy term ID för Bollard (noterades i Steg 1).

CSV-mall finns i `/docs/skills/category-c-product-import/SKILL.md`.
Fil sparas på: `private/feeds/bollard.csv`

NL196-data fylls i baserat på UpShine PDF.

---

### Steg 11 — Import

1. `/admin/content/feeds` → Bollard Products Import → Import
2. `/admin/content/feeds` → Bollard Variations Import → Import
3. Verifiera: `/en/product/nl196-bollard` fungerar

---

### Steg 12 — Rensa feeds_item (om nödvändigt för media)

```bash
ddev drush php:eval "
\$vids = \Drupal::entityQuery('commerce_product_variation')
  ->accessCheck(FALSE)->execute();
\$count = 0;
foreach (\$vids as \$vid) {
  \$v = \Drupal\commerce_product\Entity\ProductVariation::load(\$vid);
  if (\$v && \$v->bundle() === 'bollard_variation' && \$v->hasField('feeds_item')) {
    \$v->set('feeds_item', NULL);
    \$v->save();
    \$count++;
  }
}
echo 'Cleaned: ' . \$count;
"
```

---

### Steg 13 — View-sida (wall_light + bollard)

Skapa en Views-sida som visar båda kategorierna:
- Path: `/sv/belysning/pollare-vaggarmaturer` (eller liknande)
- Filter: `field_product_categories` IN (wall_light TID, bollard TID)
- Samma format/display som övriga produktlistor

---

### Steg 14 — Slutlig cex + commit + push

```bash
ddev drush cex -y
git add -A
git commit -m "[TASK-058] Add bollard feed types, feeds, CSV import NL196"
git push origin main
```

---

## 4. VERIFY

- [ ] Taxonomy term Bollard/Pollare skapad
- [ ] Produkttyp syns under `/admin/commerce/products` → "Lägg till produkt"
- [ ] Variation type `bollard_variation` har rätt fält
- [ ] NL196 visas på `/en/product/nl196-bollard`
- [ ] feeds_item rensat — Media Library AJAX fungerar
- [ ] View-sida visar wall_light + bollard

---

## 5. COMPLETION

### Nästa steg efter TASK-058
→ TASK-059 — linear_led / Batten DB218
→ Gemensam view-sida wall_light + bollard klar
→ Bilder kopplas (sist, efter alla serier importerade)
