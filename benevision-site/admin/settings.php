<?php
require __DIR__ . '/inc/init.php';
require __DIR__ . '/inc/layout.php';

// Champs de réglages : clé => [libellé, type(text|textarea)]
$FIELDS = [
    'Identité du site' => [
        'site_name' => ['Nom du site', 'text'],
        'site_tagline' => ['Slogan', 'text'],
        'meta_description' => ['Description SEO (page d\'accueil)', 'textarea'],
        'og_image' => ['Image de partage (chemin, ex. assets/img/og-default.jpg)', 'text'],
    ],
    'Coordonnées' => [
        'contact_email' => ['E-mail de contact', 'text'],
        'contact_phone' => ['Téléphone', 'text'],
        'contact_hours' => ['Disponibilités', 'text'],
        'address_city' => ['Ville', 'text'],
        'address_country_name' => ['Pays (nom)', 'text'],
        'address_country' => ['Pays (code ISO, ex. SN)', 'text'],
    ],
    'Réseaux sociaux' => [
        'social_instagram' => ['Instagram (URL)', 'text'],
        'social_tiktok' => ['TikTok (URL)', 'text'],
        'social_facebook' => ['Facebook (URL)', 'text'],
    ],
    'Page d\'accueil' => [
        'home_kicker' => ['Sur-titre', 'text'],
        'home_title' => ['Titre principal (retour à la ligne autorisé)', 'textarea'],
        'home_subtitle' => ['Sous-titre', 'textarea'],
        'home_hero_image' => ['Image du hero (chemin, ex. uploads/seed/mari_0_f.jpg)', 'text'],
        'home_hero_alt' => ['Image du hero — texte alternatif (SEO)', 'text'],
    ],
    'Le studio' => [
        'studio_title' => ['Titre', 'text'],
        'studio_intro' => ['Introduction', 'textarea'],
        'studio_body' => ['Texte (séparez les paragraphes par une ligne vide)', 'textarea'],
        'stat_years' => ['Chiffre — années', 'text'],
        'stat_projects' => ['Chiffre — projets', 'text'],
        'stat_delay' => ['Chiffre — délai', 'text'],
    ],
    'Tarifs' => [
        'tarifs_intro' => ['Introduction', 'textarea'],
        'tarifs_note' => ['Note de bas de page', 'textarea'],
    ],
    'Mentions légales' => [
        'legal_body' => ['Texte des mentions légales (laisser vide pour le texte par défaut)', 'textarea'],
    ],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? 'save_settings';

    if ($action === 'save_settings') {
        foreach ($FIELDS as $group) {
            foreach ($group as $key => $meta) {
                if (isset($_POST[$key])) set_setting($key, trim($_POST[$key]));
            }
        }
        flash('Réglages enregistrés.');
        redirect('admin/settings.php');
    }

    if ($action === 'change_password') {
        $cur = $_POST['current'] ?? '';
        $new = $_POST['new'] ?? '';
        $new2 = $_POST['new2'] ?? '';
        $u = q1("SELECT * FROM users WHERE id = ?", [current_user()['id']]);
        if (!$u || !password_verify($cur, $u['password_hash'])) {
            flash('Mot de passe actuel incorrect.', 'error');
        } elseif (strlen($new) < 6) {
            flash('Le nouveau mot de passe doit faire au moins 6 caractères.', 'error');
        } elseif ($new !== $new2) {
            flash('Les deux nouveaux mots de passe ne correspondent pas.', 'error');
        } else {
            q("UPDATE users SET password_hash = ? WHERE id = ?", [password_hash($new, PASSWORD_DEFAULT), $u['id']]);
            flash('Mot de passe modifié.');
        }
        redirect('admin/settings.php');
    }
}

admin_header('Réglages', 'settings');
?>
<h1>Réglages</h1>
<p class="sub">Textes, coordonnées et contenus du site — modifiables sans toucher au code.</p>

<form method="post">
  <?= csrf_field() ?><input type="hidden" name="action" value="save_settings">
  <?php foreach ($FIELDS as $group => $fields): ?>
    <div class="card" style="margin-bottom:18px">
      <h2><?= e($group) ?></h2>
      <?php foreach ($fields as $key => $meta): [$label, $type] = $meta; ?>
        <label for="<?= $key ?>"><?= e($label) ?></label>
        <?php if ($type === 'textarea'): ?>
          <textarea id="<?= $key ?>" name="<?= $key ?>" rows="3"><?= e(setting($key)) ?></textarea>
        <?php else: ?>
          <input type="text" id="<?= $key ?>" name="<?= $key ?>" value="<?= e(setting($key)) ?>">
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
  <div class="actions"><button class="btn btn--primary">Enregistrer tous les réglages</button></div>
</form>

<div class="card" style="margin-top:28px">
  <h2>Changer le mot de passe admin</h2>
  <form method="post">
    <?= csrf_field() ?><input type="hidden" name="action" value="change_password">
    <div class="row">
      <div><label>Mot de passe actuel</label><input type="password" name="current" required></div>
      <div><label>Nouveau</label><input type="password" name="new" required></div>
      <div><label>Confirmer</label><input type="password" name="new2" required></div>
    </div>
    <div class="actions"><button class="btn">Mettre à jour le mot de passe</button></div>
  </form>
</div>
<?php admin_footer();
