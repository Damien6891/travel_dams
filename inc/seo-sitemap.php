<?php

/**
 * Sitemap : garder les régions de la taxonomie Destinations même si aucun
 * article n'y est coché directement (les articles sont rangés dans un pays).
 */
add_filter('wp_sitemaps_taxonomies_query_args', function ($args, $taxonomy) {
    if ('destination' === $taxonomy) {
        $args['hide_empty']   = true;
        $args['hierarchical'] = true; // garde un terme vide s'il a des enfants non vides
    }
    return $args;
}, 10, 2);
