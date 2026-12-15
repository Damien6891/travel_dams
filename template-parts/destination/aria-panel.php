<?php

/**
 * Bandeau photo d'une zone + rangée de pays (pilules avec stats au survol).
 * Utilisé sur la page "Destinations" (Template Name: Destinations).
 *
 * @var array $args { @type WP_Term $zone }
 */

/** @var WP_Term $zone */
$zone = $args['zone'];

$zone_image_id = absint(carbon_get_term_meta($zone->term_id, 'card_image'));
$zone_link     = get_term_link($zone);
$countries     = get_terms(array(
    'taxonomy'   => 'destination',
    'parent'     => $zone->term_id,
    'hide_empty' => false,
    'orderby'    => 'name',
));

if (empty($countries) || is_wp_error($countries)) {
    return;
}

$total_carnets = travel_dams_count_posts_for_destination($zone->term_id, TD_SLUG_CARNETS);
$total_destination_guides  = travel_dams_count_posts_for_destination($zone->term_id, TD_SLUG_DESTINATIONS_GUIDES);
$total_pratical_guides  = travel_dams_count_posts_for_destination($zone->term_id, TD_SLUG_GUIDES);
$total_guides = $total_destination_guides = $total_pratical_guides;

$countries_count = count($countries);
?>

<div class="aria-panel">

    <div class="aria-panel__header section-header">
        <div>
            <h2 class="aria-panel__title"><?= esc_html($zone->name) ?></h2>
            <span class="aria-panel__count"><?= esc_html(sprintf(_n('%d pays', '%d pays', $countries_count, 'travel-dams'), $countries_count)) ?></span>
        </div>
        <!-- <a href="<?= esc_html(is_wp_error($zone_link) ? '#' : $zone_link) ?>" class="aria-panel__link section-link"><?= __('Voir tous', 'travel-dams') ?> &#8594;</a> -->
    </div>

    <div class="aria-panel__countries post-grid">
        <?php foreach ($countries as $country) {

            $card_image_id = null;
            $alt_image = null;
            if (carbon_get_term_meta($country->term_id, 'card_image')) {
                $card_image_id  = carbon_get_term_meta($country->term_id, 'card_image');
                $alt_image = carbon_get_term_meta($country->term_id, 'card_image_alt_text') ? carbon_get_term_meta($country->term_id, 'card_image_alt_text') : null;
            } else {
                $card_image_id = carbon_get_term_meta($country->term_id, 'hero_image');
                $alt_image = carbon_get_term_meta($country->term_id, 'hero_image_alt_text') ? carbon_get_term_meta($country->term_id, 'hero_image_alt_text') : null;
            }

            $country_image_id = absint(carbon_get_term_meta($country->term_id, 'card_image'));
            $country_code = (carbon_get_term_meta($country->term_id, 'country_code'));
            $country_link       = get_term_link($country);
            $carnets            = travel_dams_count_posts_for_destination($country->term_id, TD_SLUG_CARNETS);
            $guides             = travel_dams_count_posts_for_destination($country->term_id, TD_SLUG_GUIDES);
            $guides_destination = travel_dams_count_posts_for_destination($country->term_id, TD_SLUG_DESTINATIONS_GUIDES);
            $total_country_guides = $guides + $guides_destination;
            $eyebrow = '';

            if ($total_country_guides > 0) {
                $eyebrow .= sprintf(_n('%s GUIDE', '%s GUIDES', $total_country_guides, 'travel-dams'), $total_country_guides);
            }

            if ($total_country_guides > 0 && $carnets > 0) {
                $eyebrow .= ' · ';
            }

            if ($carnets > 0) {
                $eyebrow .= sprintf(_n('%s CARNET', '%s CARNETS', $carnets, 'travel-dams'), $carnets);
            }

            get_template_part('template-parts/content-card', null, [
                'term'      => $country,
                'variant'   => 'overlay',
                'title'     => $country->name,
                'link'      => get_term_link($country),
                'excerpt'   => $country->description,
                'image'     => $card_image_id,
                'alt_image' => $alt_image,
                'eyebrow'   => $eyebrow
            ]);
        }
        ?>

    </div>
</div>