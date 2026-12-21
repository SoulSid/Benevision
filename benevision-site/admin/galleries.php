<?php
require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/layout.php';

// Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($id && $action === 'delete') {
        // Supprime aussi les fichiers physiques des photos
        foreach (qa("SELECT * FROM photos WHERE gallery_id = ?", [$id]) as $p) {
            delete_photo_files($p, WEBROOT);
        }
        q("DELETE FROM galleries WHERE id = ?", [$id]);
        flash('Galerie supprimée.');
    } elseif ($id && $action === 'toggle_pub') {
        q("UPDATE galleries SET published = 1 - published WHERE id = ?", [$id]);
        flash('Statut mis à jour.');
    } elseif ($id && $action === 'toggle_feat') {
        q("UPDATE galleries SET featured = 1 - featured WHERE id = ?", [$id]);
        flash('Mise en avant mise à jour.');
    } elseif ($id && ($action === 'up' || $action === 'down')) {
        move_gallery($id, $action);
        flash('Ordre mis à jour.');
    }
    redirect('admin/galleries.php');
}

function move_gallery(int $id, string $dir): void {
    $rows = qa("SELECT id FROM galleries ORDER BY sort_order, id");
    $ids = array_column($rows, 'id');
    $pos = array_search($id, $ids);
    if ($pos === false) return;
    $swap = $dir === 'up' ? $pos - 1 : $pos + 1;
    if ($swap < 0 || $swap >= count($ids)) return;
    [$ids[$pos], $ids[$swap]] = [$ids[$swap], $ids[$pos]];
    foreach ($ids as $order => $gid) {
        q("UPDATE galleries SET sort_order = ? WHERE id = ?", [$order + 1, $gid]);
    }
}

$galleries = qa("SELECT g.*, c.name AS cat_name,
                   (SELECT COUNT(*) FROM photos WHERE gallery_id = g.id) AS photo_count,
                   (SELECT file_thumb FROM photos WHERE gallery_id = g.id ORDER BY (id=g.cover_photo_id) DESC, sort_order, id LIMIT 1) AS cover
                 FROM galleries g LEFT JOIN categories c ON c.id = g.category_id
                 ORDER BY g.sort_order, g.id");

admin_header('Galeries', 'galleries');
?>
<h1>Galeries</h1>
<p class="sub">Créez et organisez vos séries de photos.</p>
<div class="actions" style="margin-top:0">
  <a class="btn btn--primary" href="<?= url('admin/gallery_edit.php') ?>">+ Nouvelle galerie</a>
</div>

<div class="card" style="margin-top:20px;padding:0;overflow:auto">
<?php if (!$galleries): ?>
  <p class="muted" style="padding:24px">Aucune galerie. Créez-en une pour commencer.</p>
<?php else: ?>
  <table>
    <thead><tr><th></th><th>Titre</th><th>Catégorie</th><th>Photos</th><th>Statut</th><th>Séries</th><th>Ordre</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($galleries as $g): ?>
      <tr>
        <td><?php if ($g['cover']): ?><img class="thumb" src="<?= asset($g['cover']) ?>" alt=""><?php endif; ?></td>
        <td><a href="<?= url('admin/gallery_edit.php?id=' . $g['id']) ?>"><strong><?= e($g['title']) ?></strong></a><br><small class="hint">/galerie/<?= e($g['slug']) ?></small></td>
        <td class="muted"><?= e($g['cat_name'] ?: '—') ?></td>
        <td><?= (int)$g['photo_count'] ?></td>
        <td>
          <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $g['id'] ?>"><input type="hidden" name="action" value="toggle_pub">
            <button class="pill <?= $g['published'] ? 'pill--on' : 'pill--off' ?>" style="border:0;cursor:pointer"><?= $g['published'] ? 'En ligne' : 'Brouillon' ?></button>
          </form>
        </td>
        <td>
          <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $g['id'] ?>"><input type="hidden" name="action" value="toggle_feat">
            <button class="pill <?= $g['featured'] ? 'pill--on' : '' ?>" style="border:0;cursor:pointer"><?= $g['featured'] ? '★ En avant' : '☆' ?></button>
          </form>
        </td>
        <td style="white-space:nowrap">
          <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $g['id'] ?>"><input type="hidden" name="action" value="up"><button class="btn btn--sm" title="Monter">↑</button></form>
          <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $g['id'] ?>"><input type="hidden" name="action" value="down"><button class="btn btn--sm" title="Descendre">↓</button></form>
        </td>
        <td style="white-space:nowrap">
          <a class="btn btn--sm" href="<?= url('admin/gallery_edit.php?id=' . $g['id']) ?>">Éditer</a>
          <form method="post" class="inline" onsubmit="return confirm('Supprimer cette galerie et toutes ses photos ?');">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $g['id'] ?>"><input type="hidden" name="action" value="delete">
            <button class="btn btn--sm btn--danger">Suppr.</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
</div>
<?php admin_footer();
