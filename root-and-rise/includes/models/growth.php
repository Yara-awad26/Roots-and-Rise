<?php
/**
 * models/growth.php: growth measurements. Owner: Member 3.
 * Numbers only: the site never says whether a measurement is good or bad.
 */

function growth_list(int $childId): array
{
    return db_all('SELECT * FROM growth_records WHERE child_id = ? ORDER BY measured_at, id', [$childId]);
}

function growth_find(int $id, int $childId): ?array
{
    return db_one('SELECT * FROM growth_records WHERE id = ? AND child_id = ?', [$id, $childId]);
}

function growth_latest(int $childId): ?array
{
    return db_one('SELECT * FROM growth_records WHERE child_id = ? ORDER BY measured_at DESC, id DESC LIMIT 1', [$childId]);
}

function growth_add(int $childId, string $date, float $weight, float $height, ?float $head): void
{
    db_run(
        'INSERT INTO growth_records (child_id, measured_at, weight_kg, height_cm, head_cm) VALUES (?, ?, ?, ?, ?)',
        [$childId, $date, $weight, $height, $head]
    );
}

function growth_update(int $id, int $childId, string $date, float $weight, float $height, ?float $head): void
{
    db_run(
        'UPDATE growth_records SET measured_at = ?, weight_kg = ?, height_cm = ?, head_cm = ? WHERE id = ? AND child_id = ?',
        [$date, $weight, $height, $head, $id, $childId]
    );
}

function growth_delete(int $id, int $childId): void
{
    db_run('DELETE FROM growth_records WHERE id = ? AND child_id = ?', [$id, $childId]);
}

// Head circumference is shown only for young children
function growth_shows_head(array $child): bool
{
    return age_in_months($child['birth_date']) < HEAD_MEASURE_MAX_MONTHS;
}

// A number for the screen without extra zeros: 10.50 -> 10.5
function num($value): string
{
    return rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
}

// The difference from the previous measurement, e.g. "+0.4 كجم"
function growth_diff($current, $previous, string $unit): string
{
    if ($current === null || $previous === null) {
        return '—';
    }
    $d = round((float) $current - (float) $previous, 2);
    return ($d > 0 ? '+' : '') . num($d) . ' ' . $unit;
}
