<?php
// Landing page for visitors. Owner: Member 1.
// A logged-in user who opens this page is sent to pages/dashboard.php (see $access).
$base           = '';
$access         = 'guest';
require __DIR__ . '/includes/bootstrap.php';

$navbar_minimal = true;     // visitors see only the logo, the name and the login / register buttons
$page_title     = 'جذور قوية، مستقبل أجمل';
$page_css       = ['home.css'];

include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<main id="main">

  <!-- Hero -->
  <section class="hero">
    <div class="container hero__inner">
      <div class="hero__text">
        <span class="badge badge--sage hero__eyebrow">للأمهات ومقدّمي الرعاية</span>
        <h1 class="hero__title">جذور قوية، مستقبل أجمل</h1>
        <p class="lead">إرشاد عملي يناسب عمر طفلك والموقف الذي تمرّين به، وجميع معلومات صحته في مكان واحد. دون تشخيص، ودون أن يحلّ محلّ الطبيب.</p>
        <div class="hero__actions">
          <a class="btn btn--primary btn--lg" href="pages/library.php">تصفّحي المكتبة</a>
        </div>
      </div>
      <div class="hero__art">
        <img class="hero__logo" src="img/logo-mark.png" alt="شعار ROOT &amp; RISE: أم تحتضن طفلها وبجانبه نبتة صغيرة" width="297" height="280">
      </div>
    </div>
  </section>

  <!-- What you get -->
  <section class="section">
    <div class="container stack">
      <h2>ماذا ستجدين هنا؟</h2>
      <div class="grid grid--3">
        <article class="value">
          <h3 class="value__title">إرشاد يناسب عمر الطفل</h3>
          <p>اختاري الموقف (نوم، غضب، طعام...) وعمر طفلك، لتعرفي ما هو طبيعي، وما يمكنك فعله، وما ينبغي تجنّبه.</p>
        </article>
        <article class="value">
          <h3 class="value__title">اعرفي متى تستشيرين الطبيب</h3>
          <p>قوائم واضحة بعلامات الطوارئ والعلامات التي تستدعي زيارة الطبيب، حسب الموقف وعمر الطفل. وهي إرشاد عام وليست تشخيصًا.</p>
        </article>
        <article class="value">
          <h3 class="value__title">بيانات طفلك في مكان واحد</h3>
          <p>جدول التطعيمات وقياسات النمو، وتقرير طبي تُعدّينه بنفسك وتطبعينه لتعرضيه على الطبيب.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="section section--surface">
    <div class="container container--narrow">
      <?php include __DIR__ . '/includes/disclaimer.php'; ?>
    </div>
  </section>

  <!-- About -->
  <section class="section home-about">
    <div class="container stack">
      <h2>تعرّفي علينا</h2>
      <p class="text-muted">تعرّفي على رسالة الموقع والمصادر الصحية التي نعتمد عليها.</p>
      <div class="page-actions">
        <a class="btn btn--outline" href="pages/about.php">عن الموقع ومصادرنا</a>
      </div>
    </div>
  </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
