<?php
/** Page Contact. Variables : $errors, $sent, $old */
// Lien WhatsApp : numéro des réglages réduit aux chiffres (format international, sans +, ni espaces)
$waNumber = preg_replace('/\D+/', '', (string)setting('contact_phone'));
$waText   = 'Bonjour ' . setting('site_name', SITE_NAME) . ', je souhaite des informations sur une prestation photo.';
$waLink   = $waNumber ? 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waText) : '';
?>
<header class="page-head">
  <?php include __DIR__ . '/partials/hero_slider.php'; ?>
  <div class="container">
    <p class="kicker"><span class="kicker__line"></span>Contact</p>
    <h1 class="page-head__title">Parlons de<br>votre projet</h1>
    <p class="page-head__sub">Dites-nous la date, le lieu et ce que vous imaginez. Nous revenons vers vous sous 48 h avec une proposition.</p>
  </div>
</header>

<section class="section section--tight">
  <?php hband(); ?>
  <div class="container contact">
    <div class="contact__form-wrap">
      <?php if ($sent): ?>
        <div class="alert alert--success">
          <strong>Merci, votre message est bien parti !</strong>
          <p>Nous vous répondons dans les meilleurs délais.</p>
        </div>
      <?php endif; ?>

      <form method="post" action="<?= url('contact') ?>" class="form" novalidate>
        <?= csrf_field() ?>
        <div class="form__hp"><label>Ne pas remplir <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

        <div class="form__grid">
          <label class="field">
            <span class="field__label">Nom *</span>
            <input type="text" name="name" value="<?= e($old['name']) ?>" required>
            <?php if (!empty($errors['name'])): ?><span class="field__err"><?= e($errors['name']) ?></span><?php endif; ?>
          </label>
          <label class="field">
            <span class="field__label">E-mail *</span>
            <input type="email" name="email" value="<?= e($old['email']) ?>" required>
            <?php if (!empty($errors['email'])): ?><span class="field__err"><?= e($errors['email']) ?></span><?php endif; ?>
          </label>
          <label class="field">
            <span class="field__label">Téléphone</span>
            <input type="tel" name="phone" value="<?= e($old['phone']) ?>">
          </label>
          <label class="field">
            <span class="field__label">Type de prestation</span>
            <select name="event_type">
              <?php
                $types = ['', 'Mariage', 'Portrait', 'Événementiel', 'Publicité', 'Studio', 'Autre'];
                foreach ($types as $t):
              ?>
                <option value="<?= e($t) ?>"<?= $old['event_type'] === $t ? ' selected' : '' ?>><?= $t === '' ? '— Choisir —' : e($t) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label class="field">
            <span class="field__label">Date souhaitée</span>
            <input type="text" name="event_date" value="<?= e($old['event_date']) ?>" placeholder="ex. 14 juin 2026">
          </label>
          <label class="field">
            <span class="field__label">Lieu</span>
            <input type="text" name="location" value="<?= e($old['location']) ?>" placeholder="ex. Saly, Sénégal">
          </label>
        </div>
        <label class="field">
          <span class="field__label">Votre projet *</span>
          <textarea name="message" rows="6" required><?= e($old['message']) ?></textarea>
          <?php if (!empty($errors['message'])): ?><span class="field__err"><?= e($errors['message']) ?></span><?php endif; ?>
        </label>
        <div class="form__actions">
          <button type="submit" class="btn btn--solid">Envoyer la demande</button>
          <?php if ($waLink): ?>
          <a class="btn btn--wa" href="<?= e($waLink) ?>" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.2 4.79 1.2h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2zm0 18.13c-1.52 0-3.01-.41-4.3-1.18l-.31-.18-3.12.82.83-3.04-.2-.31a8.23 8.23 0 0 1-1.26-4.35c0-4.54 3.7-8.24 8.25-8.24 2.2 0 4.27.86 5.82 2.42a8.18 8.18 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.16.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.14.16-.25.25-.42.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.4-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.23.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.24 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.14-1.18-.06-.11-.22-.17-.47-.29z"/></svg>
            Via WhatsApp
          </a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <aside class="contact__aside">
      <h2 class="contact__aside-title">Coordonnées</h2>
      <ul class="contact__list">
        <?php if (setting('contact_email')): ?><li><span>E-mail</span><a href="mailto:<?= e(setting('contact_email')) ?>"><?= e(setting('contact_email')) ?></a></li><?php endif; ?>
        <?php if (setting('contact_phone')): ?><li><span>Téléphone</span><a href="tel:<?= e(preg_replace('/\s+/', '', setting('contact_phone'))) ?>"><?= e(setting('contact_phone')) ?></a></li><?php endif; ?>
        <?php if ($waLink): ?><li><span>WhatsApp</span><a href="<?= e($waLink) ?>" target="_blank" rel="noopener">Ouvrir la discussion</a></li><?php endif; ?>
        <li><span>Studio</span><?= e(setting('address_city', 'Dakar')) ?>, <?= e(setting('address_country_name', 'Sénégal')) ?></li>
        <?php if (setting('social_instagram') || setting('social_tiktok')): ?>
          <li><span>Réseaux</span>
            <?php if (setting('social_instagram')): ?><a href="<?= e(setting('social_instagram')) ?>" target="_blank" rel="noopener">Instagram</a><?php endif; ?>
            <?php if (setting('social_tiktok')): ?><a href="<?= e(setting('social_tiktok')) ?>" target="_blank" rel="noopener">TikTok</a><?php endif; ?>
          </li>
        <?php endif; ?>
      </ul>
      <p class="contact__hours"><?= e(setting('contact_hours', 'Disponibles du lundi au samedi, 9 h – 19 h.')) ?></p>
    </aside>
  </div>
</section>
