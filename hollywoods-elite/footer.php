<?php
/**
 * Site footer: widget area, link columns, contact details, legal links,
 * social links and copyright.
 *
 * @package HollywoodsElite
 */
?>
	</main><!-- #primary -->

	<footer id="colophon" class="he-footer" role="contentinfo">
		<?php $he_contact = hollywoods_contact(); ?>
		<?php if ( is_active_sidebar( 'footer-widgets' ) ) : ?>
			<div class="he-container he-footer-widgets">
				<?php dynamic_sidebar( 'footer-widgets' ); ?>
			</div>
		<?php endif; ?>

		<div class="he-container he-footer-main">
			<div class="he-footer-col he-footer-brand">
				<?php hollywoods_logo( true ); ?>
				<p class="he-footer-blurb"><?php echo esc_html( hollywoods_mod( 'hollywoods_footer_blurb' ) ); ?></p>
				<?php hollywoods_social_icons(); ?>
			</div>

			<nav class="he-footer-col" aria-label="<?php esc_attr_e( 'Footer navigation', 'hollywoods-elite' ); ?>">
				<h2 class="he-footer-title"><?php esc_html_e( 'Explore', 'hollywoods-elite' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'he-footer-menu',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
				<ul class="he-footer-menu">
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'elite_profile' ) ); ?>"><?php esc_html_e( 'All Escorts', 'hollywoods-elite' ); ?></a></li>
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'elite_location' ) ); ?>"><?php esc_html_e( 'Neighborhoods', 'hollywoods-elite' ); ?></a></li>
				</ul>
			</nav>

			<div class="he-footer-col">
				<h2 class="he-footer-title"><?php esc_html_e( 'Company', 'hollywoods-elite' ); ?></h2>
				<ul class="he-footer-menu">
					<?php
					$he_about = hollywoods_page_id( 'page-templates/template-about.php', 'about' );
					$he_services = hollywoods_page_id( 'page-templates/template-services.php', 'services' );
					$he_faq   = hollywoods_page_id( 'page-templates/template-faq.php', 'faq' );
					$he_contact_page = hollywoods_page_id( 'page-templates/template-contact.php', 'contact' );
					$he_posts  = (int) get_option( 'page_for_posts' );
					if ( $he_about ) :
						?>
						<li><a href="<?php echo esc_url( get_permalink( $he_about ) ); ?>"><?php esc_html_e( 'About Us', 'hollywoods-elite' ); ?></a></li>
					<?php endif; ?>
					<?php if ( $he_services ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $he_services ) ); ?>"><?php esc_html_e( 'Services', 'hollywoods-elite' ); ?></a></li>
					<?php endif; ?>
					<?php if ( $he_faq ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $he_faq ) ); ?>"><?php esc_html_e( 'FAQ', 'hollywoods-elite' ); ?></a></li>
					<?php endif; ?>
					<?php if ( $he_posts ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $he_posts ) ); ?>"><?php esc_html_e( 'Journal', 'hollywoods-elite' ); ?></a></li>
					<?php endif; ?>
					<?php if ( $he_contact_page ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $he_contact_page ) ); ?>"><?php esc_html_e( 'Contact', 'hollywoods-elite' ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>

			<div class="he-footer-col">
				<h2 class="he-footer-title"><?php esc_html_e( 'Contact', 'hollywoods-elite' ); ?></h2>
				<ul class="he-footer-menu he-footer-contact">
					<?php if ( $he_contact['phone'] ) : ?>
						<li><a href="<?php echo esc_url( 'tel:' . str_replace( array( ' ', '(', ')', '-' ), '', $he_contact['phone'] ) ); ?>"><?php echo esc_html( $he_contact['phone_display'] ); ?></a></li>
					<?php endif; ?>
					<?php if ( $he_contact['email'] ) : ?>
						<li><a href="<?php echo esc_url( 'mailto:' . antispambot( $he_contact['email'] ) ); ?>"><?php echo esc_html( antispambot( $he_contact['email'] ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( $he_contact['hours'] ) : ?>
						<li><span><?php echo esc_html( $he_contact['hours'] ); ?></span></li>
					<?php endif; ?>
				</ul>

				<h2 class="he-footer-title"><?php esc_html_e( 'Legal', 'hollywoods-elite' ); ?></h2>
				<ul class="he-footer-menu">
					<?php
					$he_privacy = (int) hollywoods_mod( 'hollywoods_privacy_page' );
					if ( ! $he_privacy ) {
						$he_privacy = (int) get_option( 'wp_page_for_privacy_policy' );
					}
					$he_terms = (int) hollywoods_mod( 'hollywoods_terms_page' );
					if ( $he_privacy ) :
						?>
						<li><a href="<?php echo esc_url( get_permalink( $he_privacy ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'hollywoods-elite' ); ?></a></li>
					<?php endif; ?>
					<?php if ( $he_terms ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $he_terms ) ); ?>"><?php esc_html_e( 'Terms & Conditions', 'hollywoods-elite' ); ?></a></li>
					<?php endif; ?>
					<li><a href="<?php echo esc_url( home_url( '/robots.txt' ) ); ?>"><?php esc_html_e( 'Robots.txt', 'hollywoods-elite' ); ?></a></li>
				</ul>
			</div>
		</div>

		<div class="he-footer-bottom">
			<div class="he-container he-footer-bottom-inner">
				<?php
				$he_copyright = (string) hollywoods_mod( 'hollywoods_copyright' );
				if ( '' === $he_copyright ) {
					$he_copyright = sprintf(
						/* translators: 1: copyright symbol + site name, 2: year */
						__( '© %1$s %2$s. All rights reserved.', 'hollywoods-elite' ),
						gmdate( 'Y' ),
						get_bloginfo( 'name' )
					);
				} else {
					$he_copyright = str_replace( '%year%', gmdate( 'Y' ), $he_copyright );
				}
				?>
				<p class="he-copyright"><?php echo esc_html( $he_copyright ); ?></p>
				<p class="he-footer-disclaimer"><?php esc_html_e( 'This website is for adults aged 18 and over. All companions shown are independent adults. Profiles are for companionship and social engagement only.', 'hollywoods-elite' ); ?></p>
			</div>
		</div>
	</footer>

</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
