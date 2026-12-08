<?php
/**
 * Custom 404 page: useful navigation instead of a dead end.
 *
 * @package HollywoodsElite
 */

get_header();
?>
<div class="he-container he-container--narrow he-404">
	<p class="he-404-code" aria-hidden="true">404</p>
	<header class="he-archive-head">
		<h1 class="he-archive-title"><?php esc_html_e( 'This page has left the party.', 'hollywoods-elite' ); ?></h1>
		<p class="he-archive-desc"><?php esc_html_e( 'The address you requested does not exist — but the evening is just getting started. Try one of these instead.', 'hollywoods-elite' ); ?></p>
		<?php get_search_form(); ?>
	</header>

	<nav class="he-404-links" aria-label="<?php esc_attr_e( 'Suggested pages', 'hollywoods-elite' ); ?>">
		<ul>
			<li><a class="he-btn he-btn--gold" href="<?php echo esc_url( get_post_type_archive_link( 'elite_profile' ) ); ?>"><?php esc_html_e( 'Browse escorts', 'hollywoods-elite' ); ?></a></li>
			<li><a class="he-btn he-btn--outline" href="<?php echo esc_url( get_post_type_archive_link( 'elite_location' ) ); ?>"><?php esc_html_e( 'Neighborhoods', 'hollywoods-elite' ); ?></a></li>
			<li><a class="he-btn he-btn--outline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Homepage', 'hollywoods-elite' ); ?></a></li>
			<li><a class="he-btn he-btn--outline" href="<?php echo esc_url( hollywoods_contact_url() ); ?>"><?php esc_html_e( 'Contact', 'hollywoods-elite' ); ?></a></li>
		</ul>
	</nav>
</div>
<?php
get_footer();
