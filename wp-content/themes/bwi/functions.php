<?php
/**
 * Be With Innovations theme bootstrap.
 *
 * @package bwi
 */

defined( 'ABSPATH' ) || exit;

define( 'BWI_VERSION', '1.0.0' );
define( 'BWI_DIR', get_template_directory() );
define( 'BWI_URI', get_template_directory_uri() );

require BWI_DIR . '/inc/setup.php';
require BWI_DIR . '/inc/icons.php';
require BWI_DIR . '/inc/brands.php';
require BWI_DIR . '/inc/data.php';
require BWI_DIR . '/inc/components.php';
require BWI_DIR . '/inc/portfolio.php';
require BWI_DIR . '/inc/contact.php';
require BWI_DIR . '/inc/seed.php';
