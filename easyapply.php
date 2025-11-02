<?php
/**
 * Plugin Name: EasyApply
 * Plugin URI: https://yourwebsite.com/easyapply
 * Description: A comprehensive job board plugin for WordPress with modern UI, Ajax filtering, and application management.
 * Version: 1.0.0
 * Author: H M Shahadul Islam
 * Author URI: https://github.com/shahadul878
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: easyapply
 * Domain Path: /languages
 * Requires at least: 5.0
 * Tested up to: 6.4
 * Requires PHP: 7.4
 * Network: false
 *
 * @package EasyApply
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('EASYAPPLY_VERSION', '1.0.0');
define('EASYAPPLY_FILE', __FILE__);
define('EASYAPPLY_PATH', plugin_dir_path(__FILE__));
define('EASYAPPLY_URL', plugin_dir_url(__FILE__));
define('EASYAPPLY_BASENAME', plugin_basename(__FILE__));

/**
 * Main EasyApply Plugin Class
 */
final class EasyApply_Plugin {

    /**
     * Plugin instance
     *
     * @var EasyApply_Plugin
     */
    private static $instance = null;

    /**
     * Plugin loader instance
     *
     * @var EasyApply_Loader
     */
    public $loader;

    /**
     * Get plugin instance
     *
     * @return EasyApply_Plugin
     */
    public static function instance() {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->init_hooks();
    }

    /**
     * Initialize hooks
     */
    private function init_hooks() {
        add_action('plugins_loaded', array($this, 'init'), 0);
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }

    /**
     * Initialize plugin
     */
    public function init() {
        // Check if WordPress is loaded
        if (!function_exists('add_action')) {
            return;
        }

        // Load text domain
        load_plugin_textdomain('easyapply', false, dirname(EASYAPPLY_BASENAME) . '/languages');

        // Include required files
        $this->includes();

        // Initialize loader
        $this->loader = new EasyApply_Loader();

        // Initialize plugin
        $this->loader->init();
    }

    /**
     * Include required files
     */
    private function includes() {
        // Core files
        require_once EASYAPPLY_PATH . 'includes/class-easyapply-loader.php';
        require_once EASYAPPLY_PATH . 'includes/class-easyapply-cpt.php';
        require_once EASYAPPLY_PATH . 'includes/class-easyapply-meta.php';
        require_once EASYAPPLY_PATH . 'includes/class-easyapply-shortcodes.php';
        require_once EASYAPPLY_PATH . 'includes/class-easyapply-apply.php';
        require_once EASYAPPLY_PATH . 'includes/class-easyapply-admin.php';
        require_once EASYAPPLY_PATH . 'includes/helpers.php';

        // Pro features (if available)
        if (file_exists(EASYAPPLY_PATH . 'includes/class-easyapply-pro.php')) {
            require_once EASYAPPLY_PATH . 'includes/class-easyapply-pro.php';
        }

        // Elementor integration (loads only when Elementor is active)
        if (file_exists(EASYAPPLY_PATH . 'includes/integrations/class-easyapply-elementor.php')) {
            require_once EASYAPPLY_PATH . 'includes/integrations/class-easyapply-elementor.php';
        }
    }

    /**
     * Plugin activation
     */
    public function activate() {
        // Create custom tables
        $this->create_tables();

        // Flush rewrite rules
        flush_rewrite_rules();

        // Set activation flag
        add_option('easyapply_activated', true);
    }

    /**
     * Plugin deactivation
     */
    public function deactivate() {
        // Flush rewrite rules
        flush_rewrite_rules();

        // Remove activation flag
        delete_option('easyapply_activated');
    }

    /**
     * Create custom database tables
     */
    private function create_tables() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        // Applications table
        $table_name = $wpdb->prefix . 'easyapply_applications';
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            job_id bigint(20) unsigned NOT NULL,
            name varchar(200) NOT NULL,
            email varchar(200) NOT NULL,
            phone varchar(50) DEFAULT NULL,
            resume varchar(255) DEFAULT NULL,
            cover_letter text DEFAULT NULL,
            status varchar(50) DEFAULT 'pending',
            notes text DEFAULT NULL,
            date_applied datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY job_id (job_id),
            KEY status (status),
            KEY date_applied (date_applied)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
}

/**
 * Get plugin instance
 *
 * @return EasyApply_Plugin
 */
function easyapply() {
    return EasyApply_Plugin::instance();
}

// Initialize plugin
easyapply(); 