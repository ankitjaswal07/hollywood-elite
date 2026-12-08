<?php
/**
 * Default page content (the_content wrapper used by page.php and templates).
 *
 * @package HollywoodsElite
 */

the_content();

wp_link_pages(
	array(
		'before' => '<nav class="he-pagelinks">' . esc_html__( 'Pages:', 'hollywoods-elite' ),
		'after'  => '</nav>',
	)
);
