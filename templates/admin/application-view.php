<?php
/**
 * Admin Application View Template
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
    <h1><?php _e('View Application', 'easyapply'); ?></h1>
    
    <div class="career-application-details">
        <h2><?php _e('Applicant Information', 'easyapply'); ?></h2>
        <table class="form-table">
            <tr>
                <th><?php _e('Name', 'easyapply'); ?></th>
                <td><?php echo esc_html($application->name); ?></td>
            </tr>
            <tr>
                <th><?php _e('Email', 'easyapply'); ?></th>
                <td><?php echo esc_html($application->email); ?></td>
            </tr>
            <tr>
                <th><?php _e('Phone', 'easyapply'); ?></th>
                <td><?php echo esc_html($application->phone); ?></td>
            </tr>
            <tr>
                <th><?php _e('Date Applied', 'easyapply'); ?></th>
                <td><?php echo career_format_date($application->date_applied); ?></td>
            </tr>
            <tr>
                <th><?php _e('Status', 'easyapply'); ?></th>
                <td>
                    <span class="career-status career-status-<?php echo esc_attr($application->status); ?>">
                        <?php echo career_get_application_status_label($application->status); ?>
                    </span>
                </td>
            </tr>
        </table>
        
        <?php if ($job): ?>
            <h2><?php _e('Job Information', 'easyapply'); ?></h2>
            <table class="form-table">
                <tr>
                    <th><?php _e('Job Title', 'easyapply'); ?></th>
                    <td><a href="<?php echo get_edit_post_link($job->ID); ?>"><?php echo esc_html($job->post_title); ?></a></td>
                </tr>
                <tr>
                    <th><?php _e('Job URL', 'easyapply'); ?></th>
                    <td><a href="<?php echo get_permalink($job->ID); ?>" target="_blank"><?php echo get_permalink($job->ID); ?></a></td>
                </tr>
            </table>
        <?php endif; ?>
        
        <?php if (!empty($application->cover_letter)): ?>
            <h2><?php _e('Cover Letter', 'easyapply'); ?></h2>
            <div class="career-cover-letter">
                <?php echo wpautop(esc_html($application->cover_letter)); ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($application->resume)): ?>
            <h2><?php _e('Resume', 'easyapply'); ?></h2>
            <p>
                <a href="<?php echo esc_url($application->resume); ?>" class="button" target="_blank">
                    <?php _e('Download Resume', 'easyapply'); ?>
                </a>
            </p>
        <?php endif; ?>
        
        <?php if (!empty($application->notes)): ?>
            <h2><?php _e('Notes', 'easyapply'); ?></h2>
            <div class="career-notes">
                <?php echo wpautop(esc_html($application->notes)); ?>
            </div>
        <?php endif; ?>
    </div>
    
    <p>
        <a href="<?php echo admin_url('admin.php?page=easyapply-applications'); ?>" class="button">
            <?php _e('← Back to Applications', 'easyapply'); ?>
        </a>
        <a href="<?php echo admin_url('admin.php?page=easyapply-applications&action=edit&id=' . $application->id); ?>" class="button button-primary">
            <?php _e('Edit Application', 'easyapply'); ?>
        </a>
    </p>
</div> 