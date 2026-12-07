<?php
/**
 * Default page layout (used for legal and other text pages).
 *
 * @package bwi
 */

get_header();

while ( have_posts() ) :
	the_post();
	bwi_page_hero(
		array(
			'variant' => 'light',
			'title'   => get_the_title(),
			'crumbs'  => array( array( get_the_title(), '' ) ),
		)
	);
	?>
	<section class="section">
		<div class="container container--narrow">
			<article class="prose">
				<?php the_content(); ?>
			</article>
		</div>
	</section>
	<?php
endwhile;

get_footer();
