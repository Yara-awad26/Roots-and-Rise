<?php
/**
 * models/mother.php: the mother section ("صحتك"): pregnancy, checkups, hospital bag.
 * Owner: Member 3.
 */

/* ---------- Fixed lists (tips, warning signs) ---------- */

function mother_list(string $section): array
{
    return array_column(db_all('SELECT content FROM mother_content WHERE section = ? ORDER BY sort_order', [$section]), 'content');
}

/* ---------- Pregnancy ---------- */

function pregnancy_active(int $userId): ?array
{
    return db_one("SELECT * FROM pregnancies WHERE user_id = ? AND status = 'active' ORDER BY id DESC LIMIT 1", [$userId]);
}

function pregnancy_find(int $id, int $userId): ?array
{
    return db_one('SELECT * FROM pregnancies WHERE id = ? AND user_id = ?', [$id, $userId]);
}

// The expected due date must make sense: from 3 weeks ago up to 40 weeks ahead
function pregnancy_due_date_error(string $date): string
{
    if (!is_valid_date($date)) {
        return 'اختاري تاريخًا صحيحًا.';
    }
    $daysLeft = days_between(today_iso(), $date);
    if ($daysLeft < -21 || $daysLeft > 280) {
        return 'اختاري موعد ولادة متوقعًا خلال الأشهر التسعة القادمة.';
    }
    return '';
}

// Saves the due date: a new pregnancy, or a change to the active one
function pregnancy_save_due_date(int $userId, string $dueDate): void
{
    $active = pregnancy_active($userId);
    if ($active) {
        db_run('UPDATE pregnancies SET due_date = ? WHERE id = ? AND user_id = ?', [$dueDate, $active['id'], $userId]);
    } else {
        db_run("INSERT INTO pregnancies (user_id, due_date, status) VALUES (?, ?, 'active')", [$userId, $dueDate]);
    }
}

// The birth date typed by the mother must be a real past date
function birth_date_error(string $date): string
{
    if (!is_valid_date($date) || $date > today_iso() || $date < add_days(today_iso(), -400)) {
        return 'اكتبي تاريخ الولادة الصحيح (لا يكون في المستقبل).';
    }
    return '';
}

// Called after the baby is added as a child
function pregnancy_mark_born(int $id, int $userId, string $birthDate, int $childId): void
{
    db_run(
        "UPDATE pregnancies SET status = 'born', birth_date = ?, child_id = ? WHERE id = ? AND user_id = ? AND status = 'active'",
        [$birthDate, $childId, $id, $userId]
    );
}

// Where the mother is in her pregnancy today
function pregnancy_info(string $dueDate): array
{
    $daysLeft = days_between(today_iso(), $dueDate);   // negative after the due date
    $gestDays = max(0, 280 - $daysLeft);
    $week = intdiv($gestDays, 7);
    return [
        'week'      => $week,
        'days'      => $gestDays % 7,
        'trimester' => $week < 14 ? 1 : ($week < 28 ? 2 : 3),
        'days_left' => $daysLeft,
        'progress'  => min(100, (int) round($gestDays / 280 * 100)),
    ];
}

/* ---------- Checkups the mother records herself ---------- */

function checkups_list(int $pregnancyId): array
{
    return db_all('SELECT * FROM pregnancy_checkups WHERE pregnancy_id = ? ORDER BY checkup_date, id', [$pregnancyId]);
}

function checkup_add(int $pregnancyId, string $date, string $title): void
{
    db_run('INSERT INTO pregnancy_checkups (pregnancy_id, checkup_date, title) VALUES (?, ?, ?)', [$pregnancyId, $date, $title]);
}

function checkup_delete(int $id, int $pregnancyId): void
{
    db_run('DELETE FROM pregnancy_checkups WHERE id = ? AND pregnancy_id = ?', [$id, $pregnancyId]);
}

/* ---------- Hospital bag ---------- */

function bag_categories(): array
{
    return ['papers' => 'الأوراق والمستندات', 'mother' => 'للأم', 'baby' => 'للمولود'];
}

function bag_items_all(): array
{
    return db_all('SELECT * FROM bag_items ORDER BY sort_order');
}

function bag_ticked(int $userId): array
{
    return array_map('intval', array_column(db_all('SELECT bag_item_id FROM user_bag_items WHERE user_id = ?', [$userId]), 'bag_item_id'));
}

// Replaces what the user ticked with the ids sent by the form
function bag_save(int $userId, array $ids): void
{
    $valid = array_map('intval', array_column(bag_items_all(), 'id'));
    $ids = array_values(array_intersect(array_unique(array_map('intval', $ids)), $valid));
    $pdo = db();
    $pdo->beginTransaction();
    try {
        db_run('DELETE FROM user_bag_items WHERE user_id = ?', [$userId]);
        foreach ($ids as $id) {
            db_run('INSERT INTO user_bag_items (user_id, bag_item_id) VALUES (?, ?)', [$userId, $id]);
        }
        $pdo->commit();
    } catch (Throwable $error) {
        $pdo->rollBack();
        throw $error;
    }
}
