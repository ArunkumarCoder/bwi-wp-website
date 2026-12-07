<?php
/**
 * Agency Partnerships (/agency-partnerships/).
 *
 * @package bwi
 */

get_header();

ob_start();
?>
<div class="hero-panel">
	<p class="hero-panel__title">Partnership at a glance</p>
	<?php bwi_checklist( array( 'White-label delivery under your brand', 'NDA signed before project details are shared', 'We work in your tools, repositories and processes', 'Capacity from single projects to monthly hours' ) ); ?>
</div>
<?php
$bwi_aside   = ob_get_clean();
$bwi_enquire = add_query_arg( 'service', 'agency', bwi_url( 'contact' ) ) . '#enquiry';

bwi_page_hero(
	array(
		'eyebrow' => 'Agency Partnerships',
		'title'   => 'A reliable development extension of your agency team',
		'lead'    => 'White-label and overflow development for digital agencies, marketing agencies, web design studios, consultants and software companies that need dependable technical delivery.',
		'crumbs'  => array( array( 'Agency Partnerships', '' ) ),
		'buttons' => array(
			array( 'Start a Partnership', $bwi_enquire, 'accent' ),
			array( 'How It Works', '#how-it-works', 'outline-light' ),
		),
		'aside'   => $bwi_aside,
	)
);
?>

<section class="section">
	<div class="container split split--top">
		<div>
			<?php
			bwi_section_heading(
				array(
					'eyebrow' => 'The challenge',
					'title'   => 'Why agencies work with development partners',
					'text'    => 'Agencies win work on strategy, design and client relationships. Development demand rarely arrives at a steady pace, and building a large in-house team is costly and slow.',
					'align'   => 'left',
				)
			);
			?>
		</div>
		<?php
		bwi_feature_grid(
			array(
				array( 'trending-up', 'Uneven workloads', 'Handle peaks in demand without turning work away or overloading your team.' ),
				array( 'layers', 'Specialist skills', 'Access Shopify, Laravel, React and headless CMS expertise when projects need it.' ),
				array( 'briefcase', 'Hiring cost and time', 'Add capacity without recruitment, onboarding or long-term overheads.' ),
				array( 'calendar', 'Deadlines and margins', 'Keep projects on schedule and protect profitability with predictable delivery.' ),
			),
			2,
			'plain'
		);
		?>
	</div>
</section>

<section class="section section--alt">
	<div class="container">
		<?php
		bwi_section_heading(
			array(
				'eyebrow' => 'How we support agencies',
				'title'   => 'Development services for agencies',
				'text'    => 'Flexible support that fits the way your agency already works.',
			)
		);
		?>
		<div class="grid grid--3">
			<?php
			$bwi_support = array(
				array( 'eye', 'White-label development', 'We build websites, stores and applications that you deliver to your clients under your own brand.', array( 'No Be With Innovations branding', 'Communication through your channels', 'Documentation in your name' ) ),
				array( 'zap', 'Overflow development support', 'Extra development capacity for busy periods, tight deadlines or projects outside your core skills.', array( 'Fast onboarding to your projects', 'Short-term or project-based', 'Ideal for peak periods' ) ),
				array( 'users', 'Dedicated development capacity', 'Reserved developer hours each month that work as part of your team on an ongoing basis.', array( 'Consistent developers who know your clients', 'Monthly hours you can plan around', 'Priorities set by your project managers' ) ),
			);
			foreach ( $bwi_support as $bwi_i ) :
				?>
				<div class="card model-card">
					<span class="icon-tile"><?php echo bwi_icon( $bwi_i[0], 22 ); // phpcs:ignore ?></span>
					<h3 class="card__title"><?php echo esc_html( $bwi_i[1] ); ?></h3>
					<p class="card__text"><?php echo esc_html( $bwi_i[2] ); ?></p>
					<?php bwi_checklist( $bwi_i[3] ); ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--compact">
	<div class="container split">
		<?php
		bwi_section_heading(
			array(
				'eyebrow' => 'Technologies supported',
				'title'   => 'One partner for your whole technology mix',
				'text'    => 'Bring us projects across the platforms your clients use most.',
				'align'   => 'left',
			)
		);
		?>
		<div>
			<?php bwi_tech_badges( array( 'WordPress', 'WooCommerce', 'Shopify', 'Laravel', 'PHP', 'React', 'Next.js', 'TypeScript', 'Sanity', 'Headless CMS', 'REST & GraphQL APIs', 'MySQL' ) ); ?>
			<p class="mt-3"><a class="text-link" href="<?php echo esc_url( bwi_url( 'services' ) ); ?>">Explore all services <?php echo bwi_icon( 'arrow-right', 16 ); // phpcs:ignore ?></a></p>
		</div>
	</div>
</section>

<section class="section section--alt" id="how-it-works">
	<div class="container split split--top">
		<div>
			<?php
			bwi_section_heading(
				array(
					'eyebrow' => 'How partnership works',
					'title'   => 'You lead the client, we deliver the build',
					'text'    => 'Clear roles keep collaboration simple. Your agency owns strategy, design and the client relationship. We take responsibility for high-quality development and technical delivery.',
					'align'   => 'left',
				)
			);
			?>
		</div>
		<div class="grid grid--2">
			<div class="card">
				<h3 class="card__title">Your agency</h3>
				<?php bwi_checklist( array( 'Client relationship and account management', 'Strategy, UX and visual design', 'Final client approvals', 'Your branding on all deliverables' ) ); ?>
			</div>
			<div class="card">
				<h3 class="card__title">Be With Innovations</h3>
				<?php bwi_checklist( array( 'Technical planning and estimates', 'Development, testing and QA', 'Progress updates to your team', 'Deployment support and documentation' ) ); ?>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<?php
		bwi_section_heading(
			array(
				'eyebrow' => 'Partnership process',
				'title'   => 'From first call to long-term partner',
				'text'    => 'A simple path to a working partnership, starting with one project.',
			)
		);
		bwi_process(
			array(
				array( 'message', 'Introductory call', 'We learn about your agency, clients, standards and typical project types.' ),
				array( 'lock', 'NDA and onboarding', 'We sign an NDA, agree communication channels and get access to your tools.' ),
				array( 'rocket', 'Pilot project', 'We deliver a first project so you can assess quality, speed and collaboration.' ),
				array( 'refresh', 'Ongoing partnership', 'We agree the right engagement model and scale capacity as your pipeline grows.' ),
			),
			'4'
		);
		?>
	</div>
</section>

<section class="section section--alt">
	<div class="container">
		<?php
		bwi_section_heading(
			array(
				'eyebrow' => 'Engagement models',
				'title'   => 'Choose how you want to work with us',
			)
		);
		?>
		<div class="grid grid--3">
			<?php
			$bwi_models = array(
				array( 'target', 'Project-based', 'A fixed quote for a defined build, ideal for agencies selling fixed-price projects to clients.', array( 'Quoted from your scope or designs', 'Agreed milestones and delivery date', 'Best for defined builds' ) ),
				array( 'calendar', 'Monthly capacity', 'A reserved number of development hours each month, used across your client projects.', array( 'Predictable monthly cost', 'Developers familiar with your work', 'Best for steady pipelines' ) ),
				array( 'clock', 'Ad-hoc support', 'On-demand help for smaller tasks, fixes and urgent requests, subject to availability.', array( 'Billed on agreed hourly rates', 'No long-term commitment', 'Best for occasional needs' ) ),
			);
			foreach ( $bwi_models as $bwi_m ) :
				?>
				<div class="card model-card">
					<span class="icon-tile"><?php echo bwi_icon( $bwi_m[0], 22 ); // phpcs:ignore ?></span>
					<h3 class="card__title"><?php echo esc_html( $bwi_m[1] ); ?></h3>
					<p class="card__text"><?php echo esc_html( $bwi_m[2] ); ?></p>
					<?php bwi_checklist( $bwi_m[3] ); ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--dark">
	<div class="container split">
		<?php
		bwi_section_heading(
			array(
				'eyebrow' => 'Confidentiality and collaboration',
				'title'   => 'Your clients stay your clients',
				'text'    => 'Trust is the foundation of every agency partnership. We protect your client relationships, your intellectual property and your reputation.',
				'align'   => 'left',
			)
		);
		?>
		<?php bwi_checklist( array( 'Non-disclosure agreement before project details are shared', 'White-label work is never shown in our portfolio or marketing', 'No direct contact with your clients unless you request it', 'Secure handling of credentials and access', 'Code ownership transferred as agreed in your contract' ) ); ?>
	</div>
</section>

<?php
bwi_faq_section( bwi_agency_faqs(), 'Agency partnership FAQs' );
bwi_cta(
	array(
		'eyebrow'   => 'Partnership enquiry',
		'title'     => 'Looking for a dependable development partner?',
		'text'      => 'Tell us about your agency and the projects you deliver. We will arrange a call to explore how we can support your team.',
		'primary'   => array( 'Start a Partnership', $bwi_enquire ),
		'secondary' => array( 'View Our Work', bwi_url( 'portfolio' ) ),
	)
);
get_footer();
