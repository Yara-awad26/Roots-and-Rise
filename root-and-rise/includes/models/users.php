<?php
/**
 * models/users.php: accounts. Owner: Member 1.
 */

function user_find(int $id): ?array
{
    return db_one('SELECT id, full_name, email FROM users WHERE id = ?', [$id]);
}

// Includes the password hash. Only for checking a login.
function user_find_by_email(string $email): ?array
{
    return db_one('SELECT id, full_name, email, password_hash FROM users WHERE email = ?', [$email]);
}

function user_create(string $fullName, string $email, string $password): int
{
    return db_insert(
        'INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)',
        [$fullName, $email, password_hash($password, PASSWORD_DEFAULT)]
    );
}
