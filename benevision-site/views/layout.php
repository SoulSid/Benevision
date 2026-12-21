<?php /** Gabarit principal du site public. Variables attendues : $__view, $seo, $route */ ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Prata&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
<?= seo_head($seo ?? []) ?>
<link rel="icon" type="image/svg+xml" href="<?= asset('assets/img/favicon.svg') ?>">
<link rel="apple-touch-icon" href="<?= asset('assets/img/logo.jpg') ?>">
<link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>?v=8">
</head>
<body>
<?php include __DIR__ . '/partials/nav.php'; ?>
<main id="contenu">
<?php include __DIR__ . '/' . $__view . '.php'; ?>
</main>
<?php include __DIR__ . '/partials/footer.php'; ?>
<script src="<?= asset('assets/js/main.js') ?>?v=1" defer></script>
</body>
</html>
