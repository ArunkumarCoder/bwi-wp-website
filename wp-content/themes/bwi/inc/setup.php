<?php
/**
 * Theme setup, assets and site settings.
 *
 * @package bwi
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'responsive-embeds' );
		add_image_size( 'bwi-card', 960, 600, true );
	}
);

/**
 * Front-end assets. One stylesheet holds the full design system.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$css = BWI_DIR . '/assets/css/main.css';
		$js  = BWI_DIR . '/assets/js/main.js';
		wp_enqueue_style( 'bwi-main', BWI_URI . '/assets/css/main.css', array(), BWI_VERSION . '.' . filemtime( $css ) );
		wp_enqueue_script( 'bwi-main', BWI_URI . '/assets/js/main.js', array(), BWI_VERSION . '.' . filemtime( $js ), array( 'in_footer' => true, 'strategy' => 'defer' ) );

		// The theme does not use block styles on the front end.
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	},
	20
);

add_action(
	'wp_head',
	function () {
		foreach ( array( 'manrope-var', 'inter-var' ) as $font ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( BWI_URI . '/assets/fonts/' . $font . '.woff2' ) );
		}
		echo '<meta name="theme-color" content="#0B1F44">' . "\n";
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" href="' . esc_url( BWI_URI . '/assets/img/favicon.ico' ) . '" sizes="any">' . "\n";
			echo '<link rel="apple-touch-icon" href="' . esc_url( BWI_URI . '/assets/img/apple-touch-icon.png' ) . '">' . "\n";
		}
	},
	1
);

// Remove emoji scripts (not used).
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/**
 * Site URL helper for internal links.
 *
 * @param string $path Path relative to the site root, e.g. 'services/wordpress-development'.
 */
function bwi_url( $path = '' ) {
	$hash = '';
	if ( false !== strpos( $path, '#' ) ) {
		list( $path, $hash ) = explode( '#', $path, 2 );
		$hash                = '#' . $hash;
	}
	$path = trim( $path, '/' );
	return home_url( $path ? '/' . $path . '/' : '/' ) . $hash;
}

/**
 * Editable business details (Appearance → Customize → Business details).
 * Empty values are hidden on the site, so nothing unverified is shown.
 */
function bwi_option( $key ) {
	$defaults = array(
		'email'     => 'hello@example.com',
		'location'  => '',
		'hours'     => '',
		'linkedin'  => '#',
		'facebook'  => '#',
		'instagram' => '#',
		'github'    => '#',
		'youtube'   => '#',
		'founder'   => '',
		'company'   => 'Be With Innovations',
	);
	$value = get_theme_mod( 'bwi_' . $key, $defaults[ $key ] ?? '' );
	return is_string( $value ) ? trim( $value ) : '';
}

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_section(
			'bwi_business',
			array(
				'title'       => __( 'Business details', 'bwi' ),
				'description' => __( 'Shown on the Contact page, footer and legal pages. Leave a field empty to hide it.', 'bwi' ),
				'priority'    => 30,
			)
		);
		$fields = array(
			'email'    => array( 'Contact email (also receives enquiries)', 'email', 'hello@example.com' ),
			'location' => array( 'Business location (e.g. city, country)', 'text', '' ),
			'hours'    => array( 'Working hours / time zone', 'text', '' ),
			'company'  => array( 'Legal company name', 'text', 'Be With Innovations' ),
			'founder'  => array( 'Founder / leadership introduction (About page)', 'textarea', '' ),
			'linkedin' => array( 'LinkedIn URL', 'url', '#' ),
			'facebook' => array( 'Facebook URL', 'url', '#' ),
			'instagram' => array( 'Instagram URL', 'url', '#' ),
			'github'   => array( 'GitHub URL', 'url', '#' ),
			'youtube'  => array( 'YouTube URL', 'url', '#' ),
		);
		foreach ( $fields as $key => $field ) {
			$sanitize = 'email' === $field[1] ? 'sanitize_email' : ( 'url' === $field[1] ? 'esc_url_raw' : ( 'textarea' === $field[1] ? 'sanitize_textarea_field' : 'sanitize_text_field' ) );
			$wp_customize->add_setting( 'bwi_' . $key, array( 'default' => $field[2], 'sanitize_callback' => $sanitize ) );
			$wp_customize->add_control( 'bwi_' . $key, array( 'label' => $field[0], 'section' => 'bwi_business', 'type' => $field[1] ) );
		}
	}
);

/**
 * Service detail pages (children of /services/) share one template.
 */
add_filter(
	'template_include',
	function ( $template ) {
		if ( is_page() ) {
			$page = get_queried_object();
			if ( $page && $page->post_parent && 'services' === get_post_field( 'post_name', $page->post_parent ) && isset( bwi_service_pages()[ $page->post_name ] ) ) {
				return BWI_DIR . '/templates/service-detail.php';
			}
		}
		return $template;
	}
);

/**
 * Better document titles for the static pages.
 */
add_filter(
	'document_title_separator',
	function () {
		return '|';
	}
);

/**
 * Meta descriptions for key pages.
 */
add_action(
	'wp_head',
	function () {
		$desc = '';
		if ( is_front_page() ) {
			$desc = 'Be With Innovations is a reliable web development partner for businesses and digital agencies: WordPress, Shopify, Laravel, React, Next.js and headless CMS development.';
		} elseif ( is_post_type_archive( 'portfolio' ) ) {
			$desc = 'Concept projects and demos showing how Be With Innovations builds websites, online stores, web applications and headless CMS platforms.';
		} elseif ( is_singular( 'portfolio' ) ) {
			$desc = get_post_meta( get_the_ID(), '_bwi_summary', true );
		} elseif ( is_page() ) {
			$slug  = get_post_field( 'post_name', get_queried_object_id() );
			$pages = bwi_service_pages();
			$map   = array(
				'about'                => 'Learn about Be With Innovations, an international web development company helping businesses and agencies build, extend and maintain their platforms.',
				'services'             => 'WordPress, Shopify, Laravel, React and Next.js, headless CMS and API integration services, plus ongoing maintenance and support.',
				'agency-partnerships'  => 'White-label and overflow development for digital agencies, design studios and consultants. A reliable extension of your agency team.',
				'contact'              => 'Contact Be With Innovations to discuss your website, e-commerce, application or agency development project.',
				'faq'                  => 'Answers to common questions about our services, process, technologies, agency partnerships and support.',
				'privacy-policy'       => 'How Be With Innovations collects, uses and protects personal information.',
				'terms-and-conditions' => 'Terms and conditions for using the Be With Innovations website and services.',
			);
			$desc = isset( $map[ $slug ] ) ? $map[ $slug ] : ( isset( $pages[ $slug ] ) ? $pages[ $slug ]['lead'] : '' );
		}
		if ( $desc ) {
			echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		}
	},
	2
);
