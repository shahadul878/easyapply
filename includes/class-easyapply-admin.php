<?php
/**
 * Career Admin Interface
 *
 * @package EasyApply
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * EasyApply Admin Class
 */
class EasyApply_Admin {

    /**
     * Constructor
     */
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));

        add_action('wp_ajax_easyapply_update_application_status', array($this, 'ajax_update_application_status'));
        add_action('wp_ajax_easyapply_delete_application', array($this, 'ajax_delete_application'));
        add_action('wp_ajax_easyapply_export_applications', array($this, 'ajax_export_applications'));
        add_filter('manage_easyapply_job_posts_columns', array($this, 'add_job_columns'));
        add_action('manage_easyapply_job_posts_custom_column', array($this, 'job_columns_content'), 10, 2);
        add_action('add_meta_boxes', array($this, 'add_job_applications_meta_box'));
    }

    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        // Main menu
        add_menu_page(
            __('EasyApply', 'easyapply'),
            __('EasyApply', 'easyapply'),
            'manage_options',
            'easyapply-dashboard',
            array($this, 'dashboard_page'),
            'dashicons-businessman',
            20
        );

        // Applications submenu
        add_submenu_page(
            'easyapply-dashboard',
            __('Applications', 'easyapply'),
            __('Applications', 'easyapply'),
            'manage_options',
            'easyapply-applications',
            array($this, 'applications_page')
        );

        // Settings submenu
        add_submenu_page(
            'easyapply-dashboard',
            __('Settings', 'easyapply'),
            __('Settings', 'easyapply'),
            'manage_options',
            'easyapply-settings',
            array($this, 'settings_page')
        );

        // Remove default submenu
        remove_submenu_page('easyapply-dashboard', 'easyapply-dashboard');
    }

    /**
     * Dashboard page
     */
    public function dashboard_page() {
        // Get statistics
        $total_jobs = wp_count_posts('easyapply_job')->publish;
        $total_applications = $this->get_total_applications();
        $pending_applications = $this->get_application_count_by_status('pending');
        $recent_applications = $this->get_recent_applications(5);

        include EASYAPPLY_PATH . 'templates/admin/dashboard.php';
    }

    /**
     * Applications page
     */
    public function applications_page() {
        $action = isset($_GET['action']) ? sanitize_text_field($_GET['action']) : 'list';
        $application_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

        switch ($action) {
            case 'view':
                if ($application_id) {
                    $this->view_application($application_id);
                }
                break;
            case 'edit':
                if ($application_id) {
                    $this->edit_application($application_id);
                }
                break;
            default:
                $this->list_applications();
                break;
        }
    }

    /**
     * Settings page
     */
    public function settings_page() {
        if (isset($_POST['submit']) && isset($_POST['easyapply_settings_nonce'])) {
            if (wp_verify_nonce($_POST['easyapply_settings_nonce'], 'easyapply_save_settings')) {
                $this->save_settings();
                echo '<div class="notice notice-success"><p>' . __('Settings saved successfully!', 'easyapply') . '</p></div>';
            } else {
                echo '<div class="notice notice-error"><p>' . __('Security check failed. Please try again.', 'easyapply') . '</p></div>';
            }
        }

        $settings = get_option('easyapply_settings', array());
        include EASYAPPLY_PATH . 'templates/admin/settings.php';
    }



    /**
     * List applications
     */
    private function list_applications() {
        $status_filter = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : '';
        $job_filter = isset($_GET['job_id']) ? intval($_GET['job_id']) : 0;
        $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';

        $applications = $this->get_applications($status_filter, $job_filter, $search);
        $jobs = get_posts(array(
            'post_type' => 'easyapply_job',
            'post_status' => 'publish',
            'numberposts' => -1
        ));

        include EASYAPPLY_PATH . 'templates/admin/applications-list.php';
    }

    /**
     * View application
     */
    private function view_application($application_id) {
        $application = EasyApply_Apply::get_application($application_id);
        if (!$application) {
            wp_die(__('Application not found.', 'easyapply'));
        }

        $job = get_post($application->job_id);
        include EASYAPPLY_PATH . 'templates/admin/application-view.php';
    }

    /**
     * Edit application
     */
    private function edit_application($application_id) {
        $application = EasyApply_Apply::get_application($application_id);
        if (!$application) {
            wp_die(__('Application not found.', 'easyapply'));
        }

        if (isset($_POST['submit'])) {
            $this->save_application($application_id);
        }

        $job = get_post($application->job_id);
        include EASYAPPLY_PATH . 'templates/admin/application-edit.php';
    }

    /**
     * Save application
     */
    private function save_application($application_id) {
        $status = sanitize_text_field($_POST['status']);
        $notes = sanitize_textarea_field($_POST['notes']);

        EasyApply_Apply::update_application_status($application_id, $status, $notes);

        wp_redirect(admin_url('admin.php?page=easyapply-applications&action=view&id=' . $application_id . '&updated=1'));
        exit;
    }

    /**
     * Save settings
     */
    private function save_settings() {
        $settings = array(
            'notification_email' => sanitize_email($_POST['notification_email']),
            'max_file_size' => intval($_POST['max_file_size']),
            'enable_ajax_filtering' => isset($_POST['enable_ajax_filtering']) ? 1 : 0,
            'jobs_per_page' => intval($_POST['jobs_per_page']),
            'enable_featured_jobs' => isset($_POST['enable_featured_jobs']) ? 1 : 0,
            'enable_urgent_jobs' => isset($_POST['enable_urgent_jobs']) ? 1 : 0,
        );

        update_option('easyapply_settings', $settings);
    }

    /**
     * Ajax update application status
     */
    public function ajax_update_application_status() {
        check_ajax_referer('career_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_die();
        }

        $application_id = intval($_POST['application_id']);
        $status = sanitize_text_field($_POST['status']);
        $notes = sanitize_textarea_field($_POST['notes']);

        $result = EasyApply_Apply::update_application_status($application_id, $status, $notes);

        if ($result) {
            wp_send_json_success(__('Application status updated successfully.', 'easyapply'));
        } else {
            wp_send_json_error(__('Failed to update application status.', 'easyapply'));
        }
    }

    /**
     * Ajax delete application
     */
    public function ajax_delete_application() {
        check_ajax_referer('career_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_die();
        }

        $application_id = intval($_POST['application_id']);

        $result = EasyApply_Apply::delete_application($application_id);

        if ($result) {
            wp_send_json_success(__('Application deleted successfully.', 'easyapply'));
        } else {
            wp_send_json_error(__('Failed to delete application.', 'easyapply'));
        }
    }

    /**
     * Ajax export applications
     */
    public function ajax_export_applications() {
        check_ajax_referer('career_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_die();
        }

        $status_filter = isset($_POST['status']) ? sanitize_text_field($_POST['status']) : '';
        $job_filter = isset($_POST['job_id']) ? intval($_POST['job_id']) : 0;

        $applications = $this->get_applications($status_filter, $job_filter);
        
        $filename = 'career-applications-' . date('Y-m-d') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // CSV headers
        fputcsv($output, array(
            'ID',
            'Job Title',
            'Applicant Name',
            'Email',
            'Phone',
            'Status',
            'Date Applied',
            'Notes'
        ));
        
        foreach ($applications as $application) {
            $job = get_post($application->job_id);
            fputcsv($output, array(
                $application->id,
                $job ? $job->post_title : 'N/A',
                $application->name,
                $application->email,
                $application->phone,
                $application->status,
                $application->date_applied,
                $application->notes
            ));
        }
        
        fclose($output);
        exit;
    }

    /**
     * Add job columns
     */
    public function add_job_columns($columns) {
        $new_columns = array();
        
        foreach ($columns as $key => $value) {
            $new_columns[$key] = $value;
            if ($key === 'title') {
                $new_columns['applications'] = __('Applications', 'easyapply');
                $new_columns['status'] = __('Status', 'easyapply');
            }
        }
        
        return $new_columns;
    }

    /**
     * Job columns content
     */
    public function job_columns_content($column, $post_id) {
        switch ($column) {
            case 'applications':
                $count = EasyApply_Apply::get_job_applications($post_id);
                echo '<a href="' . admin_url('admin.php?page=easyapply-applications&job_id=' . $post_id) . '">' . count($count) . '</a>';
                break;
            case 'status':
                $deadline = get_post_meta($post_id, '_easyapply_deadline', true);
                if ($deadline && strtotime($deadline) < time()) {
                    echo '<span class="easyapply-status-expired">' . __('Expired', 'easyapply') . '</span>';
                } else {
                    echo '<span class="easyapply-status-active">' . __('Active', 'easyapply') . '</span>';
                }
                break;
        }
    }

    /**
     * Add job applications meta box
     */
    public function add_job_applications_meta_box() {
        add_meta_box(
            'easyapply_job_applications',
            __('Job Applications', 'easyapply'),
            array($this, 'job_applications_meta_box'),
            'easyapply_job',
            'side',
            'default'
        );
    }

    /**
     * Job applications meta box
     */
    public function job_applications_meta_box($post) {
        $applications = EasyApply_Apply::get_job_applications($post->ID);
        $pending_count = count(array_filter($applications, function($app) {
            return $app->status === 'pending';
        }));

        ?>
        <div class="easyapply-applications-summary">
            <p><strong><?php _e('Total Applications:', 'easyapply'); ?></strong> <?php echo count($applications); ?></p>
            <p><strong><?php _e('Pending Review:', 'easyapply'); ?></strong> <?php echo $pending_count; ?></p>
            
            <?php if (count($applications) > 0): ?>
                <p><a href="<?php echo admin_url('admin.php?page=easyapply-applications&job_id=' . $post->ID); ?>" class="button">
                    <?php _e('View All Applications', 'easyapply'); ?>
                </a></p>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Get applications
     */
    private function get_applications($status = '', $job_id = 0, $search = '') {
        global $wpdb;

        $table_name = $wpdb->prefix . 'easyapply_applications';
        
        $where_conditions = array();
        $params = array();

        if (!empty($status)) {
            $where_conditions[] = "status = %s";
            $params[] = $status;
        }

        if ($job_id > 0) {
            $where_conditions[] = "job_id = %d";
            $params[] = $job_id;
        }

        if (!empty($search)) {
            $where_conditions[] = "(name LIKE %s OR email LIKE %s)";
            $params[] = '%' . $wpdb->esc_like($search) . '%';
            $params[] = '%' . $wpdb->esc_like($search) . '%';
        }

        $where_clause = '';
        if (!empty($where_conditions)) {
            $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
        }

        $query = "SELECT * FROM $table_name $where_clause ORDER BY date_applied DESC";
        
        if (!empty($params)) {
            $query = $wpdb->prepare($query, $params);
        }

        return $wpdb->get_results($query);
    }

    /**
     * Get total applications
     */
    private function get_total_applications() {
        global $wpdb;

        $table_name = $wpdb->prefix . 'easyapply_applications';
        
        return $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
    }

    /**
     * Get application count by status
     */
    private function get_application_count_by_status($status) {
        global $wpdb;

        $table_name = $wpdb->prefix . 'easyapply_applications';
        
        return $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE status = %s",
            $status
        ));
    }

    /**
     * Get recent applications
     */
    private function get_recent_applications($limit = 5) {
        global $wpdb;

        $table_name = $wpdb->prefix . 'easyapply_applications';
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_name ORDER BY date_applied DESC LIMIT %d",
            $limit
        ));
    }
} 