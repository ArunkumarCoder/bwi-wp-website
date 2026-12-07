<?php
/**
 * 404 page.
 *
 * @package bwi
 */

get_header();
?>
<section class="section not-found">
	<div class="container container--narrow">
		<?php
		bwi_section_heading(
			array(
				'eyebrow' => 'Error 404',
				'title'   => 'This page could not be found',
				'text'    => 'The page may have moved or no longer exists. Try one of the links below.',
				'tag'     => 'h1',
			)
		);
		?>
		<div class="btn-group">
			<?php
			echo bwi_button( 'Back to Home', bwi_url(), 'primary' ); // phpcs:ignore
			echo bwi_button( 'View Services', bwi_url( 'services' ), 'outline', false ); // phpcs:ignore
			echo bwi_button( 'Contact Us', bwi_url( 'contact' ), 'outline', false ); // phpcs:ignore
			?>
		</div>
	</div>
</section>
<?php
get_footer();
