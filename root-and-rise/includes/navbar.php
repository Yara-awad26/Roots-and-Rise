<?php
$nav_links = [
    [
        'label' => 'الرئيسية',
        'href'  => $is_logged_in ? 'pages/dashboard.php' : 'index.php',
        'match' => $is_logged_in
            ? ['dashboard.php', 'child.php', 'child-form.php', 'vaccinations.php', 'growth.php', 'medical-report.php']
            : ['index.php'],
    ],
    [
        'label' => 'المكتبة',
        'href'  => 'pages/library.php',
        'match' => ['library.php', 'article.php'],
    ],
    [
        'label' => 'الإرشاد حسب الموقف',
        'href'  => 'pages/situations.php',
        'match' => ['situations.php', 'guidance.php'],
    ],
];

if ($is_logged_in) {
    $nav_links[] = [
        'label' => 'المحفوظات',
        'href'  => 'pages/saved.php',
        'match' => ['saved.php'],
    ];
}

$brand_href = $is_logged_in ? 'pages/dashboard.php' : 'index.php';
?>
<a class="skip-link" href="#main">تخطّي إلى المحتوى</a>

<header class="navbar">
  <div class="container navbar__inner">

    <a class="navbar__brand" href="<?= e($base . $brand_href) ?>">
      <img class="navbar__logo" src="<?= e($base) ?>img/logo-mark.png" alt="" width="40" height="38">
      <span>ROOT &amp; RISE</span>
    </a>

<?php if (!$navbar_minimal || $is_logged_in): ?>
    <!-- Hamburger button: shown on mobile and tablet, hidden on desktop. Opened by js/main.js -->
    <button class="navbar__toggle" type="button"
            aria-expanded="false" aria-controls="navbar-menu" aria-label="القائمة">
      <span class="navbar__toggle-bar"></span>
      <span class="navbar__toggle-bar"></span>
      <span class="navbar__toggle-bar"></span>
    </button>

<?php endif; ?>

    <nav class="navbar__menu<?= $navbar_minimal && !$is_logged_in ? ' navbar__menu--minimal' : '' ?>" id="navbar-menu" aria-label="القائمة الرئيسية">
<?php if (!$navbar_minimal || $is_logged_in): ?>
      <ul class="navbar__list">
<?php foreach ($nav_links as $link): ?>
        <li>
          <a class="navbar__link" href="<?= e($base . $link['href']) ?>"<?= in_array($current_file, $link['match'], true) ? ' aria-current="page"' : '' ?>><?= e($link['label']) ?></a>
        </li>
<?php endforeach; ?>
      </ul>
<?php endif; ?>

      <div class="navbar__actions">
<?php if ($is_logged_in): ?>
        <form class="navbar__logout" action="<?= e($base) ?>pages/logout.php" method="post">
          <?= csrf_field() ?>
          <button class="btn btn--outline" type="submit">تسجيل الخروج</button>
        </form>
<?php else: ?>
        <a class="btn btn--outline" href="<?= e($base) ?>pages/login.php">تسجيل الدخول</a>
        <a class="btn btn--primary" href="<?= e($base) ?>pages/register.php">إنشاء حساب</a>
<?php endif; ?>
      </div>
    </nav>

  </div>
</header>
