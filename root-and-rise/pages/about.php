<?php
// About the site + our sources. Owner: Member 2.
$base       = '../';
require __DIR__ . '/../includes/bootstrap.php';
$page_title = 'عن الموقع ومصادرنا';
$page_css   = ['static.css'];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="main">
  <div class="container container--narrow section stack">

    <header class="page-header">
      <h1>عن ROOT &amp; RISE</h1>
      <p class="lead">جذور قوية، مستقبل أجمل. موقع عربي يساعد الأمهات ومقدّمي الرعاية على فهم احتياجات الطفل ومتابعة صحته ونموّه.</p>
    </header>

    <section class="about-block" aria-labelledby="about-why">
      <h2 id="about-why">لماذا هذا الموقع؟</h2>
      <p>تسمع الأم نصائح كثيرة ومتضاربة. نجمع لها إرشادًا مبسّطًا يناسب عمر الطفل والموقف الذي تمرّ به، ونساعدها على تنظيم بيانات طفلها من تطعيمات وقياسات نمو وتقرير تعرضه على الطبيب.</p>
    </section>

    <section class="about-block" aria-labelledby="about-offer">
      <h2 id="about-offer">ماذا نقدّم؟</h2>
      <ul class="about-list">
        <li>إرشاد حسب الموقف وعمر الطفل، مع قوائم بعلامات الطوارئ والعلامات التي تستدعي زيارة الطبيب.</li>
        <li>مكتبة مقالات وأدلة وقوائم فحص مرتّبة حسب العمر والموضوع.</li>
        <li>متابعة التطعيمات وقياسات النمو لكل طفل.</li>
        <li>تقرير طبي تُعدّه الأم وتطبعه، مع ملاحظات وأسئلة لزيارة الطبيب.</li>
        <li>قسم «صحتك» للأم: متابعة الحمل، وشنطة المستشفى، ومعلومات عن التعافي والصحة النفسية بعد الولادة.</li>
        <li>فيديوهات قصيرة من مصادر موثوقة بجانب المقالات المكتوبة.</li>
      </ul>
    </section>

    <section class="about-block" aria-labelledby="about-safe">
      <h2 id="about-safe">مبادئنا في السلامة</h2>
      <ul class="about-list">
        <li>لا نقدّم تشخيصًا: الموقع لا يخبرك بأن طفلك مصاب بمرض.</li>
        <li>لا نذكر أدوية أو جرعات.</li>
        <li>لا نستخدم الذكاء الاصطناعي: الإرشاد قوائم ثابتة مكتوبة ومراجعة.</li>
        <li>نسجّل أقل قدر ممكن من بيانات الطفل.</li>
        <li>التقرير الطبي يُعدّه ولي الأمر، وليس سجلًّا طبيًا رسميًا.</li>
      </ul>
      <?php include __DIR__ . '/../includes/disclaimer.php'; ?>
    </section>

    <section class="about-block" aria-labelledby="about-sources">
      <h2 id="about-sources">مصادرنا</h2>
      <p>يعتمد المحتوى على مصادر صحية معروفة:</p>
      <ul class="about-list">
        <li><a href="https://www.who.int/" target="_blank" rel="noopener noreferrer">منظمة الصحة العالمية (WHO)</a></li>
        <li><a href="https://www.mohp.gov.eg/" target="_blank" rel="noopener noreferrer">وزارة الصحة والسكان المصرية</a></li>
        <li><a href="https://www.healthychildren.org/" target="_blank" rel="noopener noreferrer">الأكاديمية الأمريكية لطب الأطفال (HealthyChildren.org)</a></li>
        <li><a href="https://www.cdc.gov/ncbddd/actearly/milestones/index.html" target="_blank" rel="noopener noreferrer">مراكز السيطرة على الأمراض (CDC)</a></li>
      </ul>
    </section>

  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
