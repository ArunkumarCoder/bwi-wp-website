<?php
/**
 * Case study (/portfolio/{slug}/).
 *
 * @package bwi
 */

get_header();

while ( have_posts() ) :
	the_post();
	$bwi_id       = get_the_ID();
	$bwi_status   = get_post_meta( $bwi_id, '_bwi_status', true );
	$bwi_tech     = get_post_meta( $bwi_id, '_bwi_tech', true );
	$bwi_summary  = get_post_meta( $bwi_id, '_bwi_summary', true );
	$bwi_problem  = get_post_meta( $bwi_id, '_bwi_problem', true );
	$bwi_solution = get_post_meta( $bwi_id, '_bwi_solution', true );
	$bwi_features = bwi_lines( get_post_meta( $bwi_id, '_bwi_features', true ) );
	$bwi_outcomes = bwi_lines( get_post_meta( $bwi_id, '_bwi_outcomes', true ) );
	$bwi_url      = get_post_meta( $bwi_id, '_bwi_url', true );
	$bwi_terms    = get_the_terms( $bwi_id, 'project_type' );
	$bwi_type     = $bwi_terms && ! is_wp_error( $bwi_terms ) ? $bwi_terms[0] : null;
	$bwi_is_demo  = $bwi_status && false === stripos( $bwi_status, 'client' );

	bwi_page_hero(
		array(
			'eyebrow' => trim( ( $bwi_type ? $bwi_type->name : 'Project' ) . ( $bwi_status ? ' · ' . $bwi_status : '' ) ),
			'title'   => get_the_title(),
			'lead'    => $bwi_summary,
			'crumbs'  => array( array( 'Our Work', bwi_url( 'portfolio' ) ), array( get_the_title(), '' ) ),
		)
	);
	?>

	<section class="section">
		<div class="container">
			<figure class="case-figure">
				<div class="frame"><?php echo bwi_project_image( $bwi_id, 'large' ); // phpcs:ignore ?></div>
				<figcaption><?php echo esc_html( $bwi_is_demo ? 'Screenshot of the ' . strtolower( $bwi_status ) . '. Content and branding are illustrative.' : 'Project screenshot.' ); ?></figcaption>
			</figure>

			<div class="case-layout">
				<div>
					<div class="case-section">
						<h2>Project overview</h2>
						<p><?php echo esc_html( $bwi_summary ); ?></p>
						<?php if ( get_the_content() ) : ?>
							<div class="prose mt-3"><?php the_content(); ?></div>
						<?php endif; ?>
					</div>
					<?php if ( $bwi_problem ) : ?>
						<div class="case-section"><h2>Business problem</h2><p><?php echo esc_html( $bwi_problem ); ?></p></div>
					<?php endif; ?>
					<?php if ( $bwi_solution ) : ?>
						<div class="case-section"><h2>Solution</h2><p><?php echo esc_html( $bwi_solution ); ?></p></div>
					<?php endif; ?>
					<?php if ( $bwi_features ) : ?>
						<div class="case-section"><h2>Key features</h2><?php bwi_checklist( $bwi_features ); ?></div>
					<?php endif; ?>
					<?php if ( $bwi_tech ) : ?>
						<div class="case-section"><h2>Technologies</h2><?php bwi_tech_badges( $bwi_tech ); ?></div>
					<?php endif; ?>
					<div class="case-section">
						<h2>Outcomes</h2>
						<?php if ( $bwi_outcomes ) : ?>
							<?php bwi_checklist( $bwi_outcomes ); ?>
						<?php else : ?>
							<div class="notice"><?php echo bwi_icon( 'eye', 20 ); // phpcs:ignore ?><p>This is a <?php echo esc_html( strtolower( $bwi_status ? $bwi_status : 'concept project' ) ); ?> created to demonstrate our approach, so no client results are reported.</p></div>
						<?php endif; ?>
					</div>
				</div>

				<aside class="case-aside" aria-label="Project details">
					<div class="card">
						<dl class="case-meta">
							<?php if ( $bwi_type ) : ?>
								<div><dt>Project type</dt><dd><?php echo esc_html( $bwi_type->name ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $bwi_status ) : ?>
								<div><dt>Status</dt><dd><span class="tag tag--status"><?php echo esc_html( $bwi_status ); ?></span></dd></div>
							<?php endif; ?>
							<?php if ( $bwi_tech ) : ?>
								<div><dt>Technologies</dt><dd><?php bwi_tech_badges( $bwi_tech, 'sm' ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $bwi_url ) : ?>
								<div><dt>Website</dt><dd><a class="text-link" href="<?php echo esc_url( $bwi_url ); ?>" target="_blank" rel="noopener">Visit site <?php echo bwi_icon( 'arrow-up-right', 16 ); // phpcs:ignore ?></a></dd></div>
							<?php endif; ?>
						</dl>
					</div>
					<div class="card">
						<h3 class="card__title">Need something similar?</h3>
						<p class="card__text">We can adapt this approach to your business and requirements.</p>
						<div class="btn-group btn-group--tight"><?php echo bwi_button( 'Discuss Your Project', bwi_url( 'contact' ), 'primary' ); // phpcs:ignore ?></div>
					</div>
				</aside>
			</div>
		</div>
	</section>

	<?php
	$bwi_related = array();
	if ( $bwi_type ) {
		$bwi_related = bwi_get_projects(
			array(
				'posts_per_page' => 3,
				'post__not_in'   => array( $bwi_id ),
				'tax_query'      => array( array( 'taxonomy' => 'project_type', 'field' => 'term_id', 'terms' => $bwi_type->term_id ) ), // phpcs:ignore
			)
		);
	}
	if ( count( $bwi_related ) < 3 ) {
		$bwi_related = array_merge( $bwi_related, bwi_get_projects( array( 'posts_per_page' => 3 - count( $bwi_related ), 'post__not_in' => array_merge( array( $bwi_id ), wp_list_pluck( $bwi_related, 'ID' ) ) ) ) );
	}
	if ( $bwi_related ) :
		?>
		<section class="section section--alt">
			<div class="container">
				<?php bwi_section_heading( array( 'eyebrow' => 'More work', 'title' => 'Related projects' ) ); ?>
				<div class="grid grid--3">
					<?php
					foreach ( $bwi_related as $bwi_p ) {
						bwi_portfolio_card( $bwi_p );
					}
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
endwhile;

bwi_cta();
get_footer();
