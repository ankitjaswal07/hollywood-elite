<?php
/**
 * Custom search form (used by get_search_form() across the theme).
 * Visible label, clear submit button, no JavaScript.
 *
 * @package HollywoodsElite
 */
?>
<form role="search" method="get" class="he-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="he-field-label" for="he-search-field"><?php esc_html_e( 'Search the site', 'hollywoods-elite' ); ?></label>
	<div class="he-search-row">
		<input class="he-input" type="search" id="he-search-field" name="s"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			placeholder="<?php esc_attr_e( 'Search escorts, neighborhoods, articles…', 'hollywoods-elite' ); ?>">
		<button class="he-btn he-btn--gold" type="submit"><?php esc_html_e( 'Search', 'hollywoods-elite' ); ?></button>
	</div>
</form>
