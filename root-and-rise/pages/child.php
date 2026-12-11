<?php
// One child's page ("لوحة الطفل"): basic data, vaccinations, growth, the health file and
// suitable articles. Opened as pages/child.php?id=<child id>. Owner: Member 1
// (the vaccination and growth sections belong to Member 3).
$base   = '../';
$access = 'user';
require __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/article-card.php';

$user_id = (int) $current_user['id'];
$child = child_find((int) get_str('id'), $user_id);   // a child of another user does not exist for this user
if (!$child) {
    redirect('dashboard.php');
}

$months = age_in_months($child['birth_date']);
$return_to = 'child.php?id=' . (int) $child['id'];
$saved_ids = saved_ids($user_id);
$articles = articles_for_age($months, 3);

$page_title   = $child['name'];
$page_css     = ['library.css', 'tracker.css', 'dashboard.css'];
$page_scripts = ['vaccine-tracker.js'];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="main">
  <div class="container section stack">

    <nav class="breadcrumb" aria-label="مسار الصفحة">
      <ol class="breadcrumb__list">
        <li><a href="dashboard.php">الرئيسية</a></li>
        <li aria-current="page"><?= e($child['name']) ?></li>
      </ol>
    </nav>

    <header class="child-head">
      <h1><?= e($child['name']) ?></h1>
      <p class="lead">العمر: <?= e(format_age($months)) ?></p>
    </header>

    <?php include __DIR__ . '/../includes/flash.php'; ?>

    <section class="child-section" aria-labelledby="sec-basic">
      <h2 id="sec-basic">بيانات الطفل</h2>
      <dl class="child-facts">
        <div><dt>الاسم</dt><dd><?= e($child['name']) ?></dd></div>
        <div><dt>العمر</dt><dd><?= e(format_age($months)) ?></dd></div>
        <div><dt>تاريخ الميلاد</dt><dd><?= e(format_date($child['birth_date'])) ?></dd></div>
        <div><dt>فصيلة الدم</dt><dd><?= e($child['blood_type'] ?: 'غير معروفة') ?></dd></div>
      </dl>
      <div class="page-actions">
        <a class="btn btn--outline" href="child-form.php?id=<?= (int) $child['id'] ?>">تعديل البيانات</a>
      </div>
    </section>

    <section class="child-section" aria-labelledby="sec-vacc">
      <h2 id="sec-vacc">سجل التطعيمات</h2>
      <?php include __DIR__ . '/../includes/vaccine-section.php'; ?>
    </section>

    <section class="child-section" aria-labelledby="sec-growth">
      <h2 id="sec-growth">قياسات النمو</h2>
      <?php include __DIR__ . '/../includes/growth-section.php'; ?>
    </section>

    <section class="child-section" aria-labelledby="sec-file">
      <h2 id="sec-file">الملف الصحي</h2>
      <ul class="quick-links">
        <li><a class="quick-link" href="medical-report.php?child=<?= (int) $child['id'] ?>"><span class="quick-link__title">التقرير الطبي</span><span class="quick-link__text">جهّزيه واطبعيه لعرضه على الطبيب.</span></a></li>
      </ul>
    </section>

    <section class="child-section" aria-labelledby="sec-articles">
      <h2 id="sec-articles">مقالات مناسبة لعمر طفلك</h2>
      <?php if (count($articles) === 0): ?>
        <div class="empty-state">
          <p class="empty-state__title">لا توجد مقالات لهذا العمر بعد</p>
          <p class="empty-state__text">تصفّحي المكتبة لمزيد من المقالات.</p>
          <a class="btn btn--primary" href="library.php">المكتبة</a>
        </div>
      <?php else: ?>
        <div class="grid grid--3">
          <?php foreach ($articles as $article): render_article_card($article, $saved_ids, true, $return_to); endforeach; ?>
        </div>
      <?php endif; ?>
      <p><a class="link-block" href="library.php">كل المقالات في المكتبة</a></p>
    </section>

    <?php include __DIR__ . '/../includes/disclaimer.php'; ?>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
