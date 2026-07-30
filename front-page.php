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
	// Step 2: static desktop markup. Later replaced by the ACF Gutenberg block.
	get_template_part( 'template-parts/case-study-tabs' );
	?>
</main>

<?php
get_footer();
