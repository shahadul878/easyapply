<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if (!defined('ABSPATH')) { exit; }

abstract class EasyApply_Elementor_Widget_Base extends Widget_Base {
    public function get_categories() { return ['easyapply']; }
}

