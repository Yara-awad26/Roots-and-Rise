<?php
/**
 * models/reports.php: the medical report the parent prepares. Owner: Member 3.
 * It is written by the parent and is NOT an official medical record.
 */

function report_get(int $childId): array
{
    $row = db_one('SELECT * FROM medical_reports WHERE child_id = ?', [$childId]);
    return $row ?? ['child_id' => $childId, 'allergies' => '', 'chronic' => '', 'medications' => '', 'notes' => ''];
}

function report_save(int $childId, string $allergies, string $chronic, string $medications, string $notes): void
{
    $exists = db_one('SELECT child_id FROM medical_reports WHERE child_id = ?', [$childId]);
    if ($exists) {
        db_run(
            'UPDATE medical_reports SET allergies = ?, chronic = ?, medications = ?, notes = ? WHERE child_id = ?',
            [$allergies, $chronic, $medications, $notes, $childId]
        );
    } else {
        db_run(
            'INSERT INTO medical_reports (child_id, allergies, chronic, medications, notes) VALUES (?, ?, ?, ?, ?)',
            [$childId, $allergies, $chronic, $medications, $notes]
        );
    }
}

function illness_list(int $childId): array
{
    return db_all('SELECT * FROM report_illnesses WHERE child_id = ? ORDER BY illness_date, id', [$childId]);
}

function illness_add(int $childId, ?string $date, string $description): void
{
    db_run(
        'INSERT INTO report_illnesses (child_id, illness_date, description) VALUES (?, ?, ?)',
        [$childId, $date === '' ? null : $date, $description]
    );
}

function illness_delete(int $id, int $childId): void
{
    db_run('DELETE FROM report_illnesses WHERE id = ? AND child_id = ?', [$id, $childId]);
}
