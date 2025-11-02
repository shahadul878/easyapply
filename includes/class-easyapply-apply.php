<?php
/**
 * Career Application Handler
 *
 * @package EasyApply
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * EasyApply Apply Class
 */
class EasyApply_Apply {

    /**
     * Constructor
     */
    public function __construct() {
        add_action('init', array($this, 'handle_application_submission'));
        add_action('wp_ajax_career_submit_application', array($this, 'ajax_submit_application'));
        add_action('wp_ajax_nopriv_career_submit_application', array($this, 'ajax_submit_application'));
        add_action('wp_ajax_career_filter_jobs', array($this, 'ajax_filter_jobs'));
        add_action('wp_ajax_nopriv_career_filter_jobs', array($this, 'ajax_filter_jobs'));
    }

    /**
     * Handle application submission
     */
    public function handle_application_submission() {
        if (!isset($_POST['easyapply_apply_nonce']) || !wp_verify_nonce($_POST['easyapply_apply_nonce'], 'easyapply_apply_nonce')) {
            return;
        }

        if (!isset($_POST['easyapply_job_id']) || !isset($_POST['easyapply_name']) || !isset($_POST['easyapply_email'])) {
            return;
        }

        $job_id = intval($_POST['easyapply_job_id']);
        $name = sanitize_text_field($_POST['easyapply_name']);
        $email = sanitize_email($_POST['easyapply_email']);
        $phone = isset($_POST['easyapply_phone']) ? sanitize_text_field($_POST['easyapply_phone']) : '';
        $cover_letter = isset($_POST['easyapply_cover_letter']) ? sanitize_textarea_field($_POST['easyapply_cover_letter']) : '';

        // Validate job exists
        $job = get_post($job_id);
        if (!$job || $job->post_type !== 'easyapply_job') {
            wp_die(__('Invalid job posting.', 'career-plugin'));
        }

        // Check if job is still accepting applications
        $deadline = get_post_meta($job_id, '_easyapply_deadline', true);
        if ($deadline && strtotime($deadline) < time()) {
            wp_die(__('This job posting is no longer accepting applications.', 'career-plugin'));
        }

        // Check max applications
        $max_applications = get_post_meta($job_id, '_easyapply_max_applications', true);
        if ($max_applications) {
            $current_applications = $this->get_application_count($job_id);
            if ($current_applications >= intval($max_applications)) {
                wp_die(__('This job posting has reached the maximum number of applications.', 'career-plugin'));
            }
        }

        // Handle file upload
        $resume_path = '';
        if (isset($_FILES['easyapply_resume']) && $_FILES['easyapply_resume']['error'] === UPLOAD_ERR_OK) {
            $resume_path = $this->handle_file_upload($_FILES['easyapply_resume']);
            if (is_wp_error($resume_path)) {
                wp_die($resume_path->get_error_message());
            }
        } else {
            wp_die(__('Resume file is required.', 'easyapply'));
        }

        // Save application
        $application_id = $this->save_application($job_id, $name, $email, $phone, $resume_path, $cover_letter);

        if ($application_id) {
            // Send notification email
            $this->send_notification_email($application_id, $job_id, $name, $email);

            // Redirect with success message
            $redirect_url = add_query_arg('easyapply_application', 'success', get_permalink($job_id));
            wp_redirect($redirect_url);
            exit;
        } else {
            wp_die(__('Failed to submit application. Please try again.', 'career-plugin'));
        }
    }

    /**
     * Ajax submit application
     */
    public function ajax_submit_application() {
        check_ajax_referer('easyapply_nonce', 'nonce');

        $job_id = intval($_POST['job_id']);
        $name = sanitize_text_field($_POST['name']);
        $email = sanitize_email($_POST['email']);
        $phone = isset($_POST['phone']) ? sanitize_text_field($_POST['phone']) : '';
        $cover_letter = isset($_POST['cover_letter']) ? sanitize_textarea_field($_POST['cover_letter']) : '';

        // Validate required fields
        if (empty($name) || empty($email) || empty($job_id)) {
            wp_send_json_error(__('Please fill in all required fields.', 'easyapply'));
        }

        // Validate job exists
        $job = get_post($job_id);
        if (!$job || $job->post_type !== 'easyapply_job') {
            wp_send_json_error(__('Invalid job posting.', 'easyapply'));
        }

        // Handle file upload
        $resume_path = '';
        if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
            $resume_path = $this->handle_file_upload($_FILES['resume']);
            if (is_wp_error($resume_path)) {
                wp_send_json_error($resume_path->get_error_message());
            }
        } else {
            wp_send_json_error(__('Resume file is required.', 'easyapply'));
        }

        // Save application
        $application_id = $this->save_application($job_id, $name, $email, $phone, $resume_path, $cover_letter);

        if ($application_id) {
            // Send notification email
            $this->send_notification_email($application_id, $job_id, $name, $email);

            wp_send_json_success(array(
                'message' => __('Application submitted successfully!', 'easyapply'),
                'application_id' => $application_id
            ));
        } else {
            wp_send_json_error(__('Failed to submit application. Please try again.', 'easyapply'));
        }
    }

    /**
     * Ajax filter jobs
     */
    public function ajax_filter_jobs() {
        check_ajax_referer('easyapply_nonce', 'nonce');

        $category = isset($_POST['category']) ? sanitize_text_field($_POST['category']) : '';
        $location = isset($_POST['location']) ? sanitize_text_field($_POST['location']) : '';
        $type = isset($_POST['type']) ? sanitize_text_field($_POST['type']) : '';
        $page = isset($_POST['page']) ? intval($_POST['page']) : 1;

        $args = array(
            'post_type' => 'easyapply_job',
            'post_status' => 'publish',
            'posts_per_page' => 12,
            'paged' => $page,
            'meta_query' => array(),
            'tax_query' => array()
        );

        // Add taxonomy queries
        if (!empty($category)) {
            $args['tax_query'][] = array(
                'taxonomy' => 'easyapply_category',
                'field' => 'slug',
                'terms' => $category
            );
        }

        if (!empty($location)) {
            $args['tax_query'][] = array(
                'taxonomy' => 'easyapply_location',
                'field' => 'slug',
                'terms' => $location
            );
        }

        if (!empty($type)) {
            $args['tax_query'][] = array(
                'taxonomy' => 'easyapply_type',
                'field' => 'slug',
                'terms' => $type
            );
        }

        // Combine taxonomy queries
        if (count($args['tax_query']) > 1) {
            $args['tax_query']['relation'] = 'AND';
        }

        $jobs_query = new WP_Query($args);
        $jobs = array();

        if ($jobs_query->have_posts()) {
            while ($jobs_query->have_posts()) {
                $jobs_query->the_post();
                $job_id = get_the_ID();
                $meta = EasyApply_Meta::get_job_meta($job_id);
                
                $jobs[] = array(
                    'id' => $job_id,
                    'title' => get_the_title(),
                    'excerpt' => get_the_excerpt(),
                    'permalink' => get_permalink(),
                    'date' => get_the_date(),
                    'company' => $meta['company'],
                    'salary' => $meta['salary'],
                    'featured' => $meta['featured'],
                    'urgent' => $meta['urgent'],
                    'categories' => wp_get_post_terms($job_id, 'easyapply_category', array('fields' => 'names')),
                    'locations' => wp_get_post_terms($job_id, 'easyapply_location', array('fields' => 'names')),
                    'types' => wp_get_post_terms($job_id, 'easyapply_type', array('fields' => 'names'))
                );
            }
        }

        wp_reset_postdata();

        wp_send_json_success(array(
            'jobs' => $jobs,
            'total_pages' => $jobs_query->max_num_pages,
            'current_page' => $page,
            'found_posts' => $jobs_query->found_posts
        ));
    }

    /**
     * Handle file upload
     */
    private function handle_file_upload($file) {
        // Check file size (5MB limit)
        if ($file['size'] > 5 * 1024 * 1024) {
            return new WP_Error('file_too_large', __('File size must be less than 5MB.', 'easyapply'));
        }

        // Check file type
        $allowed_types = array('pdf', 'doc', 'docx');
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($file_extension, $allowed_types)) {
            return new WP_Error('invalid_file_type', __('Only PDF, DOC, and DOCX files are allowed.', 'easyapply'));
        }

        // Create upload directory
        $upload_dir = wp_upload_dir();
        $easyapply_dir = $upload_dir['basedir'] . '/easyapply-applications';
        
        if (!file_exists($easyapply_dir)) {
            wp_mkdir_p($easyapply_dir);
        }

        // Generate unique filename
        $filename = uniqid() . '_' . sanitize_file_name($file['name']);
        $filepath = $easyapply_dir . '/' . $filename;

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return $filepath;
        } else {
            return new WP_Error('upload_failed', __('Failed to upload file.', 'easyapply'));
        }
    }

    /**
     * Save application to database
     */
    private function save_application($job_id, $name, $email, $phone, $resume_path, $cover_letter) {
        global $wpdb;

        $table_name = $wpdb->prefix . 'easyapply_applications';

        $result = $wpdb->insert(
            $table_name,
            array(
                'job_id' => $job_id,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'resume' => $resume_path,
                'cover_letter' => $cover_letter,
                'status' => 'pending',
                'date_applied' => current_time('mysql')
            ),
            array('%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
        );

        if ($result) {
            return $wpdb->insert_id;
        }

        return false;
    }

    /**
     * Get application count for a job
     */
    private function get_application_count($job_id) {
        global $wpdb;

        $table_name = $wpdb->prefix . 'easyapply_applications';
        
        return $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE job_id = %d",
            $job_id
        ));
    }

    /**
     * Send notification email
     */
    private function send_notification_email($application_id, $job_id, $name, $email) {
        $job_title = get_the_title($job_id);
        $admin_email = get_option('admin_email');
        $site_name = get_bloginfo('name');

        // Email to admin
        $admin_subject = sprintf(__('New job application for: %s', 'easyapply'), $job_title);
        $admin_message = sprintf(
            __("A new application has been submitted for the position: %s\n\nApplicant Details:\nName: %s\nEmail: %s\n\nView application details in the admin panel.", 'easyapply'),
            $job_title,
            $name,
            $email
        );

        wp_mail($admin_email, $admin_subject, $admin_message);

        // Email to applicant
        $applicant_subject = sprintf(__('Application received for: %s', 'easyapply'), $job_title);
        $applicant_message = sprintf(
            __("Dear %s,\n\nThank you for your application for the position of %s at %s.\n\nWe have received your application and will review it carefully. We will contact you if your qualifications match our requirements.\n\nBest regards,\n%s", 'easyapply'),
            $name,
            $job_title,
            $site_name,
            $site_name
        );

        wp_mail($email, $applicant_subject, $applicant_message);
    }

    /**
     * Get application by ID
     */
    public static function get_application($application_id) {
        global $wpdb;

        $table_name = $wpdb->prefix . 'easyapply_applications';
        
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_name WHERE id = %d",
            $application_id
        ));
    }

    /**
     * Get applications for a job
     */
    public static function get_job_applications($job_id, $status = '') {
        global $wpdb;

        $table_name = $wpdb->prefix . 'easyapply_applications';
        
        $where_clause = "WHERE job_id = %d";
        $params = array($job_id);

        if (!empty($status)) {
            $where_clause .= " AND status = %s";
            $params[] = $status;
        }

        $where_clause .= " ORDER BY date_applied DESC";

        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_name $where_clause",
            $params
        ));
    }

    /**
     * Update application status
     */
    public static function update_application_status($application_id, $status, $notes = '') {
        global $wpdb;

        $table_name = $wpdb->prefix . 'easyapply_applications';
        
        return $wpdb->update(
            $table_name,
            array(
                'status' => $status,
                'notes' => $notes
            ),
            array('id' => $application_id),
            array('%s', '%s'),
            array('%d')
        );
    }

    /**
     * Delete application
     */
    public static function delete_application($application_id) {
        global $wpdb;

        $table_name = $wpdb->prefix . 'easyapply_applications';
        
        // Get application to delete resume file
        $application = self::get_application($application_id);
        if ($application && !empty($application->resume) && file_exists($application->resume)) {
            unlink($application->resume);
        }

        return $wpdb->delete(
            $table_name,
            array('id' => $application_id),
            array('%d')
        );
    }
} 