<?php

/**
 * Section "Dernières Aventures".
 *
 * @package Travel_Dams
 */

$carnets_query = new WP_Query(array(
    'category_name'       => TD_SLUG_CARNETS, // slug de la catégorie
    'posts_per_page'      => 3,
    'no_found_rows'       => true,
    'ignore_sticky_posts' => true,
));

if (! $carnets_query->have_posts()) {
    return;
}

?>

<section class="carnets-section">

    <div class="container container--wide">

        <div class="section-header">
            <div>
                <span class="eyebrow eyebrow--accent"><?= __('Histoires vécues', 'travel-dams') ?></span>
                <h2 class="section-title"><?php esc_html_e('Carnets de voyages', 'travel-dams'); ?></h2>
                <p class="section-header__lead"><?php esc_html_e("Recopiés de mes carnets, écrits au jour le jour sur la route : les rencontres, les trajets de nuit, les détours imprévus.", 'travel-dams'); ?></p>
                <a href="<?php echo esc_url(travel_dams_get_pillar_link(TD_SLUG_CARNETS)); ?>" class="section-link"><?php esc_html_e('Tous les carnets →', 'travel-dams'); ?></a>
            </div>
        </div>

        <div class="post-grid">
            <?php while ($carnets_query->have_posts()) : $carnets_query->the_post(); ?>

                <?php
                get_template_part(
                    'template-parts/content-card',
                    null,
                    array(
                        // 'variant' => 'photo',
                        'variant' => 'background',
                        'eyebrow' => td_format_date_range(carbon_get_post_meta(get_the_ID(), 'trip_start_date'), carbon_get_post_meta(get_the_ID(), 'trip_end_date')),
                        'show_destination_badge' => true,
                        'badge_label' => td_get_country(get_the_ID()) ? td_get_country(get_the_ID())->name : null,
                        'excerpt' => has_excerpt() ? get_the_excerpt() : null
                    )
                );
                ?>
            <?php endwhile; ?>
        </div>


    </div>
</section>

<?php wp_reset_postdata(); ?>