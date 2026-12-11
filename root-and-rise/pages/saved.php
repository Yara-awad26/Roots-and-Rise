<?php
// Saved articles of the logged-in user. Owner: Member 2.
$base   = '../';
$access = 'user';
require __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/article-card.php';

$user_id = (int) $current_user['id'];
$articles = saved_articles($user_id);
$saved_ids = array_map(fn($a) => (int) $a['id'], $articles);

$page_title = 'المحفوظات';
$page_css   = ['library.css'];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="main">
  <div class="container section">
    <header class="page-header">
      <h1>المحفوظات</h1>
      <p class="lead">المقالات التي حفظتِها للرجوع إليها لاحقًا.</p>
    </header>

    <?php if (count($articles) === 0): ?>
      <div class="empty-state">
        <p class="empty-state__title">لا توجد مقالات محفوظة</p>
        <p class="empty-state__text">اضغطي «حفظ» على أي مقال في المكتبة ليظهر هنا.</p>
        <a class="btn btn--primary" href="library.php">تصفّحي المكتبة</a>
      </div>
    <?php else: ?>
      <div class="grid grid--3">
        <?php foreach ($articles as $article): render_article_card($article, $saved_ids, true, 'saved.php'); endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
