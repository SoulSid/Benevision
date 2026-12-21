<?php
require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        if ($name !== '') {
            $slug = unique_slug($_POST['slug'] ?: $name, 'categories');
            $order = (int)qv("SELECT COALESCE(MAX(sort_order),0)+1 FROM categories");
            q("INSERT INTO categories (name, slug, sort_order) VALUES (?,?,?)", [$name, $slug, $order]);
            flash('Catégorie ajoutée.');
        }
    } elseif ($action === 'update') {
        $cid = (int)$_POST['id'];
        $name = trim($_POST['name'] ?? '');
        if ($cid && $name !== '') {
            $slug = unique_slug($_POST['slug'] ?: $name, 'categories', $cid);
            q("UPDATE categories SET name = ?, slug = ? WHERE id = ?", [$name, $slug, $cid]);
            flash('Catégorie mise à jour.');
        }
    } elseif ($action === 'delete') {
        $cid = (int)$_POST['id'];
        $used = (int)qv("SELECT COUNT(*) FROM galleries WHERE category_id = ?", [$cid]);
        if ($used > 0) {
            flash("Impossible de supprimer : {$used} galerie(s) utilisent cette catégorie.", 'error');
        } else {
            q("DELETE FROM categories WHERE id = ?", [$cid]);
            flash('Catégorie supprimée.');
        }
    }
    redirect('admin/categories.php');
}

$cats = qa("SELECT c.*, (SELECT COUNT(*) FROM galleries WHERE category_id = c.id) AS n FROM categories c ORDER BY sort_order, name");
admin_header('Catégories', 'categories');
?>
<h1>Catégories</h1>
<p class="sub">Elles alimentent les filtres du portfolio.</p>

<div class="card">
  <h2>Ajouter une catégorie</h2>
  <form method="post">
    <?= csrf_field() ?><input type="hidden" name="action" value="add">
    <div class="row">
      <div><label>Nom</label><input type="text" name="name" required></div>
      <div><label>Slug (facultatif)</label><input type="text" name="slug" placeholder="généré depuis le nom"></div>
    </div>
    <div class="actions"><button class="btn btn--primary">Ajouter</button></div>
  </form>
</div>

<div class="card" style="margin-top:20px">
  <h2>Catégories existantes</h2>
  <?php if (!$cats): ?><p class="muted">Aucune catégorie.</p><?php endif; ?>
  <?php foreach ($cats as $c): ?>
    <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;padding:12px 0;border-bottom:1px solid var(--line)">
      <form method="post" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;flex:1">
        <?= csrf_field() ?><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= $c['id'] ?>">
        <input type="text" name="name" value="<?= e($c['name']) ?>" style="max-width:220px">
        <input type="text" name="slug" value="<?= e($c['slug']) ?>" style="max-width:200px">
        <span class="muted"><?= (int)$c['n'] ?> galerie(s)</span>
        <button class="btn btn--sm btn--primary">Enregistrer</button>
      </form>
      <form method="post" onsubmit="return confirm('Supprimer cette catégorie ?');">
        <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $c['id'] ?>">
        <button class="btn btn--sm btn--danger">Suppr.</button>
      </form>
    </div>
  <?php endforeach; ?>
</div>
<?php admin_footer();
