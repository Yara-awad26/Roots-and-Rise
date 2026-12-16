<?php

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
