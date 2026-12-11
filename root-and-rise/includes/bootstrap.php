<?php
/**
 * includes/bootstrap.php
 * --------------------------------------------------------------------------
 * The FIRST file every page includes (before any HTML is printed).
 * It starts the session, connects helpers and models, and applies the page
 * guard that the page asks for with $access:
 *
 *   'any'   everybody (default)
 *   'user'  logged-in users only (visitors are sent to the login page)
 *   'guest' visitors only (logged-in users are sent to their home page)
 *
 * Needs (set by the page before including this file):
 *   $base    '' for index.php, '../' for files inside /pages
 *   $access  optional, see above
 * Owner: Member 1.
 */

date_default_timezone_set('Africa/Cairo');
mb_internal_encoding('UTF-8');

$rr_config = require __DIR__ . '/../config/config.php';
ini_set('display_errors', $rr_config['debug'] ? '1' : '0');

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
foreach (glob(__DIR__ . '/models/*.php') as $rr_model) {
    require_once $rr_model;
}

auth_start_session();

$base         = $base ?? '';
$access       = $access ?? 'any';
$current_user = current_user();
$is_logged_in = $current_user !== null;

if ($access === 'user' && !$is_logged_in) {
    redirect($base . 'pages/login.php');
}
if ($access === 'guest' && $is_logged_in) {
    redirect($base . 'pages/dashboard.php');
}
