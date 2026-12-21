<?php
require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/layout.php';

$nGal   = (int)qv("SELECT COUNT(*) FROM galleries");
$nPhoto = (int)qv("SELECT COUNT(*) FROM photos");
$nCat   = (int)qv("SELECT COUNT(*) FROM categories");
$nMsg   = (int)qv("SELECT COUNT(*) FROM messages WHERE is_read = 0");
$recentMsg = qa("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5");
$recentGal = qa("SELECT g.*, (SELECT COUNT(*) FROM photos WHERE gallery_id=g.id) c FROM galleries g ORDER BY g.created_at DESC LIMIT 5");

admin_header('Tableau de bord', '');
?>
<h1>Bonjour 👋</h1>
<p class="sub">Voici l'état de votre site.</p>

<div class="grid cols-4">
  <div class="card stat"><span class="stat__num"><?= $nGal ?></span><span class="stat__label">Galeries</span></div>
  <div class="card stat"><span class="stat__num"><?= $nPhoto ?></span><span class="stat__label">Photos</span></div>
  <div class="card stat"><span class="stat__num"><?= $nCat ?></span><span class="stat__label">Catégories</span></div>
  <div class="card stat"><span class="stat__num"><?= $nMsg ?></span><span class="stat__label">Messages non lus</span></div>
</div>

<div class="actions">
  <a class="btn btn--primary" href="<?= url('admin/gallery_edit.php') ?>">+ Nouvelle galerie</a>
  <a class="btn" href="<?= url('admin/galleries.php') ?>">Gérer les galeries</a>
  <a class="btn" href="<?= url('admin/settings.php') ?>">Réglages du site</a>
</div>

<div class="grid cols-2" style="margin-top:28px">
  <div class="card">
    <h2>Dernières galeries</h2>
    <?php if (!$recentGal): ?><p class="muted">Aucune galerie pour l'instant.</p><?php else: ?>
      <table>
        <?php foreach ($recentGal as $g): ?>
          <tr>
            <td><a href="<?= url('admin/gallery_edit.php?id=' . $g['id']) ?>"><?= e($g['title']) ?></a></td>
            <td class="muted"><?= (int)$g['c'] ?> photo(s)</td>
            <td><?= $g['published'] ? '<span class="pill pill--on">En ligne</span>' : '<span class="pill pill--off">Brouillon</span>' ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
  </div>
  <div class="card">
    <h2>Derniers messages</h2>
    <?php if (!$recentMsg): ?><p class="muted">Aucun message reçu.</p><?php else: ?>
      <table>
        <?php foreach ($recentMsg as $m): ?>
          <tr>
            <td><a href="<?= url('admin/messages.php#m' . $m['id']) ?>"><?= e($m['name']) ?></a><br><small class="hint"><?= e($m['event_type'] ?: '—') ?></small></td>
            <td class="muted"><?= e(date('d/m/Y', strtotime($m['created_at']))) ?></td>
            <td><?= $m['is_read'] ? '' : '<span class="pill pill--on">Nouveau</span>' ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
  </div>
</div>
<?php admin_footer();
