<?php
require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($id && $action === 'read')     { q("UPDATE messages SET is_read = 1 WHERE id = ?", [$id]); }
    if ($id && $action === 'unread')   { q("UPDATE messages SET is_read = 0 WHERE id = ?", [$id]); }
    if ($id && $action === 'delete')   { q("DELETE FROM messages WHERE id = ?", [$id]); flash('Message supprimé.'); }
    redirect('admin/messages.php');
}

$messages = qa("SELECT * FROM messages ORDER BY created_at DESC");
admin_header('Messages', 'messages');
?>
<h1>Messages de contact</h1>
<p class="sub"><?= count($messages) ?> message(s) reçu(s).</p>

<?php if (!$messages): ?>
  <div class="card"><p class="muted">Aucun message pour l'instant. Les demandes envoyées via le formulaire de contact apparaîtront ici.</p></div>
<?php else: ?>
  <?php foreach ($messages as $m): ?>
    <div class="card" id="m<?= $m['id'] ?>" style="margin-bottom:14px;<?= $m['is_read'] ? 'opacity:.72' : 'border-color:var(--gold)' ?>">
      <div style="display:flex;justify-content:space-between;gap:14px;flex-wrap:wrap;align-items:flex-start">
        <div>
          <strong style="font-size:17px"><?= e($m['name']) ?></strong>
          <?= $m['is_read'] ? '' : '<span class="pill pill--on" style="margin-left:8px">Nouveau</span>' ?>
          <div class="muted" style="margin-top:4px">
            <a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a>
            <?php if ($m['phone']): ?> · <a href="tel:<?= e(preg_replace('/\s+/', '', $m['phone'])) ?>"><?= e($m['phone']) ?></a><?php endif; ?>
          </div>
        </div>
        <div class="muted" style="text-align:right;font-size:13px"><?= e(date('d/m/Y H:i', strtotime($m['created_at']))) ?></div>
      </div>
      <div style="margin-top:10px;display:flex;gap:18px;flex-wrap:wrap;font-size:14px" class="muted">
        <?php if ($m['event_type']): ?><span><strong>Prestation :</strong> <?= e($m['event_type']) ?></span><?php endif; ?>
        <?php if ($m['event_date']): ?><span><strong>Date :</strong> <?= e($m['event_date']) ?></span><?php endif; ?>
        <?php if ($m['location']): ?><span><strong>Lieu :</strong> <?= e($m['location']) ?></span><?php endif; ?>
      </div>
      <p style="margin-top:12px;white-space:pre-wrap"><?= e($m['message']) ?></p>
      <div class="actions" style="margin-top:14px">
        <?php if ($m['is_read']): ?>
          <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $m['id'] ?>"><input type="hidden" name="action" value="unread"><button class="btn btn--sm">Marquer non lu</button></form>
        <?php else: ?>
          <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $m['id'] ?>"><input type="hidden" name="action" value="read"><button class="btn btn--sm">Marquer lu</button></form>
        <?php endif; ?>
        <a class="btn btn--sm btn--primary" href="mailto:<?= e($m['email']) ?>?subject=<?= rawurlencode('Votre demande — ' . setting('site_name', SITE_NAME)) ?>">Répondre</a>
        <form method="post" class="inline" onsubmit="return confirm('Supprimer ce message ?');"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $m['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn--sm btn--danger">Supprimer</button></form>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>
<?php admin_footer();
