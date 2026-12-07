<?php
/**
 * Portfolio archive (/portfolio/).
 *
 * @package bwi
 */

get_header();

bwi_page_hero(
	array(
		'eyebrow' => 'Our Work',
		'title'   => 'Portfolio of concept projects and demos',
		'lead'    => 'A selection of projects that show how we plan, design and build websites, online stores, web applications and headless platforms.',
		'crumbs'  => array( array( 'Our Work', '' ) ),
	)
);

$bwi_projects = bwi_get_projects();
$bwi_counts   = array();
foreach ( $bwi_projects as $bwi_p ) {
	$bwi_terms = get_the_terms( $bwi_p, 'project_type' );
	if ( $bwi_terms && ! is_wp_error( $bwi_terms ) ) {
		foreach ( $bwi_terms as $bwi_t ) {
			$bwi_counts[ $bwi_t->slug ] = $bwi_t->name;
		}
	}
}
$bwi_tech = array();
foreach ( $bwi_projects as $bwi_p ) {
	foreach ( explode( ',', (string) get_post_meta( $bwi_p->ID, '_bwi_tech', true ) ) as $bwi_t ) {
		$bwi_t = trim( $bwi_t );
		if ( $bwi_t ) {
			$bwi_tech[ $bwi_t ] = $bwi_t;
		}
	}
}
?>

<section class="section">
	<div class="container">
		<div class="notice notice--spaced">
			<?php echo bwi_icon( 'eye', 20 ); // phpcs:ignore ?>
			<p><strong>About these projects:</strong> items labelled “Concept project” or “Demo” were created to demonstrate our approach and are not client engagements. White-label work for agency partners is confidential and not shown here.</p>
		</div>

		<?php if ( $bwi_projects ) : ?>
			<div class="filters" role="group" aria-label="Filter projects by category" data-filters>
				<button type="button" class="filter-btn" data-filter="all" aria-pressed="true">All projects</button>
				<?php foreach ( bwi_project_types() as $bwi_slug => $bwi_name ) : ?>
					<?php if ( isset( $bwi_counts[ $bwi_slug ] ) ) : ?>
						<button type="button" class="filter-btn" data-filter="<?php echo esc_attr( $bwi_slug ); ?>" aria-pressed="false"><?php echo esc_html( $bwi_name ); ?></button>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
			<p class="sr-only" aria-live="polite" data-filter-status></p>
			<div class="grid grid--3" data-filter-grid>
				<?php
				foreach ( $bwi_projects as $bwi_p ) {
					bwi_portfolio_card( $bwi_p );
				}
				?>
			</div>
		<?php else : ?>
			<p class="filter-empty">Projects will be published here soon.</p>
		<?php endif; ?>
	</div>
</section>

<?php if ( $bwi_tech ) : ?>
	<section class="section section--alt section--compact">
		<div class="container split">
			<?php
			bwi_section_heading(
				array(
					'eyebrow' => 'Technology stack',
					'title'   => 'Technologies used across these projects',
					'align'   => 'left',
				)
			);
			bwi_tech_badges( array_values( $bwi_tech ) );
			?>
		</div>
	</section>
<?php endif; ?>

<?php
bwi_cta(
	array(
		'title'     => 'Want results like these for your business?',
		'text'      => 'Tell us about your project and we will show you how we would approach it.',
		'secondary' => array( 'Explore Services', bwi_url( 'services' ) ),
	)
);
get_footer();
