<?php

/**
 * Section "Derniers articles" — posts récents de n'importe quel pays
 * appartenant à la zone courante.
 *
 * @var array $args { @type WP_Term $zone, @type string $title }
 */

/** @var WP_Term $zone */
$zone  = $args['zone'];
$title = $args['title'] ?? __('Derniers articles', 'travel-dams');

$query = new WP_Query(array(
    'post_type'      => 'post',
    'posts_per_page' => 3,
    'no_found_rows'  => true,
    'tax_query'      => array(
        array(
            'taxonomy'         => 'destination',
            'field'            => 'term_id',
            'terms'            => $zone->term_id,
            'include_children' => true,
        ),
    ),
));

if (! $query->have_posts()) {
    return;
}
?>

<section class="latest-articles">
    <div class="section-header">
        <h2 class="section-title"><?php echo esc_html($title); ?></h2>
        <!-- <a href="<?php echo esc_url(get_term_link($zone)); ?>" class="section-link"><?php esc_html_e('Tout voir →', 'travel-dams'); ?></a> -->
    </div>

    <div class="latest-articles__grid">
        <?php while ($query->have_posts()) : $query->the_post(); ?>

            <?php
            $alt_image = null;

            if (!td_in_category(TD_SLUG_CARNETS, get_the_ID())) {
                $alt_image = carbon_get_post_meta(get_the_ID(), 'cover_alt');
            } else {
                $alt_image = carbon_get_post_meta(get_the_ID(), 'card_image_alt') ?? null;
            }

            get_template_part(
                'template-parts/content-card',
                null,
                array(
                    'eyebrow' => strtoupper(td_get_countries(get_the_ID())[0]->name),
                    'badge_label' => get_the_category(get_the_ID())[0]->name ?? null,
                    'alt_image' => $alt_image,
                    'footer' => esc_html(get_the_date())
                    // 'excerpt' => has_excerpt($post->ID) ? get_the_excerpt($post->ID) : null
                )
            );
            ?>

        <?php endwhile; ?>
    </div>
</section>

<?php wp_reset_postdata(); ?>