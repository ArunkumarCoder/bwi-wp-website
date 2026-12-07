<?php
/**
 * Fallback template (blog posts and archives).
 *
 * @package bwi
 */

get_header();
bwi_page_hero(
	array(
		'variant' => 'light',
		'title'   => is_singular() ? get_the_title() : wp_strip_all_tags( get_the_archive_title() ),
	)
);
?>
<section class="section">
	<div class="container container--narrow">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article class="prose">
					<?php if ( ! is_singular() ) : ?>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php the_excerpt(); ?>
					<?php else : ?>
						<?php the_content(); ?>
					<?php endif; ?>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p class="lead">Nothing has been published here yet.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
