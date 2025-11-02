<?php
/**
 * Career Custom Post Type
 *
 * @package EasyApply
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * EasyApply CPT Class
 */
class EasyApply_CPT {

    /**
     * Constructor
     */
    public function __construct() {
        add_action('init', array($this, 'register_post_type'));
        add_action('init', array($this, 'register_taxonomies'));
        add_filter('template_include', array($this, 'load_templates'));
        add_action('pre_get_posts', array($this, 'modify_job_query'));
    }

    /**
     * Register Career Job post type
     */
    public function register_post_type() {
        $labels = array(
            'name'                  => _x('Jobs', 'Post type general name', 'career-plugin'),
            'singular_name'         => _x('Job', 'Post type singular name', 'career-plugin'),
            'menu_name'             => _x('Careers', 'Admin Menu text', 'career-plugin'),
            'name_admin_bar'        => _x('Job', 'Add New on Toolbar', 'career-plugin'),
            'add_new'               => __('Add New', 'career-plugin'),
            'add_new_item'          => __('Add New Job', 'career-plugin'),
            'new_item'              => __('New Job', 'career-plugin'),
            'edit_item'             => __('Edit Job', 'career-plugin'),
            'view_item'             => __('View Job', 'career-plugin'),
            'all_items'             => __('All Jobs', 'career-plugin'),
            'search_items'          => __('Search Jobs', 'career-plugin'),
            'parent_item_colon'     => __('Parent Jobs:', 'career-plugin'),
            'not_found'             => __('No jobs found.', 'career-plugin'),
            'not_found_in_trash'    => __('No jobs found in Trash.', 'career-plugin'),
            'featured_image'        => _x('Job Image', 'Overrides the "Featured Image" phrase', 'career-plugin'),
            'set_featured_image'    => _x('Set job image', 'Overrides the "Set featured image" phrase', 'career-plugin'),
            'remove_featured_image' => _x('Remove job image', 'Overrides the "Remove featured image" phrase', 'career-plugin'),
            'use_featured_image'    => _x('Use as job image', 'Overrides the "Use as featured image" phrase', 'career-plugin'),
            'archives'              => _x('Job archives', 'The post type archive label', 'career-plugin'),
            'insert_into_item'      => _x('Insert into job', 'Overrides the "Insert into post" phrase', 'career-plugin'),
            'uploaded_to_this_item' => _x('Uploaded to this job', 'Overrides the "Uploaded to this post" phrase', 'career-plugin'),
            'filter_items_list'     => _x('Filter jobs list', 'Screen reader text for the filter links', 'career-plugin'),
            'items_list_navigation' => _x('Jobs list navigation', 'Screen reader text for the pagination', 'career-plugin'),
            'items_list'            => _x('Jobs list', 'Screen reader text for the items list', 'career-plugin'),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => array('slug' => 'easyapply-jobs'),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 20,
            'menu_icon'          => 'dashicons-businessman',
            'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
            'show_in_rest'       => true,
        );

        register_post_type('easyapply_job', $args);
    }

    /**
     * Register taxonomies
     */
    public function register_taxonomies() {
        // Job Category
        $category_labels = array(
            'name'              => _x('Job Categories', 'taxonomy general name', 'career-plugin'),
            'singular_name'     => _x('Job Category', 'taxonomy singular name', 'career-plugin'),
            'search_items'      => __('Search Job Categories', 'career-plugin'),
            'all_items'         => __('All Job Categories', 'career-plugin'),
            'parent_item'       => __('Parent Job Category', 'career-plugin'),
            'parent_item_colon' => __('Parent Job Category:', 'career-plugin'),
            'edit_item'         => __('Edit Job Category', 'career-plugin'),
            'update_item'       => __('Update Job Category', 'career-plugin'),
            'add_new_item'      => __('Add New Job Category', 'career-plugin'),
            'new_item_name'     => __('New Job Category Name', 'career-plugin'),
            'menu_name'         => __('Categories', 'career-plugin'),
        );

        register_taxonomy('easyapply_category', array('easyapply_job'), array(
            'hierarchical'      => true,
            'labels'            => $category_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'easyapply-category'),
            'show_in_rest'      => true,
        ));

        // Job Location
        $location_labels = array(
            'name'              => _x('Job Locations', 'taxonomy general name', 'career-plugin'),
            'singular_name'     => _x('Job Location', 'taxonomy singular name', 'career-plugin'),
            'search_items'      => __('Search Job Locations', 'career-plugin'),
            'all_items'         => __('All Job Locations', 'career-plugin'),
            'parent_item'       => __('Parent Job Location', 'career-plugin'),
            'parent_item_colon' => __('Parent Job Location:', 'career-plugin'),
            'edit_item'         => __('Edit Job Location', 'career-plugin'),
            'update_item'       => __('Update Job Location', 'career-plugin'),
            'add_new_item'      => __('Add New Job Location', 'career-plugin'),
            'new_item_name'     => __('New Job Location Name', 'career-plugin'),
            'menu_name'         => __('Locations', 'career-plugin'),
        );

        register_taxonomy('easyapply_location', array('easyapply_job'), array(
            'hierarchical'      => true,
            'labels'            => $location_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'easyapply-location'),
            'show_in_rest'      => true,
        ));

        // Job Type
        $type_labels = array(
            'name'              => _x('Job Types', 'taxonomy general name', 'career-plugin'),
            'singular_name'     => _x('Job Type', 'taxonomy singular name', 'career-plugin'),
            'search_items'      => __('Search Job Types', 'career-plugin'),
            'all_items'         => __('All Job Types', 'career-plugin'),
            'parent_item'       => __('Parent Job Type', 'career-plugin'),
            'parent_item_colon' => __('Parent Job Type:', 'career-plugin'),
            'edit_item'         => __('Edit Job Type', 'career-plugin'),
            'update_item'       => __('Update Job Type', 'career-plugin'),
            'add_new_item'      => __('Add New Job Type', 'career-plugin'),
            'new_item_name'     => __('New Job Type Name', 'career-plugin'),
            'menu_name'         => __('Types', 'career-plugin'),
        );

        register_taxonomy('easyapply_type', array('easyapply_job'), array(
            'hierarchical'      => true,
            'labels'            => $type_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array('slug' => 'easyapply-type'),
            'show_in_rest'      => true,
        ));
    }

    /**
     * Load custom templates
     */
    public function load_templates($template) {
        if (is_post_type_archive('easyapply_job')) {
            $archive_template = EASYAPPLY_PATH . 'templates/archive-easyapply_job.php';
            if (file_exists($archive_template)) {
                return $archive_template;
            }
        }

        if (is_singular('easyapply_job')) {
            $single_template = EASYAPPLY_PATH . 'templates/single-easyapply_job.php';
            if (file_exists($single_template)) {
                return $single_template;
            }
        }

        return $template;
    }

    /**
     * Modify job query
     */
    public function modify_job_query($query) {
        if (!is_admin() && $query->is_main_query() && is_post_type_archive('easyapply_job')) {
            // Set posts per page
            $query->set('posts_per_page', 12);
            
            // Order by date (newest first)
            $query->set('orderby', 'date');
            $query->set('order', 'DESC');
            
            // Only show published jobs
            $query->set('post_status', 'publish');
        }
    }
} 