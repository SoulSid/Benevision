<?php /** Mentions légales. */ ?>
<header class="page-head">
  <?php include __DIR__ . '/partials/hero_slider.php'; ?>
  <div class="container">
    <p class="kicker"><span class="kicker__line"></span>Informations</p>
    <h1 class="page-head__title">Mentions légales</h1>
  </div>
</header>
<section class="section section--tight">
  <?php hband(); ?>
  <div class="container prose">
    <?php $legal = setting('legal_body', ''); ?>
    <?php if ($legal): ?>
      <?php foreach (preg_split('/\n\s*\n/', trim($legal)) as $para): ?>
        <p><?= nl2br(e(trim($para))) ?></p>
      <?php endforeach; ?>
    <?php else: ?>
      <p><strong>Éditeur du site :</strong> <?= e(setting('site_name', SITE_NAME)) ?><?php if (setting('contact_email')): ?> — <a href="mailto:<?= e(setting('contact_email')) ?>"><?= e(setting('contact_email')) ?></a><?php endif; ?>.</p>
      <p><strong>Siège :</strong> <?= e(setting('address_city', 'Dakar')) ?>, <?= e(setting('address_country_name', 'Sénégal')) ?>.</p>
      <p><strong>Hébergement :</strong> à compléter dans l'espace d'administration (Réglages).</p>
      <p><strong>Propriété intellectuelle :</strong> l'ensemble des photographies présentes sur ce site est protégé et ne peut être reproduit sans autorisation écrite.</p>
      <p><strong>Données personnelles :</strong> les informations transmises via le formulaire de contact sont utilisées uniquement pour répondre à votre demande et ne sont jamais cédées à des tiers.</p>
    <?php endif; ?>
  </div>
</section>
