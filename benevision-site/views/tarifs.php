<?php /** Page Tarifs. Variables : $packages */ ?>
<header class="page-head">
  <?php include __DIR__ . '/partials/hero_slider.php'; ?>
  <div class="container">
    <p class="kicker"><span class="kicker__line"></span>Tarifs</p>
    <h1 class="page-head__title">Des formules claires,<br>sans surprise</h1>
    <p class="page-head__sub"><?= e(setting('tarifs_intro', "Chaque projet est unique. Voici nos formules de départ ; nous ajustons ensemble selon votre date, votre lieu et vos envies.")) ?></p>
  </div>
</header>

<section class="section section--tight">
  <?php hband(); ?>
  <div class="container">
    <?php if (empty($packages)): ?>
      <p class="empty">Nos formules seront publiées très prochainement. Contactez-nous pour un devis.</p>
    <?php else: ?>
      <div class="pricing">
        <?php foreach ($packages as $pk): ?>
          <div class="price-card<?= $pk['featured'] ? ' price-card--featured' : '' ?>">
            <?php if ($pk['featured']): ?><span class="price-card__badge">Le plus demandé</span><?php endif; ?>
            <?php if ($pk['category']): ?><p class="price-card__cat"><?= e($pk['category']) ?></p><?php endif; ?>
            <h2 class="price-card__title"><?= e($pk['title']) ?></h2>
            <?php if ($pk['price_label']): ?><p class="price-card__price"><?= e($pk['price_label']) ?></p><?php endif; ?>
            <?php if ($pk['description']): ?><p class="price-card__desc"><?= e($pk['description']) ?></p><?php endif; ?>
            <?php
              $features = array_filter(array_map('trim', explode("\n", (string)$pk['features'])));
            ?>
            <?php if ($features): ?>
              <ul class="price-card__list">
                <?php foreach ($features as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
              </ul>
            <?php endif; ?>
            <a class="btn <?= $pk['featured'] ? 'btn--solid' : 'btn--ghost' ?> btn--block" href="<?= url('contact') ?>">Demander un devis</a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <p class="note"><?= e(setting('tarifs_note', "Frais de déplacement hors de Dakar et prestations sur mesure (film, album, tirages) sur devis.")) ?></p>
  </div>
</section>

<section class="section cta">
  <?php hband(); ?>
  <div class="container cta__inner">
    <h2 class="section__title">Un projet en tête ?</h2>
    <p class="cta__sub">Envoyez-nous quelques détails, nous revenons vers vous sous 48 h avec une proposition.</p>
    <div class="btn-row btn-row--center">
      <a class="btn btn--solid" href="<?= url('contact') ?>">Nous contacter</a>
    </div>
  </div>
</section>
