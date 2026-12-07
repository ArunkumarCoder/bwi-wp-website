<?php
/**
 * FAQ (/faq/).
 *
 * @package bwi
 */

get_header();

bwi_page_hero(
	array(
		'eyebrow' => 'FAQ',
		'title'   => 'Frequently asked questions',
		'lead'    => 'Answers about our services, how projects run, the technologies we use, agency partnerships and support after launch.',
		'crumbs'  => array( array( 'FAQ', '' ) ),
	)
);
$bwi_groups = bwi_faq_groups();
?>

<section class="section">
	<div class="container faq-layout">
		<nav class="faq-nav" aria-label="FAQ topics">
			<ul>
				<?php foreach ( array_keys( $bwi_groups ) as $bwi_g ) : ?>
					<li><a href="#<?php echo esc_attr( sanitize_title( $bwi_g ) ); ?>"><?php echo esc_html( $bwi_g ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<div>
			<?php foreach ( $bwi_groups as $bwi_g => $bwi_items ) : ?>
				<div class="faq-group" id="<?php echo esc_attr( sanitize_title( $bwi_g ) ); ?>">
					<h2 class="faq-group__title"><?php echo esc_html( $bwi_g ); ?></h2>
					<?php bwi_faq( $bwi_items ); ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
bwi_cta(
	array(
		'eyebrow' => 'Still have questions?',
		'title'   => 'We are happy to help',
		'text'    => 'If your question is not answered here, send us a message and we will get back to you.',
		'primary' => array( 'Contact Us', bwi_url( 'contact' ) ),
	)
);
get_footer();
