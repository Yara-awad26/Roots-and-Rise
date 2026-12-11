<?php
/**
 * includes/article-card.php
 * --------------------------------------------------------------------------
 * Functions that print an article card and the save button.
 * Used by the library, the saved list, the child's page and the guidance page.
 * Owner: Member 2.
 */

// The save / saved button. A visitor gets a link to the login page instead.
// $returnTo is the page to come back to after saving, e.g. "library.php?type=video".
function render_save_button(int $articleId, array $savedIds, bool $loggedIn, string $returnTo): void
{
    if (!$loggedIn) {
        echo '<a class="btn btn--secondary btn--sm" href="login.php">سجّلي الدخول للحفظ</a>';
        return;
    }
    $saved = in_array($articleId, $savedIds, true);
    ?>
    <form class="inline-form" action="save-article.php" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="article_id" value="<?= $articleId ?>">
      <input type="hidden" name="return_to" value="<?= e($returnTo) ?>">
      <button class="btn btn--secondary btn--sm" type="submit" aria-pressed="<?= $saved ? 'true' : 'false' ?>"><?= $saved ? 'محفوظ' : 'حفظ' ?></button>
    </form>
    <?php
}

function render_article_card(array $article, array $savedIds, bool $loggedIn, string $returnTo): void
{
    $categories = article_categories();
    $types = article_types();
    $ageLabel = article_age_label($article['age_groups']);
    ?>
    <article class="article-card">
      <div class="article-card__badges">
        <span class="badge badge--rose"><?= e($categories[$article['category']] ?? '') ?></span>
        <span class="badge badge--sage"><?= e($types[$article['type']] ?? '') ?></span>
        <?php if ($ageLabel !== ''): ?><span class="badge"><?= e($ageLabel) ?></span><?php endif; ?>
      </div>
      <h3 class="article-card__title"><a href="article.php?id=<?= e(urlencode($article['slug'])) ?>"><?= e($article['title']) ?></a></h3>
      <p class="article-card__summary"><?= e($article['summary']) ?></p>
      <div class="article-card__footer">
        <span><?= e(article_minutes_label((int) $article['read_minutes'])) ?></span>
        <?php render_save_button((int) $article['id'], $savedIds, $loggedIn, $returnTo); ?>
      </div>
    </article>
    <?php
}
