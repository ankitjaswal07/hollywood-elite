<?php
/**
 * Pagination.
 *
 * Default: the_posts_pagination over the main query.
 * With $args['total']: custom pagination that preserves directory filter
 * query arguments (crawlable links, no JS required).
 *
 * @package HollywoodsElite
 *
 * @param array $args Optional. total, current, preserve filter state.
 */

$he_args = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'total'   => 0,
		'current' => 0,
	)
);

if ( (int) $he_args['total'] > 1 ) {
	$he_total   = (int) $he_args['total'];
	$he_current = (int) $he_args['current'];
	$he_base    = remove_query_arg( 'paged', home_url( add_query_arg( array() ) ) );
	$he_sep     = ( false !== strpos( $he_base, '?' ) ) ? '&' : '?';

	$he_links = paginate_links(
		array(
			'base'      => esc_url( $he_base . $he_sep . 'paged=%#%' ),
			'format'    => '',
			'current'   => $he_current,
			'total'     => $he_total,
			'type'      => 'list',
			'prev_text' => __( '&laquo; Previous', 'hollywoods-elite' ),
			'next_text' => __( 'Next &raquo;', 'hollywoods-elite' ),
		)
	);

	if ( $he_links ) {
		echo '<nav class="he-pagination" aria-label="' . esc_attr__( 'Directory pagination', 'hollywoods-elite' ) . '">';
		echo wp_kses_post( $he_links );
		echo '</nav>';
	}
	return;
}

if ( $GLOBALS['wp_query']->max_num_pages > 1 ) {
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => __( '&laquo; Previous', 'hollywoods-elite' ),
			'next_text' => __( 'Next &raquo;', 'hollywoods-elite' ),
			'screen_reader_text' => __( 'Posts navigation', 'hollywoods-elite' ),
		)
	);
}
