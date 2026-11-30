<?php
/**
 * A project in a work listing.
 *
 * @package simplejack
 */

$project_id      = get_the_ID();
$project_title   = get_the_title();
$is_public       = ! post_password_required();
$completion_year = $is_public ? get_post_meta( $project_id, 'completion_year', true ) : '';
$project_role    = $is_public ? get_post_meta( $project_id, 'project_role', true ) : '';
$project_summary = $is_public ? get_post_meta( $project_id, 'project_summary', true ) : '';
$project_tags    = $is_public && ! $project_role ? get_the_terms( $project_id, 'post_tag' ) : false;

if ( is_array( $project_tags ) ) {
	$project_role = implode( ' · ', wp_list_pluck( array_slice( $project_tags, 0, 3 ), 'name' ) );
}
?>

<a href="<?php the_permalink(); ?>" class="work__item" aria-labelledby="work-title-<?php the_ID(); ?>">
	<?php if ( $is_public && has_post_thumbnail() ) : ?>
		<div class="work__image">
			<?php the_post_thumbnail( 'large', array( 'alt' => '' ) ); ?>
		</div>
	<?php endif; ?>

	<div class="work__content">
		<?php if ( $completion_year || $project_role ) : ?>
			<p class="work__meta"><?php echo esc_html( implode( ' · ', array_filter( array( $project_role, $completion_year ) ) ) ); ?></p>
		<?php endif; ?>

		<h<?php echo ! empty( $args['is_home_section'] ) ? '3' : '2'; ?> class="work__name" id="work-title-<?php the_ID(); ?>"><?php echo esc_html( $project_title ? $project_title : __( 'Untitled project', 'simplejack' ) ); ?></h<?php echo ! empty( $args['is_home_section'] ) ? '3' : '2'; ?>>

		<?php if ( $project_summary ) : ?>
			<p class="work__description"><?php echo esc_html( wp_trim_words( $project_summary, 26 ) ); ?></p>
		<?php endif; ?>
		<span class="work__arrow" aria-hidden="true">&rarr;</span>
	</div>
</a>
