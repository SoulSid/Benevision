<?php
$heroKicker   = setting('home_kicker', 'Studio photo — Dakar, Sénégal');
$heroTitle    = setting('home_title', "L'instant,\nsublimé");
$heroSubtitle = setting('home_subtitle', "Mariages, portraits, événements et campagnes. Nous transformons vos moments en images qui durent.");
$heroImage    = setting('home_hero_image', 'uploads/seed/hero_f.jpg');
$heroAlt      = setting('home_hero_alt', 'Portrait aux couleurs du Sénégal — studio Bene Vision, Dakar');
?>
<?php
  $navName  = setting('site_name', SITE_NAME);
  $navPhone = setting('contact_phone');
?>
<header class="hero">

  <!-- Ruban horizontal dans le vide (échangeur) -->
  <?php hband('hband--hero'); ?>

  <div class="container">
    <div class="hero__grid">

      <!-- Zone gauche : fond animé + texte -->
      <div class="hero__left">
        <?php include __DIR__ . '/partials/hero_slider.php'; ?>
        <div class="hero__content">
          <p class="kicker"><span class="kicker__line"></span><?= e($heroKicker) ?></p>
          <h1 class="hero__title"><?= nl2br(e($heroTitle)) ?></h1>
          <p class="hero__sub"><?= e($heroSubtitle) ?></p>
          <div class="btn-row">
            <a class="btn btn--solid" href="<?= url('portfolio') ?>">Voir le portfolio</a>
            <a class="btn btn--ghost" href="<?= url('contact') ?>">Réserver une date</a>
          </div>
        </div>
      </div>

      <!-- Ruban VERTICAL scindé en 2 voies : nom (gauche) / numéro (droite) -->
      <div class="hero__ribbon" aria-hidden="true">
        <div class="hero__vlane hero__vlane--name">
          <div class="hero__ribbon-track">
            <?php for ($r = 0; $r < 6; $r++): ?>
              <span class="hero__ribbon-item hero__ribbon-item--name"><?= e($navName) ?></span>
              <span class="hero__ribbon-dot">•</span>
            <?php endfor; ?>
          </div>
        </div>
        <?php if ($navPhone): ?>
        <div class="hero__vlane hero__vlane--num">
          <div class="hero__ribbon-track hero__ribbon-track--rev">
            <?php for ($r = 0; $r < 6; $r++): ?>
              <span class="hero__ribbon-item"><?= e($navPhone) ?></span>
              <span class="hero__ribbon-dot">•</span>
            <?php endfor; ?>
          </div>
        </div>
        <?php endif; ?>
      </div>

      <!-- Zone droite : épurée, juste l'arche -->
      <?php if ($heroImage): ?>
      <div class="hero__right">
        <div class="hero__figure">
          <div class="hero__frame">
            <img src="<?= asset($heroImage) ?>" alt="<?= e($heroAlt) ?>" width="900" height="1125">
          </div>
        </div>
      </div>
      <?php endif; ?>

    </div>
  </div>
</header>

<?php if (!empty($categories)): ?>
<section class="section section--tight">
  <?php hband(); ?>
  <div class="container">
    <div class="chips chips--static">
      <?php foreach ($categories as $c): ?>
        <a class="chip" href="<?= url('portfolio') ?>#<?= e($c['slug']) ?>"><?= e($c['name']) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($featured)): ?>
<section class="section section--panel">
  <?php hband(); ?>
  <div class="container">
    <p class="kicker"><span class="kicker__line"></span>Séries complètes</p>
    <h2 class="section__title">Des histoires racontées en entier</h2>
    <div class="grid-cards">
      <?php foreach ($featured as $g): ?>
        <a class="card" href="<?= url('galerie/' . $g['slug']) ?>">
          <div class="card__media">
            <?php if ($g['cover_thumb']): ?>
              <img src="<?= asset($g['cover_thumb']) ?>" alt="<?= e($g['title']) ?>" loading="lazy">
            <?php endif; ?>
          </div>
          <div>
            <h3 class="card__title"><?= e($g['title']) ?></h3>
            <p class="card__meta"><?= e($g['subtitle'] ?: trim(($g['category_name'] ? $g['category_name'] . ' — ' : '') . ($g['location'] ?: '') . ($g['year'] ? ', ' . $g['year'] : ''), ' —,')) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($recent)): ?>
<section class="section">
  <?php hband(); ?>
  <div class="container">
    <div class="section__head">
      <div>
        <p class="kicker"><span class="kicker__line"></span>Aperçu</p>
        <h2 class="section__title">Sélection récente</h2>
      </div>
      <a class="btn btn--ghost btn--sm" href="<?= url('portfolio') ?>">Tout le portfolio</a>
    </div>
    <div class="masonry">
      <?php foreach ($recent as $p): ?>
        <a class="masonry__item" href="<?= url('galerie/' . $p['gallery_slug']) ?>">
          <img src="<?= asset($p['file_thumb']) ?>" alt="<?= e($p['alt'] ?: $p['caption'] ?: $p['gallery_title']) ?>" loading="lazy">
          <span class="masonry__cap"><?= e($p['caption'] ?: $p['gallery_title']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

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
