<?php $r = $route ?? ''; ?>
<a class="skip-link" href="#contenu">Aller au contenu</a>
<nav class="nav" id="site-nav">
  <a class="nav__brand" href="<?= url() ?>">
    <img src="<?= asset('assets/img/logo.jpg') ?>" alt="<?= e(setting('site_name', SITE_NAME)) ?>" width="42" height="42">
    <span><?= e(setting('site_name', SITE_NAME)) ?></span>
  </a>
  <button class="nav__toggle" aria-expanded="false" aria-controls="nav-links" aria-label="Ouvrir le menu">
    <span></span><span></span><span></span>
  </button>
  <div class="nav__links" id="nav-links">
    <a href="<?= url() ?>"<?= $r==='home'?' class="is-active"':'' ?>>Accueil</a>
    <a href="<?= url('portfolio') ?>"<?= $r==='portfolio'?' class="is-active"':'' ?>>Portfolio</a>
    <a href="<?= url('tarifs') ?>"<?= $r==='tarifs'?' class="is-active"':'' ?>>Tarifs</a>
    <a href="<?= url('studio') ?>"<?= $r==='studio'?' class="is-active"':'' ?>>Le studio</a>
    <a href="<?= url('contact') ?>"<?= $r==='contact'?' class="is-active"':'' ?>>Contact</a>
  </div>
  <a class="btn btn--solid nav__cta" href="<?= url('contact') ?>">Réserver une date</a>
</nav>
