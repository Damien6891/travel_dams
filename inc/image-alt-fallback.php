<?php

/**
 * Bloc Image : si l'alt du bloc est vide, reprendre celui de la médiathèque
 * au moment de l'affichage. L'alt est copié dans le bloc à l'insertion et ne
 * suit pas les modifications faites ensuite dans la médiathèque.
 * Un alt rempli dans le bloc n'est jamais modifié.
 *
 * @package Travel_Dams
 */

add_filter('render_block_core/image', function ($content, $block) {
    $attachment_id = $block['attrs']['id'] ?? 0;

    if (! $attachment_id) {
        return $content;
    }

    $processor = new WP_HTML_Tag_Processor($content);

    if (! $processor->next_tag('img')) {
        return $content;
    }

    $alt = $processor->get_attribute('alt');

    if (is_string($alt) && '' !== trim($alt)) {
        return $content;
    }

    $library_alt = get_post_meta($attachment_id, '_wp_attachment_image_alt', true);

    if (empty($library_alt)) {
        return $content;
    }

    $processor->set_attribute('alt', $library_alt);

    return $processor->get_updated_html();
}, 10, 2);
