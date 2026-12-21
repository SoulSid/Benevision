<?php
/**
 * Slider d'arrière-plan du hero : 3 colonnes de cadres en arche qui défilent
 * verticalement, cantonnées à la partie gauche. Réutilisé par l'accueil et
 * l'en-tête de toutes les pages.
 * Utilise $heroSlides s'il est fourni, sinon récupère les 12 premières photos.
 */
$__slides = $heroSlides ?? array_slice(get_portfolio_photos(), 0, 12);
if ($__slides):
    $__cols = [[], [], []];
    foreach ($__slides as $__i => $__sp) { $__cols[$__i % 3][] = $__sp; }
?>
<div class="hero__bg" aria-hidden="true">
  <?php foreach ($__cols as $__ci => $__col): if (!$__col) continue; ?>
    <div class="hero__col hero__col--<?= $__ci % 2 ? 'down' : 'up' ?>">
      <?php for ($__d = 0; $__d < 2; $__d++): foreach ($__col as $__sp): ?>
        <div class="hero__slide"><img src="<?= asset($__sp['file_thumb']) ?>" alt="" loading="lazy"></div>
      <?php endforeach; endfor; ?>
    </div>
  <?php endforeach; ?>
</div>
<div class="hero__scrim" aria-hidden="true"></div>
<?php endif; ?>
