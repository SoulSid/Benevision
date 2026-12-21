<?php
/** Ossature des pages admin. */

function admin_header(string $title, string $active = ''): void {
    $u = current_user();
    ?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title) ?> — Admin Bene Vision</title>
<link rel="icon" type="image/svg+xml" href="<?= asset('assets/img/favicon.svg') ?>">
<link rel="stylesheet" href="<?= asset('assets/css/admin.css') ?>?v=1">
</head>
<body>
<header class="admin-top">
  <a class="admin-top__brand" href="<?= url('admin/') ?>">BENE<span>VISION</span> · admin</a>
  <nav class="admin-nav">
    <?php
      $items = [
        ''          => ['Tableau de bord', 'admin/'],
        'galleries' => ['Galeries', 'admin/galleries.php'],
        'categories'=> ['Catégories', 'admin/categories.php'],
        'pricing'   => ['Tarifs', 'admin/pricing.php'],
        'messages'  => ['Messages', 'admin/messages.php'],
        'settings'  => ['Réglages', 'admin/settings.php'],
      ];
      $unread = (int)qv("SELECT COUNT(*) FROM messages WHERE is_read = 0");
      foreach ($items as $key => $it):
        $label = $it[0];
        if ($key === 'messages' && $unread > 0) $label .= ' (' . $unread . ')';
    ?>
      <a href="<?= url($it[1]) ?>"<?= $active === $key ? ' class="is-active"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="admin-top__right">
    <a href="<?= url() ?>" target="_blank">Voir le site ↗</a>
    <span class="muted"><?= e($u['username'] ?? '') ?></span>
    <a href="<?= url('admin/logout.php') ?>">Déconnexion</a>
  </div>
</header>
<div class="wrap">
<?php foreach (flash_take() as $fl): ?>
  <div class="flash flash--<?= e($fl['type']) ?>"><?= e($fl['msg']) ?></div>
<?php endforeach; ?>
<?php
}

function admin_footer(): void {
    ?>
</div>
</body>
</html>
<?php
}
