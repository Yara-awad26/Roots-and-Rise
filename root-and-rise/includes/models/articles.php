<?php
/**
 * models/articles.php: the library (articles, guides, checklists, videos) and saved articles.
 * Owner: Member 2.
 */

function article_categories(): array
{
    return [
        'physical'    => 'الصحة الجسدية',
        'emotional'   => 'المشاعر',
        'behavior'    => 'السلوك',
        'development' => 'النمو والتطور',
        'mother'      => 'صحة الأم',
    ];
}

function article_types(): array
{
    return [
        'article'   => 'مقال',
        'guide'     => 'دليل',
        'checklist' => 'قائمة فحص',
        'video'     => 'فيديو',
    ];
}

// Adds an 'age_groups' list (ids) to every article row, with one extra query
function articles_attach_groups(array $articles): array
{
    if (count($articles) === 0) {
        return [];
    }
    $ids = array_map(fn($a) => (int) $a['id'], $articles);
    $marks = implode(',', array_fill(0, count($ids), '?'));
    $groups = [];
    foreach (db_all("SELECT article_id, age_group FROM article_age_groups WHERE article_id IN ($marks) ORDER BY age_group", $ids) as $row) {
        $groups[(int) $row['article_id']][] = $row['age_group'];
    }
    foreach ($articles as &$article) {
        $article['age_groups'] = $groups[(int) $article['id']] ?? [];
    }
    return $articles;
}

/**
 * Search + filters. $f keys: q, age, category, type (empty = no filter).
 * Unknown filter values are ignored, so the query string can never break the page.
 */
function articles_search(array $f): array
{
    $sql = 'SELECT a.* FROM articles a WHERE 1 = 1';
    $params = [];

    if (($f['category'] ?? '') !== '' && isset(article_categories()[$f['category']])) {
        $sql .= ' AND a.category = ?';
        $params[] = $f['category'];
    }
    if (($f['type'] ?? '') !== '' && isset(article_types()[$f['type']])) {
        $sql .= ' AND a.type = ?';
        $params[] = $f['type'];
    }
    if (($f['age'] ?? '') !== '' && in_array($f['age'], array_column(age_groups(), 'id'), true)) {
        $sql .= ' AND EXISTS (SELECT 1 FROM article_age_groups g WHERE g.article_id = a.id AND g.age_group = ?)';
        $params[] = $f['age'];
    }
    if (($f['q'] ?? '') !== '') {
        $like = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $f['q']) . '%';
        $sql .= " AND (a.title LIKE ? ESCAPE '!' OR a.summary LIKE ? ESCAPE '!')";
        $params[] = $like;
        $params[] = $like;
    }
    return articles_attach_groups(db_all($sql . ' ORDER BY a.id', $params));
}

function article_find(string $slug): ?array
{
    $article = db_one('SELECT * FROM articles WHERE slug = ?', [$slug]);
    if ($article === null) {
        return null;
    }
    return articles_attach_groups([$article])[0];
}

function article_blocks(int $articleId): array
{
    return db_all('SELECT block_type, content FROM article_blocks WHERE article_id = ? ORDER BY sort_order', [$articleId]);
}

function article_sources(int $articleId): array
{
    return db_all('SELECT name, url FROM article_sources WHERE article_id = ? ORDER BY sort_order', [$articleId]);
}

function articles_related(array $article, int $limit = 2): array
{
    $rows = db_all(
        'SELECT * FROM articles WHERE id <> ? AND category = ? ORDER BY id LIMIT ' . (int) $limit,
        [$article['id'], $article['category']]
    );
    return articles_attach_groups($rows);
}

// Articles that suit a child's age group (the last section of the child's page)
function articles_for_age(int $months, int $limit = 3): array
{
    $group = age_group_of($months);
    $rows = db_all(
        'SELECT a.* FROM articles a WHERE EXISTS (SELECT 1 FROM article_age_groups g WHERE g.article_id = a.id AND g.age_group = ?)
         ORDER BY a.id LIMIT ' . (int) $limit,
        [$group['id']]
    );
    return articles_attach_groups($rows);
}

/* ---------- Saved articles (they belong to the account, not to a child) ---------- */

function saved_ids(int $userId): array
{
    return array_map('intval', array_column(db_all('SELECT article_id FROM saved_articles WHERE user_id = ?', [$userId]), 'article_id'));
}

function saved_toggle(int $userId, int $articleId): void
{
    if (!db_one('SELECT id FROM articles WHERE id = ?', [$articleId])) {
        return;
    }
    $deleted = db_run('DELETE FROM saved_articles WHERE user_id = ? AND article_id = ?', [$userId, $articleId]);
    if ($deleted === 0) {
        db_run('INSERT INTO saved_articles (user_id, article_id) VALUES (?, ?)', [$userId, $articleId]);
    }
}

function saved_articles(int $userId): array
{
    $rows = db_all(
        'SELECT a.* FROM articles a JOIN saved_articles s ON s.article_id = a.id WHERE s.user_id = ? ORDER BY s.created_at DESC, a.id',
        [$userId]
    );
    return articles_attach_groups($rows);
}

/* ---------- Labels ---------- */

// ['1-3','3-6'] -> "من 1 إلى 6 سنة"
function article_age_label(array $groupIds): string
{
    $groups = array_values(array_filter(age_groups(), fn($g) => in_array($g['id'], $groupIds, true)));
    if (count($groups) === 0) {
        return '';
    }
    return 'من ' . ($groups[0]['min'] / 12) . ' إلى ' . ($groups[count($groups) - 1]['max'] / 12) . ' سنة';
}

function article_minutes_label(int $minutes): string
{
    if ($minutes === 1) {
        return 'قراءة في دقيقة';
    }
    if ($minutes === 2) {
        return 'قراءة في دقيقتين';
    }
    return 'قراءة في ' . $minutes . ($minutes <= 10 ? ' دقائق' : ' دقيقة');
}
