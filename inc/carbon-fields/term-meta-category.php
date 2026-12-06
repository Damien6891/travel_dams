<?php

/**
 * Carbon Fields - cover image for categories
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

Container::make('term_meta', __('Image de couverture', 'travel-dams'))
    ->where('term_taxonomy', '=', 'category')
    ->add_fields(array(
        FIeld::make('text', 'td_singular_label', 'Libellé au singulier (cartes)'),
        Field::make('image', 'category_cover_image_id', __('Image de couverture', 'travel-dams')),
    ));
