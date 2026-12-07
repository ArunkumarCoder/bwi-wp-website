<?php
/**
 * Reusable UI components. Every page is assembled from these.
 *
 * @package bwi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Button / link styled as a button.
 *
 * @param string $label   Text.
 * @param string $url     Href.
 * @param string $variant primary | accent | outline | outline-light | ghost.
 * @param bool   $arrow   Show arrow icon.
 */
function bwi_button( $label, $url, $variant = 'primary', $arrow = true ) {
	return sprintf(
		'<a class="btn btn--%1$s" href="%2$s"><span>%3$s</span>%4$s</a>',
		esc_attr( $variant ),
		esc_url( $url ),
		esc_html( $label ),
		$arrow ? bwi_icon( 'arrow-right', 16 ) : ''
	);
}

/**
 * Section heading: eyebrow, title and optional description.
 *
 * @param array $args eyebrow, title, text, align (center|left), tag, id.
 */
function bwi_section_heading( $args ) {
	$a = wp_parse_args(
		$args,
		array(
			'eyebrow' => '',
			'title'   => '',
			'text'    => '',
			'align'   => 'center',
			'tag'     => 'h2',
			'id'      => '',
		)
	);
	$tag = in_array( $a['tag'], array( 'h1', 'h2', 'h3' ), true ) ? $a['tag'] : 'h2';
	echo '<header class="section-heading section-heading--' . esc_attr( $a['align'] ) . '">';
	if ( $a['eyebrow'] ) {
		echo '<p class="eyebrow">' . esc_html( $a['eyebrow'] ) . '</p>';
	}
	printf( '<%1$s class="section-title"%3$s>%2$s</%1$s>', $tag, wp_kses_post( $a['title'] ), $a['id'] ? ' id="' . esc_attr( $a['id'] ) . '"' : '' );
	if ( $a['text'] ) {
		echo '<p class="section-lead">' . wp_kses_post( $a['text'] ) . '</p>';
	}
	echo '</header>';
}

/**
 * Inner-page hero.
 *
 * @param array $args eyebrow, title, lead, buttons (array of [label,url,variant]), crumbs (array of [label,url]), variant (dark|light), aside (html).
 */
function bwi_page_hero( $args ) {
	$a = wp_parse_args(
		$args,
		array(
			'eyebrow' => '',
			'title'   => '',
			'lead'    => '',
			'buttons' => array(),
			'crumbs'  => array(),
			'variant' => 'dark',
			'aside'   => '',
		)
	);
	?>
	<section class="page-hero page-hero--<?php echo esc_attr( $a['variant'] ); ?><?php echo $a['aside'] ? ' page-hero--split' : ''; ?>">
		<div class="container page-hero__inner">
			<div class="page-hero__content">
				<?php if ( $a['crumbs'] ) : ?>
					<nav class="breadcrumbs" aria-label="Breadcrumb">
						<ol>
							<li><a href="<?php echo esc_url( bwi_url() ); ?>">Home</a></li>
							<?php foreach ( $a['crumbs'] as $i => $crumb ) : ?>
								<li>
									<?php if ( ! empty( $crumb[1] ) && $i < count( $a['crumbs'] ) - 1 ) : ?>
										<a href="<?php echo esc_url( $crumb[1] ); ?>"><?php echo esc_html( $crumb[0] ); ?></a>
									<?php else : ?>
										<span aria-current="page"><?php echo esc_html( $crumb[0] ); ?></span>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ol>
					</nav>
				<?php endif; ?>
				<?php if ( $a['eyebrow'] ) : ?>
					<p class="eyebrow"><?php echo esc_html( $a['eyebrow'] ); ?></p>
				<?php endif; ?>
				<h1 class="page-hero__title"><?php echo wp_kses_post( $a['title'] ); ?></h1>
				<?php if ( $a['lead'] ) : ?>
					<p class="page-hero__lead"><?php echo wp_kses_post( $a['lead'] ); ?></p>
				<?php endif; ?>
				<?php if ( $a['buttons'] ) : ?>
					<div class="btn-group">
						<?php
						foreach ( $a['buttons'] as $b ) {
							echo bwi_button( $b[0], $b[1], $b[2] ?? 'accent' ); // phpcs:ignore WordPress.Security.EscapeOutput
						}
						?>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( $a['aside'] ) : ?>
				<div class="page-hero__aside"><?php echo $a['aside']; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/**
 * Service card.
 *
 * @param array $s     Service (title, icon, text, page).
 * @param bool  $link  Whole card is a link.
 */
function bwi_service_card( $s, $link = true, $brand = false ) {
	$tag = $link ? 'a' : 'div';
	printf( '<%1$s class="card service-card"%2$s>', $tag, $link ? ' href="' . esc_url( bwi_url( $s['page'] ) ) . '"' : '' );
	if ( $brand ) {
		echo '<span class="logo-tiles">' . bwi_service_logos( $s ) . '</span>'; // phpcs:ignore
	} else {
		echo '<span class="icon-tile">' . bwi_icon( $s['icon'], 24 ) . '</span>'; // phpcs:ignore
	}
	echo '<h3 class="card__title">' . esc_html( $s['title'] ) . '</h3>';
	echo '<p class="card__text">' . esc_html( $s['text'] ) . '</p>';
	if ( $link ) {
		echo '<span class="card__link">Learn more ' . bwi_icon( 'arrow-right', 16 ) . '</span>'; // phpcs:ignore
	}
	printf( '</%s>', $tag );
}

/**
 * Feature grid: array of [icon, title, text].
 *
 * @param array  $items   Items.
 * @param int    $cols    Columns on desktop (2, 3 or 4).
 * @param string $style   card | plain.
 */
function bwi_feature_grid( $items, $cols = 3, $style = 'card' ) {
	echo '<div class="grid grid--' . (int) $cols . ' feature-grid feature-grid--' . esc_attr( $style ) . '">';
	foreach ( $items as $item ) {
		echo '<div class="feature' . ( 'card' === $style ? ' card' : '' ) . '">';
		echo '<span class="icon-tile">' . bwi_icon( $item[0], 22 ) . '</span>'; // phpcs:ignore
		echo '<h3 class="feature__title">' . esc_html( $item[1] ) . '</h3>';
		echo '<p class="feature__text">' . esc_html( $item[2] ) . '</p>';
		echo '</div>';
	}
	echo '</div>';
}

/**
 * Checklist.
 *
 * @param array $items Strings.
 */
function bwi_checklist( $items ) {
	echo '<ul class="checklist">';
	foreach ( $items as $item ) {
		echo '<li>' . bwi_icon( 'check', 18 ) . '<span>' . esc_html( $item ) . '</span></li>'; // phpcs:ignore
	}
	echo '</ul>';
}

/**
 * Technology badges.
 *
 * @param array|string $list Array or comma-separated string.
 * @param string       $size sm | md.
 */
function bwi_tech_badges( $list, $size = 'md' ) {
	if ( is_string( $list ) ) {
		$list = array_filter( array_map( 'trim', explode( ',', $list ) ) );
	}
	echo '<ul class="badges badges--' . esc_attr( $size ) . '">';
	foreach ( $list as $item ) {
		echo '<li class="badge">' . esc_html( $item ) . '</li>';
	}
	echo '</ul>';
}

/**
 * Process steps.
 *
 * @param array $steps [icon, title, text].
 */
function bwi_process( $steps = null, $modifier = '' ) {
	$steps = $steps ? $steps : bwi_process_steps();
	echo '<ol class="process' . ( $modifier ? ' process--' . esc_attr( $modifier ) : '' ) . '">';
	foreach ( $steps as $i => $step ) {
		echo '<li class="process__step">';
		echo '<span class="process__icon">' . bwi_icon( $step[0], 24 ) . '</span>'; // phpcs:ignore
		echo '<div><h3 class="process__title"><span class="process__num">' . sprintf( '%02d', $i + 1 ) . '</span> ' . esc_html( $step[1] ) . '</h3>';
		echo '<p class="process__text">' . esc_html( $step[2] ) . '</p></div>';
		echo '</li>';
	}
	echo '</ol>';
}

/**
 * FAQ accordion using native <details> (keyboard accessible, no JS required).
 *
 * @param array $items [question, answer].
 */
function bwi_faq( $items ) {
	echo '<div class="faq">';
	foreach ( $items as $item ) {
		echo '<details class="faq__item"><summary class="faq__q"><span>' . esc_html( $item[0] ) . '</span>' . bwi_icon( 'plus', 20, 'faq__icon' ) . '</summary>'; // phpcs:ignore
		echo '<div class="faq__a"><p>' . esc_html( $item[1] ) . '</p></div></details>';
	}
	echo '</div>';
}

/**
 * FAQ section with heading.
 */
function bwi_faq_section( $items, $title = 'Frequently asked questions', $text = '', $alt = true ) {
	?>
	<section class="section<?php echo $alt ? ' section--alt' : ''; ?>">
		<div class="container container--narrow">
			<?php
			bwi_section_heading(
				array(
					'eyebrow' => 'FAQ',
					'title'   => $title,
					'text'    => $text,
				)
			);
			bwi_faq( $items );
			?>
		</div>
	</section>
	<?php
}

/**
 * Call-to-action band.
 *
 * @param array $args eyebrow, title, text, primary [label,url], secondary [label,url].
 */
function bwi_cta( $args = array() ) {
	$a = wp_parse_args(
		$args,
		array(
			'eyebrow'   => 'Let’s get started',
			'title'     => 'Have a project in mind?',
			'text'      => 'Tell us what you are planning. We will reply with practical next steps, a suggested approach and an honest view of timing.',
			'primary'   => array( 'Discuss Your Project', bwi_url( 'contact' ) ),
			'secondary' => array( 'View Our Services', bwi_url( 'services' ) ),
		)
	);
	?>
	<section class="section section--cta">
		<div class="container">
			<div class="cta-band">
				<div class="cta-band__content">
					<p class="eyebrow eyebrow--accent"><?php echo esc_html( $a['eyebrow'] ); ?></p>
					<h2 class="cta-band__title"><?php echo esc_html( $a['title'] ); ?></h2>
					<p class="cta-band__text"><?php echo esc_html( $a['text'] ); ?></p>
				</div>
				<div class="btn-group cta-band__actions">
					<?php
					echo bwi_button( $a['primary'][0], $a['primary'][1], 'accent' ); // phpcs:ignore
					if ( $a['secondary'] ) {
						echo bwi_button( $a['secondary'][0], $a['secondary'][1], 'outline-light', false ); // phpcs:ignore
					}
					?>
				</div>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Portfolio card.
 *
 * @param int|WP_Post $post Project.
 */
function bwi_portfolio_card( $post ) {
	$post   = get_post( $post );
	$status = get_post_meta( $post->ID, '_bwi_status', true );
	$tech   = get_post_meta( $post->ID, '_bwi_tech', true );
	$terms  = get_the_terms( $post, 'project_type' );
	$cats   = $terms && ! is_wp_error( $terms ) ? wp_list_pluck( $terms, 'slug' ) : array();
	$tech   = array_slice( array_filter( array_map( 'trim', explode( ',', (string) $tech ) ) ), 0, 3 );
	?>
	<article class="card project-card" data-category="<?php echo esc_attr( implode( ' ', $cats ) ); ?>">
		<a class="project-card__media" href="<?php echo esc_url( get_permalink( $post ) ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo bwi_project_image( $post->ID ); // phpcs:ignore ?>
		</a>
		<div class="project-card__body">
			<div class="project-card__meta">
				<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
					<span class="project-card__type"><?php echo esc_html( $terms[0]->name ); ?></span>
				<?php endif; ?>
				<?php if ( $status ) : ?>
					<span class="tag tag--status"><?php echo esc_html( $status ); ?></span>
				<?php endif; ?>
			</div>
			<h3 class="project-card__title"><a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a></h3>
			<p class="project-card__text"><?php echo esc_html( get_post_meta( $post->ID, '_bwi_summary', true ) ); ?></p>
			<?php if ( $tech ) { bwi_tech_badges( $tech, 'sm' ); } ?>
		</div>
	</article>
	<?php
}

/**
 * Project image: featured image if set, otherwise the bundled concept artwork.
 *
 * @param int    $id   Post ID.
 * @param string $size Image size.
 */
function bwi_project_image( $id, $size = 'bwi-card' ) {
	if ( has_post_thumbnail( $id ) ) {
		return get_the_post_thumbnail( $id, $size, array( 'loading' => 'lazy' ) );
	}
	$file = get_post_meta( $id, '_bwi_image', true );
	if ( $file && file_exists( BWI_DIR . '/assets/img/' . $file ) ) {
		return sprintf( '<img src="%s" alt="%s" width="960" height="600" loading="lazy" decoding="async">', esc_url( BWI_URI . '/assets/img/' . $file ), esc_attr( get_the_title( $id ) . ' preview' ) );
	}
	return '<div class="img-placeholder" aria-hidden="true"></div>';
}

/**
 * Theme image helper.
 */
function bwi_img( $file, $alt, $w, $h, $attrs = '' ) {
	return sprintf( '<img src="%s" alt="%s" width="%d" height="%d" decoding="async" %s>', esc_url( BWI_URI . '/assets/img/' . $file ), esc_attr( $alt ), (int) $w, (int) $h, $attrs );
}

/**
 * Query projects.
 */
function bwi_get_projects( $args = array() ) {
	return get_posts(
		wp_parse_args(
			$args,
			array(
				'post_type'      => 'portfolio',
				'posts_per_page' => -1,
				'orderby'        => 'menu_order date',
				'order'          => 'ASC',
			)
		)
	);
}
