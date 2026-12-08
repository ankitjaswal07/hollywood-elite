<?php
/**
 * Site header: top bar, logo, primary navigation, mobile menu trigger, CTA.
 *
 * @package HollywoodsElite
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'hollywoods-elite' ); ?></a>

<div id="page" class="he-site">

	<div class="he-topbar">
		<div class="he-container he-topbar-inner">
			<p class="he-topbar-note"><?php esc_html_e( 'Adults only · 18+ · Los Angeles', 'hollywoods-elite' ); ?></p>
			<?php $he_contact = hollywoods_contact(); ?>
			<div class="he-topbar-contact">
				<?php if ( $he_contact['phone'] ) : ?>
					<a class="he-topbar-phone" href="<?php echo esc_url( 'tel:' . str_replace( array( ' ', '(', ')', '-' ), '', $he_contact['phone'] ) ); ?>">
						<svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false"><path d="M6.6 3h2.2l1.5 4-2 1.4a12.5 12.5 0 0 0 5.3 5.3l1.4-2 4 1.5v2.2c0 1-.8 1.8-1.8 1.8A15.8 15.8 0 0 1 4.8 4.8 1.8 1.8 0 0 1 6.6 3z" fill="currentColor"/></svg>
						<span><?php echo esc_html( $he_contact['phone_display'] ); ?></span>
					</a>
				<?php endif; ?>
				<?php if ( $he_contact['hours'] ) : ?>
					<span class="he-topbar-hours"><?php echo esc_html( $he_contact['hours'] ); ?></span>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<header id="masthead" class="he-header">
		<div class="he-container he-header-inner">
			<div class="he-branding">
				<?php hollywoods_logo(); ?>
			</div>

			<nav id="site-navigation" class="he-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'hollywoods-elite' ); ?>">
				<button class="he-menu-toggle" type="button" aria-controls="primary-menu" aria-expanded="false">
					<span class="he-menu-toggle-icon" aria-hidden="true"><span></span><span></span><span></span></span>
					<span class="he-menu-toggle-label"><?php esc_html_e( 'Menu', 'hollywoods-elite' ); ?></span>
				</button>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => 'div',
						'container_id'   => 'primary-menu-wrap',
						'container_class'=> 'he-nav-wrap',
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'he-menu',
						'fallback_cb'    => 'hollywoods_fallback_menu',
						'depth'          => 2,
					)
				);
				?>
			</nav>

			<a class="he-btn he-btn--gold he-header-cta" href="<?php echo esc_url( hollywoods_cta_url() ); ?>">
				<?php esc_html_e( 'Enquire Now', 'hollywoods-elite' ); ?>
			</a>
		</div>
	</header>

	<main id="primary" class="he-main">
