<?php
/**
 * Contact form: server-side validation with nonce, honeypot + timing spam
 * protection and per-IP rate limiting (see inc/security.php). Works without
 * JavaScript; the page posts to admin-post.php and redirects back with a
 * status message.
 *
 * @package HollywoodsElite
 *
 * @param array $args Optional. compact => bool (reduced field set).
 */

$he_compact = ! empty( $args['compact'] );
$he_contact = hollywoods_contact();
$he_privacy = (int) hollywoods_mod( 'hollywoods_privacy_page' );
if ( ! $he_privacy ) {
	$he_privacy = (int) get_option( 'wp_page_for_privacy_policy' );
}
$he_form_id = $he_compact ? 'he-contact-form-compact' : 'he-contact-form';
?>
<form class="he-form<?php echo $he_compact ? ' he-form--compact' : ''; ?>" id="<?php echo esc_attr( $he_form_id ); ?>"
	method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">

	<input type="hidden" name="action" value="hollywoods_contact">
	<?php wp_nonce_field( 'he_contact', 'he_contact_nonce' ); ?>
	<?php hollywoods_honeypot_field(); ?>

	<?php hollywoods_status_notice(); ?>

	<div class="he-form-row">
		<div class="he-field">
			<label class="he-field-label" for="<?php echo esc_attr( $he_form_id ); ?>-name">
				<?php esc_html_e( 'Name', 'hollywoods-elite' ); ?> <span class="he-required" aria-hidden="true">*</span>
			</label>
			<input class="he-input" type="text" id="<?php echo esc_attr( $he_form_id ); ?>-name" name="he_name" required
				autocomplete="name" maxlength="100" aria-required="true">
		</div>
		<div class="he-field">
			<label class="he-field-label" for="<?php echo esc_attr( $he_form_id ); ?>-email">
				<?php esc_html_e( 'Email', 'hollywoods-elite' ); ?> <span class="he-required" aria-hidden="true">*</span>
			</label>
			<input class="he-input" type="email" id="<?php echo esc_attr( $he_form_id ); ?>-email" name="he_email" required
				autocomplete="email" aria-required="true">
		</div>
	</div>

	<div class="he-form-row">
		<div class="he-field">
			<label class="he-field-label" for="<?php echo esc_attr( $he_form_id ); ?>-phone"><?php esc_html_e( 'Phone (optional)', 'hollywoods-elite' ); ?></label>
			<input class="he-input" type="tel" id="<?php echo esc_attr( $he_form_id ); ?>-phone" name="he_phone"
				autocomplete="tel" maxlength="30">
		</div>

		<?php if ( ! $he_compact ) : ?>
			<div class="he-field">
				<label class="he-field-label" for="<?php echo esc_attr( $he_form_id ); ?>-date"><?php esc_html_e( 'Preferred date (optional)', 'hollywoods-elite' ); ?></label>
				<input class="he-input" type="date" id="<?php echo esc_attr( $he_form_id ); ?>-date" name="he_date">
			</div>
		<?php endif; ?>
	</div>

	<?php if ( ! $he_compact ) : ?>
		<div class="he-field">
			<label class="he-field-label" for="<?php echo esc_attr( $he_form_id ); ?>-location"><?php esc_html_e( 'Neighborhood (optional)', 'hollywoods-elite' ); ?></label>
			<select class="he-input he-select" id="<?php echo esc_attr( $he_form_id ); ?>-location" name="he_location">
				<option value=""><?php esc_html_e( 'General enquiry', 'hollywoods-elite' ); ?></option>
				<?php foreach ( hollywoods_location_options() as $he_option ) : ?>
					<option value="<?php echo esc_attr( $he_option['id'] ); ?>"><?php echo esc_html( $he_option['title'] ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
	<?php endif; ?>

	<div class="he-field">
		<label class="he-field-label" for="<?php echo esc_attr( $he_form_id ); ?>-message">
			<?php esc_html_e( 'Message', 'hollywoods-elite' ); ?> <span class="he-required" aria-hidden="true">*</span>
		</label>
		<textarea class="he-input" id="<?php echo esc_attr( $he_form_id ); ?>-message" name="he_message" rows="5"
			required maxlength="3000" aria-required="true"
			placeholder="<?php esc_attr_e( 'Date, time, neighborhood and anything else we should know…', 'hollywoods-elite' ); ?>"></textarea>
	</div>

	<div class="he-field he-field--consent">
		<label class="he-consent">
			<input type="checkbox" name="he_consent" value="1" required aria-required="true">
			<span>
				<?php
				if ( $he_privacy ) {
					printf(
						/* translators: %s: privacy policy link */
						wp_kses_post( __( 'I have read and accept the <a href="%s">privacy policy</a>. My enquiry is confidential. <span class="he-required" aria-hidden="true">*</span>', 'hollywoods-elite' ) ),
						esc_url( get_permalink( $he_privacy ) )
					);
				} else {
					esc_html_e( 'I understand my enquiry will be handled confidentially. *', 'hollywoods-elite' );
				}
				?>
			</span>
		</label>
	</div>

	<p class="he-form-foot">
		<button class="he-btn he-btn--gold he-btn--lg" type="submit"><?php esc_html_e( 'Send enquiry', 'hollywoods-elite' ); ?></button>
		<?php if ( $he_contact['response_note'] ) : ?>
			<span class="he-form-note"><?php echo esc_html( $he_contact['response_note'] ); ?></span>
		<?php endif; ?>
	</p>
</form>
