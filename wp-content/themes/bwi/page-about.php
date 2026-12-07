<?php
/**
 * About Us (/about/).
 *
 * @package bwi
 */

get_header();

bwi_page_hero(
	array(
		'eyebrow' => 'About Us',
		'title'   => 'A development partner built for long-term collaboration',
		'lead'    => 'Be With Innovations is an international web development and technology company helping businesses and digital agencies build, extend and maintain the platforms they rely on.',
		'crumbs'  => array( array( 'About', '' ) ),
		'buttons' => array( array( 'Work With Us', bwi_url( 'contact' ), 'accent' ) ),
	)
);
$bwi_founder = bwi_option( 'founder' );
?>

<section class="section">
	<div class="container split split--top">
		<?php
		bwi_section_heading(
			array(
				'eyebrow' => 'Who we are',
				'title'   => 'About Be With Innovations',
				'align'   => 'left',
			)
		);
		?>
		<div class="prose">
			<p class="lead">We provide professional web development, e-commerce development, custom application development, CMS solutions and ongoing technical support for businesses and digital agencies, primarily in Switzerland, Canada, the United Kingdom and Australia.</p>
			<p>Our name reflects how we work: we aim to be with our clients for the long term, not just for a single launch. That means taking time to understand your goals, recommending the right technology rather than a favourite tool, and building platforms that remain easy to maintain as your business grows.</p>
			<p>For agencies, we act as a dependable extension of the team, delivering white-label development that meets your standards and protects your client relationships.</p>
		</div>
	</div>
</section>

<section class="section section--alt">
	<div class="container">
		<div class="grid grid--2">
			<div class="statement">
				<p class="eyebrow statement__label">Our mission</p>
				<p class="statement__text">To give businesses and agencies dependable development capacity, delivering well-built digital platforms with clear communication and long-term support.</p>
			</div>
			<div class="statement">
				<p class="eyebrow statement__label">Our vision</p>
				<p class="statement__text">To be the technology partner international businesses and agencies trust to build, extend and maintain the platforms they depend on.</p>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<?php
		bwi_section_heading(
			array(
				'eyebrow' => 'Our approach',
				'title'   => 'How we deliver successful projects',
				'text'    => 'Four principles guide every engagement, whether it is a new website, a store migration or an internal application.',
			)
		);
		bwi_feature_grid(
			array(
				array( 'compass', 'Understand before building', 'We clarify goals, users and constraints first, so the solution addresses the real problem.' ),
				array( 'code', 'Build for maintainability', 'Clean architecture, documentation and platform conventions keep future changes simple.' ),
				array( 'message', 'Communicate openly', 'Regular updates, honest estimates and early warnings mean there are no surprises.' ),
				array( 'refresh', 'Support for the long term', 'We stay involved after launch with maintenance, improvements and technical advice.' ),
			),
			4
		);
		?>
	</div>
</section>

<section class="section section--alt">
	<div class="container">
		<?php
		bwi_section_heading(
			array(
				'eyebrow' => 'Technical expertise',
				'title'   => 'Specialists across modern web platforms',
				'text'    => 'Our expertise spans content management, e-commerce, custom applications and modern front-end development.',
			)
		);
		?>
		<div class="tech-groups">
			<?php foreach ( bwi_tech_stack() as $bwi_group => $bwi_items ) : ?>
				<div class="tech-group">
					<h3 class="tech-group__title"><?php echo esc_html( $bwi_group ); ?></h3>
					<?php bwi_tech_badges( $bwi_items ); ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php if ( $bwi_founder ) : ?>
	<section class="section">
		<div class="container split split--top">
			<?php
			bwi_section_heading(
				array(
					'eyebrow' => 'Leadership',
					'title'   => 'Meet the founder',
					'align'   => 'left',
				)
			);
			?>
			<div class="prose"><?php echo wp_kses_post( wpautop( $bwi_founder ) ); ?></div>
		</div>
	</section>
<?php endif; ?>

<section class="section<?php echo $bwi_founder ? ' section--alt' : ''; ?>">
	<div class="container split split--top">
		<div class="sticky-col">
			<?php
			bwi_section_heading(
				array(
					'eyebrow' => 'Why work with us',
					'title'   => 'Why businesses and agencies choose us',
					'text'    => 'We focus on the things that make technology projects succeed: sound engineering, clear communication and reliable follow-through.',
					'align'   => 'left',
				)
			);
			?>
		</div>
		<ul class="reasons">
			<?php foreach ( bwi_reasons() as $bwi_r ) : ?>
				<li>
					<span class="icon-tile"><?php echo bwi_icon( $bwi_r[0], 22 ); // phpcs:ignore ?></span>
					<div><h3><?php echo esc_html( $bwi_r[1] ); ?></h3><p><?php echo esc_html( $bwi_r[2] ); ?></p></div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php
bwi_cta(
	array(
		'title'     => 'Let’s talk about your next project',
		'text'      => 'Whether you need a new platform, extra development capacity or ongoing support, we would be glad to hear what you are planning.',
		'secondary' => array( 'View Our Work', bwi_url( 'portfolio' ) ),
	)
);
get_footer();
