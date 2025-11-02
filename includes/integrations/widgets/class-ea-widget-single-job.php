<?php

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

if (!defined('ABSPATH')) { exit; }

class EasyApply_Elementor_Widget_Single_Job extends EasyApply_Elementor_Widget_Base {
    public function get_name() { return 'ea_single_job'; }
    public function get_title() { return __('Single Job', 'easyapply'); }
    public function get_icon() { return 'eicon-post'; }

    protected function register_controls() {
        $this->start_controls_section('section_content', [ 'label' => __('Content', 'easyapply') ]);
        $this->add_control('id', [ 'label' => __('Job ID', 'easyapply'), 'type' => Controls_Manager::NUMBER, 'default' => 0 ]);
        $this->add_control('show_apply_form', [ 'label' => __('Show Apply Form', 'easyapply'), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'true', 'default' => 'true' ]);
        $this->add_control('layout', [ 'label' => __('Layout', 'easyapply'), 'type' => Controls_Manager::SELECT, 'options' => ['modern'=>__('Modern','easyapply'), 'shortcode'=>__('Legacy (Shortcode)','easyapply')], 'default' => 'modern' ]);
        $this->end_controls_section();

        // Style: Title
        $this->start_controls_section('section_style_title', [ 'label' => __('Title', 'easyapply'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_control('ea_title_color', [ 'label' => __('Color', 'easyapply'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ea-title, {{WRAPPER}} .ea-card-title' => 'color: {{VALUE}};' ], ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'ea_title_typo', 'selector' => '{{WRAPPER}} .ea-title, {{WRAPPER}} .ea-card-title' ]);
        $this->end_controls_section();

        // Style: Meta
        $this->start_controls_section('section_style_meta', [ 'label' => __('Meta', 'easyapply'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_control('ea_meta_color', [ 'label' => __('Text Color', 'easyapply'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ea-meta-inline, {{WRAPPER}} .ea-company-location' => 'color: {{VALUE}};' ], ]);
        $this->end_controls_section();

        // Style: Cards/Sections
        $this->start_controls_section('section_style_cards', [ 'label' => __('Cards', 'easyapply'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_group_control(Group_Control_Background::get_type(), [ 'name' => 'ea_card_bg', 'types' => ['classic','gradient'], 'selector' => '{{WRAPPER}} .ea-card, {{WRAPPER}} .ea-section, {{WRAPPER}} .ea-job-card' ]);
        $this->add_group_control(Group_Control_Border::get_type(), [ 'name' => 'ea_card_border', 'selector' => '{{WRAPPER}} .ea-card, {{WRAPPER}} .ea-section, {{WRAPPER}} .ea-job-card' ]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [ 'name' => 'ea_card_shadow', 'selector' => '{{WRAPPER}} .ea-card, {{WRAPPER}} .ea-section, {{WRAPPER}} .ea-job-card' ]);
        $this->add_responsive_control('ea_section_padding', [ 'label' => __('Section Padding','easyapply'), 'type' => Controls_Manager::DIMENSIONS, 'size_units' => ['px','em','%'], 'selectors' => [ '{{WRAPPER}} .ea-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ] ]);
        $this->add_responsive_control('ea_card_radius', [ 'label' => __('Card Radius','easyapply'), 'type' => Controls_Manager::DIMENSIONS, 'size_units' => ['px','%'], 'selectors' => [ '{{WRAPPER}} .ea-card, {{WRAPPER}} .ea-section, {{WRAPPER}} .ea-job-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ] ]);
        $this->end_controls_section();

        // Style: Button
        $this->start_controls_section('section_style_button', [ 'label' => __('Button', 'easyapply'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_control('ea_btn_text_color', [ 'label' => __('Text Color', 'easyapply'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .career-btn, {{WRAPPER}} .ea-btn-gradient' => 'color: {{VALUE}};' ], ]);
        $this->add_group_control(Group_Control_Background::get_type(), [ 'name' => 'ea_btn_bg', 'types' => ['classic','gradient'], 'selector' => '{{WRAPPER}} .career-btn, {{WRAPPER}} .ea-btn-gradient' ]);
        $this->add_group_control(Group_Control_Border::get_type(), [ 'name' => 'ea_btn_border', 'selector' => '{{WRAPPER}} .career-btn, {{WRAPPER}} .ea-btn-gradient' ]);
        $this->add_responsive_control('ea_btn_padding', [ 'label' => __('Padding','easyapply'), 'type' => Controls_Manager::DIMENSIONS, 'size_units' => ['px','em','%'], 'selectors' => [ '{{WRAPPER}} .career-btn, {{WRAPPER}} .ea-btn-gradient' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ] ]);
        $this->add_responsive_control('ea_btn_radius', [ 'label' => __('Radius','easyapply'), 'type' => Controls_Manager::DIMENSIONS, 'size_units' => ['px','%'], 'selectors' => [ '{{WRAPPER}} .career-btn, {{WRAPPER}} .ea-btn-gradient' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ] ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        if ($s['layout'] === 'shortcode') {
            echo do_shortcode(sprintf('[easyapply_job id="%d" show_apply_form="%s"]', intval($s['id']), $s['show_apply_form'] ? 'true' : 'false'));
            return;
        }

        $job_id = intval($s['id']);
        if (!$job_id) { echo '<p>' . __('Job ID is required.', 'easyapply') . '</p>'; return; }
        $meta = class_exists('EasyApply_Meta') ? EasyApply_Meta::get_job_meta($job_id) : array();
        $locations = get_the_terms($job_id, 'easyapply_location');
        $types = get_the_terms($job_id, 'easyapply_type');
        $banner_image = get_post_meta($job_id, '_easyapply_banner_image', true);
        $banner_color = get_post_meta($job_id, '_easyapply_banner_color', true);
        $hero_style = '';
        if ($banner_image) { $hero_style = 'style="background-image:url(' . esc_url($banner_image) . '); background-size:cover; background-position:center;"'; }
        elseif ($banner_color) { $hero_style = 'style="background:' . esc_attr($banner_color) . '"'; }

        ?>
        <div class="ea-single-job">
            <section class="ea-single-hero" <?php echo $hero_style; ?>><div class="ea-hero-inner">
                <h1 class="ea-title"><?php echo esc_html(get_the_title($job_id)); ?></h1>
                <div class="ea-badges">
                    <?php if (!empty($meta['featured'])): ?><span class="ea-badge ea-badge-featured"><?php _e('Featured','easyapply'); ?></span><?php endif; ?>
                    <?php if (!empty($meta['urgent'])): ?><span class="ea-badge ea-badge-urgent"><?php _e('Urgent','easyapply'); ?></span><?php endif; ?>
                    <?php if (!empty($meta['allow_remote'])): ?><span class="ea-badge ea-badge-remote"><?php _e('Remote','easyapply'); ?></span><?php endif; ?>
                </div>
            </div></section>

            <section class="ea-top">
                <div class="ea-top-left">
                    <div class="ea-job-card">
                        <div class="ea-company">
                            <div class="ea-company-logo" aria-hidden="true">🏢</div>
                            <div class="ea-company-meta">
                                <div class="ea-company-name"><?php echo esc_html($meta['company'] ?? get_bloginfo('name')); ?></div>
                                <?php if ($locations): ?><div class="ea-company-location"><?php echo esc_html($locations[0]->name); ?></div><?php endif; ?>
                            </div>
                        </div>
                        <ul class="ea-meta-list">
                            <?php if (!empty($meta['experience'])): ?><li><span><?php _e('Experience','easyapply'); ?></span><strong><?php echo esc_html($meta['experience']); ?></strong></li><?php endif; ?>
                            <?php if (!empty($meta['salary'])): ?><li><span><?php _e('Salary','easyapply'); ?></span><strong><?php echo esc_html($meta['salary']); ?></strong></li><?php endif; ?>
                            <?php if ($types): ?><li><span><?php _e('Job Type','easyapply'); ?></span><strong><?php echo esc_html($types[0]->name); ?></strong></li><?php endif; ?>
                            <?php if (!empty($meta['deadline'])): ?><li><span><?php _e('Deadline','easyapply'); ?></span><strong><?php echo esc_html(date('Y-m-d', strtotime($meta['deadline']))); ?></strong></li><?php endif; ?>
                        </ul>
                    </div>
                </div>

                <aside class="ea-top-right">
                    <?php $content = get_post_field('post_content', $job_id); if (!empty($content)): ?>
                        <div class="ea-card"><h3 class="ea-card-title"><?php _e('About Company','easyapply'); ?></h3><div class="ea-card-body"><?php echo apply_filters('the_content', $content); ?></div></div>
                    <?php endif; ?>
                </aside>
            </section>

            <?php if (!empty($meta['requirements'])): ?>
                <section class="ea-section"><h3 class="ea-section-title"><?php _e('Requirements','easyapply'); ?></h3><div class="ea-section-body"><?php echo wpautop(esc_html($meta['requirements'])); ?></div></section>
            <?php endif; ?>

            <?php if (!empty($meta['benefits'])): ?>
                <section class="ea-section"><h3 class="ea-section-title"><?php _e('Benefits','easyapply'); ?></h3><div class="ea-section-body"><?php echo wpautop(esc_html($meta['benefits'])); ?></div></section>
            <?php endif; ?>

            <?php if ($s['show_apply_form']): ?>
                <section class="ea-section ea-apply">
                    <h3 class="ea-section-title"><?php _e('Apply for this Position','easyapply'); ?></h3>
                    <?php echo do_shortcode(sprintf('[easyapply_apply_form job_id="%d" title=""]', $job_id)); ?>
                </section>
            <?php endif; ?>
        </div>
        <?php
    }
}

