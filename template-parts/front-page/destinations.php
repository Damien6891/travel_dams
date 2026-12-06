<?php

/**
 * Section "Destinations Coup de Cœur" — sélection éditoriale
 * (Réglages > Accueil, voir travel_dams_get_homepage_favorites()).
 *
 * @package Travel_Dams
 */


$favorites = travel_dams_get_homepage_favorites();

$featured_ids = array_filter(array_map(
    fn($fav) => $fav['term'] instanceof WP_Term ? $fav['term']->term_id : 0,
    $favorites
));


$other_destinations = get_terms([
    'taxonomy'   => 'destination',
    'childless'  => true,
    'exclude'    => $featured_ids,
    'hide_empty' => true,
    'orderby'    => 'name',
    'order'      => 'ASC',
]);

$destinations_count = count($favorites) + count($other_destinations);

if (empty($favorites)) {
    return;
}
?>

<section class="destination-section">

    <div class="container container--wide">

        <div class="section-header">
            <div>
                <span class="eyebrow eyebrow--accent"><?= $destinations_count . ' ' . __('pays, de l\'Arménie au Vietnam', 'travel-dams') ?></span>
                <h2 class="section-title"><?php esc_html_e('Explorer par destination', 'travel-dams'); ?></h2>
                <p class="section-header__lead"><?php esc_html_e("Des pays traversés en sac à dos, parfois en quelques jours, parfois pendant un mois. Chacun avec son carnet, et bientôt ses guides.", 'travel-dams'); ?></p>
            </div>
            <a href="<?php echo esc_url(td_get_destinations_page()); ?>" class="section-link"><?php esc_html_e('Toutes les destinations →', 'travel-dams'); ?></a>
        </div>


        <div class="post-grid">
            <?php foreach ($favorites as $favorite) {

                // $alt_card_image = !empty(carbon_get_term_meta($favorite['term']->term_id, 'card_image_alt_text')) ? carbon_get_term_meta($favorite['term']->term_id, 'card_image_alt_text') : null;
                $term = $favorite['term'];

                $parent = $term->parent
                    ? get_term($term->parent, $term->taxonomy)
                    : null;
                $category_link = get_category_link($term);

                get_template_part(
                    'template-parts/content-card',
                    null,
                    array(
                        'term'      => $term,
                        'variant'   => 'overlay',
                        'eyebrow'   => $parent && !is_wp_error($parent) ? $parent->name : null,
                        'title'     => $term->name,
                        'image'     => $favorite['image_id'] ?? 0,
                        'alt_image' => $favorite['alt_image'] ?? null,
                        'link'      => get_term_link($term),
                        // 'link'      => $category_link,
                        'excerpt'   => $term->description
                    )
                );
            }
            ?>

        </div>


        <div class="other-destinations">
            <p class="other-destinations__title"><?= __('Et aussi', 'travel-dams') ?></p>

            <?php foreach ($other_destinations as $destination) : ?>

                <a href="<?= get_category_link($destination) ?>" class="btn btn--white "><?= $destination->name ?></a>

            <?php endforeach ?>
        </div>


    </div>
</section>