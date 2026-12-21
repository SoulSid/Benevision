<?php
require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $pid = (int)($_POST['id'] ?? 0);
        $data = [
            'title'       => trim($_POST['title'] ?? ''),
            'category'    => trim($_POST['category'] ?? ''),
            'price_label' => trim($_POST['price_label'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'features'    => trim($_POST['features'] ?? ''),
            'featured'    => isset($_POST['featured']) ? 1 : 0,
            'published'   => isset($_POST['published']) ? 1 : 0,
        ];
        if ($data['title'] === '') { flash('Le titre est requis.', 'error'); redirect('admin/pricing.php'); }
        if ($pid) {
            q("UPDATE pricing_packages SET title=?,category=?,price_label=?,description=?,features=?,featured=?,published=? WHERE id=?",
              [$data['title'],$data['category'],$data['price_label'],$data['description'],$data['features'],$data['featured'],$data['published'],$pid]);
            flash('Formule enregistrée.');
        } else {
            $order = (int)qv("SELECT COALESCE(MAX(sort_order),0)+1 FROM pricing_packages");
            q("INSERT INTO pricing_packages (title,category,price_label,description,features,featured,published,sort_order) VALUES (?,?,?,?,?,?,?,?)",
              [$data['title'],$data['category'],$data['price_label'],$data['description'],$data['features'],$data['featured'],$data['published'],$order]);
            flash('Formule ajoutée.');
        }
    } elseif ($action === 'delete') {
        q("DELETE FROM pricing_packages WHERE id = ?", [(int)$_POST['id']]);
        flash('Formule supprimée.');
    }
    redirect('admin/pricing.php');
}

$packs = qa("SELECT * FROM pricing_packages ORDER BY sort_order, id");
admin_header('Tarifs', 'pricing');

function pack_form($p = null) {
    $v = fn($k) => e($p[$k] ?? '');
    $uid = $p['id'] ?? 'new';
    ?>
  <div class="card" style="margin-bottom:16px">
    <form method="post">
      <?= csrf_field() ?><input type="hidden" name="action" value="save">
      <?php if ($p): ?><input type="hidden" name="id" value="<?= $p['id'] ?>"><?php endif; ?>
      <div class="row">
        <div><label>Titre *</label><input type="text" name="title" value="<?= $v('title') ?>" required></div>
        <div><label>Catégorie / étiquette</label><input type="text" name="category" value="<?= $v('category') ?>"></div>
        <div><label>Prix affiché</label><input type="text" name="price_label" value="<?= $v('price_label') ?>" placeholder="À partir de 75 000 FCFA"></div>
      </div>
      <label>Description courte</label><input type="text" name="description" value="<?= $v('description') ?>">
      <label>Ce qui est inclus (une ligne par élément)</label>
      <textarea name="features" rows="5"><?= $v('features') ?></textarea>
      <div style="display:flex;gap:24px;flex-wrap:wrap">
        <div class="check"><input type="checkbox" name="published" id="pub<?= $uid ?>" <?= (!$p || $p['published']) ? 'checked' : '' ?>><label for="pub<?= $uid ?>">Publiée</label></div>
        <div class="check"><input type="checkbox" name="featured" id="feat<?= $uid ?>" <?= ($p && $p['featured']) ? 'checked' : '' ?>><label for="feat<?= $uid ?>">Mise en avant (« Le plus demandé »)</label></div>
      </div>
      <div class="actions"><button class="btn btn--primary"><?= $p ? 'Enregistrer' : 'Ajouter la formule' ?></button></div>
    </form>
    <?php if ($p): ?>
    <form method="post" onsubmit="return confirm('Supprimer cette formule ?');" style="margin-top:10px">
      <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>">
      <button class="btn btn--danger btn--sm">Supprimer cette formule</button>
    </form>
    <?php endif; ?>
  </div>
<?php
}
?>
<h1>Tarifs</h1>
<p class="sub">Gérez les formules affichées sur la page Tarifs.</p>

<h2 style="font-size:16px;margin-top:24px">Ajouter une formule</h2>
<?php pack_form(null); ?>

<h2 style="font-size:16px;margin-top:24px"><?= count($packs) ?> formule(s)</h2>
<?php foreach ($packs as $p) pack_form($p); ?>
<?php admin_footer();
