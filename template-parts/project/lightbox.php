<?php
/**
 * The project image viewer.
 *
 * @package simplejack
 */
?>

<dialog class="project-lightbox" aria-label="<?php esc_attr_e( 'Project images', 'simplejack' ); ?>" data-enlarge="<?php esc_attr_e( 'Enlarge image', 'simplejack' ); ?>" hidden>
	<div class="project-lightbox__content">
		<button type="button" class="project-lightbox__close" aria-label="<?php esc_attr_e( 'Close image viewer', 'simplejack' ); ?>" autofocus>&times;</button>
		<button type="button" class="project-lightbox__prev" aria-label="<?php esc_attr_e( 'Previous image', 'simplejack' ); ?>">&#10094;</button>
		<div class="project-lightbox__figure" aria-live="polite">
			<img alt="">
			<p class="project-lightbox__caption"></p>
		</div>
		<button type="button" class="project-lightbox__next" aria-label="<?php esc_attr_e( 'Next image', 'simplejack' ); ?>">&#10095;</button>
	</div>
</dialog>
