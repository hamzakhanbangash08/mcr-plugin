<?php 


// Register Custom Taxonomy
function register_project_industry_taxonomy() {
    $labels = array(
        'name'                       => _x('industries', 'Taxonomy General Name', 'text-domain'),
        'singular_name'              => _x('industry', 'Taxonomy Singular Name', 'text-domain'),
        'menu_name'                  => __('industries', 'text-domain'),
        'all_items'                  => __('All industries', 'text-domain'),
        'parent_item'                => __('Parent industry', 'text-domain'),
        'parent_item_colon'          => __('Parent industry:', 'text-domain'),
        'new_item_name'              => __('New industry Name', 'text-domain'),
        'add_new_item'               => __('Add New industry', 'text-domain'),
        'edit_item'                  => __('Edit industry', 'text-domain'),
        'update_item'                => __('Update industry', 'text-domain'),
        'view_item'                  => __('View industry', 'text-domain'),
        'search_items'               => __('Search industries', 'text-domain'),
    );

    $args = array(
        'labels'                     => $labels,
        'hierarchical'               => true,
        'public'                     => true,
        'publicly_queryable'         => true,
        'show_ui'                    => true,
        'show_in_menu'               => true,
        'show_in_nav_menus'          => true,
        'show_in_rest'               => true,
        'rest_base'                  => 'project_industry',
        'show_tagcloud'              => true,
        'show_in_quick_edit'         => true,
        'show_admin_column'          => true,
    );

    register_taxonomy('project_industry', ["projects"], $args);
}
add_action('init', 'register_project_industry_taxonomy', 0);