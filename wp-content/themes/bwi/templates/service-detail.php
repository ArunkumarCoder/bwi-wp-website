<?php
/**
 * Dedicated service page (/services/{slug}/). Content comes from bwi_service_pages().
 *
 * @package bwi
 */

$bwi_page    = get_queried_object();
$bwi_data    = bwi_service_pages()[ $bwi_page->post_name ];
$bwi_service = bwi_services()[ $bwi_data['key'] ];

get_header();

ob_start();
?>
<div class="hero-panel">
	<p class="hero-panel__title">What we deliver</p>
	<?php bwi_checklist( wp_list_pluck( $bwi_data['caps'], 1 ) ); ?>
</div>
<?php
$bwi_aside = ob_get_clean();

bwi_page_hero(
	array(
		'eyebrow' => $bwi_data['eyebrow'],
		'title'   => $bwi_data['title'],
		'lead'    => $bwi_data['lead'],
		'crumbs'  => array( array( 'Services', bwi_url( 'services' ) ), array( $bwi_service['title'], '' ) ),
		'buttons' => array(
			array( 'Discuss Your Project', bwi_url( 'contact' ), 'accent' ),
		),
		'aside'   => $bwi_aside,
	)
);
?>

<section class="section">
	<div class="container split split--top">
		<?php
		bwi_section_heading(
			array(
				'eyebrow' => 'Overview',
				'title'   => esc_html( $bwi_service['title'] ) . ' for businesses and agencies',
				'align'   => 'left',
			)
		);
		?>
		<div>
			<p class="lead"><?php echo esc_html( $bwi_data['intro'] ); ?></p>
			<h3 class="tech-group__title mt-4">Technologies we use</h3>
			<?php bwi_tech_badges( $bwi_data['tech'] ); ?>
		</div>
	</div>
</section>

<section class="section section--alt">
	<div class="container">
		<?php
		bwi_section_heading(
			array(
				'eyebrow' => 'Capabilities',
				'title'   => $bwi_data['caps_title'],
			)
		);
		bwi_feature_grid( $bwi_data['caps'], 3 );
		?>
	</div>
</section>

<?php if ( ! empty( $bwi_data['extra'] ) ) : ?>
	<section class="section">
		<div class="container split">
			<div>
				<?php
				bwi_section_heading(
					array(
						'eyebrow' => 'Focus area',
						'title'   => $bwi_data['extra']['title'],
						'text'    => $bwi_data['extra']['text'],
						'align'   => 'left',
					)
				);
				?>
			</div>
			<div class="card">
				<?php bwi_checklist( $bwi_data['extra']['items'] ); ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="section<?php echo empty( $bwi_data['extra'] ) ? '' : ' section--alt'; ?>">
	<div class="container">
		<?php
		bwi_section_heading(
			array(
				'eyebrow' => 'How we work',
				'title'   => 'Our development process',
				'text'    => 'A structured process keeps scope, budget and quality under control at every stage.',
			)
		);
		bwi_process();
		?>
	</div>
</section>

<?php
$bwi_projects = bwi_get_projects(
	array(
		'posts_per_page' => 3,
		'tax_query'      => array( // phpcs:ignore
			array(
				'taxonomy' => 'project_type',
				'field'    => 'slug',
				'terms'    => $bwi_data['portfolio'],
			),
		),
	)
);
if ( count( $bwi_projects ) < 3 ) {
	$bwi_ids      = wp_list_pluck( $bwi_projects, 'ID' );
	$bwi_projects = array_merge( $bwi_projects, bwi_get_projects( array( 'posts_per_page' => 3 - count( $bwi_projects ), 'post__not_in' => $bwi_ids ) ) );
}
if ( $bwi_projects ) :
	?>
	<section class="section<?php echo empty( $bwi_data['extra'] ) ? ' section--alt' : ''; ?>">
		<div class="container">
			<?php
			bwi_section_heading(
				array(
					'eyebrow' => 'Portfolio examples',
					'title'   => 'Related concept projects and demos',
					'text'    => 'Examples that show how we approach similar work. They are concepts and demos, not client engagements.',
				)
			);
			?>
			<div class="grid grid--3">
				<?php
				foreach ( $bwi_projects as $bwi_p ) {
					bwi_portfolio_card( $bwi_p );
				}
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
bwi_faq_section( $bwi_data['faqs'], esc_html( $bwi_service['title'] ) . ' FAQs', '', ! empty( $bwi_data['extra'] ) );
bwi_cta(
	array(
		'title'     => 'Planning a ' . $bwi_data['short'] . ' project?',
		'text'      => 'Share your goals and timeline. We will recommend an approach and provide a clear estimate.',
		'secondary' => array( 'View All Services', bwi_url( 'services' ) ),
	)
);
get_footer();
