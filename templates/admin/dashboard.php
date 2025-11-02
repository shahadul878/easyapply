<?php
/**
 * Admin Dashboard Template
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
    <h1><?php _e('EasyApply Dashboard', 'easyapply'); ?></h1>
    
    <!-- Statistics Cards -->
    <div class="career-dashboard-stats">
        <div class="career-stat-card">
            <div class="career-stat-number"><?php echo number_format($total_jobs); ?></div>
            <div class="career-stat-label"><?php _e('Total Jobs', 'easyapply'); ?></div>
        </div>
        
        <div class="career-stat-card">
            <div class="career-stat-number"><?php echo number_format($total_applications); ?></div>
            <div class="career-stat-label"><?php _e('Total Applications', 'easyapply'); ?></div>
        </div>
        
        <div class="career-stat-card">
            <div class="career-stat-number"><?php echo number_format($pending_applications); ?></div>
            <div class="career-stat-label"><?php _e('Pending Review', 'easyapply'); ?></div>
        </div>
        
        <div class="career-stat-card">
            <div class="career-stat-number"><?php echo number_format(career_get_job_count_by_status('draft')); ?></div>
            <div class="career-stat-label"><?php _e('Draft Jobs', 'easyapply'); ?></div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="career-quick-actions">
        <h2><?php _e('Quick Actions', 'easyapply'); ?></h2>
        <div class="career-action-buttons">
            <a href="<?php echo admin_url('post-new.php?post_type=career_job'); ?>" class="button button-primary">
                <?php _e('Add New Job', 'easyapply'); ?>
            </a>
            <a href="<?php echo admin_url('admin.php?page=career-applications'); ?>" class="button">
                <?php _e('View Applications', 'easyapply'); ?>
            </a>
            <a href="<?php echo admin_url('admin.php?page=career-settings'); ?>" class="button">
                <?php _e('Settings', 'easyapply'); ?>
            </a>
        </div>
    </div>

    <!-- Recent Applications -->
    <?php if ($recent_applications): ?>
        <div class="career-recent-applications">
            <h2><?php _e('Recent Applications', 'easyapply'); ?></h2>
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
                    <?php foreach ($recent_applications as $application): ?>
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
                                    <a href="<?php echo admin_url('admin.php?page=career-applications&action=view&id=' . $application->id); ?>" class="career-btn-small career-btn-view">
                                        <?php _e('View', 'easyapply'); ?>
                                    </a>
                                    <a href="<?php echo admin_url('admin.php?page=career-applications&action=edit&id=' . $application->id); ?>" class="career-btn-small career-btn-edit">
                                        <?php _e('Edit', 'easyapply'); ?>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <p class="career-view-all">
                <a href="<?php echo admin_url('admin.php?page=career-applications'); ?>" class="button">
                    <?php _e('View All Applications', 'easyapply'); ?>
                </a>
            </p>
        </div>
    <?php endif; ?>

    <!-- Recent Jobs -->
    <?php
    $recent_jobs = get_posts(array(
        'post_type' => 'career_job',
        'post_status' => 'publish',
        'posts_per_page' => 5,
        'orderby' => 'date',
        'order' => 'DESC'
    ));
    
    if ($recent_jobs): ?>
        <div class="career-recent-jobs">
            <h2><?php _e('Recent Job Postings', 'easyapply'); ?></h2>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php _e('Job Title', 'easyapply'); ?></th>
                        <th><?php _e('Applications', 'easyapply'); ?></th>
                        <th><?php _e('Status', 'easyapply'); ?></th>
                        <th><?php _e('Date Posted', 'easyapply'); ?></th>
                        <th><?php _e('Actions', 'easyapply'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_jobs as $job): ?>
                        <?php
                        $applications = EasyApply_Apply::get_job_applications($job->ID);
                        $job_status = career_get_job_status($job->ID);
                        ?>
                        <tr>
                            <td>
                                <strong><a href="<?php echo get_edit_post_link($job->ID); ?>"><?php echo esc_html($job->post_title); ?></a></strong>
                            </td>
                            <td>
                                <a href="<?php echo admin_url('admin.php?page=career-applications&job_id=' . $job->ID); ?>">
                                    <?php echo count($applications); ?> <?php _e('applications', 'easyapply'); ?>
                                </a>
                            </td>
                            <td>
                                <?php if ($job_status === 'expired'): ?>
                                    <span class="career-status career-status-expired"><?php _e('Expired', 'easyapply'); ?></span>
                                <?php else: ?>
                                    <span class="career-status career-status-active"><?php _e('Active', 'easyapply'); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php echo get_the_date('', $job->ID); ?>
                            </td>
                            <td>
                                <div class="career-actions">
                                    <a href="<?php echo get_permalink($job->ID); ?>" class="career-btn-small career-btn-view" target="_blank">
                                        <?php _e('View', 'easyapply'); ?>
                                    </a>
                                    <a href="<?php echo get_edit_post_link($job->ID); ?>" class="career-btn-small career-btn-edit">
                                        <?php _e('Edit', 'easyapply'); ?>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<style>
.career-quick-actions {
    background: white;
    border: 1px solid #e1e1e1;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
}

.career-action-buttons {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.career-recent-applications,
.career-recent-jobs {
    background: white;
    border: 1px solid #e1e1e1;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
}

.career-view-all {
    margin-top: 16px;
    text-align: center;
}

.career-status-expired {
    background: #f8d7da;
    color: #721c24;
}

.career-status-active {
    background: #d4edda;
    color: #155724;
}
</style> 