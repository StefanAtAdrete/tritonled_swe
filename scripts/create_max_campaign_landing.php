<?php

declare(strict_types=1);

use Drupal\node\Entity\Node;

$html = <<<'HTML'
<div class="max-landing">
  <section class="max-landing__section max-landing__hero">
    <div class="max-landing__hero-grid">
      <div>
        <p class="max-landing__eyebrow">För elinstallatörer</p>
        <h1>Linjär LED – få projektdata och offert snabbt</h1>
        <p class="max-landing__lead">Skicka det du vet om projektet. Vi räknar på Triton MAX och återkommer med produktförslag, mängd, uppskattad montagetid och offertunderlag – kostnadsfritt.</p>
        <div class="max-landing__actions">
          <a class="btn btn-primary btn-lg" href="/form/project-estimate?product_context=Triton%20MAX&amp;source_context=meta-max-landing">Räkna på mitt projekt</a>
          <a class="btn btn-outline-dark btn-lg" href="/produkt/triton-max">Se Triton MAX</a>
        </div>
        <div class="max-landing__phones">
          <a href="tel:+46733863025">Ring Christer: 0733-86 30 25</a>
          <a href="tel:+46703314976">Ring Laurits: 070-331 49 76</a>
        </div>
      </div>
      <figure class="max-landing__proof">
        <img class="max-landing__hero-image" src="/sites/default/files/2026-05/ICE2512c.jpg" alt="Färdig linjär belysningslösning med Triton MAX i en ishall" width="2000" height="1122" loading="eager" fetchpriority="high">
        <figcaption>Triton MAX i färdig ishallsinstallation – jämna ljuslinjer och en lösning planerad för effektivt montage.</figcaption>
      </figure>
    </div>
    <ul class="max-landing__trust">
      <li>Kostnadsfri beräkning</li>
      <li>Underlag för offert och bemanning</li>
      <li>Direkt dialog med en person</li>
    </ul>
  </section>

  <section class="max-landing__section max-landing__section--muted">
    <h2>Det här får du tillbaka</h2>
    <p>Ett första underlag som gör det enklare att lämna pris och planera montaget.</p>
    <div class="max-landing__cards">
      <article class="max-landing__card">
        <h3>Projektdata</h3>
        <p>Förslag på MAX-utförande, styrning, montage och rätt tillbehör för projektet.</p>
      </article>
      <article class="max-landing__card">
        <h3>Beräkning</h3>
        <p>Preliminär mängd och uppskattad montagetid utifrån uppgifterna du skickar.</p>
      </article>
      <article class="max-landing__card">
        <h3>Offertunderlag</h3>
        <p>Ett konkret nästa steg för din kalkyl – med möjlighet att stämma av direkt med oss.</p>
      </article>
    </div>
  </section>

  <section class="max-landing__section max-landing__section--blue">
    <h2>Linjär LED i verkliga projekt</h2>
    <p>Se hur MAX och våra övriga linjära armaturer har löst montage, styrning, ljusnivå och energianvändning.</p>
    <div class="max-landing__cases">
      <article class="max-landing__case">
        <p class="max-landing__eyebrow">Triton MAX</p>
        <h3>Ishall i Trollhättan</h3>
        <p>Sex ljuslinjer, intelligent zonstyrning, cirka 700 lux och 60&nbsp;% lägre energianvändning.</p>
        <a href="/node/6">Se lösningen <span aria-hidden="true">→</span></a>
      </article>
      <article class="max-landing__case">
        <p class="max-landing__eyebrow">Triton MAX</p>
        <h3>Snabb installation för AEL</h3>
        <p>WAGO-snabbkopplingar, färdiga kabellängder och flexibel DALI-2-styrning.</p>
        <a href="/node/10">Se lösningen <span aria-hidden="true">→</span></a>
      </article>
      <article class="max-landing__case">
        <p class="max-landing__eyebrow">Triton MAX</p>
        <h3>Precisionsljus hos Fortiva</h3>
        <p>Beräknade ljusnivåer, individuell DALI-2-styrning och IP43-anpassning.</p>
        <a href="/node/4">Se lösningen <span aria-hidden="true">→</span></a>
      </article>
      <article class="max-landing__case">
        <p class="max-landing__eyebrow">Linjär LED</p>
        <h3>Automatiserat lager hos Tingstad</h3>
        <p>Sensorstyrda ljuslinjer, trådlöst B2L-nätverk och snabb installation.</p>
        <a href="/node/5">Se lösningen <span aria-hidden="true">→</span></a>
      </article>
      <article class="max-landing__case">
        <p class="max-landing__eyebrow">Linjär LED</p>
        <h3>Saab Motionshall</h3>
        <p>67&nbsp;% lägre energianvändning och 175&nbsp;% högre ljusnivå med 50 OPTI-armaturer.</p>
        <a href="/kundcase/saab-motionshalls-trollhattan-67-energireduktion-175-mer-ljus">Se lösningen <span aria-hidden="true">→</span></a>
      </article>
    </div>
  </section>

  <section class="max-landing__section">
    <h2>Tre enkla steg</h2>
    <ol class="max-landing__steps">
      <li class="max-landing__step"><span class="max-landing__step-number">1</span><strong>Skicka underlaget</strong><br>Ritning, foto eller bara det du vet just nu.</li>
      <li class="max-landing__step"><span class="max-landing__step-number">2</span><strong>Vi räknar</strong><br>Vi går igenom förutsättningarna och MAX-alternativen.</li>
      <li class="max-landing__step"><span class="max-landing__step-number">3</span><strong>Du får ett förslag</strong><br>Projektdata och offertunderlag – sedan tar vi dialogen om du vill.</li>
    </ol>
    <p class="max-landing__note"><strong>Du behöver inte ha alla svar.</strong> Projektort, typ av lokal, ungefärlig omfattning och takhöjd räcker för att börja. En ritning eller armaturförteckning förbättrar underlaget.</p>
  </section>

  <section class="max-landing__section max-landing__section--blue">
    <h2>Räkna på linjär LED med Triton MAX</h2>
    <p class="max-landing__lead">Få ett snabbt första underlag utan kostnad eller förbindelse.</p>
    <div class="max-landing__actions">
      <a class="btn btn-primary btn-lg" href="/form/project-estimate?product_context=Triton%20MAX&amp;source_context=meta-max-landing">Starta projektunderlaget</a>
      <a class="btn btn-outline-primary btn-lg" href="tel:+46733863025">Ring Christer</a>
      <a class="btn btn-outline-primary btn-lg" href="tel:+46703314976">Ring Laurits</a>
    </div>
  </section>
</div>
HTML;

$storage = \Drupal::entityTypeManager()->getStorage('node');
$ids = $storage->getQuery()
  ->accessCheck(FALSE)
  ->condition('type', 'page')
  ->condition('title', 'Linjär LED för elektriker – Triton MAX')
  ->execute();
$node = $ids ? $storage->load(reset($ids)) : Node::create(['type' => 'page']);

$node->setTitle('Linjär LED för elektriker – Triton MAX');
$node->setOwnerId(1);
$node->setUnpublished();
$node->set('body', [
  'value' => $html,
  'format' => 'full_html',
]);
$node->set('path', [
  'alias' => '/max-for-elektriker',
  'pathauto' => 0,
]);
$node->save();

print "Saved unpublished node {$node->id()} at /max-for-elektriker\n";
