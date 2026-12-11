<?php
/**
 * includes/footer.php
 * --------------------------------------------------------------------------
 * The site footer, then the scripts, then closes </body></html>.
 * Owner: Member 1 only.
 *
 * Needs (set by the page): $base
 * Optional:                $is_logged_in
 *                          $page_scripts  extra JS files from /js, in the
 *                          order they must run, e.g.
 *                          ['child-form.js']
 */

$base          = $base ?? '';
$is_logged_in  = $is_logged_in ?? false;
$page_scripts  = $page_scripts ?? [];
?>
<footer class="footer">
  <div class="container">

    <div class="footer__grid">
      <div>
        <p class="footer__brand">ROOT &amp; RISE</p>
        <p class="footer__tagline">جذور قوية، مستقبل أجمل.</p>
      </div>

      <nav aria-labelledby="footer-explore">
        <h2 class="footer__title" id="footer-explore">استكشفي الموقع</h2>
        <ul class="footer__list">
          <li><a class="footer__link" href="<?= e($base) ?>pages/library.php">مكتبة المقالات</a></li>
          <li><a class="footer__link" href="<?= e($base) ?>pages/situations.php">الإرشاد حسب الموقف</a></li>
          <li><a class="footer__link" href="<?= e($base) ?>pages/about.php">عن الموقع ومصادرنا</a></li>
        </ul>
      </nav>

      <nav aria-labelledby="footer-account">
        <h2 class="footer__title" id="footer-account">حسابك</h2>
        <ul class="footer__list">
<?php if ($is_logged_in): ?>
          <li><a class="footer__link" href="<?= e($base) ?>pages/dashboard.php">الرئيسية</a></li>
          <li><a class="footer__link" href="<?= e($base) ?>pages/health.php">صحتك</a></li>
          <li><a class="footer__link" href="<?= e($base) ?>pages/saved.php">المحفوظات</a></li>
<?php else: ?>
          <li><a class="footer__link" href="<?= e($base) ?>pages/login.php">تسجيل الدخول</a></li>
          <li><a class="footer__link" href="<?= e($base) ?>pages/register.php">إنشاء حساب</a></li>
<?php endif; ?>
        </ul>
      </nav>
    </div>

    <div class="footer__bottom">
      <p>محتوى الموقع إرشاد عام ولا يغني عن استشارة الطبيب. للطوارئ اتصلي بالإسعاف: 123</p>
      <p>&copy; <?= e(date('Y')) ?> ROOT &amp; RISE. جميع الحقوق محفوظة.</p>
    </div>

  </div>
</footer>

<!-- Scripts: shared first, then this page's own -->
<script src="<?= e($base) ?>js/main.js" defer></script>
<?php foreach ($page_scripts as $script_file): ?>
<script src="<?= e($base . 'js/' . $script_file) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
