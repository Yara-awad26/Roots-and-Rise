<?php
/**
 * models/children.php: a user's children. Owner: Member 1.
 * Every lookup also checks user_id, so a user can never open another user's child.
 */

const BLOOD_TYPES = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

function children_for_user(int $userId): array
{
    return db_all('SELECT * FROM children WHERE user_id = ? ORDER BY birth_date DESC, id', [$userId]);
}

function child_find(int $id, int $userId): ?array
{
    return db_one('SELECT * FROM children WHERE id = ? AND user_id = ?', [$id, $userId]);
}

function child_create(int $userId, string $name, string $birthDate, ?string $bloodType): int
{
    return db_insert(
        'INSERT INTO children (user_id, name, birth_date, blood_type) VALUES (?, ?, ?, ?)',
        [$userId, $name, $birthDate, $bloodType]
    );
}

function child_update(int $id, int $userId, string $name, string $birthDate, ?string $bloodType): void
{
    db_run(
        'UPDATE children SET name = ?, birth_date = ?, blood_type = ? WHERE id = ? AND user_id = ?',
        [$name, $birthDate, $bloodType, $id, $userId]
    );
}

// The records of the child are deleted by the database (ON DELETE CASCADE)
function child_delete(int $id, int $userId): void
{
    db_run('DELETE FROM children WHERE id = ? AND user_id = ?', [$id, $userId]);
}

// The child chosen with ?child=ID on pages that work on one child (or the first child)
function child_selected(array $children): ?array
{
    $wanted = (int) get_str('child');
    foreach ($children as $child) {
        if ((int) $child['id'] === $wanted) {
            return $child;
        }
    }
    return $children[0] ?? null;
}
