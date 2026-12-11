<?php
// Saves or un-saves an article for the logged-in user, then goes back. Owner: Member 2.
$base   = '../';
$access = 'user';
require __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/article-card.php';

if (is_post()) {
    csrf_check();
    saved_toggle((int) $current_user['id'], (int) post_str('article_id'));
}
redirect(safe_return_to(post_str('return_to')));
