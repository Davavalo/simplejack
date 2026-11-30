<?php
/**
 * Native editing for portfolio fields when ACF or SCF is unavailable.
 *
 * @package simplejack
 */

/**
 * Get the editable metadata for a portfolio post.
 *
 * @param WP_Post $post Post being edited.
 * @return array
 */
function simplejack_portfolio_fields( $post ) {
	if ( 'project' === $post->post_type ) {
		return array(
			'completion_year' => array( __( 'Completion year', 'simplejack' ), 'number', 'field_sj_projects_completion_year' ),
			'project_role'    => array( __( 'Role', 'simplejack' ), 'text', 'field_sj_projects_role' ),
			'project_summary' => array( __( 'Project summary', 'simplejack' ), 'textarea', 'field_sj_projects_summary' ),
		);
	}

	if ( 'page' === $post->post_type && (int) get_option( 'page_on_front' ) === $post->ID ) {
		return array(
			'hero_title'       => array( __( 'Intro heading', 'simplejack' ), 'text', 'field_sj_home_hero_title' ),
			'hero_description' => array( __( 'Intro description', 'simplejack' ), 'textarea', 'field_sj_home_hero_description' ),
			'current_role'     => array( __( 'Current role', 'simplejack' ), 'text', 'field_sj_home_current_role' ),
			'current_job'      => array( __( 'Current studio or employer', 'simplejack' ), 'text', 'field_sj_home_current_job' ),
			'current_location' => array( __( 'Location', 'simplejack' ), 'text', 'field_sj_home_current_location' ),
		);
	}

	return array();
}

/**
 * Register a native editor when the existing custom fields group isn't available.
 *
 * @param string  $post_type Post type.
 * @param WP_Post $post      Post being edited.
 */
function simplejack_add_portfolio_fields( $post_type, $post ) {
	$fields = simplejack_portfolio_fields( $post );
	if ( ! $fields ) {
		return;
	}

	$first_field = reset( $fields );
	if ( function_exists( 'acf_get_field' ) && acf_get_field( $first_field[2] ) ) {
		return;
	}

	add_meta_box( 'simplejack-portfolio-fields', __( 'Portfolio details', 'simplejack' ), 'simplejack_render_portfolio_fields', $post_type, 'normal', 'default', $fields );
}
add_action( 'add_meta_boxes', 'simplejack_add_portfolio_fields', 10, 2 );

/**
 * Render portfolio metadata inputs.
 *
 * @param WP_Post $post Post being edited.
 * @param array   $box  Metadata box settings.
 */
function simplejack_render_portfolio_fields( $post, $box ) {
	wp_nonce_field( 'simplejack_edit_fields', 'simplejack_fields_nonce', false );
	foreach ( $box['args'] as $name => list( $label, $type ) ) :
		$value = get_post_meta( $post->ID, $name, true );
		$id    = 'simplejack-' . $name;
		?>
		<p>
			<label for="<?php echo esc_attr( $id ); ?>"><strong><?php echo esc_html( $label ); ?></strong></label><br>
			<?php if ( 'textarea' === $type ) : ?>
				<textarea id="<?php echo esc_attr( $id ); ?>" name="simplejack_fields[<?php echo esc_attr( $name ); ?>]" class="large-text" rows="3"><?php echo esc_textarea( $value ); ?></textarea>
			<?php else : ?>
				<input type="<?php echo esc_attr( $type ); ?>" id="<?php echo esc_attr( $id ); ?>" name="simplejack_fields[<?php echo esc_attr( $name ); ?>]" class="regular-text" value="<?php echo esc_attr( $value ); ?>">
			<?php endif; ?>
		</p>
		<?php
	endforeach;
}

/**
 * Save fields submitted from the native meta box.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post being saved.
 */
function simplejack_save_portfolio_fields( $post_id, $post ) {
	if (
		! isset( $_POST['simplejack_fields_nonce'], $_POST['simplejack_fields'] )
		|| ! is_string( $_POST['simplejack_fields_nonce'] )
		|| ! is_array( $_POST['simplejack_fields'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['simplejack_fields_nonce'] ) ), 'simplejack_edit_fields' )
		|| ! current_user_can( 'edit_post', $post_id )
		|| wp_is_post_revision( $post_id )
		|| wp_is_post_autosave( $post_id )
	) {
		return;
	}

	foreach ( simplejack_portfolio_fields( $post ) as $name => list( , $type, $field_key ) ) {
		if ( ! isset( $_POST['simplejack_fields'][ $name ] ) || ! is_string( $_POST['simplejack_fields'][ $name ] ) ) {
			continue;
		}

		$value = wp_unslash( $_POST['simplejack_fields'][ $name ] );
		$value = 'textarea' === $type ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
		if ( 'number' === $type && '' !== $value && ! preg_match( '/^\d{4}$/D', $value ) ) {
			continue;
		}

		// Match ACF's storage format so switching editors preserves the values.
		update_post_meta( $post_id, $name, wp_slash( $value ) );
		update_post_meta( $post_id, '_' . $name, $field_key );
	}
}
add_action( 'save_post', 'simplejack_save_portfolio_fields', 10, 2 );
