<?php
/**
 * Admin Settings Template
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
    <h1><?php _e('EasyApply Settings', 'easyapply'); ?></h1>
    
    <form method="post" action="" class="easyapply-settings-form">
        <?php wp_nonce_field('easyapply_save_settings', 'easyapply_settings_nonce'); ?>
        
        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="notification_email"><?php _e('Notification Email', 'easyapply'); ?></label>
                </th>
                <td>
                    <input type="email" id="notification_email" name="notification_email" 
                           value="<?php echo esc_attr($settings['notification_email'] ?? get_option('admin_email')); ?>" class="regular-text">
                    <p class="description"><?php _e('Email address to receive application notifications.', 'easyapply'); ?></p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="jobs_per_page"><?php _e('Jobs Per Page', 'easyapply'); ?></label>
                </th>
                <td>
                    <input type="number" id="jobs_per_page" name="jobs_per_page" 
                           value="<?php echo esc_attr($settings['jobs_per_page'] ?? 12); ?>" min="1" max="50" class="small-text">
                    <p class="description"><?php _e('Number of jobs to display per page.', 'easyapply'); ?></p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="max_file_size"><?php _e('Max File Size (MB)', 'easyapply'); ?></label>
                </th>
                <td>
                    <input type="number" id="max_file_size" name="max_file_size" 
                           value="<?php echo esc_attr($settings['max_file_size'] ?? 5); ?>" min="1" max="10" class="small-text">
                    <p class="description"><?php _e('Maximum file size for resume uploads.', 'easyapply'); ?></p>
                </td>
            </tr>
            
            <tr>
                <th scope="row"><?php _e('Features', 'easyapply'); ?></th>
                <td>
                    <fieldset>
                        <label>
                            <input type="checkbox" name="enable_ajax_filtering" value="1" 
                                   <?php checked(($settings['enable_ajax_filtering'] ?? 1), 1); ?>>
                            <?php _e('Enable Ajax filtering', 'easyapply'); ?>
                        </label>
                        <br>
                        <label>
                            <input type="checkbox" name="enable_featured_jobs" value="1" 
                                   <?php checked(($settings['enable_featured_jobs'] ?? 1), 1); ?>>
                            <?php _e('Enable featured jobs', 'easyapply'); ?>
                        </label>
                        <br>
                        <label>
                            <input type="checkbox" name="enable_urgent_jobs" value="1" 
                                   <?php checked(($settings['enable_urgent_jobs'] ?? 1), 1); ?>>
                            <?php _e('Enable urgent jobs', 'easyapply'); ?>
                        </label>
                    </fieldset>
                </td>
            </tr>
        </table>
        
        <?php submit_button(__('Save Changes', 'easyapply')); ?>
    </form>
</div> 