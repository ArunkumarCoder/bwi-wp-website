<?php
/**
 * One-time site setup: creates pages, sets the front page and permalinks,
 * and adds the concept/demo portfolio projects. Safe to re-run: it only
 * creates what is missing and never overwrites edited content.
 *
 * @package bwi
 */

defined( 'ABSPATH' ) || exit;

define( 'BWI_SEED_VERSION', '1' );

add_action(
	'init',
	function () {
		if ( get_option( 'bwi_seed_version' ) === BWI_SEED_VERSION ) {
			return;
		}
		bwi_seed_site();
		update_option( 'bwi_seed_version', BWI_SEED_VERSION );
	},
	20
);

add_action(
	'after_switch_theme',
	function () {
		delete_option( 'bwi_seed_version' );
	}
);

/**
 * Create or find a page.
 */
function bwi_seed_page( $slug, $title, $parent = 0, $content = '', $order = 0 ) {
	$path     = $parent ? get_post_field( 'post_name', $parent ) . '/' . $slug : $slug;
	$existing = get_page_by_path( $path, OBJECT, 'page' );
	if ( $existing ) {
		if ( 'publish' !== $existing->post_status ) {
			wp_update_post(
				array(
					'ID'           => $existing->ID,
					'post_status'  => 'publish',
					'post_title'   => $title,
					'post_content' => $content ? $content : $existing->post_content,
				)
			);
		}
		return $existing->ID;
	}
	return wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_parent'  => $parent,
			'post_content' => $content,
			'menu_order'   => $order,
		)
	);
}

/**
 * Run the setup.
 */
function bwi_seed_site() {
	$home = bwi_seed_page( 'home', 'Home' );
	bwi_seed_page( 'about', 'About Us' );
	$services = bwi_seed_page( 'services', 'Services' );
	$titles   = array(
		'wordpress-development'    => 'WordPress Development',
		'shopify-development'      => 'Shopify Development',
		'laravel-development'      => 'Laravel Development',
		'react-nextjs-development' => 'React & Next.js Development',
		'headless-cms-development' => 'Sanity CMS & Headless CMS Development',
	);
	$i = 0;
	foreach ( $titles as $slug => $title ) {
		bwi_seed_page( $slug, $title, $services, '', ++$i );
	}
	bwi_seed_page( 'agency-partnerships', 'Agency Partnerships' );
	bwi_seed_page( 'contact', 'Contact Us' );
	bwi_seed_page( 'faq', 'Frequently Asked Questions' );
	$privacy = bwi_seed_page( 'privacy-policy', 'Privacy Policy', 0, bwi_legal_privacy() );
	bwi_seed_page( 'terms-and-conditions', 'Terms & Conditions', 0, bwi_legal_terms() );

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home );
	update_option( 'wp_page_for_privacy_policy', $privacy );

	if ( '/%postname%/' !== get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}

	// Portfolio types and concept projects.
	foreach ( bwi_project_types() as $slug => $name ) {
		if ( ! term_exists( $slug, 'project_type' ) ) {
			wp_insert_term( $name, 'project_type', array( 'slug' => $slug ) );
		}
	}
	$order = 0;
	foreach ( bwi_seed_projects() as $p ) {
		++$order;
		if ( get_page_by_path( $p['slug'], OBJECT, 'portfolio' ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'   => 'portfolio',
				'post_status' => 'publish',
				'post_title'  => $p['title'],
				'post_name'   => $p['slug'],
				'menu_order'  => $order,
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			wp_set_object_terms( $id, $p['type'], 'project_type' );
			$map = array( 'status', 'tech', 'summary', 'problem', 'solution', 'features', 'image' );
			foreach ( $map as $k ) {
				update_post_meta( $id, '_bwi_' . $k, $p[ $k ] );
			}
		}
	}

	flush_rewrite_rules();
}

/**
 * Placeholder marker for details that must be confirmed.
 */
function bwi_ph( $text ) {
	return '<mark class="placeholder">[' . $text . ']</mark>';
}

/**
 * Privacy Policy starting text. Placeholders must be confirmed before launch.
 */
function bwi_legal_privacy() {
	$c = bwi_ph( 'Registered company name' );
	return '<p class="legal-meta">Last updated: ' . bwi_ph( 'Effective date' ) . '</p>
<p>This Privacy Policy explains how ' . $c . ', trading as Be With Innovations ("we", "us", "our"), collects, uses and protects personal information when you visit this website or contact us about our services.</p>
<h2>1. Who we are</h2>
<p>Be With Innovations provides web development, e-commerce development, custom application development, CMS solutions and technical support. Our contact details are listed in section 11.</p>
<ul><li>Registered address: ' . bwi_ph( 'Registered business address' ) . '</li><li>Company registration number: ' . bwi_ph( 'Registration number, if applicable' ) . '</li></ul>
<h2>2. Information we collect</h2>
<p>We collect only the information needed to respond to you and to operate this website:</p>
<ul><li><strong>Enquiry details</strong> you provide through our forms, such as your name, email address, company, the service you are interested in, budget range and project description.</li><li><strong>Correspondence</strong> when you email us or communicate with us during a project.</li><li><strong>Technical data</strong> such as IP address, browser type and pages visited, collected through server logs and, where enabled, analytics tools.</li></ul>
<h2>3. How we use your information</h2>
<ul><li>To respond to enquiries and prepare proposals.</li><li>To deliver and manage projects and support services.</li><li>To keep this website secure and working correctly.</li><li>To meet legal, accounting and regulatory obligations.</li></ul>
<p>We do not sell your personal information, and we do not use it for automated decision-making.</p>
<h2>4. Legal basis for processing</h2>
<p>Where data protection laws such as the UK GDPR, the EU GDPR or the Swiss Federal Act on Data Protection apply, we process personal information on the basis of your consent, steps taken at your request before entering into a contract, performance of a contract, our legitimate interests in operating our business, or compliance with legal obligations.</p>
<h2>5. Cookies and analytics</h2>
<p>This website uses only the cookies required for it to function. If we introduce analytics or marketing cookies, we will update this policy and request consent where required. Current tools: ' . bwi_ph( 'List analytics or cookie tools, or state "None"' ) . '.</p>
<h2>6. Sharing your information</h2>
<p>We share personal information only with service providers that help us run our business, such as website hosting, email and project management providers, and only as necessary. Current providers: ' . bwi_ph( 'Hosting, email and other processors' ) . '. We may also disclose information when required by law.</p>
<h2>7. International transfers</h2>
<p>We work with clients in several countries. Where personal information is transferred outside your country, we take reasonable steps to ensure it remains protected, for example through contractual safeguards.</p>
<h2>8. How long we keep information</h2>
<p>Enquiries that do not lead to a project are kept for up to ' . bwi_ph( 'Retention period, e.g. 24 months' ) . '. Project and billing records are kept for as long as required for contractual, tax and legal purposes.</p>
<h2>9. Security</h2>
<p>We use appropriate technical and organisational measures to protect personal information, including access controls and secure connections. No method of transmission over the internet is completely secure, but we work to protect your data.</p>
<h2>10. Your rights</h2>
<p>Depending on where you live, you may have the right to access, correct, delete or restrict the use of your personal information, to object to processing, to withdraw consent and to request a copy of your data. You may also have the right to complain to your local data protection authority.</p>
<h2>11. Contact us</h2>
<p>For privacy questions or to exercise your rights, contact us at ' . bwi_ph( 'Privacy contact email' ) . '.</p>
<h2>12. Changes to this policy</h2>
<p>We may update this policy from time to time. The date at the top of this page shows when it was last revised.</p>';
}

/**
 * Terms & Conditions starting text. Placeholders must be confirmed before launch.
 */
function bwi_legal_terms() {
	$c = bwi_ph( 'Registered company name' );
	return '<p class="legal-meta">Last updated: ' . bwi_ph( 'Effective date' ) . '</p>
<p>These Terms & Conditions govern your use of this website and, unless a separate written agreement applies, the services provided by ' . $c . ', trading as Be With Innovations ("we", "us", "our").</p>
<h2>1. Using this website</h2>
<p>You may use this website for lawful purposes only. You must not attempt to gain unauthorised access to the website, interfere with its operation or use it to distribute harmful material.</p>
<h2>2. Information on this website</h2>
<p>We aim to keep the information on this website accurate and up to date, but it is provided for general information only and does not form an offer. Portfolio items marked as "Concept project" or "Demo" are examples created to demonstrate our capabilities and are not client engagements.</p>
<h2>3. Proposals and agreements</h2>
<p>Each project is governed by a written proposal, statement of work or agreement that sets out the scope, deliverables, timeline, fees and payment terms. If there is a conflict between that document and these terms, the project document takes priority.</p>
<h2>4. Fees and payment</h2>
<ul><li>Fees, currency and payment schedules are stated in each proposal.</li><li>Invoices are payable within ' . bwi_ph( 'Payment term, e.g. 14 days' ) . ' unless agreed otherwise.</li><li>Work outside the agreed scope is quoted separately before it begins.</li></ul>
<h2>5. Client responsibilities</h2>
<p>Clients are responsible for providing content, feedback, approvals and access to required systems in a timely manner, and for ensuring they have the rights to any material they supply.</p>
<h2>6. Intellectual property</h2>
<p>Unless agreed otherwise in writing, ownership of the project deliverables created specifically for a client transfers to that client once all related fees have been paid. Third-party software, plugins, themes and open-source components remain subject to their own licences. We retain ownership of our pre-existing tools and know-how.</p>
<h2>7. Confidentiality</h2>
<p>We treat client information as confidential and will sign a non-disclosure agreement on request. For white-label agency work, we do not disclose our involvement or display the work publicly without permission.</p>
<h2>8. Warranties and limitation of liability</h2>
<p>We perform our services with reasonable skill and care. To the extent permitted by law, our total liability arising from a project is limited to the fees paid for that project, and we are not liable for indirect or consequential losses. Nothing in these terms limits liability that cannot be limited by law.</p>
<h2>9. Third-party services</h2>
<p>Projects may rely on third-party platforms such as hosting providers, Shopify, payment gateways or APIs. We are not responsible for the availability, pricing or changes of these services.</p>
<h2>10. Termination</h2>
<p>Either party may end a project in line with the termination terms of the relevant agreement. Work completed up to the termination date is payable.</p>
<h2>11. Governing law</h2>
<p>These terms are governed by the laws of ' . bwi_ph( 'Governing law jurisdiction' ) . ', and disputes are subject to the courts of that jurisdiction unless otherwise agreed.</p>
<h2>12. Contact</h2>
<p>Questions about these terms can be sent to ' . bwi_ph( 'Contact email' ) . '.</p>';
}
