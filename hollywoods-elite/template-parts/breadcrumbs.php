<?php
/**
 * Breadcrumb navigation (visible; matching JSON-LD is printed by inc/seo.php).
 *
 * @package HollywoodsElite
 */

$he_trail = hollywoods_breadcrumb_trail();
if ( empty( $he_trail ) ) {
	return;
}
?>
<nav class="he-breadcrumbs he-container" aria-label="<?php esc_attr_e( 'Breadcrumb', 'hollywoods-elite' ); ?>">
	<ol class="he-breadcrumb-list">
		<?php foreach ( $he_trail as $he_index => $he_crumb ) : ?>
			<li class="he-breadcrumb-item">
				<?php if ( null === $he_crumb['url'] ) : ?>
					<span aria-current="page"><?php echo esc_html( $he_crumb['label'] ); ?></span>
				<?php else : ?>
					<a href="<?php echo esc_url( $he_crumb['url'] ); ?>"><?php echo esc_html( $he_crumb['label'] ); ?></a>
				<?php endif; ?>
				<?php if ( $he_index < count( $he_trail ) - 1 ) : ?>
					<span class="he-breadcrumb-sep" aria-hidden="true">/</span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
