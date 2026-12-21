<?php
require dirname(__DIR__) . '/includes/bootstrap.php';

if (current_user()) redirect('admin/');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    if (attempt_login($user, $pass)) {
        redirect('admin/');
    }
    $error = 'Identifiant ou mot de passe incorrect.';
    usleep(400000); // léger ralentissement anti-bruteforce
}
?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Connexion — Admin Bene Vision</title>
<link rel="icon" type="image/svg+xml" href="<?= asset('assets/img/favicon.svg') ?>">
<link rel="stylesheet" href="<?= asset('assets/css/admin.css') ?>?v=1">
</head>
<body>
<div class="login-wrap">
  <div class="admin-top__brand" style="text-align:center;display:block;margin-bottom:24px">BENE<span style="color:#c9a37a">VISION</span></div>
  <div class="card">
    <h1 style="font-size:20px">Administration</h1>
    <p class="sub" style="margin-bottom:18px">Connectez-vous pour gérer le site.</p>
    <?php if ($error): ?><div class="flash flash--error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <label>Identifiant</label>
      <input type="text" name="username" autofocus required>
      <label>Mot de passe</label>
      <input type="password" name="password" required>
      <div class="actions"><button class="btn btn--primary" type="submit" style="width:100%;justify-content:center">Se connecter</button></div>
    </form>
  </div>
  <p style="text-align:center;margin-top:18px"><a href="<?= url() ?>">← Retour au site</a></p>
</div>
</body>
</html>
