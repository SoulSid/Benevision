<?php /** Page d'une galerie / série. Variables : $gallery, $photos */ ?>
<header class="page-head">
  <?php include __DIR__ . '/partials/hero_slider.php'; ?>
  <div class="container">
    <p class="kicker">
      <span class="kicker__line"></span>
      <a href="<?= url('portfolio') ?>" class="kicker__link">Portfolio</a>
      <?php if ($gallery['category_name']): ?> · <?= e($gallery['category_name']) ?><?php endif; ?>
    </p>
    <h1 class="page-head__title"><?= e($gallery['title']) ?></h1>
    <?php
      $meta = trim(implode(' · ', array_filter([
        $gallery['location'] ?: null,
        $gallery['year'] ?: null,
        count($photos) . ' image' . (count($photos) > 1 ? 's' : ''),
      ])));
    ?>
    <?php if ($meta): ?><p class="page-head__meta"><?= e($meta) ?></p><?php endif; ?>
    <?php if ($gallery['description']): ?>
      <p class="page-head__sub"><?= nl2br(e($gallery['description'])) ?></p>
    <?php endif; ?>
  </div>
</header>

<section class="section section--tight">
  <?php hband(); ?>
  <div class="container">
    <?php if (empty($photos)): ?>
      <p class="empty">Les images de cette série arrivent bientôt.</p>
    <?php else: ?>
      <div class="gallery-grid" id="gallery-grid">
        <?php foreach ($photos as $i => $p): ?>
          <figure class="shot" data-cat="all" data-index="<?= $i ?>"
                  data-full="<?= asset($p['file_full']) ?>"
                  data-caption="<?= e($p['caption'] ?: $gallery['title']) ?>"
                  data-catname="<?= e($gallery['category_name'] ?: '') ?>">
            <div class="shot__media">
              <img src="<?= asset($p['file_thumb']) ?>"
                   alt="<?= e($p['alt'] ?: $p['caption'] ?: $gallery['title']) ?>"
                   <?= $i < 8 ? '' : 'loading="lazy"' ?>
                   width="<?= (int)($p['width'] ?: 850) ?>" height="<?= (int)($p['height'] ?: 1063) ?>">
            </div>
            <?php if ($p['caption']): ?>
              <figcaption class="shot__cap"><span><?= e($p['caption']) ?></span></figcaption>
            <?php endif; ?>
          </figure>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="backlink">
      <a class="btn btn--ghost btn--sm" href="<?= url('portfolio') ?>">← Retour au portfolio</a>
    </div>
  </div>
</section>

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
    <h2 class="section__title">Envie d'une série comme celle-ci ?</h2>
    <p class="cta__sub">Parlons de votre projet — proposition sous 48 h.</p>
    <div class="btn-row btn-row--center">
      <a class="btn btn--solid" href="<?= url('contact') ?>">Réserver une date</a>
      <a class="btn btn--ghost" href="<?= url('tarifs') ?>">Voir les tarifs</a>
    </div>
  </div>
</section>
