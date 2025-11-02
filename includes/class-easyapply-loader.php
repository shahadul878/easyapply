<?php
/**
 * Career Plugin Loader
 *
 * @package EasyApply
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * EasyApply Loader Class
 */
class EasyApply_Loader {

    /**
     * Constructor
     */
    public function __construct() {
        // Initialize components once during construction
        $this->init_components();
    }

    /**
     * Initialize plugin components
     */
    public function init() {
        // Add hooks
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('admin_enqueue_scripts', array($this, 'admin_enqueue_scripts'));
        // Ensure styles load when Elementor widgets are used
        add_action('elementor/frontend/after_enqueue_styles', array($this, 'enqueue_elementor_styles'));
    }

    /**
     * Initialize components
     */
    public function init_components() {
        // Initialize Custom Post Type
        new EasyApply_CPT();

        // Initialize Meta Fields
        new EasyApply_Meta();

        // Initialize Shortcodes
        new EasyApply_Shortcodes();

        // Initialize Application Handler
        new EasyApply_Apply();

        // Initialize Admin
        new EasyApply_Admin();

        // Initialize Pro features (if available)
        if (class_exists('EasyApply_Pro')) {
            new EasyApply_Pro();
        }
    }

    /**
     * Enqueue frontend scripts and styles
     */
    public function enqueue_scripts() {
        // Only load on pages that need them
        if (is_post_type_archive('easyapply_job') || is_singular('easyapply_job') || has_shortcode(get_the_content(), 'career_jobs') || has_shortcode(get_the_content(), 'easyapply_jobs')) {
            
            // Enqueue CSS
            wp_enqueue_style(
                'easyapply-style',
                EASYAPPLY_URL . 'assets/css/easyapply-style.css',
                array(),
                EASYAPPLY_VERSION
            );

            // Enqueue JavaScript
            wp_enqueue_script(
                'easyapply-script',
                EASYAPPLY_URL . 'assets/js/easyapply-script.js',
                array('jquery'),
                EASYAPPLY_VERSION,
                true
            );

            // Localize script for Ajax
            wp_localize_script('easyapply-script', 'easyapply_ajax', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('easyapply_nonce'),
                'loading_text' => __('Loading...', 'easyapply'),
                'no_jobs_text' => __('No jobs found.', 'easyapply'),
            ));
        }
    }

    /**
     * Enqueue styles for Elementor pages using our widgets
     */
    public function enqueue_elementor_styles() {
        wp_enqueue_style(
            'easyapply-style',
            EASYAPPLY_URL . 'assets/css/easyapply-style.css',
            array(),
            EASYAPPLY_VERSION
        );
    }

    /**
     * Enqueue admin scripts and styles
     */
    public function admin_enqueue_scripts($hook) {
        // Only load on career plugin pages
        $career_pages = array(
            'edit.php?post_type=easyapply_job',
            'post.php?post_type=easyapply_job',
            'post-new.php?post_type=easyapply_job',
            'easyapply_page_easyapply-applications',
            'easyapply_page_easyapply-settings',
            // Back-compat if old slugs exist
            'edit.php?post_type=career_job',
            'post.php?post_type=career_job',
            'post-new.php?post_type=career_job',
            'career_page_career-applications',
            'career_page_career-settings'
        );

        if (in_array($hook, $career_pages) || strpos($hook, 'career') !== false) {
            // Media uploader and color picker
            if (function_exists('wp_enqueue_media')) {
                wp_enqueue_media();
            }
            wp_enqueue_style('wp-color-picker');
            wp_enqueue_script('wp-color-picker');
            
            // Enqueue admin CSS
            wp_enqueue_style(
                'easyapply-admin-style',
                EASYAPPLY_URL . 'assets/css/easyapply-admin.css',
                array(),
                EASYAPPLY_VERSION
            );

            // Enqueue admin JavaScript
            wp_enqueue_script(
                'easyapply-admin-script',
                EASYAPPLY_URL . 'assets/js/easyapply-admin.js',
                array('jquery'),
                EASYAPPLY_VERSION,
                true
            );

            // Localize strings for media dialogs
            wp_localize_script('easyapply-admin-script', 'easyapply_admin_strings', array(
                'bannerTitle' => __('Select Banner', 'easyapply'),
                'bannerButton' => __('Use this image', 'easyapply'),
                'galleryTitle' => __('Select Gallery Images', 'easyapply'),
                'galleryButton' => __('Add', 'easyapply'),
            ));

            // Localize admin script
            wp_localize_script('easyapply-admin-script', 'easyapply_admin', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('easyapply_admin_nonce'),
                'confirm_delete' => __('Are you sure you want to delete this application?', 'easyapply'),
            ));
        }
    }
} 