<?php
// "بعد الولادة": recovery, feeding, the mother's mood, and when to ask for help. Owner: Member 3.
// General information only. It never diagnoses (the page does not say "you have depression").
$base   = '../';
$access = 'user';
require __DIR__ . '/../includes/bootstrap.php';

$recovery  = mother_list('postpartum_recovery');
$feeding   = mother_list('postpartum_feeding');
$mood_ok   = mother_list('postpartum_mood_normal');
$mood_doc  = mother_list('postpartum_mood_doctor');
$doctor    = mother_list('postpartum_doctor');
$emergency = mother_list('postpartum_emergency');

$page_title = 'بعد الولادة';
$page_css   = ['mother.css', 'guidance.css'];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';

function postpartum_list(string $modifier, string $title, array $items): void { ?>
  <section class="guidance-card guidance-card--<?= e($modifier) ?>">
    <h3 class="guidance-card__title"><?= e($title) ?></h3>
    <ul class="guidance-card__list"><?php foreach ($items as $t): ?><li><?= e($t) ?></li><?php endforeach; ?></ul>
  </section>
<?php } ?>

<main id="main">
  <div class="container section stack">

    <nav class="breadcrumb" aria-label="مسار الصفحة">
      <ol class="breadcrumb__list">
        <li><a href="health.php">صحتك</a></li>
        <li aria-current="page">بعد الولادة</li>
      </ol>
    </nav>

    <header class="page-header">
      <h1>بعد الولادة</h1>
      <p class="lead">أنتِ تهتمين بطفلك، فاهتمي بنفسك أيضًا. هنا معلومات عامة عن التعافي والرضاعة والحالة النفسية.</p>
    </header>

    <div class="guidance-grid">
      <?php postpartum_list('normal', 'التعافي بعد الولادة', $recovery); ?>
      <?php postpartum_list('do', 'الرضاعة', $feeding); ?>
    </div>

    <section class="stack" aria-labelledby="mood-title">
      <h2 id="mood-title">مشاعرك بعد الولادة</h2>
      <div class="guidance-grid">
        <?php postpartum_list('normal', 'شائع في الأيام الأولى', $mood_ok); ?>
        <?php postpartum_list('avoid', 'تحدّثي مع طبيبك إذا لاحظتِ', $mood_doc); ?>
      </div>
      <p class="text-muted">طلب المساعدة ليس ضعفًا. كثير من الأمهات يمررن بهذه المشاعر، وهي قابلة للعلاج. لا تتحملي وحدك.</p>
    </section>

    <section class="stack" aria-labelledby="signs-title">
      <h2 id="signs-title">علامات تستدعي الانتباه</h2>
      <div class="signs-grid">
        <section class="signs signs--emergency">
          <h3 class="signs__title">علامات الطوارئ</h3>
          <p class="signs__text">إذا لاحظتِ أيًّا من هذه العلامات فاتصلي بالإسعاف (123) أو توجهي إلى أقرب طوارئ فورًا.</p>
          <ul class="signs__list"><?php foreach ($emergency as $t): ?><li><?= e($t) ?></li><?php endforeach; ?></ul>
        </section>
        <section class="signs signs--doctor">
          <h3 class="signs__title">علامات تستدعي زيارة الطبيب</h3>
          <p class="signs__text">إذا لاحظتِ أيًّا من هذه العلامات فتواصلي مع طبيبك في أقرب وقت.</p>
          <ul class="signs__list"><?php foreach ($doctor as $t): ?><li><?= e($t) ?></li><?php endforeach; ?></ul>
        </section>
      </div>
    </section>

    <div class="page-actions">
      <a class="btn btn--primary" href="library.php?category=mother">مقالات وفيديوهات للأم</a>
      <a class="btn btn--outline" href="health.php">العودة إلى صحتك</a>
    </div>

    <?php include __DIR__ . '/../includes/disclaimer.php'; ?>

    <p class="text-small text-muted">المصادر: <a class="link-block" href="https://www.who.int/health-topics/breastfeeding" target="_blank" rel="noopener noreferrer">منظمة الصحة العالمية: الرضاعة الطبيعية</a>، <a class="link-block" href="https://www.mohp.gov.eg/" target="_blank" rel="noopener noreferrer">وزارة الصحة والسكان المصرية</a>.</p>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
