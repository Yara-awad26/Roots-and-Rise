<?php
/**
 * includes/navbar.php
 * --------------------------------------------------------------------------
 * The site header: skip link + logo + main menu + login/register buttons.
 * Owner: Member 1 only. Nobody else edits this file.
 *
 * Needs (set by includes/bootstrap.php):
 *   $base          '' for index.php, '../' for files inside /pages
 *   $is_logged_in  true when a user is logged in (PHP session)
 *
 * The page content must start with <main id="main"> so the skip link works.
 */

$base         = $base ?? '';
$is_logged_in = $is_logged_in ?? false;
$navbar_minimal = $navbar_minimal ?? false;   // true on the visitor landing page: logo + buttons only
$current_file = basename($_SERVER['PHP_SELF']);

/*
 * Menu items. 'match' lists every file that should light up this item,
 * so e.g. the guidance page keeps "الإرشاد" highlighted.
 * The "home" item depends on the login state: visitors go to the landing page,
 * logged-in users go to their own home page (pages/dashboard.php).
 */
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
        'label' => 'صحتك',
        'href'  => 'pages/health.php',
        'match' => ['health.php', 'pregnancy.php', 'postpartum.php', 'hospital-bag.php'],
    ];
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
