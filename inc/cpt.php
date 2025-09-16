<?php 

// Register Custom Post Type
function register_projects_post_type() {
    $labels = array(
        'name'                  => _x('projects', 'Post Type General Name', 'text-domain'),
        'singular_name'         => _x('project', 'Post Type Singular Name', 'text-domain'),
        'menu_name'            => __('projects', 'text-domain'),
        'all_items'            => __('All projects', 'text-domain'),
        'add_new_item'         => __('Add New project', 'text-domain'),
        'add_new'              => __('Add New', 'text-domain'),
        'edit_item'            => __('Edit project', 'text-domain'),
        'update_item'          => __('Update project', 'text-domain'),
        'search_items'         => __('Search project', 'text-domain'),
    );

    $args = array(
        'label'                 => __('project', 'text-domain'),
        'labels'                => $labels,
        'supports'              => ["title","editor","thumbnail","author","revisions","comments"],
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_icon'             => 'dashicons-open-folder',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => false,
    );

    register_post_type('projects', $args);
}
add_action('init', 'register_projects_post_type', 0);