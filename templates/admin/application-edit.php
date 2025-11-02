<?php
/**
 * Admin Application Edit Template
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
    <h1><?php _e('Edit Application', 'easyapply'); ?></h1>
    
    <form method="post" class="career-application-edit-form">
        <?php wp_nonce_field('easyapply_edit_application', 'easyapply_edit_nonce'); ?>
        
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
                <th>
                    <label for="status"><?php _e('Status', 'easyapply'); ?></label>
                </th>
                <td>
                    <select name="status" id="status">
                        <option value="pending" <?php selected($application->status, 'pending'); ?>>
                            <?php _e('Pending Review', 'easyapply'); ?>
                        </option>
                        <option value="reviewed" <?php selected($application->status, 'reviewed'); ?>>
                            <?php _e('Reviewed', 'easyapply'); ?>
                        </option>
                        <option value="shortlisted" <?php selected($application->status, 'shortlisted'); ?>>
                            <?php _e('Shortlisted', 'easyapply'); ?>
                        </option>
                        <option value="interviewed" <?php selected($application->status, 'interviewed'); ?>>
                            <?php _e('Interviewed', 'easyapply'); ?>
                        </option>
                        <option value="hired" <?php selected($application->status, 'hired'); ?>>
                            <?php _e('Hired', 'easyapply'); ?>
                        </option>
                        <option value="rejected" <?php selected($application->status, 'rejected'); ?>>
                            <?php _e('Rejected', 'easyapply'); ?>
                        </option>
                        <option value="withdrawn" <?php selected($application->status, 'withdrawn'); ?>>
                            <?php _e('Withdrawn', 'easyapply'); ?>
                        </option>
                    </select>
                </td>
            </tr>
            <tr>
                <th>
                    <label for="notes"><?php _e('Notes', 'easyapply'); ?></label>
                </th>
                <td>
                    <textarea name="notes" id="notes" rows="5" class="large-text"><?php echo esc_textarea($application->notes); ?></textarea>
                    <p class="description"><?php _e('Add any notes about this application.', 'easyapply'); ?></p>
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
        
        <p class="submit">
            <input type="submit" name="submit" id="submit" class="button button-primary" value="<?php _e('Update Application', 'easyapply'); ?>">
            <a href="<?php echo admin_url('admin.php?page=easyapply-applications'); ?>" class="button">
                <?php _e('Cancel', 'easyapply'); ?>
            </a>
        </p>
    </form>
</div> 