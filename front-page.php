<?php
/**
 * Front page — renders block content from the editor.
 *
 * @package ACF_Solutions
 */

get_header();
?>

<main id="primary" class="site-main site-main--front">
	<?php
	while ( have_posts() ) {
		the_post();
		the_content();
	}
	?>
</main>

<?php
get_footer();
