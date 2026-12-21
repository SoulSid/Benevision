<?php
/**
 * Ruban horizontal (« échangeur ») : logo qui roule de droite à gauche,
 * nom qui file à gauche, numéro qui file à droite.
 * Réutilisé dans le hero (mod « hband--hero », positionné dans le vide)
 * et au début de chaque section (en flux normal).
 * $hbandMod : classe(s) additionnelle(s) éventuelle(s).
 */
$__name  = setting('site_name', SITE_NAME);
$__phone = setting('contact_phone');
$__mod   = $hbandMod ?? '';
?>
<div class="hband <?= e($__mod) ?>" aria-hidden="true">
  <div class="hband__lane hband__lane--left">
    <div class="hband__marq hband__marq--left">
      <?php for ($i = 0; $i < 2; $i++): for ($j = 0; $j < 3; $j++): ?>
        <span class="hband__item hband__item--name"><?= e($__name) ?></span><span class="hband__dot">•</span>
      <?php endfor; endfor; ?>
    </div>
  </div>
  <?php if ($__phone): ?>
  <div class="hband__lane hband__lane--right">
    <div class="hband__marq hband__marq--right">
      <?php for ($i = 0; $i < 2; $i++): for ($j = 0; $j < 3; $j++): ?>
        <span class="hband__item"><?= e($__phone) ?></span><span class="hband__dot">•</span>
      <?php endfor; endfor; ?>
    </div>
  </div>
  <?php endif; ?>
  <div class="hband__roll">
    <img class="hband__wheel" style="animation-delay:0s"  src="<?= asset('assets/img/logo.jpg') ?>" alt="">
    <img class="hband__wheel" style="animation-delay:-3s" src="<?= asset('assets/img/logo.jpg') ?>" alt="">
    <img class="hband__wheel" style="animation-delay:-6s" src="<?= asset('assets/img/logo.jpg') ?>" alt="">
  </div>
</div>
