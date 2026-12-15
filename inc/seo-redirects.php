<?php

/**
 * Anciennes URL de pays (/destinations/<région>/<pays>/) → nouvelle URL, en 301.
 */
add_action('template_redirect', function () {
    if (! is_404()) {
        return;
    }
    $path = trim((string) wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    if (! preg_match('#^(?:en/)?destinations/[^/]+/([^/]+)$#', $path, $m)) {
        return;
    }
    $terms = get_terms(array(
        'taxonomy'   => 'destination',
        'slug'       => sanitize_title($m[1]),
        'hide_empty' => false,
        'lang'       => '', // chercher dans toutes les langues
    ));
    if (is_wp_error($terms) || empty($terms)) {
        return;
    }
    $link = get_term_link($terms[0]);
    if (! is_wp_error($link)) {
        wp_safe_redirect($link, 301);
        exit;
    }
});
