<?php

/**
 * Carte d'affichage d'un article — réutilisée dans toutes les grilles du site
 * @var bool   $args['show_category_badge']    Afficher le badge de catégorie. Défaut : true.
 * @var string $args['variant']                'default' (carte blanche), 'photo' (texte sous l'image,
 *                                              voir ArticleCard) ou 'overlay' (texte incrusté sur l'image).
 * @var bool   $args['feature']                Carte "hero" en bento (occupe 2 colonnes). Défaut false.
 * @var string|null $args['badge_label']        Affiche le badge avec le texte indiqué
 * @var string|null $args['title']        Titre de la carte
 * @var string|null $args['link']        Lien vers url de la carte, si null permalink
 * @var array|null $args
 */

$term                   = $args['term'] ?? null;
$post_id                = $term ? null : get_the_ID();
$variant                = $args['variant'] ?? 'default';
$feature                = ! empty($args['feature']);
$eyebrow                = $args['eyebrow'] ?? null;
$excerpt                = $args['excerpt'] ?? null;
$footer_content         = $args['footer'] ?? null;
$badge_label            = $args['badge_label'] ?? null;
$badge_style            = $args['badge_style'] ?? null;
$highlighted            = $args['highlighted'] ?? false;
$showHighlighted        = $args['show_highlighted'] ??  false;
// $title                  = carbon_get_post_meta(get_the_ID(), 'breadcrumb_title') ?: get_the_title();
$title = null;
$image = null;
$pastilles = empty($args['term']) ? carbon_get_post_meta(get_the_ID(), 'td_pastilles') : array();
$alt_image = $args['alt_image'] ?? null;
$link = $args['link'] ?? get_the_permalink();

$classes = array('content-card', 'content-card--' . $variant);

if ($highlighted) {
    $size = 'medium';
    $classes[] = 'content-card--highlighted';
} elseif ('overlay' === $variant) {
    $size = 'travel-dams-tile';
} else {
    $size = 'travel-dams-card';
}

$image_attrs = array(
    'class'     => 'content-card__image',
    'sizes'     => '(min-width: 1024px) 340px, (min-width: 640px) 50vw, 100vw',
    'loading'   => 'lazy'
);

if ($alt_image) {
    $image_attrs['alt'] = $alt_image;
}

if (array_key_exists('image', $args)) {
    $image_id = $args['image'] ? (int) $args['image'] : 0;
    $image = $image_id ? wp_get_attachment_image($image_id, $size, false, $image_attrs) : null;
} else {
    $image = has_post_thumbnail() ? get_the_post_thumbnail(get_the_ID(), $size, $image_attrs) : null;
}

if (array_key_exists('title', $args)) {
    $title = $args['title'];
} else {
    $title = carbon_get_post_meta(get_the_ID(), 'breadcrumb_title') ?: get_the_title();
}

// $categories   = get_the_category();
// $destinations = get_the_terms(get_the_ID(), 'destination');

if ($feature) {
    $classes[] = 'content-card--feature';
}



$image_attrs = array(
    'class' => 'content-card__image',
);

?>

<?php if ($term) : ?>
    <article class="<?php echo esc_attr(implode(' ', array_merge($classes, ['content-card--term', 'destination-' . $term->slug]))); ?>">
    <?php else : ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class($classes); ?>>
        <?php endif ?>

        <div class="content-card__thumbnail">

            <?php if ($image) : ?>
                <?php echo $image ?>
            <?php else : ?>
                <div class="content-card__placeholder" aria-hidden="true"></div>
            <?php endif; ?>

            <?php if ($badge_label) : ?>
                <span class="badge <?= $badge_style ? 'badge--' . $badge_style : 'badge--tag' ?> content-card__badge">
                    <?php echo esc_html($badge_label); ?>
                </span>
            <?php endif; ?>

        </div>

        <div class="content-card__body">

            <?php if ($eyebrow) : ?>
                <div class="content-card__eyebrow">
                    <?php echo esc_html($eyebrow) ?>
                </div>
            <?php endif ?>

            <h3 class="content-card__title">
                <a href="<?= esc_url($link) ?>"><?= esc_html($title) ?></a>
            </h3>

            <?php if ($excerpt) : ?>
                <div class="content-card__excerpt">
                    <?php echo esc_html($excerpt); ?>
                </div>
            <?php endif; ?>

            <?php if ($footer_content || !empty($pastilles)) : ?>
                <div class="content-card__footer">
                    <?php if ($footer_content) : ?>
                        <span><?= $footer_content ?></span>
                    <?php endif ?>

                    <?php if (!empty($pastilles)) : ?>
                        <div class="badges">
                            <?php foreach ($pastilles as $pastille) : ?>
                                <span class="badge badge--light ">
                                    <?php echo esc_html($pastille['label']); ?>
                                </span>
                            <?php endforeach ?>
                        </div>
                    <?php endif ?>
                </div>
            <?php endif ?>


        </div>

        </article>