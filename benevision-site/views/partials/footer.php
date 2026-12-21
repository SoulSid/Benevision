<footer class="footer">
  <div class="container footer__row">
    <span>© <?= date('Y') ?> <?= e(setting('site_name', SITE_NAME)) ?> — <?= e(setting('address_city', 'Dakar')) ?>, <?= e(setting('address_country_name', 'Sénégal')) ?></span>
    <span class="footer__links">
      <?php if (setting('contact_email')): ?>
        <a href="mailto:<?= e(setting('contact_email')) ?>"><?= e(setting('contact_email')) ?></a>
      <?php endif; ?>
      <?php if (setting('social_instagram')): ?><a href="<?= e(setting('social_instagram')) ?>" rel="noopener" target="_blank">Instagram</a><?php endif; ?>
      <?php if (setting('social_tiktok')): ?><a href="<?= e(setting('social_tiktok')) ?>" rel="noopener" target="_blank">TikTok</a><?php endif; ?>
      <a href="<?= url('mentions-legales') ?>">Mentions légales</a>
    </span>
  </div>
</footer>
