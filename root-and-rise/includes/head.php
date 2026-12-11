<?php
/**
 * includes/head.php
 * --------------------------------------------------------------------------
 * Opens the HTML document: <!DOCTYPE>, <html>, <head> ... </head>, <body>.
 * It is closed by includes/footer.php (</body></html>).
 * Owner: Member 1 only.
 *
 * Every page includes includes/bootstrap.php FIRST (session, guards, helpers), and sets
 * its own variables BEFORE including this file:
 *
 *   $base         path from this page back to the project root
 *                   index.php     -> ''      (or leave it unset)
 *                   pages/*.php   -> '../'
 *   $page_title   page name, e.g. 'مكتبة المقالات'  (the site name is added)
 *   $page_description   optional <meta name="description">
 *   $page_css     extra CSS files from /css, e.g. ['library.css']
 *   $body_class   optional class for <body>
 *
 */

$base             = $base ?? '';
$page_css         = $page_css ?? [];
$body_class       = $body_class ?? '';
$page_description = $page_description
    ?? 'ROOT & RISE: إرشاد عملي للأمهات ومقدمي الرعاية، مناسب لعمر الطفل وللموقف الذي تمرّين به.';

$site_name  = 'ROOT & RISE';
$full_title = isset($page_title)
    ? $page_title . ' | ' . $site_name
    : $site_name . ' | جذور قوية، مستقبل أجمل';

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($full_title) ?></title>
  <meta name="description" content="<?= e($page_description) ?>">

  <!-- Fonts: Cairo (headings) + Tajawal (body) -->
  <link rel="icon" type="image/png" href="<?= e($base) ?>img/logo-mark.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@700&amp;family=Tajawal:wght@400;500;700&amp;display=swap">

  <!-- Shared CSS, always in this order -->
  <link rel="stylesheet" href="<?= e($base) ?>css/variables.css">
  <link rel="stylesheet" href="<?= e($base) ?>css/base.css">
  <link rel="stylesheet" href="<?= e($base) ?>css/components.css">

  <!-- This page's own CSS -->
<?php foreach ($page_css as $css_file): ?>
  <link rel="stylesheet" href="<?= e($base . 'css/' . $css_file) ?>">
<?php endforeach; ?>
</head>
<body<?= $body_class !== '' ? ' class="' . e($body_class) . '"' : '' ?>>
