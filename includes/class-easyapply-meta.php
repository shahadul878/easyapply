<?php
/**
 * Career Meta Fields
 *
 * @package EasyApply
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * EasyApply Meta Class
 */
class EasyApply_Meta {

    /**
     * Constructor
     */
    public function __construct() {
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
        add_action('save_post', array($this, 'save_meta_boxes'));
        add_action('wp_ajax_career_get_job_meta', array($this, 'get_job_meta_ajax'));
        add_action('wp_ajax_nopriv_career_get_job_meta', array($this, 'get_job_meta_ajax'));
    }

    /**
     * Add meta boxes
     */
    public function add_meta_boxes() {
        add_meta_box(
            'easyapply_job_details',
            __('Job Details', 'easyapply'),
            array($this, 'job_details_meta_box'),
            'easyapply_job',
            'normal',
            'high'
        );

        add_meta_box(
            'easyapply_job_settings',
            __('Job Settings', 'easyapply'),
            array($this, 'job_settings_meta_box'),
            'easyapply_job',
            'side',
            'default'
        );
    }

    /**
     * Job details meta box
     */
    public function job_details_meta_box($post) {
        wp_nonce_field('easyapply_save_meta', 'easyapply_meta_nonce');

        $salary = get_post_meta($post->ID, '_easyapply_salary', true);
        $deadline = get_post_meta($post->ID, '_easyapply_deadline', true);
        $experience = get_post_meta($post->ID, '_easyapply_experience', true);
        $education = get_post_meta($post->ID, '_easyapply_education', true);
        $company = get_post_meta($post->ID, '_easyapply_company', true);
        $contact_email = get_post_meta($post->ID, '_easyapply_contact_email', true);
        $contact_phone = get_post_meta($post->ID, '_easyapply_contact_phone', true);
        $benefits = get_post_meta($post->ID, '_easyapply_benefits', true);
        $requirements = get_post_meta($post->ID, '_easyapply_requirements', true);
        $banner_image = get_post_meta($post->ID, '_easyapply_banner_image', true);
        $banner_color = get_post_meta($post->ID, '_easyapply_banner_color', true);
        $gallery_images = get_post_meta($post->ID, '_easyapply_gallery_images', true);
        if (!is_array($gallery_images)) { $gallery_images = array(); }

        ?>
        <table class="form-table">
            <tr>
                <th scope="row">
                    <label><?php _e('Banner', 'easyapply'); ?></label>
                </th>
                <td>
                    <div style="margin-bottom:8px;">
                        <input type="text" id="easyapply_banner_image" name="easyapply_banner_image" value="<?php echo esc_attr($banner_image); ?>" class="regular-text" placeholder="<?php _e('Image URL', 'easyapply'); ?>" />
                        <button type="button" class="button" id="easyapply_banner_image_button"><?php _e('Select Image', 'easyapply'); ?></button>
                    </div>
                    <div>
                        <input type="text" id="easyapply_banner_color" name="easyapply_banner_color" value="<?php echo esc_attr($banner_color); ?>" class="regular-text" />
                        <p class="description"><?php _e('Provide either a banner image or a background color. Image wins if both set.', 'easyapply'); ?></p>
                    </div>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label><?php _e('Gallery Images', 'easyapply'); ?></label>
                </th>
                <td>
                    <input type="hidden" name="easyapply_gallery_images" id="easyapply_gallery_images" value="<?php echo esc_attr(implode(',', $gallery_images)); ?>" />
                    <button type="button" class="button" id="easyapply_gallery_images_button"><?php _e('Select Images', 'easyapply'); ?></button>
                    <div id="easyapply_gallery_preview" style="margin-top:10px; display:flex; gap:10px; flex-wrap:wrap;">
                        <?php foreach ($gallery_images as $img_id): $src = wp_get_attachment_image_src($img_id, 'thumbnail'); if ($src): ?>
                            <img src="<?php echo esc_url($src[0]); ?>" width="80" height="80" style="border:1px solid #ddd; border-radius:4px; object-fit:cover;" />
                        <?php endif; endforeach; ?>
                    </div>
                    
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="easyapply_salary"><?php _e('Salary Range', 'easyapply'); ?></label>
                </th>
                <td>
                    <input type="text" id="easyapply_salary" name="easyapply_salary" value="<?php echo esc_attr($salary); ?>" class="regular-text" placeholder="<?php _e('e.g., $50,000 - $70,000', 'easyapply'); ?>" />
                    <p class="description"><?php _e('Enter the salary range for this position.', 'easyapply'); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="easyapply_deadline"><?php _e('Application Deadline', 'easyapply'); ?></label>
                </th>
                <td>
                    <input type="date" id="easyapply_deadline" name="easyapply_deadline" value="<?php echo esc_attr($deadline); ?>" class="regular-text" />
                    <p class="description"><?php _e('Set the deadline for applications.', 'easyapply'); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="easyapply_experience"><?php _e('Experience Required', 'easyapply'); ?></label>
                </th>
                <td>
                    <input type="text" id="easyapply_experience" name="easyapply_experience" value="<?php echo esc_attr($experience); ?>" class="regular-text" placeholder="<?php _e('e.g., 3-5 years', 'easyapply'); ?>" />
                    <p class="description"><?php _e('Specify the required experience level.', 'easyapply'); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="career_education"><?php _e('Education Required', 'easyapply'); ?></label>
                </th>
                <td>
                    <input type="text" id="career_education" name="career_education" value="<?php echo esc_attr($education); ?>" class="regular-text" placeholder="<?php _e('e.g., Bachelor\'s Degree', 'career-plugin'); ?>" />
                    <p class="description"><?php _e('Specify the required education level.', 'career-plugin'); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="career_company"><?php _e('Company Name', 'easyapply'); ?></label>
                </th>
                <td>
                    <input type="text" id="career_company" name="career_company" value="<?php echo esc_attr($company); ?>" class="regular-text" />
                    <p class="description"><?php _e('Enter the company name if different from site name.', 'career-plugin'); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="career_contact_email"><?php _e('Contact Email', 'easyapply'); ?></label>
                </th>
                <td>
                    <input type="email" id="career_contact_email" name="career_contact_email" value="<?php echo esc_attr($contact_email); ?>" class="regular-text" />
                    <p class="description"><?php _e('Email for job inquiries (optional).', 'career-plugin'); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="career_contact_phone"><?php _e('Contact Phone', 'easyapply'); ?></label>
                </th>
                <td>
                    <input type="tel" id="career_contact_phone" name="career_contact_phone" value="<?php echo esc_attr($contact_phone); ?>" class="regular-text" />
                    <p class="description"><?php _e('Phone number for job inquiries (optional).', 'career-plugin'); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="career_requirements"><?php _e('Job Requirements', 'easyapply'); ?></label>
                </th>
                <td>
                    <textarea id="career_requirements" name="career_requirements" rows="5" class="large-text"><?php echo esc_textarea($requirements); ?></textarea>
                    <p class="description"><?php _e('List the key requirements for this position.', 'career-plugin'); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="career_benefits"><?php _e('Benefits & Perks', 'easyapply'); ?></label>
                </th>
                <td>
                    <textarea id="career_benefits" name="career_benefits" rows="5" class="large-text"><?php echo esc_textarea($benefits); ?></textarea>
                    <p class="description"><?php _e('List the benefits and perks offered with this position.', 'career-plugin'); ?></p>
                </td>
            </tr>
        </table>
        <?php
    }

    /**
     * Job settings meta box
     */
    public function job_settings_meta_box($post) {
        $featured = get_post_meta($post->ID, '_easyapply_featured', true);
        $allow_remote = get_post_meta($post->ID, '_easyapply_allow_remote', true);
        $urgent = get_post_meta($post->ID, '_easyapply_urgent', true);
        $max_applications = get_post_meta($post->ID, '_easyapply_max_applications', true);

        ?>
        <p>
            <label>
                <input type="checkbox" name="easyapply_featured" value="1" <?php checked($featured, '1'); ?> />
                <?php _e('Featured Job', 'easyapply'); ?>
            </label>
            <br><small><?php _e('Featured jobs appear at the top of listings.', 'career-plugin'); ?></small>
        </p>
        <p>
            <label>
                <input type="checkbox" name="easyapply_allow_remote" value="1" <?php checked($allow_remote, '1'); ?> />
                <?php _e('Remote Work Allowed', 'easyapply'); ?>
            </label>
        </p>
        <p>
            <label>
                <input type="checkbox" name="easyapply_urgent" value="1" <?php checked($urgent, '1'); ?> />
                <?php _e('Urgent Hiring', 'easyapply'); ?>
            </label>
            <br><small><?php _e('Mark as urgent for quick hiring.', 'career-plugin'); ?></small>
        </p>
        <p>
            <label for="career_max_applications"><?php _e('Max Applications', 'easyapply'); ?></label>
            <input type="number" id="career_max_applications" name="easyapply_max_applications" value="<?php echo esc_attr($max_applications); ?>" min="0" class="small-text" />
            <br><small><?php _e('Leave empty for unlimited applications.', 'easyapply'); ?></small>
        </p>
        <?php
    }

    /**
     * Save meta boxes
     */
    public function save_meta_boxes($post_id) {
        // Check if nonce is valid
        if (!isset($_POST['easyapply_meta_nonce']) || !wp_verify_nonce($_POST['easyapply_meta_nonce'], 'easyapply_save_meta')) {
            return;
        }

        // Check if user has permissions
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        // Check if not an autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        // Save meta fields
        $meta_fields = array(
            'easyapply_salary',
            'easyapply_deadline',
            'easyapply_experience',
            'easyapply_education',
            'easyapply_company',
            'easyapply_contact_email',
            'easyapply_contact_phone',
            'easyapply_requirements',
            'easyapply_benefits',
            'easyapply_max_applications',
            'easyapply_banner_image',
            'easyapply_banner_color'
        );

        foreach ($meta_fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
            } else {
                delete_post_meta($post_id, '_' . $field);
            }
        }

        // Save gallery images (comma-separated IDs)
        if (isset($_POST['easyapply_gallery_images'])) {
            $ids = array_filter(array_map('absint', explode(',', $_POST['easyapply_gallery_images'])));
            update_post_meta($post_id, '_easyapply_gallery_images', $ids);
        } else {
            delete_post_meta($post_id, '_easyapply_gallery_images');
        }

        // Save checkbox fields
        $checkbox_fields = array(
            'easyapply_featured',
            'easyapply_allow_remote',
            'easyapply_urgent'
        );

        foreach ($checkbox_fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, '_' . $field, '1');
            } else {
                delete_post_meta($post_id, '_' . $field);
            }
        }
    }

    /**
     * Get job meta via Ajax
     */
    public function get_job_meta_ajax() {
        check_ajax_referer('easyapply_nonce', 'nonce');

        $job_id = intval($_POST['job_id']);
        $job = get_post($job_id);

        if (!$job || $job->post_type !== 'easyapply_job') {
            wp_die();
        }

        $meta = array(
            'salary' => get_post_meta($job_id, '_easyapply_salary', true),
            'deadline' => get_post_meta($job_id, '_easyapply_deadline', true),
            'experience' => get_post_meta($job_id, '_easyapply_experience', true),
            'education' => get_post_meta($job_id, '_easyapply_education', true),
            'company' => get_post_meta($job_id, '_easyapply_company', true),
            'contact_email' => get_post_meta($job_id, '_easyapply_contact_email', true),
            'contact_phone' => get_post_meta($job_id, '_easyapply_contact_phone', true),
            'requirements' => get_post_meta($job_id, '_easyapply_requirements', true),
            'benefits' => get_post_meta($job_id, '_easyapply_benefits', true),
            'featured' => get_post_meta($job_id, '_easyapply_featured', true),
            'allow_remote' => get_post_meta($job_id, '_easyapply_allow_remote', true),
            'urgent' => get_post_meta($job_id, '_easyapply_urgent', true),
            'max_applications' => get_post_meta($job_id, '_easyapply_max_applications', true),
        );

        wp_send_json_success($meta);
    }

    /**
     * Get job meta
     */
    public static function get_job_meta($job_id, $key = '') {
        if ($key) {
            return get_post_meta($job_id, '_easyapply_' . $key, true);
        }

        $meta = array();
        $meta_fields = array(
            'salary',
            'deadline',
            'experience',
            'education',
            'company',
            'contact_email',
            'contact_phone',
            'requirements',
            'benefits',
            'featured',
            'allow_remote',
            'urgent',
            'max_applications'
        );

        foreach ($meta_fields as $field) {
            $meta[$field] = get_post_meta($job_id, '_easyapply_' . $field, true);
        }

        return $meta;
    }
} 