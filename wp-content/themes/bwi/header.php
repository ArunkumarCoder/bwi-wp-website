<?php
/**
 * Site header (approved design — shared by every page; do not restyle).
 *
 * @package bwi
 */

$bwi_path = trim( (string) wp_parse_url( add_query_arg( array() ), PHP_URL_PATH ), '/' );
$bwi_base = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
if ( $bwi_base && 0 === strpos( $bwi_path, $bwi_base ) ) {
	$bwi_path = trim( substr( $bwi_path, strlen( $bwi_base ) ), '/' );
}
$bwi_current = function ( $section ) use ( $bwi_path ) {
	return ( $bwi_path === $section || 0 === strpos( $bwi_path, $section . '/' ) ) ? ' aria-current="page"' : '';
};
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header" data-header>
	<div class="container site-header__inner">
		<a class="brand" href="<?php echo esc_url( bwi_url() ); ?>">
			<img class="brand__logo" src="<?php echo esc_url( BWI_URI . '/assets/img/logo.png' ); ?>" alt="Be With Innovations – home" width="514" height="120" fetchpriority="high">
		</a>

		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-nav-toggle>
			<span class="nav-toggle__open"><?php echo bwi_icon( 'menu', 24 ); // phpcs:ignore ?></span>
			<span class="nav-toggle__close"><?php echo bwi_icon( 'x', 24 ); // phpcs:ignore ?></span>
			<span class="sr-only">Menu</span>
		</button>

		<nav class="site-nav" id="site-nav" aria-label="Main">
			<ul class="site-nav__list">
				<li class="site-nav__item has-sub" data-sub>
					<a class="site-nav__link" href="<?php echo esc_url( bwi_url( 'services' ) ); ?>"<?php echo $bwi_current( 'services' ); // phpcs:ignore ?>>Services</a>
					<button class="sub-toggle" type="button" aria-expanded="false" aria-controls="sub-services" data-sub-toggle>
						<?php echo bwi_icon( 'chevron-down', 14 ); // phpcs:ignore ?><span class="sr-only">Show services</span>
					</button>
					<ul class="sub-menu" id="sub-services">
						<?php foreach ( bwi_services() as $bwi_s ) : ?>
							<li><a href="<?php echo esc_url( bwi_url( $bwi_s['page'] ) ); ?>"><span class="sub-menu__icon"><?php echo bwi_icon( $bwi_s['icon'], 18 ); // phpcs:ignore ?></span><?php echo esc_html( $bwi_s['title'] ); ?></a></li>
						<?php endforeach; ?>
						<li class="sub-menu__all"><a href="<?php echo esc_url( bwi_url( 'services' ) ); ?>">All services <?php echo bwi_icon( 'arrow-right', 14 ); // phpcs:ignore ?></a></li>
					</ul>
				</li>
				<li class="site-nav__item"><a class="site-nav__link" href="<?php echo esc_url( bwi_url( 'agency-partnerships' ) ); ?>"<?php echo $bwi_current( 'agency-partnerships' ); // phpcs:ignore ?>>Agency Partnerships</a></li>
				<li class="site-nav__item"><a class="site-nav__link" href="<?php echo esc_url( bwi_url( 'portfolio' ) ); ?>"<?php echo $bwi_current( 'portfolio' ); // phpcs:ignore ?>>Our Work</a></li>
				<li class="site-nav__item"><a class="site-nav__link" href="<?php echo esc_url( bwi_url( 'about' ) ); ?>"<?php echo $bwi_current( 'about' ); // phpcs:ignore ?>>About</a></li>
				<li class="site-nav__item"><a class="site-nav__link" href="<?php echo esc_url( bwi_url( 'contact' ) ); ?>"<?php echo $bwi_current( 'contact' ); // phpcs:ignore ?>>Contact</a></li>
			</ul>
			<a class="btn btn--primary btn--sm site-header__cta" href="<?php echo esc_url( bwi_url( 'contact' ) ); ?>"><span>Let’s Talk</span><?php echo bwi_icon( 'arrow-right', 16 ); // phpcs:ignore ?></a>
		</nav>
	</div>
</header>

<main id="main" class="site-main" tabindex="-1">
