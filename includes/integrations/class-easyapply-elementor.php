<?php
/**
 * Elementor integration for EasyApply
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('EasyApply_Elementor')) {
    class EasyApply_Elementor {
        public function __construct() {
            // Wait until Elementor is loaded
            add_action('elementor/init', array($this, 'register_category'));
            add_action('elementor/widgets/register', array($this, 'register_widgets'));
            add_action('elementor/dynamic_tags/register', array($this, 'register_dynamic_tags'));
        }

        public function register_category() {
            \Elementor\Plugin::$instance->elements_manager->add_category(
                'easyapply',
                array('title' => __('EasyApply', 'easyapply')),
                1
            );
        }

        public function register_widgets($widgets_manager) {
            // Define simple widgets that wrap shortcodes
            require_once __DIR__ . '/widgets/class-ea-widget-base.php';
            require_once __DIR__ . '/widgets/class-ea-widget-jobs-list.php';
            require_once __DIR__ . '/widgets/class-ea-widget-single-job.php';
            require_once __DIR__ . '/widgets/class-ea-widget-apply-form.php';
            require_once __DIR__ . '/widgets/class-ea-widget-job-count.php';

            $widgets_manager->register(new \EasyApply_Elementor_Widget_Jobs_List());
            $widgets_manager->register(new \EasyApply_Elementor_Widget_Single_Job());
            $widgets_manager->register(new \EasyApply_Elementor_Widget_Apply_Form());
            $widgets_manager->register(new \EasyApply_Elementor_Widget_Job_Count());
        }

        public function register_dynamic_tags($dynamic_tags) {
            require_once __DIR__ . '/dynamic-tags/class-ea-tag-current-job-id.php';
            $dynamic_tags->register(new \EasyApply_Elementor_Tag_Current_Job_ID());
        }
    }
}

// Initialize integration only when Elementor is active
add_action('plugins_loaded', function() {
    if (did_action('elementor/loaded')) {
        new EasyApply_Elementor();
    }
});

