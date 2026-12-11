<?php
// Article library: search + filter dropdown, filtered on the server with ?q=&age=&category=&type=. Owner: Member 2.
$base = '../';
require __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/article-card.php';

$filters = [
    'q'        => mb_substr(get_str('q'), 0, 80),
    'age'      => get_str('age'),
    'category' => get_str('category'),
    'type'     => get_str('type'),
];
$articles = articles_search($filters);
$active_filters = count(array_filter([$filters['age'], $filters['category'], $filters['type']], fn($v) => $v !== ''));
$saved_ids = $is_logged_in ? saved_ids((int) $current_user['id']) : [];

// The page to come back to after pressing "حفظ" on a card keeps the same filters
$query = http_build_query(array_filter($filters, fn($v) => $v !== ''));
$return_to = 'library.php' . ($query !== '' ? '?' . $query : '');

$page_title   = 'مكتبة المقالات';
$page_css     = ['library.css'];
$page_scripts = ['library.js'];

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/navbar.php';
?>

<main id="main">
  <div class="container section">

    <header class="page-header">
      <h1>مكتبة المقالات</h1>
      <p class="lead">مقالات وأدلة وقوائم فحص وفيديوهات مرتّبة حسب عمر الطفل والموضوع.</p>
    </header>

    <section class="filters" aria-label="البحث والتصفية">
      <form class="search-row" action="library.php" method="get" role="search">
        <div class="form-group search-row__field">
          <label class="form-label" for="search">ابحثي في المقالات</label>
          <input class="form-input" id="search" name="q" type="search" maxlength="80" value="<?= e($filters['q']) ?>" placeholder="مثلًا: النوم، الغضب، الطعام" autocomplete="off">
        </div>
        <details class="filter-menu">
          <summary class="btn btn--outline filter-menu__button">
            <span>تصفية</span>
            <?php if ($active_filters > 0): ?><span class="badge badge--rose"><?= (int) $active_filters ?></span><?php endif; ?>
          </summary>
          <div class="filter-menu__panel">
            <div class="form-group">
              <label class="form-label" for="f-age">العمر</label>
              <select class="form-select" id="f-age" name="age">
                <option value="">الكل</option>
                <?php foreach (age_groups() as $g): ?>
                  <option value="<?= e($g['id']) ?>"<?= $filters['age'] === $g['id'] ? ' selected' : '' ?>><?= e($g['label']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label" for="f-category">الموضوع</label>
              <select class="form-select" id="f-category" name="category">
                <option value="">الكل</option>
                <?php foreach (article_categories() as $id => $label): ?>
                  <option value="<?= e($id) ?>"<?= $filters['category'] === $id ? ' selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label" for="f-type">النوع</label>
              <select class="form-select" id="f-type" name="type">
                <option value="">الكل</option>
                <?php foreach (article_types() as $id => $label): ?>
                  <option value="<?= e($id) ?>"<?= $filters['type'] === $id ? ' selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="filter-menu__footer">
              <a class="btn btn--outline btn--sm" href="library.php">مسح التصفية</a>
              <button class="btn btn--primary btn--sm" type="submit">عرض النتائج</button>
            </div>
          </div>
        </details>
        <button class="btn btn--primary" type="submit">بحث</button>
      </form>
    </section>

    <div class="results-bar">
      <p role="status"><?= count($articles) === 0 ? 'لا توجد نتائج' : 'عدد النتائج: ' . count($articles) ?></p>
    </div>

    <?php if (count($articles) === 0): ?>
      <div class="empty-state">
        <p class="empty-state__title">لا توجد مقالات مطابقة</p>
        <p class="empty-state__text">جرّبي كلمة بحث أخرى أو امسحي التصفية.</p>
      </div>
    <?php else: ?>
      <div class="grid grid--3">
        <?php foreach ($articles as $article): render_article_card($article, $saved_ids, $is_logged_in, $return_to); endforeach; ?>
      </div>
    <?php endif; ?>

    <?php include __DIR__ . '/../includes/disclaimer.php'; ?>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
