<?php
/**
 * models/guidance.php: rule-based guidance by situation and age band.
 * Owner: Member 3.
 * It only shows fixed lists. It never says what the child "has" (no diagnosis, no AI).
 */

function situations_all(): array
{
    return db_all('SELECT * FROM situations ORDER BY sort_order');
}

function situation_find(string $slug): ?array
{
    return db_one('SELECT * FROM situations WHERE slug = ?', [$slug]);
}

// ['normal' => [...], 'do' => [...], 'avoid' => [...], 'emergency' => [...], 'see_doctor' => [...]]
function guidance_for(int $situationId, string $band): array
{
    $lists = ['normal' => [], 'do' => [], 'avoid' => [], 'emergency' => [], 'see_doctor' => []];
    $rows = db_all(
        'SELECT kind, content FROM guidance_entries WHERE situation_id = ? AND age_band = ? ORDER BY sort_order',
        [$situationId, $band]
    );
    foreach ($rows as $row) {
        $lists[$row['kind']][] = $row['content'];
    }
    // Emergency signs that apply to every situation come first
    $general = db_all(
        'SELECT content FROM guidance_entries WHERE situation_id IS NULL AND age_band = ? ORDER BY sort_order',
        [$band === '0-1' ? '0-1' : '*']
    );
    $lists['emergency'] = array_merge(array_column($general, 'content'), $lists['emergency']);
    return $lists;
}

function guidance_articles(int $situationId): array
{
    $rows = db_all(
        'SELECT a.* FROM articles a JOIN situation_articles sa ON sa.article_id = a.id WHERE sa.situation_id = ? ORDER BY a.id',
        [$situationId]
    );
    return articles_attach_groups($rows);
}

function guidance_sources(): array
{
    return db_all('SELECT name, url FROM guidance_sources ORDER BY sort_order');
}
