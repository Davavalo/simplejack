<?php
/**
 * Edit and store ordered project gallery sections.
 *
 * @package simplejack
 */

/**
 * Load the gallery panel's media tools on project editing screens.
 *
 * @param string $hook Current admin page.
 */
function simplejack_enqueue_project_gallery_editor( $hook ) {
	$screen = get_current_screen();
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || ! $screen || 'project' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_media();

	$script = '/assets/js/project-gallery-editor.js';
	$style  = '/assets/css/project-gallery-editor.css';
	wp_enqueue_script( 'simplejack-project-gallery-editor', get_theme_file_uri( $script ), array( 'media-editor' ), filemtime( get_theme_file_path( $script ) ), true );
	wp_enqueue_style( 'simplejack-project-gallery-editor', get_theme_file_uri( $style ), array(), filemtime( get_theme_file_path( $style ) ) );
}
add_action( 'admin_enqueue_scripts', 'simplejack_enqueue_project_gallery_editor' );

/**
 * Add the galleries panel to project editing screens.
 */
function simplejack_add_project_galleries_box() {
	add_meta_box( 'simplejack-project-galleries', __( 'Project Galleries', 'simplejack' ), 'simplejack_render_project_galleries_box', 'project', 'normal', 'high' );
}
add_action( 'add_meta_boxes_project', 'simplejack_add_project_galleries_box' );

/**
 * Render the gallery panel and its reusable row.
 *
 * @param WP_Post $post Current project.
 */
function simplejack_render_project_galleries_box( $post ) {
	$galleries = simplejack_get_project_galleries( $post->ID );
	$images    = array();

	foreach ( $galleries as $gallery ) {
		foreach ( $gallery['images'] as $id ) {
			if ( ! isset( $images[ $id ] ) ) {
				$images[ $id ] = wp_get_attachment_image_url( $id, 'thumbnail' ) ?: '';
			}
		}
	}

	wp_nonce_field( 'simplejack_project_galleries_' . $post->ID, 'simplejack_project_galleries_nonce', false );
	?>
	<div class="simplejack-gallery-editor" data-thumbnails="<?php echo esc_attr( wp_json_encode( (object) $images ) ); ?>">
		<p><?php esc_html_e( 'Add image sections below the project content. Use the Media Library to choose and arrange images.', 'simplejack' ); ?></p>
		<input type="hidden" name="simplejack_project_galleries" value="<?php echo esc_attr( wp_json_encode( $galleries ) ); ?>" disabled>
		<div class="simplejack-gallery-rows"></div>
		<button type="button" class="button simplejack-add-gallery" hidden><?php esc_html_e( 'Add gallery', 'simplejack' ); ?></button>
		<noscript><p><?php esc_html_e( 'Enable JavaScript to edit project galleries.', 'simplejack' ); ?></p></noscript>

		<template>
			<fieldset class="simplejack-gallery-row">
				<legend><?php esc_html_e( 'Gallery', 'simplejack' ); ?></legend>
				<div class="simplejack-gallery-fields">
					<label>
						<?php esc_html_e( 'Heading (optional)', 'simplejack' ); ?>
						<input type="text" data-gallery-title placeholder="<?php esc_attr_e( 'e.g. Invitation System', 'simplejack' ); ?>">
					</label>
					<label>
						<?php esc_html_e( 'Layout', 'simplejack' ); ?>
						<select data-gallery-columns>
							<option value="1"><?php esc_html_e( 'One column', 'simplejack' ); ?></option>
							<option value="2"><?php esc_html_e( 'Two columns', 'simplejack' ); ?></option>
						</select>
					</label>
				</div>
				<div class="simplejack-gallery-thumbnails" aria-hidden="true"></div>
				<div class="simplejack-gallery-actions">
					<button type="button" class="button" data-gallery-media data-edit-label="<?php esc_attr_e( 'Edit images', 'simplejack' ); ?>"><?php esc_html_e( 'Choose images', 'simplejack' ); ?></button>
					<button type="button" class="button" data-gallery-move="-1"><?php esc_html_e( 'Move up', 'simplejack' ); ?></button>
					<button type="button" class="button" data-gallery-move="1"><?php esc_html_e( 'Move down', 'simplejack' ); ?></button>
					<button type="button" class="button-link-delete" data-gallery-remove><?php esc_html_e( 'Remove gallery', 'simplejack' ); ?></button>
				</div>
			</fieldset>
		</template>
	</div>
	<?php
}

/**
 * Read the gallery metadata from a project.
 *
 * @param int $post_id Project ID.
 * @return array Project galleries.
 */
function simplejack_get_project_galleries( $post_id ) {
	$galleries = get_post_meta( $post_id, '_simplejack_project_galleries', true );
	return is_array( $galleries ) ? $galleries : array();
}

/**
 * Save the gallery panel's ordered rows as a single metadata value.
 *
 * @param int $post_id Project ID.
 */
function simplejack_save_project_galleries( $post_id ) {
	if (
		! isset( $_POST['simplejack_project_galleries_nonce'], $_POST['simplejack_project_galleries'] )
		|| ! is_string( $_POST['simplejack_project_galleries_nonce'] )
		|| ! is_string( $_POST['simplejack_project_galleries'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['simplejack_project_galleries_nonce'] ) ), 'simplejack_project_galleries_' . $post_id )
		|| ! current_user_can( 'edit_post', $post_id )
		|| wp_is_post_revision( $post_id )
		|| wp_is_post_autosave( $post_id )
	) {
		return;
	}

	$rows = json_decode( wp_unslash( $_POST['simplejack_project_galleries'] ), true ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Validate the decoded rows and their individual values.
	if ( ! is_array( $rows ) ) {
		return;
	}

	$galleries = array();
	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) || ! isset( $row['title'], $row['columns'], $row['images'] ) || ! is_string( $row['title'] ) || ! is_array( $row['images'] ) ) {
			return;
		}

		$title  = sanitize_text_field( $row['title'] );
		$images = array();

		foreach ( $row['images'] as $id ) {
			if ( is_int( $id ) && $id > 0 && wp_attachment_is_image( $id ) ) {
				$images[ $id ] = $id;
			}
		}

		if ( '' !== $title || $images ) {
			$galleries[] = array(
				'title'   => $title,
				'columns' => 2 === $row['columns'] ? 2 : 1,
				'images'  => array_values( $images ),
			);
		}
	}

	if ( $galleries ) {
		update_post_meta( $post_id, '_simplejack_project_galleries', wp_slash( $galleries ) );
	} else {
		delete_post_meta( $post_id, '_simplejack_project_galleries' );
	}
}
add_action( 'save_post_project', 'simplejack_save_project_galleries' );

/**
 * Give classic gallery shortcodes suitable defaults for project pages.
 *
 * @param array $attributes Gallery shortcode attributes with defaults applied.
 * @param array $defaults   WordPress default settings.
 * @param array $provided   Attributes supplied by the author.
 * @return array Gallery attributes.
 */
function simplejack_project_gallery_defaults( $attributes, $defaults, $provided ) {
	if ( ! is_singular( 'project' ) ) {
		return $attributes;
	}

	if ( '' === $attributes['link'] ) {
		$attributes['link'] = 'file';
	}

	if ( ! isset( $provided['size'] ) ) {
		$attributes['size'] = 'large';
	}

	return $attributes;
}
add_filter( 'shortcode_atts_gallery', 'simplejack_project_gallery_defaults', 10, 3 );
