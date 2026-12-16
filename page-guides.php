<?php

/**
 * Template Name: Tous les guides
 */
get_header();

$cat_ids = td_get_guides_category_ids();
$paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));

$guides = new WP_Query([
    'post_type'           => 'post',
    'category__in'        => $cat_ids,
    'posts_per_page'      => 12,
    'paged'               => $paged,
    'ignore_sticky_posts' => true,
]);

// Tous les guides de la langue affichée (seulement les IDs, sans pagination)
$guide_ids = (new WP_Query([
    'post_type'      => 'post',
    'category__in'   => td_get_guides_category_ids() ?: [0],
    'posts_per_page' => -1,
    'fields'         => 'ids',
    'no_found_rows'  => true,
]))->posts;

// Une ligne par couple guide / destination, puis on compte les pays
$countries = [];
if ($guide_ids) {
    $terms = wp_get_object_terms($guide_ids, 'destination', ['fields' => 'all_with_object_id']);
    foreach ($terms as $term) {
        if (0 === $term->parent) {
            continue; // un continent, pas un pays
        }
        if (! isset($countries[$term->term_id])) {
            $countries[$term->term_id] = ['term' => $term, 'count' => 0];
        }
        $countries[$term->term_id]['count']++;
    }
}
?>

<main class="site-main guides-archive">

    <?php while (have_posts()) : the_post(); ?>
        <?php
        get_template_part('template-parts/hero', null, array(
            'context'  => 'archive',
            // 'title'    => single_cat_title('', false),
            'subtitle' => get_the_excerpt(),
            // 'image_id' => $image_id ? absint($image_id) : 0
        ));
        ?>

        <?php if (!empty(get_the_content())) : ?>
            <div class="entry-content">
                <?php the_content(); ?>

            </div>
        <?php endif ?>


    <?php endwhile; ?>
    <div class="container">

        <div class="guides-filters">

            <?php
            get_template_part('template-parts/navigation/filter-nav', null, [
                'title'      => __('Type', 'travel_dams'),
                'aria_label' => __('Filtrer les guides par type', 'travel_dams'),
                'items'      => td_get_guides_type_filters(),
            ]);

            get_template_part('template-parts/navigation/filter-nav', null, [
                'title'      => __('Pays', 'travel_dams'),
                'aria_label' => __('Guides par pays', 'travel_dams'),
                'items'      => td_get_guides_country_filters(),
            ]);
            ?>
        </div>

        <?php if ($guides->have_posts()) : ?>
            <div class="post-grid">
                <?php while ($guides->have_posts()) : $guides->the_post();
                    // ta carte habituelle, avec le libellé de catégorie affiché
                    get_template_part('template-parts/content-card', null, [
                        'show_category' => true,
                        'variant' => 'background',
                        'show_destination_badge' => true,
                        'badge_label' => td_get_badge_label(get_the_ID()),
                        'excerpt' => has_excerpt() ? get_the_excerpt() : false,
                        'eyebrow' => strtoupper(get_the_category()[0]->name),
                        'alt_image' => carbon_get_post_meta(get_the_ID(), 'cover_alt') ?? null
                    ]);

                endwhile; ?>
            </div>


            <?php td_pagination($guides, $paged) ?>

        <?php endif;
        wp_reset_postdata(); ?>
    </div>
</main>

<?php get_footer();
