<?php /** Page Le studio. */ ?>
<header class="page-head">
  <?php include __DIR__ . '/partials/hero_slider.php'; ?>
  <div class="container">
    <p class="kicker"><span class="kicker__line"></span>Le studio</p>
    <h1 class="page-head__title"><?= e(setting('studio_title', 'Bene Vision, en quelques mots')) ?></h1>
    <p class="page-head__sub"><?= e(setting('studio_intro', "Un studio de photographie basé à Dakar, animé par l'envie de raconter des histoires justes et lumineuses.")) ?></p>
  </div>
</header>

<section class="section section--tight">
  <?php hband(); ?>
  <div class="container studio">
    <div class="studio__text">
      <?php
        $body = setting('studio_body', "Depuis nos débuts, nous accompagnons des mariés, des familles, des marques et des institutions dans la mise en image de leurs moments importants.\n\nNotre approche : une lumière soignée, une direction discrète et un rendu intemporel. Nous livrons des images retouchées avec goût, prêtes à être imprimées comme partagées.");
        foreach (preg_split('/\n\s*\n/', trim($body)) as $para):
      ?>
        <p><?= nl2br(e(trim($para))) ?></p>
      <?php endforeach; ?>
    </div>
    <aside class="studio__facts">
      <div class="fact"><span class="fact__num"><?= e(setting('stat_years', '7+')) ?></span><span class="fact__label">années d'expérience</span></div>
      <div class="fact"><span class="fact__num"><?= e(setting('stat_projects', '250+')) ?></span><span class="fact__label">projets livrés</span></div>
      <div class="fact"><span class="fact__num"><?= e(setting('stat_delay', '48 h')) ?></span><span class="fact__label">pour une proposition</span></div>
    </aside>
  </div>
</section>

<section class="section cta">
  <?php hband(); ?>
  <div class="container cta__inner">
    <h2 class="section__title">Travaillons ensemble</h2>
    <p class="cta__sub">Racontez-nous votre projet — nous serons ravis d'y contribuer.</p>
    <div class="btn-row btn-row--center">
      <a class="btn btn--solid" href="<?= url('contact') ?>">Prendre contact</a>
      <a class="btn btn--ghost" href="<?= url('portfolio') ?>">Voir le portfolio</a>
    </div>
  </div>
</section>
