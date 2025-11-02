<?php
/**
 * Template for displaying career job archives
 *
 * @package EasyApply
 * @since 1.0.0
 */

get_header(); ?>

<div class="career-plugin">
    <div class="container">
        <header class="career-archive-header">
            <h1 class="career-archive-title"><?php _e('Career Opportunities', 'easyapply'); ?></h1>
            <p class="career-archive-description"><?php _e('Browse our current job openings and find your next career opportunity.', 'easyapply'); ?></p>
        </header>

        <?php if (have_posts()) : ?>
            <?php
            // Get filter parameters
            $category_filter = isset($_GET['easyapply_category']) ? sanitize_text_field($_GET['easyapply_category']) : '';
            $location_filter = isset($_GET['easyapply_location']) ? sanitize_text_field($_GET['easyapply_location']) : '';
            $type_filter = isset($_GET['easyapply_type']) ? sanitize_text_field($_GET['easyapply_type']) : '';

            // Get terms for filters
            $categories = get_terms(array(
                'taxonomy' => 'easyapply_category',
                'hide_empty' => true,
            ));

            $locations = get_terms(array(
                'taxonomy' => 'easyapply_location',
                'hide_empty' => true,
            ));

            $types = get_terms(array(
                'taxonomy' => 'easyapply_type',
                'hide_empty' => true,
            ));
            ?>

            <!-- Filters -->
            <div class="career-filters">
                <form class="career-filter-form" method="get">
                    <div class="career-filter-row">
                        <div class="career-filter-group">
                            <label for="career_category_filter"><?php _e('Category', 'easyapply'); ?></label>
                            <select id="career_category_filter" name="easyapply_category">
                                <option value=""><?php _e('All Categories', 'easyapply'); ?></option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo esc_attr($category->slug); ?>" <?php selected($category_filter, $category->slug); ?>>
                                        <?php echo esc_html($category->name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="career-filter-group">
                            <label for="career_location_filter"><?php _e('Location', 'easyapply'); ?></label>
                            <select id="career_location_filter" name="easyapply_location">
                                <option value=""><?php _e('All Locations', 'easyapply'); ?></option>
                                <?php foreach ($locations as $location): ?>
                                    <option value="<?php echo esc_attr($location->slug); ?>" <?php selected($location_filter, $location->slug); ?>>
                                        <?php echo esc_html($location->name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="career-filter-group">
                            <label for="career_type_filter"><?php _e('Job Type', 'easyapply'); ?></label>
                            <select id="career_type_filter" name="easyapply_type">
                                <option value=""><?php _e('All Types', 'easyapply'); ?></option>
                                <?php foreach ($types as $type): ?>
                                    <option value="<?php echo esc_attr($type->slug); ?>" <?php selected($type_filter, $type->slug); ?>>
                                        <?php echo esc_html($type->name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="career-filter-group">
                            <label>&nbsp;</label>
                            <button type="submit" class="career-btn career-btn-secondary">
                                <?php _e('Filter Jobs', 'easyapply'); ?>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Job Count -->
            <div class="career-job-count">
                <p><?php printf(_n('%s job found', '%s jobs found', $wp_query->found_posts, 'easyapply'), number_format_i18n($wp_query->found_posts)); ?></p>
            </div>

            <!-- Job Listings -->
            <div class="ea-job-list">
                <?php while (have_posts()) : the_post(); ?>
                    <?php
                    $job_id = get_the_ID();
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

                    <div class="ea-card-row">
                        <div class="ea-left">
                            <h3 class="ea-card-title"><a href="<?php echo get_permalink(); ?>"><?php the_title(); ?></a></h3>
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
                            <a class="ea-btn-gradient" href="<?php echo get_permalink(); ?>"><?php _e('View Details','easyapply'); ?></a>
                        </div>
                    </div>

                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <?php if ($wp_query->max_num_pages > 1): ?>
                <div class="career-pagination">
                    <?php
                    echo paginate_links(array(
                        'total' => $wp_query->max_num_pages,
                        'current' => max(1, get_query_var('paged')),
                        'prev_text' => __('&laquo; Previous', 'easyapply'),
                        'next_text' => __('Next &raquo;', 'easyapply'),
                        'type' => 'list',
                    ));
                    ?>
                </div>
            <?php endif; ?>

        <?php else : ?>
            <div class="career-no-jobs">
                <h2><?php _e('No Jobs Found', 'easyapply'); ?></h2>
                <p><?php _e('Sorry, no job openings match your current criteria. Please check back later or try adjusting your filters.', 'easyapply'); ?></p>
                
                <?php if ($category_filter || $location_filter || $type_filter): ?>
                    <p><a href="<?php echo get_post_type_archive_link('easyapply_job'); ?>" class="career-btn career-btn-primary">
                        <?php _e('View All Jobs', 'easyapply'); ?>
                    </a></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Featured Jobs Section -->
        <?php
        $featured_jobs = get_posts(array(
            'post_type' => 'easyapply_job',
            'post_status' => 'publish',
            'posts_per_page' => 3,
            'meta_query' => array(
                array(
                    'key' => '_easyapply_featured',
                    'value' => '1',
                    'compare' => '='
                )
            )
        ));

        if ($featured_jobs): ?>
            <section class="career-featured-jobs">
                <h2><?php _e('Featured Opportunities', 'easyapply'); ?></h2>
                <div class="career-jobs-listing career-layout-grid">
                    <?php foreach ($featured_jobs as $job): ?>
                        <?php
                        $job_id = $job->ID;
                        $meta = EasyApply_Meta::get_job_meta($job_id);
                        $locations = get_the_terms($job_id, 'easyapply_location');
                        $types = get_the_terms($job_id, 'easyapply_type');
                        ?>

                        <div class="career-job-card career-featured">
                            <div class="career-job-header">
                                <h3 class="career-job-title">
                                    <a href="<?php echo get_permalink($job_id); ?>"><?php echo get_the_title($job_id); ?></a>
                                </h3>
                                <span class="career-badge career-featured-badge"><?php _e('Featured', 'easyapply'); ?></span>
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
                            </div>

                            <div class="career-job-footer">
                                <a href="<?php echo get_permalink($job_id); ?>" class="career-btn career-btn-primary">
                                    <?php _e('Apply Now', 'easyapply'); ?>
                                </a>
                            </div>
                        </div>

                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?> 