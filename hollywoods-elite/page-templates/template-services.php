<?php
/**
 * Template Name: Services
 *
 * Services page: structured sections from the editor plus contextual links.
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
			<p class="he-kicker"><?php esc_html_e( 'What we arrange', 'hollywoods-elite' ); ?></p>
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

		<nav class="he-related-links he-container he-container--narrow" aria-label="<?php esc_attr_e( 'Related pages', 'hollywoods-elite' ); ?>">
			<ul>
				<li><a href="<?php echo esc_url( get_post_type_archive_link( 'elite_profile' ) ); ?>"><?php esc_html_e( 'Browse the escort directory', 'hollywoods-elite' ); ?></a></li>
				<li><a href="<?php echo esc_url( get_post_type_archive_link( 'elite_location' ) ); ?>"><?php esc_html_e( 'Explore neighborhoods', 'hollywoods-elite' ); ?></a></li>
				<li><a href="<?php echo esc_url( hollywoods_contact_url() ); ?>"><?php esc_html_e( 'Request a booking', 'hollywoods-elite' ); ?></a></li>
			</ul>
		</nav>

		<aside class="he-inline-cta he-container" aria-label="<?php esc_attr_e( 'Contact call to action', 'hollywoods-elite' ); ?>">
			<p><?php esc_html_e( 'Something specific in mind? Ask us.', 'hollywoods-elite' ); ?></p>
			<a class="he-btn he-btn--gold" href="<?php echo esc_url( hollywoods_contact_url() ); ?>"><?php esc_html_e( 'Speak to the concierge', 'hollywoods-elite' ); ?></a>
		</aside>
	</article>
	<?php
endwhile;

get_footer();
