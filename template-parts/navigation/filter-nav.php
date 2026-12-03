<?php

/**
 * Nav filter
 *
 * @var array|null $args['badge_label']        Affiche le badge avec le texte indiqué
 * @var string|null $args['title']        
 * @var array|null $args['items']        
 */

$items = $args['items'] ?? [];
if (! $items) {
    return;
}
?>
<nav class="filter-nav" aria-label="<?php echo esc_attr($args['aria_label'] ?? $args['title']); ?>">
    <span class="filter-nav__title"><?php echo esc_html($args['title']); ?></span>

    <?php foreach ($items as $item) : ?>
        <a class="filter-nav__pill<?php echo $item['current'] ? ' is-current' : ''; ?>"
            href="<?php echo esc_url($item['url']); ?>"
            <?php echo $item['current'] ? 'aria-current="page"' : ''; ?>>
            <?php echo esc_html($item['label']); ?>
            <span class="filter-nav__count"><?php echo (int) $item['count']; ?></span>
        </a>
    <?php endforeach; ?>
</nav>