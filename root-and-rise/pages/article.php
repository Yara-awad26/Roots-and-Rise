<?php
// One article or video, chosen by ?id=<slug>. Owner: Member 2.
$base = '../';
require __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/article-card.php';

$article = article_find(get_str('id'));
$categories = article_categories();
$types = article_types();

if ($article) {
    $blocks = article_blocks((int) $article['id']);
    $sources = article_sources((int) $article['id']);
    $related = articles_related($article, 2);
    $saved_ids = $is_logged_in ? saved_ids((int) $current_user['id']) : [];
    $return_to = 'article.php?id=' . urlencode($article['slug']);
    // A YouTube id is only letters, digits, "-" and "_": anything else is not embedded
    $video_id = ($article['video_id'] && preg_match('/^[A-Za-z0-9_-]{6,20}$/', $article['video_id'])) ? $article['video_id'] : null;
} else {
    http_response_code(404);
}

$page_title = $article ? $article['title'] : 'المقال غير موجود';
$page_css   = ['library.css'];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="main">
  <div class="container container--narrow section stack">
  <?php if (!$article): ?>
    <div class="empty-state">
      <p class="empty-state__title">المقال غير موجود</p>
      <p class="empty-state__text">ربما يكون الرابط غير صحيح أو أن المقال لم يعد متاحًا.</p>
      <a class="btn btn--primary" href="library.php">العودة إلى المكتبة</a>
    </div>
  <?php else: ?>
    <nav class="breadcrumb" aria-label="مسار الصفحة">
      <ol class="breadcrumb__list">
        <li><a href="library.php">المكتبة</a></li>
        <li aria-current="page"><?= e($categories[$article['category']] ?? '') ?></li>
      </ol>
    </nav>

    <header class="page-header">
      <h1><?= e($article['title']) ?></h1>
      <div class="article__meta">
        <span class="badge badge--rose"><?= e($categories[$article['category']] ?? '') ?></span>
        <span class="badge badge--sage"><?= e($types[$article['type']] ?? '') ?></span>
        <?php if (article_age_label($article['age_groups']) !== ''): ?><span><?= e(article_age_label($article['age_groups'])) ?></span><?php endif; ?>
        <span><?= e($article['type'] === 'video' ? 'مدة المشاهدة: نحو ' . (int) $article['read_minutes'] . ' د' : article_minutes_label((int) $article['read_minutes'])) ?></span>
        <?php render_save_button((int) $article['id'], $saved_ids, $is_logged_in, $return_to); ?>
      </div>
    </header>

    <?php if ($video_id): ?>
      <!-- YouTube video embedded with an iframe (youtube-nocookie.com: no tracking cookies until played) -->
      <div class="video">
        <iframe class="video__frame"
                src="https://www.youtube-nocookie.com/embed/<?= e($video_id) ?>"
                title="<?= e($article['title']) ?>"
                loading="lazy"
                allow="accelerometer; encrypted-media; gyroscope; picture-in-picture"
                referrerpolicy="strict-origin-when-cross-origin"
                allowfullscreen></iframe>
      </div>
      <p class="text-small"><a class="link-block" href="https://www.youtube.com/watch?v=<?= e($video_id) ?>" target="_blank" rel="noopener noreferrer">شاهدي الفيديو على يوتيوب</a></p>
    <?php endif; ?>

    <div class="article__body">
      <?php foreach ($blocks as $block): ?>
        <?php if ($block['block_type'] === 'h'): ?>
          <h2><?= e($block['content']) ?></h2>
        <?php elseif ($block['block_type'] === 'ul'): ?>
          <ul><?php foreach (explode("\n", $block['content']) as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul>
        <?php else: ?>
          <p><?= e($block['content']) ?></p>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>

    <?php include __DIR__ . '/../includes/disclaimer.php'; ?>

    <section class="stack" aria-labelledby="sources-title">
      <h2 id="sources-title">المصادر</h2>
      <ul class="sources">
        <?php foreach ($sources as $s): ?>
          <li><a href="<?= e($s['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($s['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </section>

    <?php if ($related): ?>
      <section class="stack" aria-labelledby="related-title">
        <h2 id="related-title">مقالات ذات صلة</h2>
        <div class="grid grid--2">
          <?php foreach ($related as $r): render_article_card($r, $saved_ids, $is_logged_in, $return_to); endforeach; ?>
        </div>
      </section>
    <?php endif; ?>
  <?php endif; ?>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
