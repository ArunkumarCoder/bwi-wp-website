<?php
/**
 * Enquiry form: rendering, validation, email delivery and storage.
 * Every enquiry is saved under Enquiries in the dashboard, even if email delivery fails.
 *
 * @package bwi
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'bwi_enquiry',
			array(
				'labels'          => array( 'name' => 'Enquiries', 'singular_name' => 'Enquiry', 'edit_item' => 'View Enquiry' ),
				'public'          => false,
				'show_ui'         => true,
				'menu_icon'       => 'dashicons-email-alt',
				'menu_position'   => 22,
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}
);

/**
 * Select options.
 */
function bwi_form_options() {
	$services = array();
	foreach ( bwi_services() as $s ) {
		$services[] = $s['title'];
	}
	$services[] = 'Maintenance & Support';
	$services[] = 'Agency Partnership / White-label';
	$services[] = 'Not sure yet';
	return array(
		'service' => $services,
		'budget'  => array( 'Under USD 3,000', 'USD 3,000 – 10,000', 'USD 10,000 – 20,000', 'Over USD 20,000', 'Ongoing monthly support', 'Not sure yet' ),
	);
}

/**
 * Render the enquiry form.
 *
 * @param string $variant compact (name, email, message) | full.
 * @param string $preset  Pre-selected service.
 */
function bwi_contact_form( $variant = 'full', $preset = '' ) {
	$state  = bwi_form_state();
	$old    = $state['old'];
	$errors = $state['errors'];
	$opts   = bwi_form_options();
	$uid    = 'f' . wp_rand( 100, 999 );
	$v      = function ( $k ) use ( $old ) {
		return isset( $old[ $k ] ) ? $old[ $k ] : '';
	};
	if ( ! $v( 'service' ) && $preset ) {
		$old['service'] = $preset;
	}

	if ( 'sent' === $state['status'] ) {
		echo '<div class="form-notice form-notice--success" role="status" id="enquiry">' . bwi_icon( 'check-circle', 22 ) . '<div><strong>Thank you, your enquiry has been sent.</strong><p>We will review your message and reply by email.</p></div></div>'; // phpcs:ignore
		return;
	}
	?>
	<form class="form form--<?php echo esc_attr( $variant ); ?>" id="enquiry" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
		<?php if ( $errors ) : ?>
			<div class="form-notice form-notice--error" role="alert"><?php echo bwi_icon( 'x', 20 ); // phpcs:ignore ?><div><strong>Please check the highlighted fields.</strong></div></div>
		<?php endif; ?>
		<input type="hidden" name="action" value="bwi_contact">
		<input type="hidden" name="variant" value="<?php echo esc_attr( $variant ); ?>">
		<input type="hidden" name="ts" value="<?php echo esc_attr( time() ); ?>">
		<?php wp_nonce_field( 'bwi_contact', 'bwi_nonce' ); ?>
		<div class="hp" aria-hidden="true"><label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

		<div class="form__row">
			<?php bwi_field( $uid, 'name', 'Your name', 'text', true, $v( 'name' ), $errors, 'autocomplete="name"' ); ?>
			<?php bwi_field( $uid, 'email', 'Email address', 'email', true, $v( 'email' ), $errors, 'autocomplete="email"' ); ?>
		</div>

		<?php if ( 'full' === $variant ) : ?>
			<?php bwi_field( $uid, 'company', 'Company or agency', 'text', false, $v( 'company' ), $errors, 'autocomplete="organization"' ); ?>
			<div class="form__row">
				<div class="field">
					<label for="<?php echo esc_attr( $uid ); ?>-service">Service needed</label>
					<select id="<?php echo esc_attr( $uid ); ?>-service" name="service">
						<option value="">Select a service</option>
						<?php foreach ( $opts['service'] as $o ) : ?>
							<option <?php selected( $old['service'] ?? '', $o ); ?>><?php echo esc_html( $o ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="field">
					<label for="<?php echo esc_attr( $uid ); ?>-budget">Project budget</label>
					<select id="<?php echo esc_attr( $uid ); ?>-budget" name="budget">
						<option value="">Select a range</option>
						<?php foreach ( $opts['budget'] as $o ) : ?>
							<option <?php selected( $v( 'budget' ), $o ); ?>><?php echo esc_html( $o ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>
		<?php endif; ?>

		<?php bwi_field( $uid, 'message', 'full' === $variant ? 'Project description' : 'Tell us about your project', 'textarea', true, $v( 'message' ), $errors, 'rows="' . ( 'full' === $variant ? 6 : 3 ) . '"', 'full' === $variant ? 'Goals, timeline, current platform and anything else that helps us understand the project.' : '' ); ?>

		<?php if ( 'full' === $variant ) : ?>
			<div class="field field--check<?php echo isset( $errors['consent'] ) ? ' has-error' : ''; ?>">
				<input type="checkbox" id="<?php echo esc_attr( $uid ); ?>-consent" name="consent" value="1" required <?php checked( $v( 'consent' ), '1' ); ?> <?php echo isset( $errors['consent'] ) ? 'aria-invalid="true" aria-describedby="' . esc_attr( $uid ) . '-consent-err"' : ''; ?>>
				<label for="<?php echo esc_attr( $uid ); ?>-consent">I agree that Be With Innovations may use these details to respond to my enquiry, as described in the <a href="<?php echo esc_url( bwi_url( 'privacy-policy' ) ); ?>">Privacy Policy</a>.</label>
				<?php if ( isset( $errors['consent'] ) ) : ?>
					<p class="field__error" id="<?php echo esc_attr( $uid ); ?>-consent-err"><?php echo esc_html( $errors['consent'] ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<button type="submit" class="btn btn--accent btn--block"><span>Send Message</span><?php echo bwi_icon( 'arrow-right', 16 ); // phpcs:ignore ?></button>
		<?php if ( 'compact' === $variant ) : ?>
			<p class="form__note">By sending this form you agree to our <a href="<?php echo esc_url( bwi_url( 'privacy-policy' ) ); ?>">Privacy Policy</a>.</p>
		<?php endif; ?>
	</form>
	<?php
}

/**
 * Single field.
 */
function bwi_field( $uid, $name, $label, $type, $required, $value, $errors, $attrs = '', $help = '' ) {
	$id    = $uid . '-' . $name;
	$err   = isset( $errors[ $name ] ) ? $errors[ $name ] : '';
	$descr = array();
	if ( $help ) {
		$descr[] = $id . '-help';
	}
	if ( $err ) {
		$descr[] = $id . '-err';
	}
	$common = sprintf(
		'id="%1$s" name="%2$s" %3$s %4$s %5$s %6$s',
		esc_attr( $id ),
		esc_attr( $name ),
		$required ? 'required aria-required="true"' : '',
		$err ? 'aria-invalid="true"' : '',
		$descr ? 'aria-describedby="' . esc_attr( implode( ' ', $descr ) ) . '"' : '',
		$attrs
	);
	echo '<div class="field' . ( $err ? ' has-error' : '' ) . '">';
	printf( '<label for="%s">%s%s</label>', esc_attr( $id ), esc_html( $label ), $required ? ' <span class="req" aria-hidden="true">*</span>' : '' );
	if ( 'textarea' === $type ) {
		echo '<textarea ' . $common . '>' . esc_textarea( $value ) . '</textarea>'; // phpcs:ignore
	} else {
		echo '<input type="' . esc_attr( $type ) . '" value="' . esc_attr( $value ) . '" ' . $common . '>'; // phpcs:ignore
	}
	if ( $help ) {
		echo '<p class="field__help" id="' . esc_attr( $id ) . '-help">' . esc_html( $help ) . '</p>';
	}
	if ( $err ) {
		echo '<p class="field__error" id="' . esc_attr( $id ) . '-err">' . esc_html( $err ) . '</p>';
	}
	echo '</div>';
}

/**
 * Read state after a redirect (success flag or stored errors).
 */
function bwi_form_state() {
	static $state = null;
	if ( null !== $state ) {
		return $state;
	}
	$state = array( 'status' => '', 'errors' => array(), 'old' => array() );
	if ( isset( $_GET['enquiry'] ) && 'sent' === $_GET['enquiry'] ) { // phpcs:ignore
		$state['status'] = 'sent';
	} elseif ( isset( $_GET['enquiry_err'] ) ) { // phpcs:ignore
		$key  = 'bwi_form_' . sanitize_key( wp_unslash( $_GET['enquiry_err'] ) ); // phpcs:ignore
		$data = get_transient( $key );
		if ( is_array( $data ) ) {
			$state['errors'] = $data['errors'];
			$state['old']    = $data['old'];
		}
	}
	return $state;
}

/**
 * Handle submissions.
 */
function bwi_handle_contact() {
	$back = wp_get_referer() ? wp_get_referer() : bwi_url( 'contact' );
	$back = remove_query_arg( array( 'enquiry', 'enquiry_err' ), $back );
	$back = preg_replace( '/#.*$/', '', $back );

	if ( ! isset( $_POST['bwi_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bwi_nonce'] ) ), 'bwi_contact' ) ) {
		wp_safe_redirect( $back );
		exit;
	}

	// Spam traps: honeypot and minimum fill time.
	$ts = isset( $_POST['ts'] ) ? (int) $_POST['ts'] : 0;
	if ( ! empty( $_POST['website'] ) || ( time() - $ts ) < 3 ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $back ) . '#enquiry' );
		exit;
	}

	$variant = isset( $_POST['variant'] ) && 'compact' === $_POST['variant'] ? 'compact' : 'full';
	$fields  = array( 'name', 'email', 'company', 'service', 'budget', 'message', 'consent' );
	$old     = array();
	foreach ( $fields as $f ) {
		$raw       = isset( $_POST[ $f ] ) ? wp_unslash( $_POST[ $f ] ) : ''; // phpcs:ignore
		$old[ $f ] = 'message' === $f ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
	}
	$old['email'] = sanitize_email( $old['email'] );
	$opts         = bwi_form_options();
	if ( $old['service'] && ! in_array( $old['service'], $opts['service'], true ) ) {
		$old['service'] = '';
	}
	if ( $old['budget'] && ! in_array( $old['budget'], $opts['budget'], true ) ) {
		$old['budget'] = '';
	}

	$errors = array();
	if ( strlen( $old['name'] ) < 2 ) {
		$errors['name'] = 'Please enter your name.';
	}
	if ( ! is_email( $old['email'] ) ) {
		$errors['email'] = 'Please enter a valid email address.';
	}
	if ( strlen( $old['message'] ) < 10 ) {
		$errors['message'] = 'Please tell us a little about your project (at least 10 characters).';
	}
	if ( 'full' === $variant && '1' !== $old['consent'] ) {
		$errors['consent'] = 'Please confirm you agree so we can reply to your enquiry.';
	}

	if ( $errors ) {
		$token = wp_generate_password( 12, false );
		set_transient( 'bwi_form_' . strtolower( $token ), array( 'errors' => $errors, 'old' => $old ), 10 * MINUTE_IN_SECONDS );
		wp_safe_redirect( add_query_arg( 'enquiry_err', strtolower( $token ), $back ) . '#enquiry' );
		exit;
	}

	$lines = array(
		'Name'    => $old['name'],
		'Email'   => $old['email'],
		'Company' => $old['company'],
		'Service' => $old['service'],
		'Budget'  => $old['budget'],
		'Page'    => $back,
	);
	$body = '';
	foreach ( $lines as $label => $value ) {
		if ( $value ) {
			$body .= $label . ': ' . $value . "\n";
		}
	}
	$body .= "\nMessage:\n" . $old['message'] . "\n";

	wp_insert_post(
		array(
			'post_type'    => 'bwi_enquiry',
			'post_status'  => 'private',
			'post_title'   => $old['name'] . ' – ' . ( $old['service'] ? $old['service'] : 'General enquiry' ),
			'post_content' => $body,
		)
	);

	$to = bwi_option( 'email' );
	if ( ! is_email( $to ) || false !== strpos( $to, 'example.com' ) ) {
		$to = get_option( 'admin_email' );
	}
	wp_mail(
		$to,
		'New website enquiry from ' . $old['name'],
		$body,
		array( 'Reply-To: ' . $old['name'] . ' <' . $old['email'] . '>' )
	);

	wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $back ) . '#enquiry' );
	exit;
}
add_action( 'admin_post_nopriv_bwi_contact', 'bwi_handle_contact' );
add_action( 'admin_post_bwi_contact', 'bwi_handle_contact' );
