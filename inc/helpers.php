<?php

/**
 * Slugs de référence (français) des catégories piliers du thème.
 * Une seule source de vérité, réutilisée pour les WP_Query et les liens.
 */
define('TD_SLUG_CARNETS', 'carnets-de-voyage');
define('TD_SLUG_GUIDES', 'guides-pratiques');
define('TD_SLUG_DESTINATIONS_GUIDES', 'guides-destinations');

/**
 * Retourne le lien de la catégorie d'archive dans la langue courante,
 * à partir de son slug en langue de référence (français).
 *
 * @param string $reference_slug Slug de la catégorie en français.
 * @return string URL de l'archive, ou chaîne vide si introuvable.
 */
function travel_dams_get_pillar_link($reference_slug)
{
    $terms = get_terms(array(
        'taxonomy'   => 'category',
        'slug'       => $reference_slug,
        'lang'       => '', // bypass le filtre de langue Polylang : cherche dans toutes les langues
        'hide_empty' => false,
        'number'     => 1,
    ));


    if (empty($terms) || is_wp_error($terms)) {
        return '';
    }

    $term_id = $terms[0]->term_id;

    if (function_exists('pll_get_term')) {
        $translated_id = pll_get_term($term_id);
        if ($translated_id) {
            $term_id = $translated_id;
        }
    }

    $link = get_category_link($term_id);

    return is_wp_error($link) ? '' : $link;
}

function td_get_guides_category()
{
    $args = array(
        'taxonomy'   => 'category',
        'slug'       => TD_SLUG_GUIDES,
        'hide_empty' => false,
        'number'     => 1,
    );

    // On cherche le terme dans la langue par défaut (celle du slug)
    if (function_exists('pll_default_language')) {
        $args['lang'] = pll_default_language();
    }

    $terms = get_terms($args);
    if (empty($terms) || is_wp_error($terms)) {
        return null;
    }

    $term = $terms[0];

    // On récupère sa traduction dans la langue courante
    if (function_exists('pll_get_term')) {
        $translated_id = pll_get_term($term->term_id);
        if ($translated_id) {
            $term = get_term($translated_id, 'category');
        }
    }

    return $term;
}

/**
 * IDs d'une catégorie et de toutes ses traductions Polylang,
 * à partir de son slug en langue de référence (français).
 *
 * @return int[]
 */
function td_get_category_translation_ids(string $slug): array
{
    static $cache = [];

    if (isset($cache[$slug])) {
        return $cache[$slug];
    }

    $terms = get_terms([
        'taxonomy'   => 'category',
        'slug'       => $slug,
        'hide_empty' => false,
        'number'     => 1,
        'fields'     => 'ids',
        'lang'       => '', // contourne le filtrage de langue de Polylang
    ]);

    if (is_wp_error($terms) || empty($terms)) {
        return $cache[$slug] = [];
    }

    $term_id = (int) $terms[0];

    return $cache[$slug] = function_exists('pll_get_term_translations')
        ? array_map('intval', array_values(pll_get_term_translations($term_id)))
        : [$term_id];
}

/**
 * Vérifie si un post appartient à une catégorie (ou à l'une de ses traductions Polylang).
 *
 * @param string           $slug Slug de la catégorie dans la langue de référence (ex. TD_SLUG_CARNETS).
 * @param int|WP_Post|null $post Post à tester (post courant par défaut).
 */
function td_in_category(string $slug, $post = null): bool
{
    static $cache = [];

    if (! isset($cache[$slug])) {
        $terms = get_terms([
            'taxonomy'   => 'category',
            'slug'       => $slug,
            'hide_empty' => false,
            'number'     => 1,
            'fields'     => 'ids',
            'lang'       => '', // contourne le filtrage de langue de Polylang
        ]);

        if (is_wp_error($terms) || empty($terms)) {
            $cache[$slug] = [];
        } else {
            $term_id = (int) $terms[0];

            $cache[$slug] = function_exists('pll_get_term_translations')
                ? array_map('intval', array_values(pll_get_term_translations($term_id)))
                : [$term_id];
        }
    }

    return ! empty($cache[$slug]) && has_category($cache[$slug], $post);
}

/**
 * Vérifie si on est sur l'archive d'une catégorie (ou de l'une de ses traductions).
 */
function td_is_category_archive(string $slug): bool
{
    $ids = td_get_category_translation_ids($slug);

    return $ids && is_category($ids);
}

/**
 * Formate une plage de dates : "07 AVR. → 04 MAI 2026".
 * Si les années diffèrent : "28 DÉC. 2025 → 04 JANV. 2026".
 * Si la date de fin est vide ou identique : "07 AVR. 2026".
 *
 * @param string      $start Date de début au format Y-m-d.
 * @param string|null $end   Date de fin au format Y-m-d.
 * @param string|null $lang  Code langue (fr|en), langue courante par défaut.
 */
function td_format_date_range(string $start, ?string $end = null, ?string $lang = null): string
{
    $months = [
        'fr' => ['JANV.', 'FÉVR.', 'MARS', 'AVR.', 'MAI', 'JUIN', 'JUIL.', 'AOÛT', 'SEPT.', 'OCT.', 'NOV.', 'DÉC.'],
        'en' => ['JAN.', 'FEB.', 'MAR.', 'APR.', 'MAY', 'JUN.', 'JUL.', 'AUG.', 'SEP.', 'OCT.', 'NOV.', 'DEC.'],
    ];

    $lang ??= function_exists('pll_current_language') ? pll_current_language('slug') : substr(determine_locale(), 0, 2);
    $map    = $months[$lang] ?? $months['en'];

    $start_dt = DateTimeImmutable::createFromFormat('!Y-m-d', $start);
    if (! $start_dt) {
        return '';
    }

    $end_dt = $end ? DateTimeImmutable::createFromFormat('!Y-m-d', $end) : false;

    $format = static fn(DateTimeImmutable $d, bool $with_year): string =>
    $d->format('d') . ' ' . $map[(int) $d->format('n') - 1] . ($with_year ? ' ' . $d->format('Y') : '');

    // Date unique.
    if (! $end_dt || $end_dt == $start_dt) {
        return $format($start_dt, true);
    }

    $same_year = $start_dt->format('Y') === $end_dt->format('Y');

    return $format($start_dt, ! $same_year) . ' → ' . $format($end_dt, true);
}

/**
 * Résout les destinations "coup de cœur" choisies en Réglages > Accueil
 * (Carbon Fields, voir inc/carbon-fields/options-homepage.php).
 *
 * @return array{term: WP_Term, image_id: int, description: string}[]
 */
function travel_dams_get_homepage_favorites()
{
    $rows      = carbon_get_theme_option('homepage_favorite_destinations');
    $favorites = array();

    if (empty($rows)) {
        return $favorites;
    }

    $has_pll = function_exists('pll_get_term');
    $lang = $has_pll ? pll_current_language('slug') : '';
    $default_lang = $has_pll ? pll_default_language('slug') : '';

    $override_key = (!$lang || $lang === $default_lang) ? 'description_override' : 'description_override_' . $lang;



    foreach ($rows as $row) {
        $source_id = absint($row['destination_term'][0]['id'] ?? 0);

        if (!$source_id) {
            continue;
        }

        $term_id = $source_id;
        if ($has_pll && $lang) {
            $term_id = pll_get_term($source_id, $lang);

            if (!$term_id) {
                continue;
            }
        }

        $term = get_term($term_id, 'destination');
        if (!$term || is_wp_error($term)) {
            continue;
        }

        $image_id = absint(carbon_get_term_meta($term_id, 'card_image')) ?: absint(carbon_get_term_meta($source_id, 'card_image'));
        $alt_image = carbon_get_term_meta($term_id, 'card_image_alt_text') ? carbon_get_term_meta($term_id, 'card_image_alt_text') : null;

        $favorites[] = array(
            'term' => $term,
            'image_id' => $image_id,
            'alt_image' => $alt_image,
            'description' => ($row[$override_key] ?? '') ?: wp_trim_words($term->description, 6, '...')
        );
    }

    return $favorites;
}

/**
 * Compte les articles d'un terme `destination` (et sa descendance) pour un
 * pilier donné (carnets-de-voyage, guides-destinations...). Utilisé pour les
 * pastilles "X CARNETS · Y GUIDES" des tuiles pays/zone.
 */
function travel_dams_count_posts_for_destination($term_id, $pillar_slug_fr)
{
    $cat_id = travel_dams_get_pillar_term_id($pillar_slug_fr);

    if (! $cat_id) {
        return 0;
    }

    $query = new WP_Query(array(
        'post_type'      => 'post',
        'posts_per_page' => 1,
        'no_found_rows'  => false,
        'fields'         => 'ids',
        'cat'            => $cat_id,
        'tax_query'      => array(
            array(
                'taxonomy'         => 'destination',
                'field'            => 'term_id',
                'terms'            => $term_id,
                'include_children' => true,
            ),
        ),
    ));

    return (int) $query->found_posts;
}

/**
 * Retire le préfixe /category/ des URLs d'archives de catégorie.
 */
add_filter('category_link', function ($link) {
    return str_replace('/category/', '/', $link);
});

/**
 * Ajoute les règles de réécriture correspondantes pour que ces URLs
 * sans préfixe résolvent correctement.
 */
add_filter('category_rewrite_rules', function ($rules) {
    $categories = get_categories(array('hide_empty' => false));
    $new_rules  = array();

    foreach ($categories as $category) {
        $slug = $category->slug;

        $new_rules[$slug . '/?$']                              = 'index.php?category_name=' . $slug;
        $new_rules[$slug . '/page/([0-9]{1,})/?$']              = 'index.php?category_name=' . $slug . '&paged=$matches[1]';
        $new_rules[$slug . '/feed/(feed|rdf|rss|rss2|atom)/?$'] = 'index.php?category_name=' . $slug . '&feed=$matches[1]';
    }

    return $new_rules + $rules;
});

/**
 * Get "A propos" texte for Home page depending current language
 */
/**
 * Récupère une option Theme Options traduite, avec fallback FR.
 *
 * @param string        $base_field Nom du champ sans suffixe de langue (ex: 'homepage_about').
 * @param callable|null $resolver   Callback optionnel (mixed $value) => mixed, pour transformer
 *                                  la valeur brute (ex: résoudre un champ association en URL/titre).
 */
function td_get_translated_option(string $base_field, ?callable $resolver = null)
{
    $lang = function_exists('pll_current_language') ? pll_current_language() : 'fr';

    $value = carbon_get_theme_option($base_field . '_' . $lang);

    if (empty($value) && $lang !== 'fr') {
        $value = carbon_get_theme_option($base_field . '_fr');
    }

    if ($resolver) {
        return $value ? $resolver($value) : null;
    }

    return $value ?: '';
}

function td_resolve_page_link(array $value): array
{
    $page_id = $value[0]['id'] ?? null;

    return array(
        'page_url'   => $page_id ? get_permalink($page_id) : '',
        'page_title' => $page_id ? get_the_title($page_id) : '',
    );
}

/**
 * Retourne les termes "destination" d'un post (tableau vide si aucun).
 *
 * @param int|WP_Post|null $post
 * @return WP_Term[]
 */
function td_get_destinations($post = null): array
{
    $terms = get_the_terms($post ?? get_the_ID(), 'destination');

    return (is_array($terms)) ? $terms : [];
}

/**
 * Retourne les pays d'un post (termes enfants).
 *
 * @return WP_Term[]
 */
function td_get_countries($post = null): array
{
    return array_values(array_filter(
        td_get_destinations($post),
        static fn(WP_Term $term): bool => 0 !== $term->parent
    ));
}

function td_get_countries_count(): int
{

    $terms = get_terms([
        'taxonomy' => 'destination',
        'hide_empty' => false,
        'fields' => 'id=>parent'
    ]);

    $children = array_filter($terms);
    $countries_count = count($children);

    return $countries_count;
}

/**
 * Retourne le premier pays d'un post.
 */
function td_get_country($post = null): ?WP_Term
{
    return td_get_countries($post)[0] ?? null;
}

/**
 * Retourne le continent d'un post.
 * Si seul le pays est coché, le continent est déduit de son parent.
 */
function td_get_continent($post = null): ?WP_Term
{
    foreach (td_get_destinations($post) as $term) {
        if (0 === $term->parent) {
            return $term;
        }
    }

    $country = td_get_country($post);

    if ($country) {
        $parent = get_term($country->parent, 'destination');

        return ($parent instanceof WP_Term) ? $parent : null;
    }

    return null;
}

function td_get_badge_label($post_id)
{
    $continent = td_get_continent($post_id) ? td_get_continent($post_id)->name : null;
    $country = td_get_country($post_id) ? td_get_country($post_id)->name : null;
    $badge_label = null;

    if (!$continent && !$country) {
        return null;
    }

    if ($continent) {
        $badge_label = $continent;
    }

    if ($continent && $country) {
        $badge_label .= ' - ' . $country;
    }

    if (!$continent && $country) {
        $badge_label = $country;
    }

    return $badge_label;
}

function td_get_destinations_page()
{
    $page = get_page_by_path('destinations')->ID;

    if (!function_exists('pll_get_post')) {
        return $page;
    }

    $page_id = pll_get_post($page);


    return get_permalink($page_id);
}

/**
 * URL de la page « Tous les guides ».
 * $lang : 'fr', 'en' ou null (langue affichée).
 */
function td_get_guides_page_url($lang = null)
{
    $ids = get_posts([
        'post_type'      => 'page',
        'post_status'    => 'publish',
        'meta_key'       => '_wp_page_template',
        'meta_value'     => 'page-guides.php', // chemin du modèle depuis la racine du thème
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'lang'           => 'fr', // on part toujours de la page FR
    ]);

    if (! $ids) {
        return '';
    }

    $id = $ids[0];

    if (function_exists('pll_get_post')) {
        $lang       = $lang ?: pll_current_language();
        $translated = pll_get_post($id, $lang);
        if ($translated) {
            $id = $translated;
        }
    }

    return get_permalink($id);
}



/**
 * IDs des deux catégories de guides, dans la langue affichée.
 */
function td_get_guides_category_ids()
{
    $ids = get_terms([
        'taxonomy'   => 'category',
        'slug'       => [TD_SLUG_GUIDES, TD_SLUG_DESTINATIONS_GUIDES],
        'hide_empty' => false,
        'fields'     => 'ids',
        'lang'       => 'fr', // les slugs sont ceux des catégories FR
    ]);

    if (is_wp_error($ids) || ! $ids) {
        return [];
    }

    if (function_exists('pll_get_term')) {
        $ids = array_map('pll_get_term', $ids); // traduction dans la langue courante
    }

    return array_values(array_filter($ids));
}

function td_get_category_card_label(WP_Term $cat): string
{
    $singular = carbon_get_term_meta($cat->term_id, 'td_singular_label');
    return $singular ?: $cat->name;
}
