<?php
/**
 * Contact Us (/contact/).
 *
 * @package bwi
 */

get_header();

// Optional pre-selected service, e.g. /contact/?service=agency or ?service=shopify.
$bwi_preset = '';
if ( isset( $_GET['service'] ) ) { // phpcs:ignore
	$bwi_req = sanitize_key( wp_unslash( $_GET['service'] ) ); // phpcs:ignore
	if ( 'agency' === $bwi_req ) {
		$bwi_preset = 'Agency Partnership / White-label';
	} elseif ( isset( bwi_services()[ $bwi_req ] ) ) {
		$bwi_preset = bwi_services()[ $bwi_req ]['title'];
	}
}

bwi_page_hero(
	array(
		'eyebrow' => 'Contact Us',
		'title'   => 'Let’s talk about your project',
		'lead'    => 'Tell us what you are planning, whether it is a new website, an online store, a custom application or ongoing agency support. We will reply with practical next steps.',
		'crumbs'  => array( array( 'Contact', '' ) ),
	)
);

$bwi_email    = bwi_option( 'email' );
$bwi_location = bwi_option( 'location' );
$bwi_hours    = bwi_option( 'hours' );
?>

<section class="section">
	<div class="container split split--top split--wide-left">
		<div class="card form-card">
			<h2 class="section-title">Send us an enquiry</h2>
			<p class="form-card__intro">Fields marked <span class="req">*</span> are required. The more detail you share, the more useful our reply will be.</p>
			<?php bwi_contact_form( 'full', $bwi_preset ); ?>
		</div>

		<aside class="contact-aside" aria-label="Contact details">
			<ul class="info-list">
				<?php if ( $bwi_email ) : ?>
					<li class="info-item">
						<span class="icon-tile"><?php echo bwi_icon( 'mail', 20 ); // phpcs:ignore ?></span>
						<div><p class="info-item__label">Email</p><p class="info-item__value"><a href="mailto:<?php echo esc_attr( antispambot( $bwi_email ) ); ?>"><?php echo esc_html( antispambot( $bwi_email ) ); ?></a></p></div>
					</li>
				<?php endif; ?>
				<?php if ( $bwi_location ) : ?>
					<li class="info-item">
						<span class="icon-tile"><?php echo bwi_icon( 'map-pin', 20 ); // phpcs:ignore ?></span>
						<div><p class="info-item__label">Location</p><p class="info-item__value"><?php echo esc_html( $bwi_location ); ?></p></div>
					</li>
				<?php endif; ?>
				<?php if ( $bwi_hours ) : ?>
					<li class="info-item">
						<span class="icon-tile"><?php echo bwi_icon( 'clock', 20 ); // phpcs:ignore ?></span>
						<div><p class="info-item__label">Working hours</p><p class="info-item__value"><?php echo esc_html( $bwi_hours ); ?></p></div>
					</li>
				<?php endif; ?>
				<li class="info-item">
					<span class="icon-tile"><?php echo bwi_icon( 'globe', 20 ); // phpcs:ignore ?></span>
					<div><p class="info-item__label">Markets we serve</p><p class="info-item__value">Businesses and agencies in Switzerland, Canada, the UK, Australia and beyond</p></div>
				</li>
			</ul>

			<div class="card mt-5">
				<h3 class="card__title">What happens next</h3>
				<ol class="process process--stack">
					<?php
					$bwi_next = array(
						array( 'search', 'We review your enquiry', 'We read your message and note any questions about scope or goals.' ),
						array( 'message', 'We arrange a call', 'A short conversation to understand your requirements and timeline.' ),
						array( 'file-text', 'You receive a proposal', 'A recommended approach, estimate and next steps, with no obligation.' ),
					);
					foreach ( $bwi_next as $bwi_n ) :
						?>
						<li class="process__step">
							<span class="process__icon"><?php echo bwi_icon( $bwi_n[0], 20 ); // phpcs:ignore ?></span>
							<div><h4 class="process__title"><?php echo esc_html( $bwi_n[1] ); ?></h4><p class="process__text"><?php echo esc_html( $bwi_n[2] ); ?></p></div>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>

			<div class="notice mt-4">
				<?php echo bwi_icon( 'users', 20 ); // phpcs:ignore ?>
				<p><strong>Are you an agency?</strong> Learn how our <a href="<?php echo esc_url( bwi_url( 'agency-partnerships' ) ); ?>">white-label partnerships</a> work.</p>
			</div>
		</aside>
	</div>
</section>

<?php
bwi_cta(
	array(
		'eyebrow'   => 'Explore first',
		'title'     => 'Want to learn more before getting in touch?',
		'text'      => 'Browse our services, see how we approach projects or read answers to common questions.',
		'primary'   => array( 'Explore Our Services', bwi_url( 'services' ) ),
		'secondary' => array( 'Read the FAQ', bwi_url( 'faq' ) ),
	)
);
get_footer();
