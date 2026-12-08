<?php
/**
 * Template Name: Profiles Directory
 *
 * Embeds the directory (filters, grid, pagination) on any page. The canonical,
 * fully paginated directory lives at the escorts archive (/escorts/); use this
 * template when you want the directory on a custom URL instead — avoid
 * publishing both to prevent duplicate content.
 *
 * @package HollywoodsElite
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/breadcrumbs' );
	?>
	<div class="he-container">
		<header class="he-archive-head">
			<p class="he-kicker"><?php esc_html_e( 'The Roster', 'hollywoods-elite' ); ?></p>
			<?php the_title( '<h1 class="he-archive-title">', '</h1>' ); ?>
			<?php if ( has_excerpt() ) : ?>
				<p class="he-archive-desc"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</header>

		<?php if ( get_the_content() ) : ?>
			<div class="he-article-content he-container--narrow">
				<?php the_content(); ?>
			</div>
		<?php endif; ?>

		<?php get_template_part( 'template-parts/directory' ); ?>
	</div>
	<?php
endwhile;

get_footer();
