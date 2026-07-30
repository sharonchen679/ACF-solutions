<?php
/**
 * ACF-solutions theme bootstrap.
 *
 * @package ACF_Solutions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ACF_SOLUTIONS_VERSION', '0.4.3' );

/**
 * Theme supports.
 */
function acf_solutions_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'acf_solutions_setup' );

/**
 * Front-end base styles.
 */
function acf_solutions_enqueue_assets() {
	wp_enqueue_style(
		'acf-solutions-fonts',
		'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'acf-solutions-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'acf-solutions-fonts' ),
		ACF_SOLUTIONS_VERSION
	);

	wp_enqueue_style(
		'acf-solutions-case-study-tabs',
		get_template_directory_uri() . '/assets/css/case-study-tabs.css',
		array( 'acf-solutions-main' ),
		ACF_SOLUTIONS_VERSION
	);

	wp_enqueue_script(
		'acf-solutions-tabs',
		get_template_directory_uri() . '/assets/js/tabs.js',
		array(),
		ACF_SOLUTIONS_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'acf_solutions_enqueue_assets' );

/**
 * ACF Local JSON save path.
 *
 * @param string $path Default path.
 * @return string
 */
function acf_solutions_acf_json_save_point( $path ) {
	return get_stylesheet_directory() . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'acf_solutions_acf_json_save_point' );

/**
 * ACF Local JSON load path.
 *
 * @param array $paths Load paths.
 * @return array
 */
function acf_solutions_acf_json_load_point( $paths ) {
	unset( $paths[0] );
	$paths[] = get_stylesheet_directory() . '/acf-json';
	return $paths;
}
add_filter( 'acf/settings/load_json', 'acf_solutions_acf_json_load_point' );
