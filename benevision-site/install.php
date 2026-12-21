<?php
/**
 * Installateur guidé — Bene Vision.
 * Crée includes/config.php, la base de données, le compte admin
 * et importe les photos de démarrage (uploads/seed).
 * À SUPPRIMER une fois l'installation terminée.
 */
session_start();
error_reporting(E_ALL);
ini_set('display_errors', '1');

$CONFIG_PATH = __DIR__ . '/includes/config.php';
$already = is_file($CONFIG_PATH);

$errors = [];
$done = false;

// Valeurs par défaut
$guessBase = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$f = [
    'db_host' => 'localhost',
    'db_name' => 'benevision',
    'db_user' => 'root',
    'db_pass' => '',
    'base_path' => $guessBase,
    'site_name' => 'Bene Vision',
    'contact_email' => 'contact@benevision.sn',
    'admin_user' => 'admin',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($f as $k => $_) { $f[$k] = trim($_POST[$k] ?? $f[$k]); }
    $adminPass  = $_POST['admin_pass'] ?? '';
    $adminPass2 = $_POST['admin_pass2'] ?? '';

    if ($f['db_name'] === '' || $f['db_user'] === '') $errors[] = "Nom de base et utilisateur MySQL sont requis.";
    if ($f['admin_user'] === '') $errors[] = "Choisissez un identifiant admin.";
    if (strlen($adminPass) < 6) $errors[] = "Le mot de passe admin doit faire au moins 6 caractères.";
    if ($adminPass !== $adminPass2) $errors[] = "Les deux mots de passe ne correspondent pas.";

    $pdo = null;
    if (!$errors) {
        try {
            $pdo = new PDO("mysql:host={$f['db_host']};charset=utf8mb4", $f['db_user'], $f['db_pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$f['db_name']}` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `{$f['db_name']}`");
        } catch (PDOException $e) {
            $errors[] = "Connexion MySQL impossible : " . $e->getMessage();
        }
    }

    if (!$errors && $pdo) {
        try {
            // 1) Schéma
            $sql = file_get_contents(__DIR__ . '/sql/schema.sql');
            foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) {
                if (stripos($stmt, 'CREATE') === 0 || stripos($stmt, 'SET') === 0) {
                    $pdo->exec($stmt);
                }
            }

            // 2) Compte admin (upsert)
            $hash = password_hash($adminPass, PASSWORD_DEFAULT);
            $st = $pdo->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)
                                 ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)");
            $st->execute([$f['admin_user'], $hash]);

            // 3) Données de démarrage (seulement si vide)
            $hasCats = (int)$pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
            if ($hasCats === 0) {
                seed_content($pdo);
            }

            // 4) Écriture du config.php
            $secret = bin2hex(random_bytes(24));
            write_config($CONFIG_PATH, $f, $secret);

            $done = true;
        } catch (Throwable $e) {
            $errors[] = "Erreur pendant l'installation : " . $e->getMessage();
        }
    }
}

/* ------------------------------------------------------------------ */
function write_config(string $path, array $f, string $secret): void {
    $esc = fn($v) => str_replace("'", "\\'", $v);
    $c = "<?php\n";
    $c .= "define('DB_HOST', '{$esc($f['db_host'])}');\n";
    $c .= "define('DB_NAME', '{$esc($f['db_name'])}');\n";
    $c .= "define('DB_USER', '{$esc($f['db_user'])}');\n";
    $c .= "define('DB_PASS', '{$esc($f['db_pass'])}');\n";
    $c .= "define('DB_CHARSET', 'utf8mb4');\n";
    $c .= "define('BASE_PATH', '{$esc($f['base_path'])}');\n";
    $c .= "define('SITE_NAME', '{$esc($f['site_name'])}');\n";
    $c .= "define('SITE_TAGLINE', 'Photographe & studio créatif — Dakar');\n";
    $c .= "define('APP_SECRET', '{$secret}');\n";
    $c .= "date_default_timezone_set('Africa/Dakar');\n";
    $c .= "define('APP_ENV', 'prod');\n";
    if (file_put_contents($path, $c) === false) {
        throw new RuntimeException("Impossible d'écrire includes/config.php (vérifiez les permissions du dossier).");
    }
}

function seed_content(PDO $pdo): void {
    // Catégories
    $cats = [
        ['Mariage', 'mariage'], ['Portrait', 'portrait'], ['Événementiel', 'evenementiel'],
        ['Publicité', 'publicite'], ['Studio', 'studio'], ['Street', 'street'], ['Bureau', 'bureau'],
    ];
    $catId = [];
    $sc = $pdo->prepare("INSERT INTO categories (name, slug, sort_order) VALUES (?, ?, ?)");
    foreach ($cats as $i => $c) { $sc->execute([$c[0], $c[1], $i + 1]); $catId[$c[1]] = (int)$pdo->lastInsertId(); }

    // Galeries : [cat_slug, code, title, gallery_slug, subtitle, location, year, featured, [captions...]]
    $galleries = [
        ['mariage', 'mari', 'Aïcha & Moussa', 'aicha-moussa', 'Mariage — Saly, 2025', 'Saly, Sénégal', '2025', 1,
            ['Aïcha & Moussa', 'Le premier regard', 'Sabar & youyous'],
            "Deux jours de célébration entre tradition et émotion, du henné au grand bal."],
        ['portrait', 'port', 'Héritage', 'heritage', 'Série personnelle — Dakar, 2024', 'Dakar', '2024', 1,
            ['Série Héritage', 'Lumière du soir', 'Studio — corporate'],
            "Une série de portraits sur la transmission et la fierté des visages de Dakar."],
        ['evenementiel', 'even', 'Sommet Tech Dakar', 'sommet-tech-dakar', 'Événementiel — 2025', 'Dakar', '2025', 0,
            ['Sommet Tech Dakar', 'Festival Nio Far', 'Lancement Teranga'],
            "Couverture complète d'un événement professionnel, de la scène aux coulisses."],
        ['publicite', 'publ', 'Maison Kaay', 'maison-kaay', 'Campagne — 2026', 'Dakar', '2026', 1,
            ['Maison Kaay', 'Campagne Baobab', 'Packshot — Sénégal Café'],
            "Direction artistique, photo et vidéo pour le lancement d'une marque locale."],
        ['studio', 'stud', 'Au studio', 'au-studio', 'Studio — Dakar', 'Dakar', '', 0,
            ['Fond papier — Awa', 'Lumière dure', 'Clair-obscur'],
            "Travail de lumière en studio : portraits, packshots et recherches graphiques."],
        ['street', 'stre', 'Dakar, à hauteur de rue', 'street-dakar', 'Street — Dakar', 'Dakar', '', 0,
            ['Médina, 18 h', 'Corniche ouest', 'Marché Sandaga'],
            "La ville au naturel, entre lumière dorée et scènes du quotidien."],
        ['bureau', 'bure', 'En entreprise', 'en-entreprise', 'Corporate — Dakar', 'Dakar', '', 0,
            ['Équipe — open space', 'Portraits corporate', 'Réunion, lumière naturelle'],
            "Portraits d'équipe et reportage corporate dans les locaux de nos clients."],
    ];

    $ig = $pdo->prepare("INSERT INTO galleries
        (category_id, title, slug, subtitle, description, location, year, featured, published, sort_order, created_at)
        VALUES (?,?,?,?,?,?,?,?,1,?,NOW())");
    $ip = $pdo->prepare("INSERT INTO photos
        (gallery_id, file_thumb, file_full, caption, alt, width, height, sort_order)
        VALUES (?,?,?,?,?,?,?,?)");
    $upd = $pdo->prepare("UPDATE galleries SET cover_photo_id = ? WHERE id = ?");

    foreach ($galleries as $order => $g) {
        [$catSlug, $code, $title, $gslug, $subtitle, $loc, $year, $featured, $caps, $desc] = $g;
        $ig->execute([$catId[$catSlug], $title, $gslug, $subtitle, $desc, $loc, $year, $featured, $order + 1]);
        $gid = (int)$pdo->lastInsertId();
        $firstPhoto = null;
        foreach ($caps as $i => $cap) {
            $thumb = "uploads/seed/{$code}_{$i}_t.jpg";
            $full  = "uploads/seed/{$code}_{$i}_f.jpg";
            $alt = $cap . ' — ' . $title . ', ' . ($loc ?: 'Dakar');
            $ip->execute([$gid, $thumb, $full, $cap, $alt, 850, 1275, $i]);
            if ($firstPhoto === null) $firstPhoto = (int)$pdo->lastInsertId();
        }
        if ($firstPhoto) $upd->execute([$firstPhoto, $gid]);
    }

    // Tarifs
    $packs = [
        ['Formule Mariage', 'Mariage', 'À partir de 450 000 FCFA',
            "Une journée entière à vos côtés, du préparatif au bal.",
            "Couverture jusqu'à 10 h\n300+ photos retouchées\nGalerie privée en ligne\nUn photographe + assistant\nLivraison sous 3 semaines", 1, 1],
        ['Séance Portrait', 'Portrait', 'À partir de 75 000 FCFA',
            "En studio ou en extérieur, pour vous, votre famille ou votre marque personnelle.",
            "1 h 30 de prise de vue\n20 photos retouchées\n2 tenues\nConseils pose & lumière\nLivraison sous 1 semaine", 0, 2],
        ['Événementiel & Corporate', 'Événementiel', 'À partir de 150 000 FCFA',
            "Conférences, lancements, portraits d'équipe et reportages d'entreprise.",
            "Demi-journée ou journée\nPhotos livrées en 48–72 h\nDroits d'usage inclus\nOption vidéo & drone\nDevis sur mesure", 0, 3],
    ];
    $ipp = $pdo->prepare("INSERT INTO pricing_packages
        (title, category, price_label, description, features, featured, published, sort_order)
        VALUES (?,?,?,?,?,?,1,?)");
    foreach ($packs as $i => $p) {
        $ipp->execute([$p[0], $p[1], $p[2], $p[3], $p[4], $p[5], $i + 1]);
    }

    // Réglages
    $settings = [
        'site_name' => 'Bene Vision',
        'site_tagline' => 'Photographe & studio créatif — Dakar',
        'meta_description' => 'Bene Vision, studio de photographie à Dakar : mariages, portraits, événementiel et campagnes publicitaires. Devis personnalisé sous 48 h.',
        'og_image' => 'assets/img/og-default.jpg',
        'contact_email' => 'contact@benevision.sn',
        'contact_phone' => '+221 77 000 00 00',
        'contact_hours' => 'Disponibles du lundi au samedi, 9 h – 19 h.',
        'address_city' => 'Dakar',
        'address_country' => 'SN',
        'address_country_name' => 'Sénégal',
        'price_range' => '€€',
        'social_instagram' => '',
        'social_tiktok' => '',
        'social_facebook' => '',
        'home_kicker' => 'Studio photo — Dakar, Sénégal',
        'home_title' => "L'instant,\nsublimé",
        'home_subtitle' => "Mariages, portraits, événements et campagnes. Nous transformons vos moments en images qui durent.",
        'home_hero_image' => 'uploads/seed/hero_f.jpg',
        'home_hero_alt' => 'Portrait aux couleurs du Sénégal — studio Bene Vision, Dakar',
        'studio_title' => 'Bene Vision, en quelques mots',
        'studio_intro' => "Un studio de photographie basé à Dakar, animé par l'envie de raconter des histoires justes et lumineuses.",
        'studio_body' => "Depuis nos débuts, nous accompagnons des mariés, des familles, des marques et des institutions dans la mise en image de leurs moments importants.\n\nNotre approche : une lumière soignée, une direction discrète et un rendu intemporel. Nous livrons des images retouchées avec goût, prêtes à être imprimées comme partagées.",
        'stat_years' => '7+',
        'stat_projects' => '250+',
        'stat_delay' => '48 h',
        'tarifs_intro' => "Chaque projet est unique. Voici nos formules de départ ; nous ajustons ensemble selon votre date, votre lieu et vos envies.",
        'tarifs_note' => "Frais de déplacement hors de Dakar et prestations sur mesure (film, album, tirages) sur devis.",
    ];
    $iss = $pdo->prepare("INSERT INTO settings (skey, svalue) VALUES (?, ?)
                          ON DUPLICATE KEY UPDATE svalue = VALUES(svalue)");
    foreach ($settings as $k => $v) { $iss->execute([$k, $v]); }
}

$baseUrl = rtrim($f['base_path'], '/');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Installation — Bene Vision</title>
<style>
  body { background:#0d0d0d; color:#f5f3ef; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif; margin:0; padding:40px 20px; line-height:1.6; }
  .box { max-width:620px; margin:0 auto; background:#141312; border:1px solid rgba(245,243,239,.14); border-radius:12px; padding:36px; }
  h1 { font-size:26px; margin:0 0 6px; }
  p.lead { color:#a5a29c; margin:0 0 24px; }
  label { display:block; font-size:13px; letter-spacing:.04em; color:#a5a29c; margin:14px 0 6px; text-transform:uppercase; }
  input { width:100%; padding:12px 14px; border-radius:8px; border:1px solid rgba(245,243,239,.22); background:#0d0d0d; color:#f5f3ef; font-size:15px; box-sizing:border-box; }
  .row { display:flex; gap:14px; } .row > div { flex:1; }
  button { margin-top:24px; width:100%; padding:15px; border-radius:999px; border:0; background:#c9a37a; color:#0d0d0d; font-weight:700; letter-spacing:.1em; text-transform:uppercase; cursor:pointer; font-size:13px; }
  .err { background:rgba(224,115,106,.14); border:1px solid #e0736a; border-radius:8px; padding:14px 16px; margin-bottom:20px; }
  .ok { background:rgba(201,163,122,.14); border:1px solid #c9a37a; border-radius:8px; padding:20px; }
  a { color:#c9a37a; }
  code { background:#0d0d0d; padding:2px 7px; border-radius:5px; font-size:13px; }
  .hint { font-size:12px; color:#6f6c66; margin-top:4px; }
</style>
</head>
<body>
<div class="box">
<?php if ($done): ?>
  <h1>✓ Installation réussie</h1>
  <div class="ok">
    <p>Votre site est prêt et vos galeries de démarrage sont importées.</p>
    <p style="margin:14px 0 0"><strong>⚠️ Important :</strong> supprimez maintenant le fichier <code>install.php</code> du serveur pour des raisons de sécurité.</p>
  </div>
  <p style="margin-top:22px">
    → <a href="<?= htmlspecialchars($baseUrl) ?>/">Voir le site</a><br>
    → <a href="<?= htmlspecialchars($baseUrl) ?>/admin/">Accéder à l'administration</a>
  </p>
<?php elseif ($already && $_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
  <h1>Déjà installé</h1>
  <p class="lead">Un fichier <code>includes/config.php</code> existe déjà.</p>
  <p>→ <a href="<?= htmlspecialchars($baseUrl) ?>/admin/">Aller à l'administration</a></p>
  <p class="hint">Pour réinstaller, supprimez <code>includes/config.php</code> puis rechargez cette page. Pensez à supprimer <code>install.php</code> une fois terminé.</p>
<?php else: ?>
  <h1>Installation de Bene Vision</h1>
  <p class="lead">Renseignez vos informations d'hébergement et créez votre compte administrateur.</p>
  <?php foreach ($errors as $er): ?><div class="err"><?= htmlspecialchars($er) ?></div><?php endforeach; ?>
  <form method="post">
    <strong>Base de données MySQL</strong>
    <div class="row">
      <div><label>Hôte</label><input name="db_host" value="<?= htmlspecialchars($f['db_host']) ?>"></div>
      <div><label>Nom de la base</label><input name="db_name" value="<?= htmlspecialchars($f['db_name']) ?>"></div>
    </div>
    <div class="row">
      <div><label>Utilisateur</label><input name="db_user" value="<?= htmlspecialchars($f['db_user']) ?>"></div>
      <div><label>Mot de passe</label><input name="db_pass" type="password" value="<?= htmlspecialchars($f['db_pass']) ?>"></div>
    </div>
    <label>Chemin de base (vide si à la racine du domaine)</label>
    <input name="base_path" value="<?= htmlspecialchars($f['base_path']) ?>">
    <div class="hint">Ex. laisser vide pour <code>https://benevision.sn/</code>, ou <code>/sous-dossier</code>.</div>

    <div style="margin-top:22px"><strong>Site & compte admin</strong></div>
    <div class="row">
      <div><label>Nom du site</label><input name="site_name" value="<?= htmlspecialchars($f['site_name']) ?>"></div>
      <div><label>E-mail de contact</label><input name="contact_email" value="<?= htmlspecialchars($f['contact_email']) ?>"></div>
    </div>
    <label>Identifiant admin</label>
    <input name="admin_user" value="<?= htmlspecialchars($f['admin_user']) ?>">
    <div class="row">
      <div><label>Mot de passe admin</label><input name="admin_pass" type="password"></div>
      <div><label>Confirmer</label><input name="admin_pass2" type="password"></div>
    </div>
    <button type="submit">Installer le site</button>
  </form>
<?php endif; ?>
</div>
</body>
</html>
