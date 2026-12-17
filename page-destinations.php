<?php

/**
 * Template Name: Destinations
 */

get_header();



?>

<main id="primary" class="site-main">

    <?php get_template_part('template-parts/hero', null, [
        'context'  => 'destinations',
        'eyebrow'  => td_get_countries_count() . ' ' . __('pays', 'travel-dams'),
        'title'    => get_the_title(),
        'subtitle' => has_excerpt() ? get_the_excerpt() : null,
        // 'subtitle' => __('Deux continents, dix pays, un même engagement : le voyage lent et respectueux des terres que nous traversons.', 'travel-dams'),
        'image_id' => get_post_thumbnail_id(),
    ]); ?>


    <?php while (have_posts()) : the_post(); ?>
        <?php if (get_the_content()) : ?>
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        <?php endif; ?>
    <?php endwhile; ?>

    <?php
    $zones = td_get_regions();
    // $zones = get_terms([
    //     'taxonomy'   => 'destination',
    //     'parent'     => 0,
    //     'hide_empty' => true,
    //     'orderby'    => 'name',
    // ]);
    ?>

    <section class="destinations-overview">
        <div class="container container--wide">
            <?php

            // get_template_part(
            //     'template-parts/section-heading',
            //     null,
            //     [
            //         'title' => __("Par continent", 'travel-dams'),
            //         'eyebrow' => __("Parcourir", 'travel-dams'),
            //         // 'description' => 'super description',
            //     ]
            // )
            ?>


            <div class="aria-panels">
                <?php foreach ($zones as $zone) : ?>
                    <?php get_template_part('template-parts/destination/aria-panel', null, ['zone' => $zone]); ?>
                <?php endforeach; ?>
            </div>

        </div>
    </section>


</main><!-- #primary -->

<?php
get_footer();
