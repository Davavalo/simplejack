<?php
/**
 * Render and process the Simple Jack contact form.
 *
 * @package simplejack
 */

/**
 * Render the contact form shortcode.
 *
 * @return string Form markup.
 */
function simplejack_render_contact_form() {
	$id = wp_unique_id( 'simplejack-form-' );

	// This value only selects a feedback message.
	$status = isset( $_GET['sj_contact'] ) && is_string( $_GET['sj_contact'] ) ? sanitize_key( wp_unslash( $_GET['sj_contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display-only status.

	$messages = array(
		'sent'    => __( 'Thanks. Your message was sent.', 'simplejack' ),
		'invalid' => __( 'Check your name, email address, and message, then try again.', 'simplejack' ),
		'expired' => __( 'The form session expired. Please try again.', 'simplejack' ),
		'failed'  => __( 'Your message could not be sent. Please try again later.', 'simplejack' ),
	);

	ob_start();
	?>
	<div class="simplejack-contact" id="<?php echo esc_attr( $id ); ?>" tabindex="-1">
		<?php if ( isset( $messages[ $status ] ) ) : ?>
			<p class="<?php echo 'sent' === $status ? 'simplejack-success-msg' : 'simplejack-error-msg'; ?>" role="<?php echo 'sent' === $status ? 'status' : 'alert'; ?>">
				<?php echo esc_html( $messages[ $status ] ); ?>
			</p>
		<?php endif; ?>

		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="simplejack-form-container">
			<input type="hidden" name="action" value="submit_simplejack_contact_form">
			<input type="hidden" name="simplejack_form_id" value="<?php echo esc_attr( $id ); ?>">
			<input type="hidden" name="simplejack_form_nonce" value="<?php echo esc_attr( wp_create_nonce( 'simplejack_submit_form_action' ) ); ?>">
			<input type="hidden" name="_wp_http_referer" value="<?php echo esc_attr( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Escaped here and validated by wp_get_referer(). ?>">

			<div hidden>
				<label for="<?php echo esc_attr( $id ); ?>-website"><?php esc_html_e( 'Leave this field empty', 'simplejack' ); ?></label>
				<input type="text" id="<?php echo esc_attr( $id ); ?>-website" name="simplejack_honeypot" autocomplete="off" tabindex="-1">
			</div>

			<div class="simplejack-field-group">
				<label for="<?php echo esc_attr( $id ); ?>-name"><?php esc_html_e( 'Name', 'simplejack' ); ?></label>
				<input type="text" id="<?php echo esc_attr( $id ); ?>-name" name="simplejack_name" maxlength="100" autocomplete="name" required>
			</div>

			<div class="simplejack-field-group">
				<label for="<?php echo esc_attr( $id ); ?>-email"><?php esc_html_e( 'Email', 'simplejack' ); ?></label>
				<input type="email" id="<?php echo esc_attr( $id ); ?>-email" name="simplejack_email" maxlength="254" autocomplete="email" required>
			</div>

			<div class="simplejack-field-group">
				<label for="<?php echo esc_attr( $id ); ?>-message"><?php esc_html_e( 'Message', 'simplejack' ); ?></label>
				<textarea id="<?php echo esc_attr( $id ); ?>-message" name="simplejack_message" rows="6" maxlength="5000" required></textarea>
			</div>

			<button type="submit" class="button button--primary"><?php esc_html_e( 'Send message', 'simplejack' ); ?></button>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'simplejack_contact_form', 'simplejack_render_contact_form' );

/**
 * Read one scalar value from the contact form request.
 *
 * @param string $key POST field.
 * @return string
 */
function simplejack_contact_input( $key ) {
	// Callers validate the nonce before processing user text.
	return isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Callers sanitize according to field type.
}

/**
 * Send a validated message using WordPress's configured mail transport.
 *
 * @return string Feedback status.
 */
function simplejack_send_contact_message() {
	$nonce = sanitize_text_field( simplejack_contact_input( 'simplejack_form_nonce' ) );
	if ( ! wp_verify_nonce( $nonce, 'simplejack_submit_form_action' ) ) {
		return 'expired';
	}

	if ( ! empty( $_POST['simplejack_honeypot'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- The nonce was verified above.
		return 'sent';
	}

	$name    = sanitize_text_field( simplejack_contact_input( 'simplejack_name' ) );
	$email   = trim( simplejack_contact_input( 'simplejack_email' ) );
	$message = sanitize_textarea_field( simplejack_contact_input( 'simplejack_message' ) );

	if (
		! preg_match( '/\A.{1,100}\z/us', $name )
		|| strlen( $email ) > 254
		|| ! is_email( $email )
		|| ! preg_match( '/\A.{1,5000}\z/us', $message )
	) {
		return 'invalid';
	}

	$sent = wp_mail(
		get_option( 'admin_email' ),
		__( 'New portfolio inquiry', 'simplejack' ),
		"Name: $name\nEmail: $email\n\n$message",
		array( 'Reply-To: ' . $email )
	);

	return $sent ? 'sent' : 'failed';
}

/**
 * Process the submission and redirect back to the form with feedback.
 */
function simplejack_handle_form_submission() {
	if ( ! isset( $_SERVER['REQUEST_METHOD'] ) || 'POST' !== $_SERVER['REQUEST_METHOD'] ) {
		wp_die( esc_html__( 'Use the contact form to send a message.', 'simplejack' ), '', array( 'response' => 405 ) );
	}

	$status  = simplejack_send_contact_message();
	$contact = simplejack_portfolio_page( 'contact' );
	$url     = wp_get_referer();
	$url     = $url ? $url : ( $contact ? get_permalink( $contact ) : home_url( '/' ) );
	$url     = preg_replace( '/#.*$/', '', $url );
	$id      = sanitize_key( simplejack_contact_input( 'simplejack_form_id' ) );

	if ( preg_match( '/^simplejack-form-\d+$/D', $id ) ) {
		$url .= '#' . $id;
	}

	wp_safe_redirect( add_query_arg( 'sj_contact', $status, $url ), 303 );
	exit;
}
add_action( 'admin_post_submit_simplejack_contact_form', 'simplejack_handle_form_submission' );
add_action( 'admin_post_nopriv_submit_simplejack_contact_form', 'simplejack_handle_form_submission' );
