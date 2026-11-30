<?php
/**
 * Registers the custom Post Type for Projects required by the theme.
 *
 * @package sj
 */

add_action(
	'init',
	function () {
		register_post_type(
			'project',
			array(
				'labels'           => array(
					'name'                     => 'Projects',
					'singular_name'            => 'Project',
					'menu_name'                => 'Projects',
					'all_items'                => 'All Projects',
					'edit_item'                => 'Edit Project',
					'view_item'                => 'View Project',
					'view_items'               => 'View Projects',
					'add_new_item'             => 'Add Project',
					'add_new'                  => 'Add Project',
					'new_item'                 => 'New Project',
					'parent_item_colon'        => 'Parent Project:',
					'search_items'             => 'Search Projects',
					'not_found'                => 'No projects found',
					'not_found_in_trash'       => 'No projects found in Trash',
					'archives'                 => 'Project Archives',
					'attributes'               => 'Project Attributes',
					'insert_into_item'         => 'Insert into project',
					'uploaded_to_this_item'    => 'Uploaded to this project',
					'filter_items_list'        => 'Filter projects list',
					'filter_by_date'           => 'Filter projects by date',
					'items_list_navigation'    => 'Projects list navigation',
					'items_list'               => 'Projects list',
					'item_published'           => 'Project published.',
					'item_published_privately' => 'Project published privately.',
					'item_reverted_to_draft'   => 'Project reverted to draft.',
					'item_scheduled'           => 'Project scheduled.',
					'item_updated'             => 'Project updated.',
					'item_link'                => 'Project Link',
					'item_link_description'    => 'A link to a project.',
				),
				'public'           => true,
				'show_in_rest'     => true,
				'menu_icon'        => 'dashicons-portfolio',
				'supports'         => array(
					'title',
					'editor',
					'thumbnail',
					'custom-fields',
				),
				'taxonomies'       => array(
					'post_tag',
				),
				'has_archive'      => 'work',
				'rewrite'          => array(
					'feeds' => false,
				),
				'delete_with_user' => false,
			)
		);
	}
);

/**
 * Sort projects by completion year while including projects with missing metadata.
 *
 * @return array Project query arguments.
 */
function simplejack_project_sort_args() {
	return array(
		// The NOT EXISTS join matches only year metadata, so undated projects sort after dated ones.
		'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Required to include and sort optional year metadata.
			'relation'     => 'OR',
			'project_year' => array(
				'key'     => 'completion_year',
				'compare' => 'NOT EXISTS',
				'type'    => 'NUMERIC',
			),
			array(
				'key'     => 'completion_year',
				'compare' => 'EXISTS',
			),
		),
		'orderby'    => array(
			'project_year' => 'DESC',
			'date'         => 'DESC',
			'ID'           => 'DESC',
		),
	);
}

/**
 * Apply the portfolio sort to the main Work archive query.
 *
 * @param WP_Query $query Current query.
 */
function simplejack_sort_project_archive( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'project' ) ) {
		return;
	}

	foreach ( simplejack_project_sort_args() as $key => $value ) {
		$query->set( $key, $value );
	}
}
add_action( 'pre_get_posts', 'simplejack_sort_project_archive' );


/**
 * Default classic project galleries to media file links for the image viewer.
 *
 * @param array $attributes Gallery shortcode attributes with defaults applied.
 * @return array Gallery attributes.
 */
function simplejack_project_gallery_links( $attributes ) {
	if ( is_singular( 'project' ) && '' === $attributes['link'] ) {
		$attributes['link'] = 'file';
	}

	return $attributes;
}
add_filter( 'shortcode_atts_gallery', 'simplejack_project_gallery_links' );
