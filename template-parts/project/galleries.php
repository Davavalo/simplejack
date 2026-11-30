<?php
/**
 * Display optional project gallery sections in the order set by the author.
 *
 * @package simplejack
 */

foreach ( simplejack_get_project_galleries( get_the_ID() ) as $gallery ) :
	$images = array();

	foreach ( $gallery['images'] as $id ) {
		$image = wp_get_attachment_image( $id, 1 === $gallery['columns'] ? 'full' : 'large' );
		$url   = wp_get_attachment_image_url( $id, 'full' );
		if ( $image && $url ) {
			$images[] = array( $id, $image, $url, wp_get_attachment_caption( $id ) );
		}
	}

	if ( ! $images ) {
		continue;
	}
	?>
	<div class="project-gallery">
		<?php if ( '' !== $gallery['title'] ) : ?>
			<h2 class="project-gallery__title"><?php echo esc_html( $gallery['title'] ); ?></h2>
		<?php endif; ?>

		<div class="project-gallery__grid gallery-columns-<?php echo esc_attr( $gallery['columns'] ); ?>">
			<?php foreach ( $images as $index => list( $id, $image, $url, $caption ) ) :
				$alt = trim( get_post_meta( $id, '_wp_attachment_image_alt', true ) );
				/* translators: %d: Position of the image in the gallery. */
				$label = $alt ? '' : sprintf( __( 'Enlarge gallery image %d', 'simplejack' ), $index + 1 );
				?>
				<figure>
					<a href="<?php echo esc_url( $url ); ?>" data-project-image<?php if ( $label ) : ?> aria-label="<?php echo esc_attr( $label ); ?>"<?php endif; ?>>
						<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core-generated attachment markup. ?>
					</a>
					<?php if ( $caption ) : ?>
						<figcaption><?php echo wp_kses_post( $caption ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
endforeach;
