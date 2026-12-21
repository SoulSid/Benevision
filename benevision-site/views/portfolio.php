<?php /** Portfolio filtrable + lightbox. Variables : $photos, $categories */ ?>
<header class="page-head">
  <?php include __DIR__ . '/partials/hero_slider.php'; ?>
  <div class="container">
    <p class="kicker"><span class="kicker__line"></span>Portfolio — <?= date('Y') ?></p>
    <h1 class="page-head__title">Le travail,<br>image par image</h1>
    <p class="page-head__sub">Une sélection de mariages, portraits, événements et campagnes réalisés à <?= e(setting('address_city', 'Dakar')) ?> et ailleurs. Cliquez sur une image pour l'ouvrir en grand.</p>
  </div>
</header>

<section class="section section--tight">
  <?php hband(); ?>
  <div class="container">
    <div class="filterbar">
      <div class="chips" id="filter-chips">
        <button class="chip is-on" data-filter="tout" type="button">Tout</button>
        <?php foreach ($categories as $c): ?>
          <button class="chip" data-filter="<?= e($c['slug']) ?>" type="button"><?= e($c['name']) ?></button>
        <?php endforeach; ?>
      </div>
      <span class="filterbar__count" id="gallery-count"></span>
    </div>

    <?php if (empty($photos)): ?>
      <p class="empty">La galerie sera bientôt en ligne. Revenez très vite !</p>
    <?php else: ?>
      <div class="gallery-grid" id="gallery-grid">
        <?php foreach ($photos as $i => $p): ?>
          <figure class="shot" data-cat="<?= e($p['category_slug'] ?: 'autre') ?>" data-index="<?= $i ?>"
                  data-full="<?= asset($p['file_full']) ?>"
                  data-caption="<?= e($p['caption'] ?: $p['gallery_title']) ?>"
                  data-catname="<?= e($p['category_name'] ?: '') ?>"
                  data-href="<?= url('galerie/' . $p['gallery_slug']) ?>">
            <div class="shot__media">
              <img src="<?= asset($p['file_thumb']) ?>"
                   alt="<?= e($p['alt'] ?: $p['caption'] ?: $p['gallery_title']) ?>"
                   <?= $i < 8 ? '' : 'loading="lazy"' ?>
                   width="<?= (int)($p['width'] ?: 850) ?>" height="<?= (int)($p['height'] ?: 1063) ?>">
            </div>
            <figcaption class="shot__cap">
              <span><?= e($p['caption'] ?: $p['gallery_title']) ?></span>
              <span class="shot__cat"><?= e($p['category_name'] ?: '') ?></span>
            </figcaption>
          </figure>
        <?php endforeach; ?>
      </div>

      <div class="loadmore-wrap">
        <button class="btn btn--ghost" id="load-more" type="button">Charger plus d'images</button>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Image agrandie">
  <button class="lightbox__close" id="lb-close" aria-label="Fermer">×</button>
  <img class="lightbox__img" id="lb-img" src="" alt="">
  <div class="lightbox__bar">
    <button class="lightbox__nav" id="lb-prev" aria-label="Image précédente">←</button>
    <span class="lightbox__cap" id="lb-cap"></span>
    <button class="lightbox__nav" id="lb-next" aria-label="Image suivante">→</button>
  </div>
</div>

<section class="section cta">
  <?php hband(); ?>
  <div class="container cta__inner">
    <h2 class="section__title">Votre projet mérite la même attention</h2>
    <p class="cta__sub">Dites-nous la date et le lieu, nous vous envoyons une proposition sous 48 h.</p>
    <div class="btn-row btn-row--center">
      <a class="btn btn--solid" href="<?= url('contact') ?>">Réserver une date</a>
      <a class="btn btn--ghost" href="<?= url('tarifs') ?>">Voir les tarifs</a>
    </div>
  </div>
</section>
