<?php

/**
 * SEO — JSON-LD du site : qui publie le blog (Person) et le site lui-même (WebSite).
 *
 * - Accueil      : WebSite + Person (nom du site dans Google, lien vers Instagram).
 * - Page À propos : AboutPage dont l'entité principale est la Person.
 * - Autres pages  : rien (pas de résultat enrichi possible ; le fil d'Ariane
 *                   reste géré par seo-json-ld-breadcrumb.php).
 *
 * Les @id sont fixes et communs aux deux langues (racine du site + ancre) :
 * seo-json-ld-post.php peut ainsi pointer vers la même Person pour author
 * et publisher, et Google relie toutes les pages à une seule entité.
 *
 * Pas de SearchAction : Google a retiré la « sitelinks search box » fin 2024.
 *
 * À charger depuis functions.php, après seo-helpers.php :
 *   require get_template_directory() . '/inc/seo-json-ld-site.php';
 *
 * @package Travel_Dams
 */

/** Auteur principal du blog (ID utilisateur WordPress). */
const TRAVEL_DAMS_AUTHOR_ID = 1;

/**
 * @id stables des entités du site.
 */
function travel_dams_schema_ids(): array
{
    // get_option('home') = racine du site, sans le préfixe de langue de Polylang.
    $root = trailingslashit(travel_dams_absolute_url(get_option('home'))); // seo-helpers.php

    return array(
        'website' => $root . '#website',
        'person'  => $root . '#damien',
    );
}

/**
 * ID de la page À propos dans la langue affichée (repli sur la page FR).
 */
function travel_dams_get_about_page_id(): int
{
    $page = get_page_by_path('a-propos');

    if (! $page) {
        return 0;
    }

    if (function_exists('pll_get_post')) {
        $translated = pll_get_post($page->ID);
        return $translated ? (int) $translated : (int) $page->ID;
    }

    return (int) $page->ID;
}

/**
 * Entité Person : Damien, auteur et éditeur du blog.
 */
function travel_dams_schema_person(): array
{
    $ids      = travel_dams_schema_ids();
    $about_id = travel_dams_get_about_page_id();

    $person = array(
        '@type'  => 'Person',
        '@id'    => $ids['person'],
        'name'   => get_the_author_meta('display_name', TRAVEL_DAMS_AUTHOR_ID),
        'sameAs' => array(
            'https://www.instagram.com/travel_dams',
            'https://fr.pinterest.com/travel_dams/'
        ),
    );

    if ($about_id) {
        $person['url'] = travel_dams_absolute_url(get_permalink($about_id)); // seo-helpers.php
    }

    return $person;
}

/**
 * Langue de la page au format BCP 47 (fr-FR, en-GB…), suit Polylang.
 */
function travel_dams_schema_language(): string
{
    return str_replace('_', '-', get_locale());
}

add_action('wp_head', function () {
    $ids   = travel_dams_schema_ids();
    $graph = array();

    if (is_front_page()) {
        $website = array(
            '@type'      => 'WebSite',
            '@id'        => $ids['website'],
            'url'        => travel_dams_absolute_url(home_url('/')), // accueil dans la langue affichée
            'name'       => html_entity_decode(get_bloginfo('name'), ENT_QUOTES),
            'inLanguage' => travel_dams_schema_language(),
            'publisher'  => array('@id' => $ids['person']),
        );

        // Reprendre ici la fonction qui produit la meta description de l'accueil,
        // pour rester identique à la balise <meta name="description">.
        // $description = get_bloginfo('description');
        $description = carbon_get_post_meta(get_queried_object_id(), 'seo_description');
        if (! empty($description)) {
            $website['description'] = $description;
        }

        $graph[] = $website;
        $graph[] = travel_dams_schema_person();
    } elseif (is_page() && get_queried_object_id() === travel_dams_get_about_page_id()) {
        $url = travel_dams_absolute_url(get_permalink()); // seo-helpers.php

        $graph[] = array(
            '@type'      => 'AboutPage',
            '@id'        => $url . '#webpage',
            'url'        => $url,
            'name'       => get_the_title(),
            'inLanguage' => travel_dams_schema_language(),
            'isPartOf'   => array('@id' => $ids['website']),
            'mainEntity' => array('@id' => $ids['person']),
        );
        $graph[] = travel_dams_schema_person();
    }

    if (empty($graph)) {
        return;
    }

    echo '<script type="application/ld+json">'
        . wp_json_encode(
            array(
                '@context' => 'https://schema.org',
                '@graph'   => $graph,
            ),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        )
        . '</script>' . "\n";
}, 10);
