<?php
/**
 * config/config.php
 * --------------------------------------------------------------------------
 * Database settings. The defaults match a fresh XAMPP install
 * (user "root", empty password, database "root_and_rise").
 * Change them here if your MySQL uses different values.
 * Owner: Member 1.
 */
return [
    'db_dsn'  => getenv('RR_DB_DSN') ?: 'mysql:host=localhost;dbname=root_and_rise;charset=utf8mb4',
    'db_user' => getenv('RR_DB_USER') !== false ? getenv('RR_DB_USER') : 'root',
    'db_pass' => getenv('RR_DB_PASS') !== false ? getenv('RR_DB_PASS') : '',
    // true shows PHP errors on screen. Keep it false in the final version.
    'debug'   => false,
];
