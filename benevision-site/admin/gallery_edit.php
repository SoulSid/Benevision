<?php
require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/layout.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';

    if ($action === 'save_details') {
        $title = trim($_POST['title'] ?? '');
        if ($title === '') { flash('Le titre est requis.', 'error'); redirect('admin/gallery_edit.php' . ($id ? "?id=$id" : '')); }
        $slugInput = trim($_POST['slug'] ?? '');
        $slugBase  = $slugInput !== '' ? $slugInput : $title;
        $fields = [
            'category_id'     => ($_POST['category_id'] ?? '') !== '' ? (int)$_POST['category_id'] : null,
            'title'           => $title,
            'subtitle'        => trim($_POST['subtitle'] ?? ''),
            'description'     => trim($_POST['description'] ?? ''),
            'location'        => trim($_POST['location'] ?? ''),
            'year'            => trim($_POST['year'] ?? ''),
            'featured'        => isset($_POST['featured']) ? 1 : 0,
            'published'       => isset($_POST['published']) ? 1 : 0,
            'seo_title'       => trim($_POST['seo_title'] ?? ''),
            'seo_description' => trim($_POST['seo_description'] ?? ''),
        ];
        if ($id) {
            $slug = unique_slug($slugBase, 'galleries', $id);
            $set = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($fields)));
            $params = $fields; $params['slug'] = $slug; $params['id'] = $id;
            q("UPDATE galleries SET $set, slug = :slug WHERE id = :id", $params);
            flash('Galerie enregistrée.');
        } else {
            $slug = unique_slug($slugBase, 'galleries');
            $maxOrder = (int)qv("SELECT COALESCE(MAX(sort_order),0)+1 FROM galleries");
            $cols = array_keys($fields);
            $ph = implode(', ', array_map(fn($k) => ":$k", $cols));
            $params = $fields; $params['slug'] = $slug; $params['sort_order'] = $maxOrder;
            q("INSERT INTO galleries (" . implode(', ', $cols) . ", slug, sort_order, created_at)
               VALUES ($ph, :slug, :sort_order, NOW())", $params);
            $id = (int)db()->lastInsertId();
            flash('Galerie créée. Ajoutez maintenant des photos.');
        }
        redirect('admin/gallery_edit.php?id=' . $id);
    }

    if ($id && $action === 'upload_photos') {
        $count = 0; $errs = 0;
        $files = $_FILES['photos'] ?? null;
        if ($files && is_array($files['name'])) {
            $order = (int)qv("SELECT COALESCE(MAX(sort_order),0) FROM photos WHERE gallery_id = ?", [$id]);
            for ($i = 0; $i < count($files['name']); $i++) {
                if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) continue;
                $one = ['name'=>$files['name'][$i],'type'=>$files['type'][$i],'tmp_name'=>$files['tmp_name'][$i],'error'=>$files['error'][$i],'size'=>$files['size'][$i]];
                try {
                    $r = process_upload($one, UPLOAD_DIR);
                    $order++;
                    q("INSERT INTO photos (gallery_id, file_thumb, file_full, alt, width, height, sort_order)
                       VALUES (?,?,?,?,?,?,?)", [$id, $r['thumb'], $r['full'], '', $r['width'], $r['height'], $order]);
                    $count++;
                } catch (Throwable $e) { $errs++; }
            }
        }
        // Définit une couverture si absente
        $g = q1("SELECT cover_photo_id FROM galleries WHERE id = ?", [$id]);
        if ($g && empty($g['cover_photo_id'])) {
            $first = (int)qv("SELECT id FROM photos WHERE gallery_id = ? ORDER BY sort_order, id LIMIT 1", [$id]);
            if ($first) q("UPDATE galleries SET cover_photo_id = ? WHERE id = ?", [$first, $id]);
        }
        flash($count . ' photo(s) ajoutée(s).' . ($errs ? " {$errs} échec(s)." : ''), $errs ? 'info' : 'success');
        redirect('admin/gallery_edit.php?id=' . $id);
    }

    if ($id && $action === 'save_photos') {
        foreach (($_POST['caption'] ?? []) as $pid => $cap) {
            $pid = (int)$pid;
            q("UPDATE photos SET caption = ?, alt = ? WHERE id = ? AND gallery_id = ?",
              [trim($cap), trim($_POST['alt'][$pid] ?? ''), $pid, $id]);
        }
        flash('Légendes enregistrées.');
        redirect('admin/gallery_edit.php?id=' . $id);
    }

    if ($id && $action === 'delete_photo') {
        $pid = (int)($_POST['photo_id'] ?? 0);
        $p = q1("SELECT * FROM photos WHERE id = ? AND gallery_id = ?", [$pid, $id]);
        if ($p) {
            delete_photo_files($p, WEBROOT);
            q("DELETE FROM photos WHERE id = ?", [$pid]);
            q("UPDATE galleries SET cover_photo_id = NULL WHERE cover_photo_id = ?", [$pid]);
            flash('Photo supprimée.');
        }
        redirect('admin/gallery_edit.php?id=' . $id);
    }

    if ($id && $action === 'set_cover') {
        $pid = (int)($_POST['photo_id'] ?? 0);
        q("UPDATE galleries SET cover_photo_id = ? WHERE id = ?", [$pid, $id]);
        flash('Photo de couverture définie.');
        redirect('admin/gallery_edit.php?id=' . $id);
    }

    if ($id && ($action === 'photo_up' || $action === 'photo_down')) {
        move_photo($id, (int)($_POST['photo_id'] ?? 0), $action === 'photo_up' ? 'up' : 'down');
        redirect('admin/gallery_edit.php?id=' . $id);
    }
}

function move_photo(int $galleryId, int $photoId, string $dir): void {
    $ids = array_column(qa("SELECT id FROM photos WHERE gallery_id = ? ORDER BY sort_order, id", [$galleryId]), 'id');
    $pos = array_search($photoId, $ids);
    if ($pos === false) return;
    $swap = $dir === 'up' ? $pos - 1 : $pos + 1;
    if ($swap < 0 || $swap >= count($ids)) return;
    [$ids[$pos], $ids[$swap]] = [$ids[$swap], $ids[$pos]];
    foreach ($ids as $o => $pid) q("UPDATE photos SET sort_order = ? WHERE id = ?", [$o + 1, $pid]);
}

$gallery = $id ? q1("SELECT * FROM galleries WHERE id = ?", [$id]) : null;
if ($id && !$gallery) { flash('Galerie introuvable.', 'error'); redirect('admin/galleries.php'); }
$categories = get_categories();
$photos = $id ? qa("SELECT * FROM photos WHERE gallery_id = ? ORDER BY sort_order, id", [$id]) : [];

$val = fn($k, $d = '') => e($gallery[$k] ?? $d);

admin_header($id ? 'Éditer : ' . $gallery['title'] : 'Nouvelle galerie', 'galleries');
?>
<a class="back" href="<?= url('admin/galleries.php') ?>">← Toutes les galeries</a>
<h1><?= $id ? e($gallery['title']) : 'Nouvelle galerie' ?></h1>
<p class="sub"><?= $id ? 'Modifiez les informations et gérez les photos.' : 'Renseignez les informations, puis ajoutez des photos.' ?></p>

<div class="card">
  <h2>Informations</h2>
  <form method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save_details">
    <?php if ($id): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>
    <div class="row">
      <div><label>Titre *</label><input type="text" name="title" value="<?= $val('title') ?>" required></div>
      <div><label>Catégorie</label>
        <select name="category_id">
          <option value="">— Aucune —</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>"<?= ($gallery['category_id'] ?? '') == $c['id'] ? ' selected' : '' ?>><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="row">
      <div><label>Sous-titre (ex. « Mariage — Saly, 2025 »)</label><input type="text" name="subtitle" value="<?= $val('subtitle') ?>"></div>
      <div><label>Identifiant d'URL (slug)</label><input type="text" name="slug" value="<?= $val('slug') ?>" placeholder="généré depuis le titre"></div>
    </div>
    <div class="row">
      <div><label>Lieu</label><input type="text" name="location" value="<?= $val('location') ?>"></div>
      <div><label>Année</label><input type="text" name="year" value="<?= $val('year') ?>"></div>
    </div>
    <label>Description</label>
    <textarea name="description"><?= $val('description') ?></textarea>
    <hr>
    <small class="hint">Référencement (facultatif — sinon généré automatiquement)</small>
    <label>Titre SEO</label><input type="text" name="seo_title" value="<?= $val('seo_title') ?>">
    <label>Description SEO</label><textarea name="seo_description" maxlength="300"><?= $val('seo_description') ?></textarea>
    <div class="check"><input type="checkbox" name="published" id="pub" <?= (!$id || $gallery['published']) ? 'checked' : '' ?>><label for="pub">Publiée (visible sur le site)</label></div>
    <div class="check"><input type="checkbox" name="featured" id="feat" <?= ($id && $gallery['featured']) ? 'checked' : '' ?>><label for="feat">Mettre en avant dans « Séries complètes » (accueil)</label></div>
    <div class="actions"><button class="btn btn--primary" type="submit">Enregistrer</button></div>
  </form>
</div>

<?php if ($id): ?>
<div class="card" style="margin-top:22px">
  <h2>Ajouter des photos</h2>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="upload_photos">
    <input type="hidden" name="id" value="<?= $id ?>">
    <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required>
    <p><small class="hint">Vous pouvez sélectionner plusieurs images à la fois (JPEG, PNG ou WebP). Les vignettes et grands formats sont générés automatiquement.</small></p>
    <div class="actions"><button class="btn btn--primary" type="submit">Téléverser</button></div>
  </form>
</div>

<div class="card" style="margin-top:22px">
  <h2><?= count($photos) ?> photo(s) dans cette galerie</h2>
  <?php if (!$photos): ?>
    <p class="muted">Aucune photo pour l'instant.</p>
  <?php else: ?>
  <form method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save_photos">
    <input type="hidden" name="id" value="<?= $id ?>">
    <div class="photos-grid">
      <?php foreach ($photos as $p): $isCover = ($gallery['cover_photo_id'] == $p['id']); ?>
        <div class="photo-item">
          <img src="<?= asset($p['file_thumb']) ?>" alt="">
          <div class="pbody">
            <input type="text" name="caption[<?= $p['id'] ?>]" value="<?= e($p['caption']) ?>" placeholder="Légende">
            <input type="text" name="alt[<?= $p['id'] ?>]" value="<?= e($p['alt']) ?>" placeholder="Texte alternatif (SEO)" style="margin-top:6px">
            <?php if ($isCover): ?><div class="prow"><span class="badge-cover">★ Couverture</span></div><?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="actions"><button class="btn btn--primary" type="submit">Enregistrer les légendes</button></div>
  </form>

  <hr>
  <p><small class="hint">Actions par photo :</small></p>
  <div class="photos-grid">
    <?php foreach ($photos as $p): $isCover = ($gallery['cover_photo_id'] == $p['id']); ?>
      <div class="photo-item">
        <img src="<?= asset($p['file_thumb']) ?>" alt="">
        <div class="pbody" style="display:flex;flex-direction:column;gap:6px">
          <div style="display:flex;gap:6px">
            <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="photo_id" value="<?= $p['id'] ?>"><input type="hidden" name="action" value="photo_up"><button class="btn btn--sm">↑</button></form>
            <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="photo_id" value="<?= $p['id'] ?>"><input type="hidden" name="action" value="photo_down"><button class="btn btn--sm">↓</button></form>
          </div>
          <?php if (!$isCover): ?>
            <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="photo_id" value="<?= $p['id'] ?>"><input type="hidden" name="action" value="set_cover"><button class="btn btn--sm" style="width:100%">Définir couverture</button></form>
          <?php else: ?><span class="badge-cover">★ Couverture</span><?php endif; ?>
          <form method="post" onsubmit="return confirm('Supprimer cette photo ?');"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="photo_id" value="<?= $p['id'] ?>"><input type="hidden" name="action" value="delete_photo"><button class="btn btn--sm btn--danger" style="width:100%">Supprimer</button></form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>
<?php admin_footer();
