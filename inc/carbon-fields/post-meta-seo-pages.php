<?php

/**
 * Champs Carbon Fields — titre SEO et meta description sur toutes les pages
 * (accueil, À propos, Destinations, Guides, pages légales…).
 *
 * Le site n'a que quelques pages : un seul conteneur pour toutes est plus
 * simple qu'une liste de pages « stratégiques » à tenir à jour.
 *
 * Champs vides :
 * - titre : titre de la page + nom du site (comportement par défaut de WP) ;
 * - description : aucune balise. Sur les pages, l'extrait sert de sous-titre
 *   du hero, pas de résumé, donc il n'est pas repris (voir inc/seo-meta-output.php).
 *
 * Les champs des articles sont définis à part, dans inc/carbon-fields/post-meta-seo.php.
 *
 * @package Travel_Dams
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

/** @disregard P1013 */
Container::make('post_meta', __('SEO', 'travel-dams'))
    ->where('post_type', '=', 'page')
    ->add_fields(array(
        Field::make('text', 'seo_title', __('Titre SEO', 'travel-dams'))
            ->set_help_text(__('~60 caractères. Laisser vide pour utiliser le titre de la page + nom du site.', 'travel-dams'))
            ->set_attribute('maxLength', 70),

        Field::make('textarea', 'seo_description', __('Meta description', 'travel-dams'))
            ->set_help_text(__('~155 caractères. Laisser vide : aucune meta description, Google choisit lui-même un extrait de la page.', 'travel-dams'))
            ->set_attribute('maxLength', 170)
            ->set_rows(3),

        Field::make('text', 'cover_alt_page', 'Texte alternatif pour image de couverture en anglais.')
    ));
