<?php /** 404. */ ?>
<header class="page-head page-head--center">
  <?php include __DIR__ . '/partials/hero_slider.php'; ?>
  <div class="container">
    <p class="kicker kicker--center"><span class="kicker__line"></span>Erreur 404</p>
    <h1 class="page-head__title">Cette page n'existe pas</h1>
    <p class="page-head__sub">Le lien est peut-être erroné, ou la page a été déplacée.</p>
    <div class="btn-row btn-row--center">
      <a class="btn btn--solid" href="<?= url() ?>">Retour à l'accueil</a>
      <a class="btn btn--ghost" href="<?= url('portfolio') ?>">Voir le portfolio</a>
    </div>
  </div>
</header>
