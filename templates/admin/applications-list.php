<?php
/**
 * Admin Applications List Template
 *
 * @package EasyApply
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1><?php _e('Applications', 'easyapply'); ?></h1>
    
    <?php if (empty($applications)): ?>
        <div class="notice notice-info">
            <p><?php _e('No applications found.', 'easyapply'); ?></p>
        </div>
    <?php else: ?>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th><?php _e('Applicant', 'easyapply'); ?></th>
                    <th><?php _e('Job', 'easyapply'); ?></th>
                    <th><?php _e('Status', 'easyapply'); ?></th>
                    <th><?php _e('Date Applied', 'easyapply'); ?></th>
                    <th><?php _e('Actions', 'easyapply'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($applications as $application): ?>
                    <?php
                    $job = get_post($application->job_id);
                    $status_class = career_get_application_status_class($application->status);
                    $status_label = career_get_application_status_label($application->status);
                    ?>
                    <tr>
                        <td>
                            <strong><?php echo esc_html($application->name); ?></strong><br>
                            <small><?php echo esc_html($application->email); ?></small>
                        </td>
                        <td>
                            <?php if ($job): ?>
                                <a href="<?php echo get_edit_post_link($job->ID); ?>">
                                    <?php echo esc_html($job->post_title); ?>
                                </a>
                            <?php else: ?>
                                <em><?php _e('Job deleted', 'easyapply'); ?></em>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="career-status <?php echo esc_attr($status_class); ?>">
                                <?php echo esc_html($status_label); ?>
                            </span>
                        </td>
                        <td>
                            <?php echo career_format_date($application->date_applied); ?>
                        </td>
                        <td>
                            <div class="career-actions">
                                <a href="<?php echo admin_url('admin.php?page=easyapply-applications&action=view&id=' . $application->id); ?>" class="career-btn-small career-btn-view">
                                    <?php _e('View', 'easyapply'); ?>
                                </a>
                                <a href="<?php echo admin_url('admin.php?page=easyapply-applications&action=edit&id=' . $application->id); ?>" class="career-btn-small career-btn-edit">
                                    <?php _e('Edit', 'easyapply'); ?>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div> 