<?php
/**
 * Template Name: About
 *
 * Brand story page: editorial header, featured image and page content with a
 * contact call to action.
 *
 * @package HollywoodsElite
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/breadcrumbs' );
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'he-article he-article--page' ); ?>>
		<header class="he-article-header he-container he-container--narrow">
			<p class="he-kicker"><?php esc_html_e( 'Our story', 'hollywoods-elite' ); ?></p>
			<?php the_title( '<h1 class="he-article-title">', '</h1>' ); ?>
			<?php if ( has_excerpt() ) : ?>
				<p class="he-article-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="he-article-media he-container">
				<?php hollywoods_img( get_the_ID(), 'he-wide', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 1300px) 100vw, 1200px' ) ); ?>
			</figure>
		<?php endif; ?>

		<div class="he-article-content he-container he-container--narrow he-prose">
			<?php get_template_part( 'template-parts/content-page' ); ?>
		</div>

		<aside class="he-inline-cta he-container" aria-label="<?php esc_attr_e( 'Contact call to action', 'hollywoods-elite' ); ?>">
			<p><?php esc_html_e( 'Ready to plan an evening?', 'hollywoods-elite' ); ?></p>
			<a class="he-btn he-btn--gold" href="<?php echo esc_url( hollywoods_contact_url() ); ?>"><?php esc_html_e( 'Speak to the concierge', 'hollywoods-elite' ); ?></a>
		</aside>
	</article>
	<?php
endwhile;

get_footer();
