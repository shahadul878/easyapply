<?php

use Elementor\Controls_Manager;

if (!defined('ABSPATH')) { exit; }

class EasyApply_Elementor_Widget_Job_Count extends EasyApply_Elementor_Widget_Base {
    public function get_name() { return 'ea_job_count'; }
    public function get_title() { return __('Job Count', 'easyapply'); }
    public function get_icon() { return 'eicon-number-field'; }

    protected function register_controls() {
        $this->start_controls_section('section_content', [ 'label' => __('Filters', 'easyapply') ]);
        $this->add_control('category', [ 'label' => __('Category Slugs', 'easyapply'), 'type' => Controls_Manager::TEXT, 'default' => '' ]);
        $this->add_control('location', [ 'label' => __('Location Slugs', 'easyapply'), 'type' => Controls_Manager::TEXT, 'default' => '' ]);
        $this->add_control('type', [ 'label' => __('Type Slugs', 'easyapply'), 'type' => Controls_Manager::TEXT, 'default' => '' ]);
        $this->add_control('featured', [ 'label' => __('Featured Only', 'easyapply'), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'true', 'default' => '' ]);
        $this->add_control('urgent', [ 'label' => __('Urgent Only', 'easyapply'), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'true', 'default' => '' ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        echo do_shortcode(sprintf('[easyapply_job_count category="%s" location="%s" type="%s" featured="%s" urgent="%s"]',
            esc_attr($s['category']), esc_attr($s['location']), esc_attr($s['type']),
            $s['featured'] ? 'true' : 'false', $s['urgent'] ? 'true' : 'false')
        );
    }
}

