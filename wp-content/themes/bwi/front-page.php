<?php
/**
 * Homepage.
 *
 * @package bwi
 */

get_header();
?>

<section class="hero" aria-labelledby="hero-title">
	<div class="container hero__inner">
		<div class="hero__content">
			<h1 class="hero__title" id="hero-title">Web Development That Moves Your <span class="accent">Business Forward</span></h1>
			<p class="hero__lead">A reliable development partner for digital agencies and growing businesses. WordPress, Shopify, Laravel, React and modern CMS solutions, built to international standards.</p>
			<div class="btn-group">
				<?php
				echo bwi_button( 'Discuss Your Project', bwi_url( 'contact' ), 'accent' ); // phpcs:ignore
				echo bwi_button( 'Explore Our Services', bwi_url( 'services' ), 'outline-light', false ); // phpcs:ignore
				?>
			</div>
			<ul class="hero__meta">
				<li><?php echo bwi_icon( 'globe', 16 ); // phpcs:ignore ?>Built for teams in Switzerland, Canada, the UK and Australia</li>
				<li><?php echo bwi_icon( 'lock', 16 ); // phpcs:ignore ?>NDA-friendly, white-label ready</li>
			</ul>
		</div>
		<div class="hero__visual">
			<?php echo bwi_img( 'hero-devices.svg', 'Website, code editor and analytics dashboard illustrating Be With Innovations development work', 640, 480, 'fetchpriority="high"' ); // phpcs:ignore ?>
		</div>
	</div>
</section>

<section class="trust-strip" aria-label="Our strengths">
	<div class="container">
		<ul class="trust-strip__list">
			<?php
			$bwi_trust = array(
				array( 'code', 'Full-stack expertise', 'CMS, e-commerce, applications and APIs' ),
				array( 'users', 'Agency-ready workflows', 'White-label delivery and clear handovers' ),
				array( 'file-text', 'Clean, documented code', 'Built to be maintained and extended' ),
				array( 'headphones', 'Support after launch', 'Maintenance plans and ongoing improvements' ),
			);
			foreach ( $bwi_trust as $bwi_t ) :
				?>
				<li class="trust-strip__item">
					<span class="icon-tile icon-tile--accent"><?php echo bwi_icon( $bwi_t[0], 20 ); // phpcs:ignore ?></span>
					<div>
						<p class="trust-strip__title"><?php echo esc_html( $bwi_t[1] ); ?></p>
						<p class="trust-strip__text"><?php echo esc_html( $bwi_t[2] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="section" aria-labelledby="services-title">
	<div class="container">
		<div class="rule-heading"><h2 id="services-title">Built for growing businesses and digital agency teams</h2></div>
		<div class="grid grid--3">
			<?php
			foreach ( bwi_services() as $bwi_s ) {
				bwi_service_card( $bwi_s, true, true );
			}
			?>
		</div>
		<div class="section-footer"><?php echo bwi_button( 'View All Services', bwi_url( 'services' ), 'outline' ); // phpcs:ignore ?></div>
	</div>
</section>

<section class="section section--flush-top" aria-labelledby="agency-title">
	<div class="container">
		<div class="agency-banner">
			<div class="agency-banner__media">
				<?php echo bwi_img( 'agency-laptop.svg', 'Laptop displaying the Be With Innovations logo', 520, 340, 'loading="lazy"' ); // phpcs:ignore ?>
			</div>
			<div class="agency-banner__content">
				<h2 class="agency-banner__title" id="agency-title">Your <span class="nowrap">behind-the-scenes</span> development team</h2>
				<p class="agency-banner__text">White-label and overflow development support for digital agencies and consultants.</p>
				<div class="btn-group"><?php echo bwi_button( 'Partner With Us', bwi_url( 'agency-partnerships' ), 'primary' ); // phpcs:ignore ?></div>
			</div>
		</div>
	</div>
</section>

<section class="section section--alt" aria-labelledby="why-title">
	<div class="container split split--top">
		<div class="sticky-col">
			<?php
			bwi_section_heading(
				array(
					'eyebrow' => 'Why Be With Innovations',
					'title'   => 'A development partner you can rely on',
					'text'    => 'We combine solid engineering with clear communication, so you always know what is being built, when it will be ready and how it will be supported.',
					'align'   => 'left',
					'id'      => 'why-title',
				)
			);
			echo bwi_button( 'About Our Approach', bwi_url( 'about' ), 'outline' ); // phpcs:ignore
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

<section class="section" aria-labelledby="work-title">
	<div class="container">
		<?php
		bwi_section_heading(
			array(
				'eyebrow' => 'Our Work',
				'title'   => 'Concept Projects & Demos',
				'text'    => 'Examples that show how we approach websites, stores and applications. Each project is clearly labelled as a concept or demo.',
				'id'      => 'work-title',
			)
		);
		?>
		<div class="grid grid--3">
			<?php
			foreach ( bwi_get_projects( array( 'posts_per_page' => 3 ) ) as $bwi_p ) {
				bwi_portfolio_card( $bwi_p );
			}
			?>
		</div>
		<div class="section-footer"><?php echo bwi_button( 'View All Projects', bwi_url( 'portfolio' ), 'outline' ); // phpcs:ignore ?></div>
	</div>
</section>

<section class="section section--alt" aria-labelledby="process-title">
	<div class="container">
		<?php
		bwi_section_heading(
			array(
				'eyebrow' => 'Our Process',
				'title'   => 'A Simple & Transparent Approach',
				'text'    => 'Six clear stages keep every project predictable, from the first conversation to long-term support.',
				'id'      => 'process-title',
			)
		);
		bwi_process();
		?>
	</div>
</section>

<section class="section" aria-labelledby="tech-title">
	<div class="container">
		<?php
		bwi_section_heading(
			array(
				'eyebrow' => 'Technology Stack',
				'title'   => 'Proven technologies, chosen for each project',
				'text'    => 'We recommend the platform that fits your content, features and team, then build with tools that are well supported and widely understood.',
				'id'      => 'tech-title',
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

<section class="section section--cta section--flush-top" aria-labelledby="start-title">
	<div class="container">
		<div class="cta-form">
			<div>
				<p class="eyebrow eyebrow--accent">Let’s get started</p>
				<h2 class="cta-form__title" id="start-title">Have a project in mind?</h2>
				<p class="cta-form__text">Tell us about your idea. We’d love to help you bring it to life.</p>
				<ul class="checklist">
					<?php
					foreach ( array( 'A clear recommendation and next steps', 'Fixed quotes for well-defined projects','Happy to sign an NDA before details are shared' ) as $bwi_i ) {
						echo '<li>' . bwi_icon( 'check', 18 ) . '<span>' . esc_html( $bwi_i ) . '</span></li>'; // phpcs:ignore
					}
					?>
				</ul>
			</div>
			<?php bwi_contact_form( 'compact' ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
