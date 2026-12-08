<?php
/**
 * Escorts archive — the main directory at /escorts/.
 * Filtering lives in template-parts/directory.php (shared with the Profiles
 * Directory page template).
 *
 * @package HollywoodsElite
 */

get_header();

get_template_part( 'template-parts/breadcrumbs' );

$he_request = hollywoods_directory_request();
?>
<div class="he-container">
	<header class="he-archive-head">
		<p class="he-kicker"><?php esc_html_e( 'The Roster', 'hollywoods-elite' ); ?></p>
		<?php echo '<h1 class="he-archive-title">' . wp_kses_post( (string) hollywoods_mod( 'hollywoods_directory_heading' ) ) . '</h1>'; ?>
		<p class="he-archive-desc"><?php echo esc_html( (string) hollywoods_mod( 'hollywoods_directory_intro' ) ); ?></p>
	</header>

	<?php get_template_part( 'template-parts/directory' ); ?>
</div>

<?php
get_footer();
