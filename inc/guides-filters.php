<?php

/**
 * Filtres par type : Tous + les deux catégories de guides.
 */
function td_get_guides_type_filters()
{
    $items = [];
    $total = 0;

    foreach (td_get_guides_category_ids() as $cat_id) {
        $cat  = get_term($cat_id, 'category');
        $link = $cat && ! is_wp_error($cat) ? get_term_link($cat) : null;
        if (! $link || is_wp_error($link)) {
            continue;
        }
        $total  += (int) $cat->count;
        $items[] = [
            'label'   => $cat->name,
            'url'     => $link,
            'count'   => (int) $cat->count,
            'current' => is_category($cat->term_id),
        ];
    }

    array_unshift($items, [
        'label'   => __('Tous', 'travel_dams'),
        'url'     => td_get_guides_page_url(),
        'count'   => $total,
        'current' => is_page_template('page-guides.php'),
    ]);

    return $items;
}

/**
 * Filtres par pays : seulement les pays qui ont au moins un guide.
 */
function td_get_guides_country_filters()
{
    $guide_ids = (new WP_Query([
        'post_type'      => 'post',
        'category__in'   => td_get_guides_category_ids() ?: [0],
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'no_found_rows'  => true,
    ]))->posts;

    if (! $guide_ids) {
        return [];
    }

    $countries = [];
    $terms     = wp_get_object_terms($guide_ids, 'destination', ['fields' => 'all_with_object_id']);

    foreach ($terms as $term) {
        if (0 === $term->parent) {
            continue; // continent
        }
        if (! isset($countries[$term->term_id])) {
            $link = get_term_link($term);
            if (is_wp_error($link)) {
                continue;
            }
            $countries[$term->term_id] = [
                'label'   => $term->name,
                'url'     => $link,
                'count'   => 0,
                'current' => false,
            ];
        }
        $countries[$term->term_id]['count']++;
    }

    uasort($countries, fn($a, $b) => strcmp($a['label'], $b['label']));

    return array_values($countries);
}
