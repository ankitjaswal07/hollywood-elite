<?php
/**
 * Template Name: Contact
 *
 * Accessible contact form (nonce + server-side validation + honeypot +
 * rate limiting) alongside direct contact details.
 *
 * @package HollywoodsElite
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/breadcrumbs' );

	$he_contact = hollywoods_contact();
	$he_privacy = (int) hollywoods_mod( 'hollywoods_privacy_page' );
	if ( ! $he_privacy ) {
		$he_privacy = (int) get_option( 'wp_page_for_privacy_policy' );
	}
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'he-article he-article--page' ); ?>>
		<header class="he-article-header he-container he-container--narrow">
			<p class="he-kicker"><?php esc_html_e( 'Get in touch', 'hollywoods-elite' ); ?></p>
			<?php the_title( '<h1 class="he-article-title">', '</h1>' ); ?>
		</header>

		<div class="he-article-content he-container he-container--narrow">
			<?php get_template_part( 'template-parts/content-page' ); ?>
		</div>

		<div class="he-container he-contact-page" id="he-contact">
			<div class="he-contact-form-wrap">
				<h2 class="he-contact-subtitle"><?php esc_html_e( 'Send an enquiry', 'hollywoods-elite' ); ?></h2>
				<?php hollywoods_render_contact_form( array( 'compact' => false ) ); ?>
			</div>

			<aside class="he-contact-aside" aria-label="<?php esc_attr_e( 'Direct contact details', 'hollywoods-elite' ); ?>">
				<h2 class="he-contact-subtitle"><?php esc_html_e( 'Direct lines', 'hollywoods-elite' ); ?></h2>
				<ul class="he-contact-list">
					<?php if ( $he_contact['phone'] ) : ?>
						<li>
							<strong><?php esc_html_e( 'Phone', 'hollywoods-elite' ); ?></strong>
							<a href="<?php echo esc_url( 'tel:' . str_replace( array( ' ', '(', ')', '-' ), '', $he_contact['phone'] ) ); ?>"><?php echo esc_html( $he_contact['phone_display'] ); ?></a>
						</li>
					<?php endif; ?>
					<?php if ( $he_contact['email'] ) : ?>
						<li>
							<strong><?php esc_html_e( 'Email', 'hollywoods-elite' ); ?></strong>
							<a href="<?php echo esc_url( 'mailto:' . antispambot( $he_contact['email'] ) ); ?>"><?php echo esc_html( antispambot( $he_contact['email'] ) ); ?></a>
						</li>
					<?php endif; ?>
					<?php if ( $he_contact['hours'] ) : ?>
						<li><strong><?php esc_html_e( 'Hours', 'hollywoods-elite' ); ?></strong> <?php echo esc_html( $he_contact['hours'] ); ?></li>
					<?php endif; ?>
					<?php if ( $he_contact['response_note'] ) : ?>
						<li><strong><?php esc_html_e( 'Reply time', 'hollywoods-elite' ); ?></strong> <?php echo esc_html( $he_contact['response_note'] ); ?></li>
					<?php endif; ?>
				</ul>

				<?php if ( $he_privacy ) : ?>
					<p class="he-privacy-note">
						<?php
						printf(
							/* translators: %s: privacy policy link */
							wp_kses_post( __( 'Your details are used only to answer your enquiry. Read our <a href="%s">privacy policy</a>.', 'hollywoods-elite' ) ),
							esc_url( get_permalink( $he_privacy ) )
						);
						?>
					</p>
				<?php endif; ?>

				<h2 class="he-contact-subtitle"><?php esc_html_e( 'Neighborhoods', 'hollywoods-elite' ); ?></h2>
				<ul class="he-chip-row-inline">
					<?php foreach ( hollywoods_location_options() as $he_option ) : ?>
						<li>
							<a class="he-chip" href="<?php echo esc_url( get_permalink( $he_option['id'] ) ); ?>">
								<?php echo esc_html( $he_option['title'] ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</aside>
		</div>
	</article>
	<?php
endwhile;

get_footer();
