<?php

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

if (!defined('ABSPATH')) { exit; }

class EasyApply_Elementor_Widget_Jobs_List extends EasyApply_Elementor_Widget_Base {
    public function get_name() { return 'ea_jobs_list'; }
    public function get_title() { return __('Jobs List', 'easyapply'); }
    public function get_icon() { return 'eicon-post-list'; }

    protected function register_controls() {
        $this->start_controls_section('section_content', [ 'label' => __('Content', 'easyapply') ]);
        $this->add_control('posts_per_page', [ 'label' => __('Posts Per Page', 'easyapply'), 'type' => Controls_Manager::NUMBER, 'default' => 12 ]);
        $this->add_control('category', [ 'label' => __('Category Slugs', 'easyapply'), 'type' => Controls_Manager::TEXT, 'default' => '' ]);
        $this->add_control('location', [ 'label' => __('Location Slugs', 'easyapply'), 'type' => Controls_Manager::TEXT, 'default' => '' ]);
        $this->add_control('type', [ 'label' => __('Type Slugs', 'easyapply'), 'type' => Controls_Manager::TEXT, 'default' => '' ]);
        $this->add_control('featured', [ 'label' => __('Featured Only', 'easyapply'), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'true', 'default' => '' ]);
        $this->add_control('urgent', [ 'label' => __('Urgent Only', 'easyapply'), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'true', 'default' => '' ]);
        $this->add_control('show_filters', [ 'label' => __('Show Filters', 'easyapply'), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'true', 'default' => 'false' ]);
        $this->add_control('layout', [ 'label' => __('Layout', 'easyapply'), 'type' => Controls_Manager::SELECT, 'options' => ['list'=>'List','grid'=>'Grid'], 'default' => 'list' ]);
        $this->add_control('button_text', [ 'label' => __('Button Text', 'easyapply'), 'type' => Controls_Manager::TEXT, 'default' => __('View Details', 'easyapply') ]);
        $this->end_controls_section();

        // Style: Card
        $this->start_controls_section('section_style_card', [ 'label' => __('Card', 'easyapply'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_responsive_control('ea_list_gap', [
            'label' => __('Row Gap', 'easyapply'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
            'selectors' => [ '{{WRAPPER}} .ea-job-list' => 'gap: {{SIZE}}{{UNIT}};' ],
        ]);
        $this->add_responsive_control('ea_card_padding', [
            'label' => __('Padding', 'easyapply'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px','em','%'],
            'selectors' => [ '{{WRAPPER}} .ea-card-row' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);
        $this->add_responsive_control('ea_card_radius', [
            'label' => __('Border Radius', 'easyapply'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px','%'],
            'selectors' => [ '{{WRAPPER}} .ea-card-row' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);
        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'ea_card_border',
            'selector' => '{{WRAPPER}} .ea-card-row',
        ]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'ea_card_shadow',
            'selector' => '{{WRAPPER}} .ea-card-row',
        ]);
        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'ea_card_background',
            'types' => ['classic','gradient'],
            'selector' => '{{WRAPPER}} .ea-card-row',
        ]);
        $this->end_controls_section();

        // Style: Title
        $this->start_controls_section('section_style_title', [ 'label' => __('Title', 'easyapply'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_control('ea_title_color', [
            'label' => __('Color', 'easyapply'),
            'type' => Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .ea-card-title, {{WRAPPER}} .ea-card-title a' => 'color: {{VALUE}};' ],
        ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'ea_title_typo',
            'selector' => '{{WRAPPER}} .ea-card-title',
        ]);
        $this->end_controls_section();

        // Style: Meta
        $this->start_controls_section('section_style_meta', [ 'label' => __('Meta', 'easyapply'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_control('ea_meta_color', [
            'label' => __('Text Color', 'easyapply'),
            'type' => Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .ea-meta-inline' => 'color: {{VALUE}};' ],
        ]);
        $this->add_control('ea_dot_color', [
            'label' => __('Dot Color', 'easyapply'),
            'type' => Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .ea-meta-inline .ea-dot' => 'background: {{VALUE}};' ],
        ]);
        $this->end_controls_section();

        // Style: Button
        $this->start_controls_section('section_style_button', [ 'label' => __('Button', 'easyapply'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_control('ea_btn_text_color', [
            'label' => __('Text Color', 'easyapply'),
            'type' => Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .ea-btn-gradient' => 'color: {{VALUE}};' ],
        ]);
        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'ea_btn_background',
            'types' => ['gradient','classic'],
            'selector' => '{{WRAPPER}} .ea-btn-gradient',
        ]);
        $this->add_responsive_control('ea_btn_radius', [
            'label' => __('Border Radius', 'easyapply'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px','%'],
            'selectors' => [ '{{WRAPPER}} .ea-btn-gradient' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);
        $this->add_responsive_control('ea_btn_padding', [
            'label' => __('Padding', 'easyapply'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px','em','%'],
            'selectors' => [ '{{WRAPPER}} .ea-btn-gradient' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);
        $this->end_controls_section();

        // Style: Status
        $this->start_controls_section('section_style_status', [ 'label' => __('Status', 'easyapply'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_control('ea_status_expired_color', [
            'label' => __('Expired Color', 'easyapply'),
            'type' => Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .ea-status-expired' => 'color: {{VALUE}};' ],
        ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        echo do_shortcode(sprintf('[easyapply_jobs posts_per_page="%d" category="%s" location="%s" type="%s" featured="%s" urgent="%s" show_filters="%s" layout="%s" button_text="%s"]',
            intval($s['posts_per_page']), esc_attr($s['category']), esc_attr($s['location']), esc_attr($s['type']),
            $s['featured'] ? 'true' : 'false', $s['urgent'] ? 'true' : 'false', $s['show_filters'] ? 'true' : 'false', esc_attr($s['layout']), esc_attr($s['button_text'])
        ));
    }
}

