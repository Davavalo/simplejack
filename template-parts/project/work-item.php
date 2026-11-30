<?php
/**
 * A project in a work listing.
 *
 * @package simplejack
 */

$completion_year = get_post_meta( get_the_ID(), 'completion_year', true );
$project_summary = get_post_meta( get_the_ID(), 'project_summary', true );
$project_tags    = get_the_terms( get_the_ID(), 'post_tag' );
?>

<a href="<?php echo esc_url( get_permalink() ); ?>" class="work__item work-hover">
	<?php if ( $completion_year && ! post_password_required() ) : ?>
		<span class="work__date"><?php echo esc_html( $completion_year ); ?></span>
	<?php endif; ?>

	<span class="work__content">
		<span class="work__name"><?php the_title(); ?></span>
		<?php if ( $project_summary && ! post_password_required() ) : ?>
			<span class="work__description"><?php echo esc_html( $project_summary ); ?></span>
		<?php endif; ?>
	</span>

	<?php if ( is_array( $project_tags ) && $project_tags && ! post_password_required() ) : ?>
		<span class="work__tags">
			<?php foreach ( array_slice( $project_tags, 0, 4 ) as $index => $tag ) : ?>
				<?php if ( $index > 0 ) : ?>
					<span class="work__separator" aria-hidden="true">•</span>
				<?php endif; ?>
				<span class="work__tag"><?php echo esc_html( $tag->name ); ?></span>
			<?php endforeach; ?>
		</span>
	<?php endif; ?>
</a>
