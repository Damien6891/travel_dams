<?php

/**
 * Grille des pays d'une zone (niveau "continent") — tuiles photo avec
 * compteur carnets/guides (voir CountryCard du design system).
 *
 * @var array $args { @type WP_Term $zone }
 */

/** @var WP_Term $zone */
$zone = $args['zone'];

$countries = get_terms(array(
    'taxonomy'   => 'destination',
    'parent'     => $zone->term_id,
    'hide_empty' => false,
    'orderby'    => 'name',
));

if (empty($countries)) :
?>
    <p><?php esc_html_e('Aucune destination pour le moment dans cette zone.', 'travel-dams'); ?></p>
<?php
    return;
endif;
?>

<div class="section-header">
    <div>
        <h2 class="section-title"><?php esc_html_e('Parcourir par pays', 'travel-dams'); ?></h2>
        <p class="section-header__lead"><?php esc_html_e('Choisissez un pays : mes carnets de voyage, recopiés des notes prises sur la route, et mes guides testés sur place.', 'travel-dams'); ?></p>
    </div>
    <!-- <div class="view-toggle" role="group" aria-label="<?php esc_attr_e('Mode d\'affichage', 'travel-dams'); ?>">
        <button type="button" class="icon-btn is-active" data-view="grid" aria-pressed="true" aria-label="<?php esc_attr_e('Vue en grille', 'travel-dams'); ?>" title="<?php esc_attr_e('Vue en grille', 'travel-dams'); ?>">▦</button>
        <button type="button" class="icon-btn" data-view="list" aria-pressed="false" aria-label="<?php esc_attr_e('Vue en liste', 'travel-dams'); ?>" title="<?php esc_attr_e('Vue en liste', 'travel-dams'); ?>">☰</button>
    </div> -->
</div>

<div class="post-grid countries-grid">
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