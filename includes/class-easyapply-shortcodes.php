<?php
/**
 * Career Shortcodes
 *
 * @package EasyApply
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * EasyApply Shortcodes Class
 */
class EasyApply_Shortcodes {

    /**
     * Constructor
     */
    public function __construct() {
        add_shortcode('easyapply_jobs', array($this, 'jobs_listing_shortcode'));
        add_shortcode('easyapply_job', array($this, 'single_job_shortcode'));
        add_shortcode('easyapply_apply_form', array($this, 'apply_form_shortcode'));
        add_shortcode('easyapply_job_count', array($this, 'job_count_shortcode'));
    }

    /**
     * Jobs listing shortcode
     */
    public function jobs_listing_shortcode($atts) {
        $atts = shortcode_atts(array(
            'posts_per_page' => 12,
            'category' => '',
            'location' => '',
            'type' => '',
            'featured' => 'false',
            'urgent' => 'false',
            'orderby' => 'date',
            'order' => 'DESC',
            'show_filters' => 'true',
            // layout: grid|list — list renders the modern row style
            'layout' => 'list',
            'columns' => 3,
            'button_text' => __('View Details', 'easyapply')
        ), $atts, 'easyapply_jobs');

        // Build query args
        $args = array(
            'post_type' => 'easyapply_job',
            'post_status' => 'publish',
            'posts_per_page' => intval($atts['posts_per_page']),
            'orderby' => $atts['orderby'],
            'order' => $atts['order'],
            'meta_query' => array(),
            'tax_query' => array()
        );

        // Add meta queries
        if ($atts['featured'] === 'true') {
            $args['meta_query'][] = array(
                'key' => '_easyapply_featured',
                'value' => '1',
                'compare' => '='
            );
        }

        if ($atts['urgent'] === 'true') {
            $args['meta_query'][] = array(
                'key' => '_easyapply_urgent',
                'value' => '1',
                'compare' => '='
            );
        }

        // Add taxonomy queries
        if (!empty($atts['category'])) {
            $args['tax_query'][] = array(
                'taxonomy' => 'easyapply_category',
                'field' => 'slug',
                'terms' => explode(',', $atts['category'])
            );
        }

        if (!empty($atts['location'])) {
            $args['tax_query'][] = array(
                'taxonomy' => 'easyapply_location',
                'field' => 'slug',
                'terms' => explode(',', $atts['location'])
            );
        }

        if (!empty($atts['type'])) {
            $args['tax_query'][] = array(
                'taxonomy' => 'easyapply_type',
                'field' => 'slug',
                'terms' => explode(',', $atts['type'])
            );
        }

        // Combine taxonomy queries
        if (count($args['tax_query']) > 1) {
            $args['tax_query']['relation'] = 'AND';
        }

        $jobs_query = new WP_Query($args);

        ob_start();

        if ($jobs_query->have_posts()) {
            // Include filters if enabled
            if ($atts['show_filters'] === 'true') {
                $this->render_filters();
            }

            if ($atts['layout'] === 'list') {
                echo '<div class="ea-job-list">';
            } else {
                echo '<div class="career-jobs-listing career-layout-' . esc_attr($atts['layout']) . '">';
            }
            
            while ($jobs_query->have_posts()) {
                $jobs_query->the_post();
                if ($atts['layout'] === 'list') {
                    $this->render_job_row(get_the_ID(), $atts);
                } else {
                    $this->render_job_card(get_the_ID(), $atts);
                }
            }

            echo '</div>';

            // Pagination
            if ($jobs_query->max_num_pages > 1) {
                echo '<div class="career-pagination">';
                echo paginate_links(array(
                    'total' => $jobs_query->max_num_pages,
                    'current' => max(1, get_query_var('paged')),
                    'prev_text' => __('&laquo; Previous', 'career-plugin'),
                    'next_text' => __('Next &raquo;', 'career-plugin'),
                ));
                echo '</div>';
            }
        } else {
            echo '<div class="career-no-jobs">';
            echo '<p>' . __('No jobs found matching your criteria.', 'career-plugin') . '</p>';
            echo '</div>';
        }

        wp_reset_postdata();

        return ob_get_clean();
    }

    /**
     * Single job shortcode
     */
    public function single_job_shortcode($atts) {
        $atts = shortcode_atts(array(
            'id' => 0,
            'show_apply_form' => 'true'
        ), $atts, 'easyapply_job');

        $job_id = intval($atts['id']);

        if (!$job_id) {
            return '<p>' . __('Job ID is required.', 'career-plugin') . '</p>';
        }

        $job = get_post($job_id);

        if (!$job || $job->post_type !== 'easyapply_job') {
            return '<p>' . __('Job not found.', 'career-plugin') . '</p>';
        }

        ob_start();

        $this->render_single_job($job_id, $atts['show_apply_form'] === 'true');

        return ob_get_clean();
    }

    /**
     * Apply form shortcode
     */
    public function apply_form_shortcode($atts) {
        $atts = shortcode_atts(array(
            'job_id' => 0,
            'title' => __('Apply for this Position', 'career-plugin')
        ), $atts, 'easyapply_apply_form');

        $job_id = intval($atts['job_id']);

        if (!$job_id) {
            return '<p>' . __('Job ID is required.', 'career-plugin') . '</p>';
        }

        ob_start();

        $this->render_apply_form($job_id, $atts['title']);

        return ob_get_clean();
    }

    /**
     * Job count shortcode
     */
    public function job_count_shortcode($atts) {
        $atts = shortcode_atts(array(
            'category' => '',
            'location' => '',
            'type' => '',
            'featured' => 'false',
            'urgent' => 'false'
        ), $atts, 'easyapply_job_count');

        $args = array(
            'post_type' => 'easyapply_job',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'fields' => 'ids'
        );

        // Add meta queries
        if ($atts['featured'] === 'true') {
            $args['meta_query'][] = array(
                'key' => '_career_featured',
                'value' => '1',
                'compare' => '='
            );
        }

        if ($atts['urgent'] === 'true') {
            $args['meta_query'][] = array(
                'key' => '_career_urgent',
                'value' => '1',
                'compare' => '='
            );
        }

        // Add taxonomy queries
        if (!empty($atts['category'])) {
            $args['tax_query'][] = array(
                'taxonomy' => 'career_category',
                'field' => 'slug',
                'terms' => explode(',', $atts['category'])
            );
        }

        if (!empty($atts['location'])) {
            $args['tax_query'][] = array(
                'taxonomy' => 'career_location',
                'field' => 'slug',
                'terms' => explode(',', $atts['location'])
            );
        }

        if (!empty($atts['type'])) {
            $args['tax_query'][] = array(
                'taxonomy' => 'career_type',
                'field' => 'slug',
                'terms' => explode(',', $atts['type'])
            );
        }

        $jobs_query = new WP_Query($args);
        $count = $jobs_query->found_posts;

        wp_reset_postdata();

        return $count;
    }

    /**
     * Render job card
     */
    private function render_job_card($job_id, $atts = array()) {
        $meta = EasyApply_Meta::get_job_meta($job_id);
        $categories = get_the_terms($job_id, 'easyapply_category');
        $locations = get_the_terms($job_id, 'easyapply_location');
        $types = get_the_terms($job_id, 'easyapply_type');

        $card_class = 'career-job-card';
        if ($meta['featured']) {
            $card_class .= ' career-featured';
        }
        if ($meta['urgent']) {
            $card_class .= ' career-urgent';
        }

        ?>
        <div class="<?php echo esc_attr($card_class); ?>">
            <div class="career-job-header">
                <h3 class="career-job-title">
                    <a href="<?php echo get_permalink($job_id); ?>"><?php echo get_the_title($job_id); ?></a>
                </h3>
                <?php if ($meta['featured']): ?>
                    <span class="career-badge career-featured-badge"><?php _e('Featured', 'career-plugin'); ?></span>
                <?php endif; ?>
                <?php if ($meta['urgent']): ?>
                    <span class="career-badge career-urgent-badge"><?php _e('Urgent', 'career-plugin'); ?></span>
                <?php endif; ?>
            </div>

            <div class="career-job-meta">
                <?php if ($meta['company']): ?>
                    <div class="career-job-company"><?php echo esc_html($meta['company']); ?></div>
                <?php endif; ?>
                
                <?php if ($locations): ?>
                    <div class="career-job-location">
                        <i class="career-icon-location"></i>
                        <?php echo esc_html($locations[0]->name); ?>
                    </div>
                <?php endif; ?>

                <?php if ($types): ?>
                    <div class="career-job-type">
                        <i class="career-icon-type"></i>
                        <?php echo esc_html($types[0]->name); ?>
                    </div>
                <?php endif; ?>

                <?php if ($meta['salary']): ?>
                    <div class="career-job-salary">
                        <i class="career-icon-salary"></i>
                        <?php echo esc_html($meta['salary']); ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="career-job-excerpt">
                <?php echo wp_trim_words(get_the_excerpt($job_id), 20); ?>
            </div>

            <div class="career-job-footer">
                <a href="<?php echo get_permalink($job_id); ?>" class="career-btn career-btn-primary">
                    <?php _e('View Details', 'career-plugin'); ?>
                </a>
                <span class="career-job-date"><?php echo get_the_date('', $job_id); ?></span>
            </div>
        </div>
        <?php
    }

    /**
     * Render row-style job card (for Elementor/shortcode list)
     */
    private function render_job_row($job_id, $atts = array()) {
        $meta = EasyApply_Meta::get_job_meta($job_id);
        $types = get_the_terms($job_id, 'easyapply_type');
        ?>
        <div class="ea-card-row">
            <div class="ea-left">
                <h3 class="ea-card-title"><a href="<?php echo get_permalink($job_id); ?>"><?php echo get_the_title($job_id); ?></a></h3>
                <div class="ea-meta-inline">
                    <span><?php _e('Job Type', 'easyapply'); ?>: <?php echo $types ? esc_html($types[0]->name) : __('N/A','easyapply'); ?></span>
                    <span class="ea-dot"></span>
                    <span><?php _e('Vacancy', 'easyapply'); ?>: <?php echo isset($meta['vacancy']) ? esc_html($meta['vacancy']) : '1'; ?></span>
                    <span class="ea-dot"></span>
                    <span><?php _e('Deadline', 'easyapply'); ?>: <?php echo !empty($meta['deadline']) ? esc_html($meta['deadline']) : __('N/A','easyapply'); ?></span>
                </div>
            </div>
            <div class="ea-right">
                <?php if (!empty($meta['deadline']) && strtotime($meta['deadline']) < time()): ?>
                    <span class="ea-status-expired"><?php _e('Expired','easyapply'); ?></span>
                <?php endif; ?>
                <a class="ea-btn-gradient" href="<?php echo get_permalink($job_id); ?>"><?php echo isset($atts['button_text']) ? esc_html($atts['button_text']) : __('View Details','easyapply'); ?></a>
            </div>
        </div>
        <?php
    }

    /**
     * Render single job
     */
    private function render_single_job($job_id, $show_apply_form = true) {
        $meta = EasyApply_Meta::get_job_meta($job_id);
        $categories = get_the_terms($job_id, 'easyapply_category');
        $locations = get_the_terms($job_id, 'easyapply_location');
        $types = get_the_terms($job_id, 'easyapply_type');

        ?>
        <div class="career-single-job">
            <div class="career-job-header">
                <h1 class="career-job-title"><?php echo get_the_title($job_id); ?></h1>
                
                <div class="career-job-badges">
                    <?php if ($meta['featured']): ?>
                        <span class="career-badge career-featured-badge"><?php _e('Featured', 'career-plugin'); ?></span>
                    <?php endif; ?>
                    <?php if ($meta['urgent']): ?>
                        <span class="career-badge career-urgent-badge"><?php _e('Urgent', 'career-plugin'); ?></span>
                    <?php endif; ?>
                    <?php if ($meta['allow_remote']): ?>
                        <span class="career-badge career-remote-badge"><?php _e('Remote', 'career-plugin'); ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="career-job-meta-grid">
                <?php if ($meta['company']): ?>
                    <div class="career-meta-item">
                        <i class="career-icon-company"></i>
                        <span><?php echo esc_html($meta['company']); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($locations): ?>
                    <div class="career-meta-item">
                        <i class="career-icon-location"></i>
                        <span><?php echo esc_html($locations[0]->name); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($types): ?>
                    <div class="career-meta-item">
                        <i class="career-icon-type"></i>
                        <span><?php echo esc_html($types[0]->name); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($meta['salary']): ?>
                    <div class="career-meta-item">
                        <i class="career-icon-salary"></i>
                        <span><?php echo esc_html($meta['salary']); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($meta['experience']): ?>
                    <div class="career-meta-item">
                        <i class="career-icon-experience"></i>
                        <span><?php echo esc_html($meta['experience']); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($meta['deadline']): ?>
                    <div class="career-meta-item">
                        <i class="career-icon-deadline"></i>
                        <span><?php echo esc_html(date('F j, Y', strtotime($meta['deadline']))); ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="career-job-content">
                <?php echo apply_filters('the_content', get_post_field('post_content', $job_id)); ?>
            </div>

            <?php if ($meta['requirements']): ?>
                <div class="career-job-section">
                    <h3><?php _e('Requirements', 'career-plugin'); ?></h3>
                    <div class="career-job-requirements">
                        <?php echo wpautop(esc_html($meta['requirements'])); ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($meta['benefits']): ?>
                <div class="career-job-section">
                    <h3><?php _e('Benefits & Perks', 'career-plugin'); ?></h3>
                    <div class="career-job-benefits">
                        <?php echo wpautop(esc_html($meta['benefits'])); ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($show_apply_form): ?>
                <div class="career-job-apply">
                    <h3><?php _e('Apply for this Position', 'career-plugin'); ?></h3>
                    <?php $this->render_apply_form($job_id); ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Render apply form
     */
    private function render_apply_form($job_id, $title = '') {
        if ($title) {
            echo '<h3>' . esc_html($title) . '</h3>';
        }
        ?>
        <form class="career-apply-form" method="post" enctype="multipart/form-data">
            <?php wp_nonce_field('easyapply_apply_nonce', 'easyapply_apply_nonce'); ?>
            <input type="hidden" name="easyapply_job_id" value="<?php echo esc_attr($job_id); ?>">
            
            <div class="career-form-row">
                <div class="career-form-group">
                    <label for="easyapply_name"><?php _e('Full Name', 'easyapply'); ?> *</label>
                    <input type="text" id="easyapply_name" name="easyapply_name" required>
                </div>
                
                <div class="career-form-group">
                    <label for="easyapply_email"><?php _e('Email Address', 'easyapply'); ?> *</label>
                    <input type="email" id="easyapply_email" name="easyapply_email" required>
                </div>
            </div>

            <div class="career-form-row">
                <div class="career-form-group">
                    <label for="easyapply_phone"><?php _e('Phone Number', 'easyapply'); ?></label>
                    <input type="tel" id="easyapply_phone" name="easyapply_phone">
                </div>
                
                <div class="career-form-group">
                    <label for="easyapply_resume"><?php _e('Resume/CV', 'easyapply'); ?> *</label>
                    <input type="file" id="easyapply_resume" name="easyapply_resume" accept=".pdf,.doc,.docx" required>
                    <small><?php _e('Accepted formats: PDF, DOC, DOCX (Max 5MB)', 'career-plugin'); ?></small>
                </div>
            </div>

            <div class="career-form-group">
                <label for="easyapply_cover_letter"><?php _e('Cover Letter', 'easyapply'); ?></label>
                <textarea id="easyapply_cover_letter" name="easyapply_cover_letter" rows="6" placeholder="<?php _e('Tell us why you\'re interested in this position...', 'easyapply'); ?>"></textarea>
            </div>

            <div class="career-form-group">
                <button type="submit" class="career-btn career-btn-primary career-btn-large">
                    <?php _e('Submit Application', 'career-plugin'); ?>
                </button>
            </div>
        </form>
        <?php
    }

    /**
     * Render filters
     */
    private function render_filters() {
        $categories = get_terms(array(
            'taxonomy' => 'career_category',
            'hide_empty' => true,
        ));

        $locations = get_terms(array(
            'taxonomy' => 'career_location',
            'hide_empty' => true,
        ));

        $types = get_terms(array(
            'taxonomy' => 'career_type',
            'hide_empty' => true,
        ));

        ?>
        <div class="career-filters">
            <form class="career-filter-form" method="get">
                <div class="career-filter-row">
                    <div class="career-filter-group">
                        <label for="career_category_filter"><?php _e('Category', 'career-plugin'); ?></label>
                        <select id="career_category_filter" name="career_category">
                            <option value=""><?php _e('All Categories', 'career-plugin'); ?></option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo esc_attr($category->slug); ?>" <?php selected(get_query_var('career_category'), $category->slug); ?>>
                                    <?php echo esc_html($category->name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="career-filter-group">
                        <label for="career_location_filter"><?php _e('Location', 'career-plugin'); ?></label>
                        <select id="career_location_filter" name="career_location">
                            <option value=""><?php _e('All Locations', 'career-plugin'); ?></option>
                            <?php foreach ($locations as $location): ?>
                                <option value="<?php echo esc_attr($location->slug); ?>" <?php selected(get_query_var('career_location'), $location->slug); ?>>
                                    <?php echo esc_html($location->name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="career-filter-group">
                        <label for="career_type_filter"><?php _e('Job Type', 'career-plugin'); ?></label>
                        <select id="career_type_filter" name="career_type">
                            <option value=""><?php _e('All Types', 'career-plugin'); ?></option>
                            <?php foreach ($types as $type): ?>
                                <option value="<?php echo esc_attr($type->slug); ?>" <?php selected(get_query_var('career_type'), $type->slug); ?>>
                                    <?php echo esc_html($type->name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="career-filter-group">
                        <label>&nbsp;</label>
                        <button type="submit" class="career-btn career-btn-secondary">
                            <?php _e('Filter Jobs', 'career-plugin'); ?>
                        </button>
                    </div>
                </div>
            </form>
        </div>
        <?php
    }
} 