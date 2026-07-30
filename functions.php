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

/**
 * Register ACF Gutenberg block.
 */
function acf_solutions_register_acf_block() {
	if ( ! function_exists( 'acf_register_block_type' ) ) {
		return;
	}

	acf_register_block_type(
		array(
			'name'            => 'acf-solutions-case-study-tabs',
			'title'           => __( 'ACF Solutions - Case Study Tabs', 'acf-solutions' ),
			'description'     => __( 'Responsive case-study tabs section (quote, solutions, CRM, stats, video).', 'acf-solutions' ),
			'render_template' => get_template_directory() . '/template-parts/case-study-tabs.php',
			'category'        => 'theme',
			'icon'            => 'slides',
			'mode'            => 'edit',
			'supports'        => array(
				'align'  => false,
				'anchor' => true,
			),
			'enqueue_assets'  => 'acf_solutions_enqueue_assets',
		)
	);
}
add_action( 'acf/init', 'acf_solutions_register_acf_block' );

/**
 * Absolute theme asset URL.
 *
 * @param string $relative Path under the theme root.
 * @return string
 */
function acf_solutions_asset_url( $relative ) {
	return get_template_directory_uri() . '/' . ltrim( $relative, '/' );
}

/**
 * Fixed Solutions used options (icon + title).
 *
 * @return array<string, array{title:string, icon:string}>
 */
function acf_solutions_solution_options() {
	return array(
		'cpq'                     => array(
			'title' => 'CPQ',
			'icon'  => 'assets/images/solutions/CPQ.svg',
		),
		'clm'                     => array(
			'title' => 'CLM',
			'icon'  => 'assets/images/solutions/CLM.svg',
		),
		'dealroom'                => array(
			'title' => 'DealRoom',
			'icon'  => 'assets/images/solutions/DealRoom.svg',
		),
		'subscription_management' => array(
			'title' => 'Subscription Management',
			'icon'  => 'assets/images/solutions/SubscriptionManagement.svg',
		),
	);
}

/**
 * Predefined CRM options (logo + title). Custom upload is handled in ACF.
 *
 * @return array<string, array{title:string, logo:string}>
 */
function acf_solutions_crm_options() {
	return array(
		'salesforce'         => array(
			'title' => 'Salesforce',
			'logo'  => 'assets/images/crm/Salesforce.svg',
		),
		'hubspot'            => array(
			'title' => 'HubSpot',
			'logo'  => 'assets/images/crm/HubSpot.png',
		),
		'microsoft_dynamics' => array(
			'title' => 'Microsoft Dynamics',
			'logo'  => 'assets/images/crm/Microsoft-Dynamics.png',
		),
	);
}

/**
 * Render an ACF image field (array return format).
 *
 * @param array|null $image ACF image array.
 * @param string     $size  Image size.
 * @param string     $class CSS class.
 * @return string
 */
function acf_solutions_image_html( $image, $size = 'medium', $class = '' ) {
	if ( empty( $image['ID'] ) ) {
		return '';
	}

	$attr = array( 'alt' => $image['alt'] ?? '' );
	if ( $class ) {
		$attr['class'] = $class;
	}

	return wp_get_attachment_image( (int) $image['ID'], $size, false, $attr );
}

/**
 * Admin assets: choice icons for ACF options.
 */
function acf_solutions_enqueue_acf_admin_assets() {
	$theme_uri = get_template_directory_uri();

	$solution_icons = array();
	foreach ( acf_solutions_solution_options() as $key => $option ) {
		$solution_icons[ $key ] = $theme_uri . '/' . $option['icon'];
	}

	$crm_icons = array();
	foreach ( acf_solutions_crm_options() as $key => $option ) {
		$crm_icons[ $key ] = $theme_uri . '/' . $option['logo'];
	}

	wp_enqueue_style(
		'acf-solutions-acf-admin',
		$theme_uri . '/assets/css/acf-admin.css',
		array(),
		ACF_SOLUTIONS_VERSION
	);
	wp_enqueue_script(
		'acf-solutions-acf-admin',
		$theme_uri . '/assets/js/acf-admin.js',
		array( 'jquery' ),
		ACF_SOLUTIONS_VERSION,
		true
	);

	wp_add_inline_script(
		'acf-solutions-acf-admin',
		'window.asolAcfIcons=' . wp_json_encode(
			array(
				'solutions' => $solution_icons,
				'crm'       => $crm_icons,
			)
		) . ';',
		'before'
	);
}
add_action( 'acf/input/admin_enqueue_scripts', 'acf_solutions_enqueue_acf_admin_assets' );
