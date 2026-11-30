<?php
/**
 * The template for displaying single projects.
 *
 * @package simplejack
 */

get_header();

while ( have_posts() ) :
	the_post();

	$project_title   = get_the_title();
	$completion_year = get_post_meta( get_the_ID(), 'completion_year', true );
	$project_summary = get_post_meta( get_the_ID(), 'project_summary', true );
	$project_role    = get_post_meta( get_the_ID(), 'project_role', true );
	$project_tags    = get_the_terms( get_the_ID(), 'post_tag' );
	$archive_url     = get_post_type_archive_link( 'project' );
	$hero_url        = get_the_post_thumbnail_url( get_the_ID(), 'full' );
	?>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'project' ); ?>>
		<?php if ( $hero_url && ! post_password_required() ) : ?>
			<div class="project__hero">
				<div class="container">
					<a href="<?php echo esc_url( $hero_url ); ?>" data-project-image aria-label="<?php esc_attr_e( 'Enlarge featured image', 'simplejack' ); ?>">
						<?php the_post_thumbnail( 'full', array( 'class' => 'project__image' ) ); ?>
					</a>
				</div>
			</div>
		<?php endif; ?>

		<div class="container project__body">
			<header class="project__heading">
				<a href="<?php echo esc_url( $archive_url ); ?>" class="project__back-link">
					&larr; <?php esc_html_e( 'All Work', 'simplejack' ); ?>
				</a>
				<h1 class="project__title"><?php echo esc_html( $project_title ? $project_title : __( 'Untitled project', 'simplejack' ) ); ?></h1>

				<?php if ( ! post_password_required() && ( $completion_year || $project_role || is_array( $project_tags ) ) ) : ?>
					<dl class="project__details">
						<?php if ( $completion_year ) : ?>
							<div>
								<dt class="screen-reader-text"><?php esc_html_e( 'Completion year', 'simplejack' ); ?></dt>
								<dd><?php echo esc_html( $completion_year ); ?></dd>
							</div>
						<?php endif; ?>
						<?php if ( $project_role ) : ?>
							<div>
								<dt class="screen-reader-text"><?php esc_html_e( 'Role', 'simplejack' ); ?></dt>
								<dd><?php echo esc_html( $project_role ); ?></dd>
							</div>
						<?php endif; ?>
						<?php if ( is_array( $project_tags ) && $project_tags ) : ?>
							<div>
								<dt class="inline"><?php esc_html_e( 'Skills:', 'simplejack' ); ?></dt>
								<dd class="inline"><?php echo esc_html( implode( ', ', wp_list_pluck( $project_tags, 'name' ) ) ); ?></dd>
							</div>
						<?php endif; ?>
					</dl>
				<?php endif; ?>
			</header>

			<div class="project__article">
				<?php
				if ( $project_summary && ! post_password_required() ) {
					echo wp_kses_post( wpautop( esc_html( $project_summary ) ) );
				}

				the_content();
				wp_link_pages();

				if ( ! post_password_required() ) {
					get_template_part( 'template-parts/project/galleries' );
				}
				?>
			</div>
		</div>

		<?php
		if ( ! post_password_required() ) {
			get_template_part( 'template-parts/project/lightbox' );
		}
		?>
	</article>

	<?php
endwhile;

get_footer();
