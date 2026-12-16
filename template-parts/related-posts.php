<?php

/**
 * @param array $args {
 *     @type WP_Post[] $posts Articles à afficher.
 *     @type string    $title Titre de la section (optionnel).
 * }
 */

if (empty($args['posts'])) {
    return;
}

$posts = $args['posts'];
$title = $args['title'] ?? __('À lire aussi', 'travel-dams');
?>
<section class="destination-section">
    <h2 class="destination-section__title"><?php echo esc_html($title); ?></h2>
    <div class="post-grid">
        <?php foreach ($posts as $post) :
            setup_postdata($post);
            $alt_image = null;

            if (!td_in_category(TD_SLUG_CARNETS, $post->ID)) {
                $alt_image = carbon_get_post_meta($post->ID, 'cover_alt') ?? null;
            } else {
                $alt_image = carbon_get_post_meta($post->ID, 'card_image_alt');
            }
        ?>



            <?php get_template_part(
                'template-parts/content-card',
                null,
                array(
                    // 'show_category_badge' => false
                    // 'variant' => 'background',
                    'badge_label' => get_the_category($post->ID)[0]->name ?? null,
                    'alt_image' => $alt_image
                    // 'excerpt' => has_excerpt($post->ID) ? get_the_excerpt($post->ID) : null
                )
            ); ?>


        <?php endforeach;
        wp_reset_postdata();
        ?>
    </div>
</section>