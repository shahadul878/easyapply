<?php

use Elementor\Core\DynamicTags\Tag;

if (!defined('ABSPATH')) { exit; }

class EasyApply_Elementor_Tag_Current_Job_ID extends Tag {
    public function get_name() { return 'ea_current_job_id'; }
    public function get_title() { return __('Current Job ID', 'easyapply'); }
    public function get_group() { return 'post'; }
    public function get_categories() { return [ \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY ]; }

    protected function register_controls() {}

    public function render() {
        $id = get_the_ID();
        if (get_post_type($id) !== 'easyapply_job') {
            $id = 0;
        }
        echo esc_html($id);
    }
}

