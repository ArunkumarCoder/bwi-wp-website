<?php
/**
 * Site footer (approved design — shared by every page; do not restyle).
 *
 * @package bwi
 */

$bwi_social = array(
	'linkedin'  => 'LinkedIn',
	'facebook'  => 'Facebook',
	'instagram' => 'Instagram',
);
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="site-footer__grid">
			<div class="site-footer__brand">
				<a class="brand brand--light" href="<?php echo esc_url( bwi_url() ); ?>">
					<img class="brand__logo brand__logo--footer" src="<?php echo esc_url( BWI_URI . '/assets/img/logo-white.png' ); ?>" alt="Be With Innovations – home" width="1377" height="312" loading="lazy" decoding="async">
				</a>
				<p class="site-footer__tagline">Your Reliable Technology Partner</p>
			</div>

			<nav class="site-footer__col" aria-label="Quick links">
				<h2 class="site-footer__heading">Quick Links</h2>
				<ul>
					<li><a href="<?php echo esc_url( bwi_url( 'services' ) ); ?>">Services</a></li>
					<li><a href="<?php echo esc_url( bwi_url( 'agency-partnerships' ) ); ?>">Agency Partnerships</a></li>
					<li><a href="<?php echo esc_url( bwi_url( 'portfolio' ) ); ?>">Our Work</a></li>
					<li><a href="<?php echo esc_url( bwi_url( 'about' ) ); ?>">About</a></li>
					<li><a href="<?php echo esc_url( bwi_url( 'contact' ) ); ?>">Contact</a></li>
				</ul>
			</nav>

			<nav class="site-footer__col" aria-label="Our services">
				<h2 class="site-footer__heading">Our Services</h2>
				<ul>
					<li><a href="<?php echo esc_url( bwi_url( 'services/wordpress-development' ) ); ?>">WordPress Development</a></li>
					<li><a href="<?php echo esc_url( bwi_url( 'services/shopify-development' ) ); ?>">Shopify Development</a></li>
					<li><a href="<?php echo esc_url( bwi_url( 'services/laravel-development' ) ); ?>">Custom Web Applications</a></li>
					<li><a href="<?php echo esc_url( bwi_url( 'services/headless-cms-development' ) ); ?>">CMS &amp; API Integrations</a></li>
				</ul>
			</nav>

			<div class="site-footer__col">
				<h2 class="site-footer__heading">Stay Connected</h2>
				<p class="site-footer__text">Let’s build something great together.</p>
				<ul class="social">
					<?php
					foreach ( $bwi_social as $bwi_key => $bwi_label ) :
						$bwi_href = bwi_option( $bwi_key );
						if ( ! $bwi_href ) {
							continue;
						}
						?>
						<li><a href="<?php echo esc_url( $bwi_href ); ?>" aria-label="<?php echo esc_attr( $bwi_label ); ?>"<?php echo '#' !== $bwi_href ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo bwi_icon( $bwi_key, 18 ); // phpcs:ignore ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>

		<div class="site-footer__bottom">
			<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Be With Innovations. All rights reserved.</p>
			<ul class="site-footer__legal">
				<li><a href="<?php echo esc_url( bwi_url( 'privacy-policy' ) ); ?>">Privacy Policy</a></li>
				<li><a href="<?php echo esc_url( bwi_url( 'terms-and-conditions' ) ); ?>">Terms of Service</a></li>
			</ul>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
