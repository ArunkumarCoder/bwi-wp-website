<?php
/**
 * Services overview (/services/).
 *
 * @package bwi
 */

get_header();

bwi_page_hero(
	array(
		'eyebrow' => 'Services',
		'title'   => 'Development services for growing businesses and digital agencies',
		'lead'    => 'From content-managed websites and online stores to custom applications and headless architecture, we design, build and support the platforms your business depends on.',
		'crumbs'  => array( array( 'Services', '' ) ),
		'buttons' => array(
			array( 'Discuss Your Project', bwi_url( 'contact' ), 'accent' ),
			array( 'Agency Partnerships', bwi_url( 'agency-partnerships' ), 'outline-light' ),
		),
	)
);

$bwi_pages = bwi_service_pages();
$bwi_rows  = array();
foreach ( bwi_services() as $bwi_key => $bwi_s ) {
	$bwi_detail = null;
	foreach ( $bwi_pages as $bwi_slug => $bwi_p ) {
		if ( $bwi_p['key'] === $bwi_key ) {
			$bwi_detail = $bwi_p;
		}
	}
	$bwi_rows[ $bwi_key ] = array(
		'service' => $bwi_s,
		'items'   => $bwi_detail ? array_slice( wp_list_pluck( $bwi_detail['caps'], 1 ), 0, 4 ) : array(),
		'tech'    => $bwi_detail ? array_slice( $bwi_detail['tech'], 0, 5 ) : array(),
		'intro'   => $bwi_detail ? $bwi_detail['intro'] : '',
		'link'    => $bwi_detail ? array( 'Explore ' . $bwi_s['title'], bwi_url( $bwi_s['page'] ) ) : null,
	);
}
$bwi_rows['api']['intro'] = 'Most businesses rely on several systems: a CRM, accounting software, payment providers, marketing tools and logistics platforms. We connect them through reliable, well-documented integrations so information flows automatically and your team spends less time on manual data entry.';
$bwi_rows['api']['items'] = array( 'CRM, ERP and accounting integrations', 'Payment gateway and checkout integrations', 'Custom REST and GraphQL API development', 'Webhooks, data sync and automation' );
$bwi_rows['api']['tech']  = array( 'REST APIs', 'GraphQL', 'Webhooks', 'OAuth', 'Laravel' );
$bwi_rows['api']['link']  = array( 'Discuss an Integration', bwi_url( 'contact' ) );
$bwi_rows['maintenance']  = array(
	'service' => array( 'title' => 'Ongoing Maintenance & Support', 'icon' => 'wrench', 'text' => '' ),
	'intro'   => 'Websites and applications need regular care after launch. Our maintenance plans keep platforms secure, up to date and performing well, with a dedicated team available for fixes and continuous improvements.',
	'items'   => array( 'Core, theme, plugin and dependency updates', 'Backups, uptime and security monitoring', 'Bug fixes and small enhancements', 'Performance reviews and recommendations' ),
	'tech'    => array( 'WordPress', 'Shopify', 'Laravel', 'React & Next.js' ),
	'link'    => array( 'Ask About Support Plans', bwi_url( 'contact' ) ),
);
$bwi_anchor = array(
	'wordpress'   => 'wordpress',
	'shopify'     => 'shopify',
	'laravel'     => 'laravel',
	'react'       => 'react-nextjs',
	'headless'    => 'headless-cms',
	'api'         => 'api-integrations',
	'maintenance' => 'maintenance-support',
);
?>

<section class="section">
	<div class="container">
		<?php
		bwi_section_heading(
			array(
				'eyebrow' => 'What we do',
				'title'   => 'Our development capabilities',
				'text'    => 'Six core services, each delivered by developers who specialise in the platform and supported long after launch.',
			)
		);
		?>
		<div class="grid grid--3">
			<?php
			foreach ( bwi_services() as $bwi_s ) {
				bwi_service_card( $bwi_s, true, true );
			}
			?>
		</div>
	</div>
</section>

<section class="section section--alt" aria-label="Service details">
	<div class="container">
		<?php foreach ( $bwi_rows as $bwi_key => $bwi_row ) : ?>
			<article class="service-row" id="<?php echo esc_attr( $bwi_anchor[ $bwi_key ] ); ?>">
				<div class="service-row__head">
					<span class="logo-tiles"><?php echo bwi_service_logos( $bwi_row['service'] ); // phpcs:ignore ?></span>
					<div>
						<h2 class="service-row__title"><?php echo esc_html( $bwi_row['service']['title'] ); ?></h2>
						<p class="service-row__text"><?php echo esc_html( $bwi_row['intro'] ); ?></p>
						<?php if ( $bwi_row['tech'] ) { bwi_tech_badges( $bwi_row['tech'], 'sm' ); } ?>
					</div>
				</div>
				<div>
					<?php bwi_checklist( $bwi_row['items'] ); ?>
					<?php if ( $bwi_row['link'] ) : ?>
						<p class="service-row__actions"><a class="text-link" href="<?php echo esc_url( $bwi_row['link'][1] ); ?>"><?php echo esc_html( $bwi_row['link'][0] ); ?> <?php echo bwi_icon( 'arrow-right', 16 ); // phpcs:ignore ?></a></p>
					<?php endif; ?>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>

<section class="section">
	<div class="container">
		<?php
		bwi_section_heading(
			array(
				'eyebrow' => 'Engagement models',
				'title'   => 'Flexible ways to work together',
				'text'    => 'Choose the model that matches your project, budget and internal resources. You can change models as your needs evolve.',
			)
		);
		?>
		<div class="grid grid--3">
			<?php foreach ( bwi_engagement_models() as $bwi_m ) : ?>
				<div class="card model-card">
					<span class="icon-tile"><?php echo bwi_icon( $bwi_m['icon'], 22 ); // phpcs:ignore ?></span>
					<h3 class="card__title"><?php echo esc_html( $bwi_m['title'] ); ?></h3>
					<p class="card__text"><?php echo esc_html( $bwi_m['text'] ); ?></p>
					<?php bwi_checklist( $bwi_m['items'] ); ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
bwi_faq_section( bwi_services_faqs(), 'Questions about our services' );
bwi_cta(
	array(
		'title'     => 'Not sure which service you need?',
		'text'      => 'Describe what you want to achieve. We will recommend the right platform and approach, with no obligation.',
		'secondary' => array( 'Read the FAQ', bwi_url( 'faq' ) ),
	)
);
get_footer();
