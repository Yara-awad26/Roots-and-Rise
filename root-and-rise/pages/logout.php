<?php
// Ends the session. Only a POST with the CSRF token can log out. Owner: Member 1.
$base = '../';
require __DIR__ . '/../includes/bootstrap.php';

if (is_post()) {
    csrf_check();
    logout_user();
}
redirect('../index.php');
