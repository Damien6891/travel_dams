<?php

/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package travel_dams
 */

get_header();

?>

<main id="primary" class="site-main">


	<?php
	get_template_part('template-parts/hero', null, array(
		// 'eyebrow' => 'eyebrow',
		'title'   => get_the_title(),
		'byline'  => get_the_excerpt(),
		'image_id' =>  get_post_thumbnail_id(),
		'image_alt' => carbon_get_post_meta(get_the_ID(), 'cover_alt_page') ??  null
	))
	?>

	<?php
	while (have_posts()) :
		the_post();

		get_template_part('template-parts/content', 'page');

		// If comments are open or we have at least one comment, load up the comment template.
		if (comments_open() || get_comments_number()) :
			comments_template();
		endif;

	endwhile; // End of the loop.
	?>

</main><!-- #main -->

<?php
// get_sidebar();
get_footer();
