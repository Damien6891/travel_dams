<?php

/**
 * Template : archive de catégorie native (couvre les 4 piliers éditoriaux)
 */

get_header();

$current_category = get_queried_object();
$image_id = carbon_get_term_meta($current_category->term_id, 'category_cover_image_id');
?>

<main id="primary" class="site-main category-archive">

    <?php
    get_template_part('template-parts/hero', null, array(
        'context'  => 'archive',
        'title'    => single_cat_title('', false),
        'subtitle' => wp_strip_all_tags(category_description()),
        'image_id' => $image_id ? absint($image_id) : 0
    ));
    ?>


    <section class="content">


        <div class="container">

            <?php
            // if (td_is_category_archive(TD_SLUG_CARNETS)) {
            //     get_template_part('template-parts/navigation/filter-nav', null, [
            //         'title'      => __('Pays', 'travel_dams'),
            //         'aria_label' => __('Guides par pays', 'travel_dams'),
            //         'items'      => td_get_guides_country_filters(),
            //     ]);
            // } else {
            //     get_template_part('template-parts/navigation/filter-nav', null, [
            //         'title'      => __('Type', 'travel_dams'),
            //         'aria_label' => __('Filtrer les guides par type', 'travel_dams'),
            //         'items'      => td_get_guides_type_filters(),
            //     ]);
            // }
            if (!td_is_category_archive(TD_SLUG_CARNETS)) {
                get_template_part('template-parts/navigation/filter-nav', null, [
                    'title'      => __('Type', 'travel_dams'),
                    'aria_label' => __('Filtrer les guides par type', 'travel_dams'),
                    'items'      => td_get_guides_type_filters(),
                ]);
            }
            ?>

            <?php if (have_posts()) : ?>

                <div class="post-grid">
                    <?php
                    while (have_posts()) :
                        the_post();
                        get_template_part('template-parts/content', 'card', array(
                            'show_category_badge'    => false, // redondant : on est déjà sur cette catégorie
                            'show_destination_badge' => true,
                            'variant' => 'background',
                            'excerpt' => has_excerpt() ? get_the_excerpt() : false,
                            'footer' => td_format_date_range(carbon_get_post_meta(get_the_ID(), 'trip_start_date'), carbon_get_post_meta(get_the_ID(), 'trip_end_date')),
                            'badge_label' => td_get_badge_label(get_the_ID()),
                            'alt_image' => carbon_get_post_meta(get_the_ID(), 'card_image_alt') ?? null
                        ));
                    endwhile;
                    ?>
                </div>

                <?php
                the_posts_pagination([
                    'mid_size'  => 1,
                    'prev_text' => __('Précédent', 'travel-dams'),
                    'next_text' => __('Suivant', 'travel-dams'),
                    'class'     => 'pagination', // wrapper nommé, réutilisable partout
                ]);
                ?>


            <?php else : ?>

                <p><?php esc_html_e('Aucun article pour le moment.', 'travel-dams'); ?></p>

            <?php endif; ?>

        </div>

    </section>

</main>

<?php get_footer(); ?>