<?php
/**
 * models/vaccines.php: the vaccination schedule and each child's record.
 * Owner: Member 3.
 *
 * Nothing is added automatically: child_vaccinations only holds what the parent
 * ticked, with the date the parent typed (the date can stay empty).
 * The schedule is only used to decide what is still due or coming.
 */

function vaccines_all(): array
{
    return db_all('SELECT * FROM vaccines ORDER BY sort_order');
}

// The schedule has an end: after this age the site stops asking about it
function vaccine_schedule_applies(int $months): bool
{
    $row = db_one('SELECT MAX(track_until_months) AS m FROM vaccines');
    return $months < (int) ($row['m'] ?? 0);
}

// vaccine_id => date_given ('' when the parent did not type a date)
function vaccine_record(int $childId): array
{
    $record = [];
    foreach (db_all('SELECT vaccine_id, date_given FROM child_vaccinations WHERE child_id = ?', [$childId]) as $row) {
        $record[(int) $row['vaccine_id']] = (string) $row['date_given'];
    }
    return $record;
}

// Replaces the child's whole record with the list given: [['vaccine_id' => 1, 'date_given' => '2025-01-01' or ''], ...]
function vaccine_record_save(int $childId, array $records): void
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        db_run('DELETE FROM child_vaccinations WHERE child_id = ?', [$childId]);
        foreach ($records as $r) {
            db_run(
                'INSERT INTO child_vaccinations (child_id, vaccine_id, date_given) VALUES (?, ?, ?)',
                [$childId, $r['vaccine_id'], $r['date_given'] === '' ? null : $r['date_given']]
            );
        }
        $pdo->commit();
    } catch (Throwable $error) {
        $pdo->rollBack();
        throw $error;
    }
}

/**
 * Reads the vaccine checkboxes and dates of a form:  vaccine[] (ids) and date_<id>.
 * Returns [records, errors]. errors is vaccine_id => message.
 */
function vaccine_parse_post(string $birthDate, bool $dateRequired): array
{
    $valid = array_column(vaccines_all(), 'id');
    $valid = array_map('intval', $valid);
    $ticked = $_POST['vaccine'] ?? [];
    $ticked = is_array($ticked) ? array_unique(array_map('intval', $ticked)) : [];
    $records = [];
    $errors = [];
    foreach ($ticked as $id) {
        if (!in_array($id, $valid, true)) {
            continue;
        }
        $date = post_str('date_' . $id);
        if ($date === '' && !$dateRequired) {
            $records[] = ['vaccine_id' => $id, 'date_given' => ''];
        } elseif (!is_valid_date($date) || $date > today_iso() || $date < $birthDate) {
            $errors[$id] = 'أدخلي تاريخًا صحيحًا بعد تاريخ الميلاد وليس في المستقبل.';
        } else {
            $records[] = ['vaccine_id' => $id, 'date_given' => $date];
        }
    }
    return [$records, $errors];
}

/**
 * The rows the tracker shows for one child. Each row: vaccine, kind, date.
 * kind: done | due (its age has come but it is not recorded) | upcoming.
 * The site adapts to the age: a vaccine that is not recorded is only listed
 * while the child is younger than its track_until_months.
 */
function vaccine_rows(array $child): array
{
    $months = age_in_months($child['birth_date']);
    $record = vaccine_record((int) $child['id']);
    $rows = [];
    foreach (vaccines_all() as $v) {
        $id = (int) $v['id'];
        if (array_key_exists($id, $record)) {
            $kind = 'done';
        } elseif ($months >= (int) $v['track_until_months']) {
            continue;
        } elseif ((int) $v['age_months'] <= $months) {
            $kind = 'due';
        } else {
            $kind = 'upcoming';
        }
        $rows[] = ['vaccine' => $v, 'kind' => $kind, 'date' => $record[$id] ?? ''];
    }
    return $rows;
}

// Numbers for the home page and the child page
function vaccine_summary(array $child): array
{
    $months = age_in_months($child['birth_date']);
    $rows = vaccine_rows($child);
    $upcoming = array_values(array_filter($rows, fn($r) => $r['kind'] === 'upcoming'));
    return [
        'applies'      => vaccine_schedule_applies($months),
        'total'        => count($rows),
        'done'         => count(array_filter($rows, fn($r) => $r['kind'] === 'done')),
        'not_recorded' => count(array_filter($rows, fn($r) => $r['kind'] === 'due')),
        'next'         => $upcoming[0]['vaccine'] ?? null,
        'next_in'      => isset($upcoming[0]) ? (int) $upcoming[0]['vaccine']['age_months'] - $months : null,
    ];
}
