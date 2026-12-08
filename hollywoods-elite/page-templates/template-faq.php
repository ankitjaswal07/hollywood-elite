<?php
/**
 * Template Name: FAQ
 *
 * Accessible accordion built from the FAQ Items meta box (no JS required —
 * native <details>/<summary>). FAQPage JSON-LD is printed by inc/seo.php
 * only when no SEO plugin owns structured data.
 *
 * @package HollywoodsElite
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/breadcrumbs' );

	$he_items = hollywoods_faq_items( get_the_ID() );
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'he-article he-article--page' ); ?>>
		<header class="he-article-header he-container he-container--narrow">
			<p class="he-kicker"><?php esc_html_e( 'Good to know', 'hollywoods-elite' ); ?></p>
			<?php the_title( '<h1 class="he-article-title">', '</h1>' ); ?>
			<?php if ( has_excerpt() ) : ?>
				<p class="he-article-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</header>

		<div class="he-article-content he-container he-container--narrow">
			<?php get_template_part( 'template-parts/content-page' ); ?>
		</div>

		<div class="he-container he-container--narrow">
			<?php if ( ! empty( $he_items ) ) : ?>
				<div class="he-accordion">
					<?php foreach ( $he_items as $he_index => $he_item ) : ?>
						<details class="he-accordion-item"<?php echo 0 === $he_index ? ' open' : ''; ?>>
							<summary class="he-accordion-summary">
								<span><?php echo esc_html( $he_item['q'] ); ?></span>
								<span class="he-accordion-icon" aria-hidden="true"></span>
							</summary>
							<div class="he-accordion-panel"><p><?php echo esc_html( $he_item['a'] ); ?></p></div>
						</details>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="he-empty">
					<p><?php esc_html_e( 'No questions have been added yet. Edit this page and use the “FAQ Items” box to add question and answer pairs.', 'hollywoods-elite' ); ?></p>
				</div>
			<?php endif; ?>

			<nav class="he-related-links" aria-label="<?php esc_attr_e( 'Related pages', 'hollywoods-elite' ); ?>">
				<ul>
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'elite_profile' ) ); ?>"><?php esc_html_e( 'Browse escorts', 'hollywoods-elite' ); ?></a></li>
					<li><a href="<?php echo esc_url( hollywoods_contact_url() ); ?>"><?php esc_html_e( 'Ask the concierge directly', 'hollywoods-elite' ); ?></a></li>
				</ul>
			</nav>

			<aside class="he-inline-cta" aria-label="<?php esc_attr_e( 'Contact call to action', 'hollywoods-elite' ); ?>">
				<p><?php esc_html_e( 'Still have a question?', 'hollywoods-elite' ); ?></p>
				<a class="he-btn he-btn--gold" href="<?php echo esc_url( hollywoods_contact_url() ); ?>"><?php esc_html_e( 'Get in touch', 'hollywoods-elite' ); ?></a>
			</aside>
		</div>
	</article>
	<?php
endwhile;

get_footer();
