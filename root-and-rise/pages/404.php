<?php
// Page not found. Owner: Member 2.
$base       = '../';
require __DIR__ . '/../includes/bootstrap.php';
$page_title = 'الصفحة غير موجودة';
$page_css   = ['static.css'];

http_response_code(404);
include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="main">
  <div class="container notfound">
    <p class="notfound__code" aria-hidden="true">404</p>
    <h1>الصفحة غير موجودة</h1>
    <p class="lead">ربما تغيّر الرابط أو وقع خطأ في كتابة العنوان.</p>
    <div class="page-actions">
      <a class="btn btn--primary" href="../index.php">الصفحة الرئيسية</a>
      <a class="btn btn--outline" href="library.php">المكتبة</a>
    </div>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
