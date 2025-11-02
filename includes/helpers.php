<?php
/**
 * Career Plugin Helper Functions
 *
 * @package CareerPlugin
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get plugin settings
 */
function easyapply_get_settings($key = '') {
    $settings = get_option('easyapply_settings', array());
    
    if ($key) {
        return isset($settings[$key]) ? $settings[$key] : null;
    }
    
    return $settings;
}

/**
 * Format salary range
 */
function easyapply_format_salary($salary) {
    if (empty($salary)) {
        return '';
    }
    
    // Add currency symbol if not present
    if (!preg_match('/[\$€£¥₹]/', $salary)) {
        $currency = easyapply_get_settings('currency') ?: '$';
        $salary = $currency . $salary;
    }
    
    return $salary;
}

/**
 * Get job status
 */
function easyapply_get_job_status($job_id) {
    $deadline = get_post_meta($job_id, '_easyapply_deadline', true);
    
    if ($deadline && strtotime($deadline) < time()) {
        return 'expired';
    }
    
    return 'active';
}

/**
 * Get application status label
 */
function easyapply_get_application_status_label($status) {
    $statuses = array(
        'pending' => __('Pending Review', 'easyapply'),
        'reviewed' => __('Reviewed', 'easyapply'),
        'shortlisted' => __('Shortlisted', 'easyapply'),
        'interviewed' => __('Interviewed', 'easyapply'),
        'hired' => __('Hired', 'easyapply'),
        'rejected' => __('Rejected', 'easyapply'),
        'withdrawn' => __('Withdrawn', 'easyapply')
    );
    
    return isset($statuses[$status]) ? $statuses[$status] : $status;
}

/**
 * Get application status class
 */
function easyapply_get_application_status_class($status) {
    $classes = array(
        'pending' => 'easyapply-status-pending',
        'reviewed' => 'easyapply-status-reviewed',
        'shortlisted' => 'easyapply-status-shortlisted',
        'interviewed' => 'easyapply-status-interviewed',
        'hired' => 'easyapply-status-hired',
        'rejected' => 'easyapply-status-rejected',
        'withdrawn' => 'easyapply-status-withdrawn'
    );
    
    return isset($classes[$status]) ? $classes[$status] : 'easyapply-status-default';
}

/**
 * Format file size
 */
function easyapply_format_file_size($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}

/**
 * Get file extension
 */
function easyapply_get_file_extension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

/**
 * Check if file type is allowed
 */
function easyapply_is_allowed_file_type($filename) {
    $allowed_types = array('pdf', 'doc', 'docx');
    $extension = easyapply_get_file_extension($filename);
    
    return in_array($extension, $allowed_types);
}

/**
 * Get job categories
 */
function easyapply_get_job_categories() {
    return get_terms(array(
        'taxonomy' => 'easyapply_category',
        'hide_empty' => true,
    ));
}

/**
 * Get job locations
 */
function easyapply_get_job_locations() {
    return get_terms(array(
        'taxonomy' => 'easyapply_location',
        'hide_empty' => true,
    ));
}

/**
 * Get job types
 */
function easyapply_get_job_types() {
    return get_terms(array(
        'taxonomy' => 'easyapply_type',
        'hide_empty' => true,
    ));
}

/**
 * Get featured jobs
 */
function easyapply_get_featured_jobs($limit = 5) {
    return get_posts(array(
        'post_type' => 'easyapply_job',
        'post_status' => 'publish',
        'posts_per_page' => $limit,
        'meta_query' => array(
            array(
                'key' => '_easyapply_featured',
                'value' => '1',
                'compare' => '='
            )
        )
    ));
}

/**
 * Get urgent jobs
 */
function easyapply_get_urgent_jobs($limit = 5) {
    return get_posts(array(
        'post_type' => 'easyapply_job',
        'post_status' => 'publish',
        'posts_per_page' => $limit,
        'meta_query' => array(
            array(
                'key' => '_easyapply_urgent',
                'value' => '1',
                'compare' => '='
            )
        )
    ));
}

/**
 * Get recent jobs
 */
function easyapply_get_recent_jobs($limit = 5) {
    return get_posts(array(
        'post_type' => 'easyapply_job',
        'post_status' => 'publish',
        'posts_per_page' => $limit,
        'orderby' => 'date',
        'order' => 'DESC'
    ));
}

/**
 * Get job count by status
 */
function easyapply_get_job_count_by_status($status = 'publish') {
    return wp_count_posts('easyapply_job')->$status;
}

/**
 * Get application count by status
 */
function easyapply_get_application_count_by_status($status) {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'easyapply_applications';
    
    return $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM $table_name WHERE status = %s",
        $status
    ));
}

/**
 * Get total applications
 */
function easyapply_get_total_applications() {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'easyapply_applications';
    
    return $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
}

/**
 * Format date
 */
function easyapply_format_date($date, $format = 'F j, Y') {
    return date($format, strtotime($date));
}

/**
 * Get time ago
 */
function easyapply_time_ago($date) {
    $time = strtotime($date);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) {
        return __('Just now', 'easyapply');
    } elseif ($diff < 3600) {
        $minutes = floor($diff / 60);
        return sprintf(_n('%d minute ago', '%d minutes ago', $minutes, 'easyapply'), $minutes);
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return sprintf(_n('%d hour ago', '%d hours ago', $hours, 'easyapply'), $hours);
    } elseif ($diff < 2592000) {
        $days = floor($diff / 86400);
        return sprintf(_n('%d day ago', '%d days ago', $days, 'easyapply'), $days);
    } elseif ($diff < 31536000) {
        $months = floor($diff / 2592000);
        return sprintf(_n('%d month ago', '%d months ago', $months, 'easyapply'), $months);
    } else {
        $years = floor($diff / 31536000);
        return sprintf(_n('%d year ago', '%d years ago', $years, 'easyapply'), $years);
    }
}

/**
 * Sanitize phone number
 */
function easyapply_sanitize_phone($phone) {
    // Remove all non-numeric characters except +, -, (, ), and space
    $phone = preg_replace('/[^0-9+\-\(\)\s]/', '', $phone);
    
    return trim($phone);
}

/**
 * Validate email
 */
function easyapply_validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Send email
 */
function easyapply_send_email($to, $subject, $message, $headers = array()) {
    $default_headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . get_bloginfo('name') . ' <' . get_option('admin_email') . '>'
    );
    
    $headers = array_merge($default_headers, $headers);
    
    return wp_mail($to, $subject, $message, $headers);
}

/**
 * Get email template
 */
function easyapply_get_email_template($template_name, $data = array()) {
    $template_path = EASYAPPLY_PATH . 'templates/emails/' . $template_name . '.php';
    
    if (file_exists($template_path)) {
        ob_start();
        extract($data);
        include $template_path;
        return ob_get_clean();
    }
    
    return '';
}

/**
 * Log activity
 */
function easyapply_log_activity($action, $data = array()) {
    $log_entry = array(
        'action' => $action,
        'data' => $data,
        'timestamp' => current_time('mysql'),
        'user_id' => get_current_user_id(),
        'ip' => $_SERVER['REMOTE_ADDR'] ?? ''
    );
    
    $logs = get_option('easyapply_activity_logs', array());
    $logs[] = $log_entry;
    
    // Keep only last 1000 entries
    if (count($logs) > 1000) {
        $logs = array_slice($logs, -1000);
    }
    
    update_option('easyapply_activity_logs', $logs);
}

/**
 * Get activity logs
 */
function easyapply_get_activity_logs($limit = 50) {
    $logs = get_option('easyapply_activity_logs', array());
    
    return array_slice(array_reverse($logs), 0, $limit);
}

/**
 * Clear activity logs
 */
function easyapply_clear_activity_logs() {
    delete_option('easyapply_activity_logs');
}

/**
 * Check if user can manage careers
 */
function easyapply_user_can_manage() {
    return current_user_can('manage_options') || current_user_can('edit_posts');
}

/**
 * Get plugin version
 */
function easyapply_get_version() {
    return EASYAPPLY_VERSION;
}

/**
 * Get plugin URL
 */
function easyapply_get_url($path = '') {
    return EASYAPPLY_URL . $path;
}

/**
 * Get plugin path
 */
function easyapply_get_path($path = '') {
    return EASYAPPLY_PATH . $path;
}

/**
 * Debug function
 */
function easyapply_debug($data) {
    if (WP_DEBUG) {
        error_log(print_r($data, true));
    }
}

/**
 * Get job permalink
 */
function easyapply_get_job_permalink($job_id) {
    return get_permalink($job_id);
}

/**
 * Get job title
 */
function easyapply_get_job_title($job_id) {
    return get_the_title($job_id);
}

/**
 * Get job excerpt
 */
function easyapply_get_job_excerpt($job_id, $length = 20) {
    $excerpt = get_the_excerpt($job_id);
    
    if (empty($excerpt)) {
        $content = get_post_field('post_content', $job_id);
        $excerpt = wp_trim_words($content, $length);
    }
    
    return $excerpt;
}

/**
 * Check if job is featured
 */
function easyapply_is_job_featured($job_id) {
    return get_post_meta($job_id, '_easyapply_featured', true) === '1';
}

/**
 * Check if job is urgent
 */
function easyapply_is_job_urgent($job_id) {
    return get_post_meta($job_id, '_easyapply_urgent', true) === '1';
}

/**
 * Check if job allows remote work
 */
function easyapply_job_allows_remote($job_id) {
    return get_post_meta($job_id, '_easyapply_allow_remote', true) === '1';
}

/**
 * Get job deadline
 */
function easyapply_get_job_deadline($job_id) {
    return get_post_meta($job_id, '_easyapply_deadline', true);
}

/**
 * Check if job deadline has passed
 */
function easyapply_is_job_deadline_passed($job_id) {
    $deadline = easyapply_get_job_deadline($job_id);
    
    if (empty($deadline)) {
        return false;
    }
    
    return strtotime($deadline) < time();
}

/**
 * Get job salary
 */
function easyapply_get_job_salary($job_id) {
    return get_post_meta($job_id, '_easyapply_salary', true);
}

/**
 * Get job company
 */
function easyapply_get_job_company($job_id) {
    return get_post_meta($job_id, '_easyapply_company', true);
}

/**
 * Get job experience requirement
 */
function easyapply_get_job_experience($job_id) {
    return get_post_meta($job_id, '_easyapply_experience', true);
}

/**
 * Get job education requirement
 */
function easyapply_get_job_education($job_id) {
    return get_post_meta($job_id, '_easyapply_education', true);
}

/**
 * Get job requirements
 */
function easyapply_get_job_requirements($job_id) {
    return get_post_meta($job_id, '_easyapply_requirements', true);
}

/**
 * Get job benefits
 */
function easyapply_get_job_benefits($job_id) {
    return get_post_meta($job_id, '_easyapply_benefits', true);
} 