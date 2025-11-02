<?php

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

if (!defined('ABSPATH')) { exit; }

class EasyApply_Elementor_Widget_Apply_Form extends EasyApply_Elementor_Widget_Base {
    public function get_name() { return 'ea_apply_form'; }
    public function get_title() { return __('Apply Form', 'easyapply'); }
    public function get_icon() { return 'eicon-form-horizontal'; }

    protected function register_controls() {
        $this->start_controls_section('section_content', [ 'label' => __('Content', 'easyapply') ]);
        $this->add_control('job_id', [ 'label' => __('Job ID', 'easyapply'), 'type' => Controls_Manager::NUMBER, 'default' => 0 ]);
        $this->add_control('title', [ 'label' => __('Title', 'easyapply'), 'type' => Controls_Manager::TEXT, 'default' => __('Apply for this Position', 'easyapply') ]);
        $this->end_controls_section();

        $this->start_controls_section('section_style_form', [ 'label' => __('Form', 'easyapply'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'ea_form_label_typo', 'selector' => '{{WRAPPER}} .career-apply-form label' ]);
        $this->add_control('ea_form_label_color', [ 'label' => __('Label Color','easyapply'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .career-apply-form label' => 'color: {{VALUE}};' ] ]);
        $this->add_group_control(Group_Control_Border::get_type(), [ 'name' => 'ea_form_input_border', 'selector' => '{{WRAPPER}} .career-apply-form input, {{WRAPPER}} .career-apply-form textarea' ]);
        $this->add_responsive_control('ea_form_input_radius', [ 'label' => __('Input Radius','easyapply'), 'type' => Controls_Manager::DIMENSIONS, 'size_units' => ['px','%'], 'selectors' => [ '{{WRAPPER}} .career-apply-form input, {{WRAPPER}} .career-apply-form textarea' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ] ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        echo do_shortcode(sprintf('[easyapply_apply_form job_id="%d" title="%s"]', intval($s['job_id']), esc_attr($s['title'])));
    }
}

