<?php
/**
 * Template for displaying single career job posts
 *
 * @package EasyApply
 * @since 1.0.0
 */

get_header(); ?>

<div class="career-plugin">
    <div class="container">
        <?php while (have_posts()) : the_post(); ?>
            <?php
            $job_id = get_the_ID();
            $meta = EasyApply_Meta::get_job_meta($job_id);
            $categories = get_the_terms($job_id, 'easyapply_category');
            $locations = get_the_terms($job_id, 'easyapply_location');
            $types = get_the_terms($job_id, 'easyapply_type');
            ?>

            <article class="ea-single-job">
                <!-- Hero -->
                <?php
                    $banner_image = get_post_meta($job_id, '_easyapply_banner_image', true);
                    $banner_color = get_post_meta($job_id, '_easyapply_banner_color', true);
                    $hero_style = '';
                    if ($banner_image) { $hero_style = 'style="background-image:url(' . esc_url($banner_image) . '); background-size:cover; background-position:center;"'; }
                    elseif ($banner_color) { $hero_style = 'style="background:' . esc_attr($banner_color) . '"'; }
                ?>
                <section class="ea-single-hero" <?php echo $hero_style; ?>>
                    <div class="ea-hero-inner">
                        <h1 class="ea-title"><?php the_title(); ?></h1>
                        <div class="ea-badges">
                            <?php if ($meta['featured']): ?>
                                <span class="ea-badge ea-badge-featured"><?php _e('Featured', 'easyapply'); ?></span>
                            <?php endif; ?>
                            <?php if ($meta['urgent']): ?>
                                <span class="ea-badge ea-badge-urgent"><?php _e('Urgent', 'easyapply'); ?></span>
                            <?php endif; ?>
                            <?php if ($meta['allow_remote']): ?>
                                <span class="ea-badge ea-badge-remote"><?php _e('Remote', 'easyapply'); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>

                <!-- Top Summary -->
                <section class="ea-top">
                    <div class="ea-top-left">
                        <div class="ea-job-card">
                            <div class="ea-company">
                                <div class="ea-company-logo" aria-hidden="true">🏢</div>
                                <div class="ea-company-meta">
                                    <div class="ea-company-name"><?php echo esc_html($meta['company'] ?: get_bloginfo('name')); ?></div>
                                    <?php if ($locations): ?>
                                        <div class="ea-company-location"><?php echo esc_html($locations[0]->name); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <ul class="ea-meta-list">
                                <?php if ($meta['experience']): ?>
                                    <li><span><?php _e('Experience', 'easyapply'); ?></span><strong><?php echo esc_html($meta['experience']); ?></strong></li>
                                <?php endif; ?>
                                <?php if ($meta['salary']): ?>
                                    <li><span><?php _e('Salary', 'easyapply'); ?></span><strong><?php echo esc_html($meta['salary']); ?></strong></li>
                                <?php endif; ?>
                                <?php if ($types): ?>
                                    <li><span><?php _e('Job Type', 'easyapply'); ?></span><strong><?php echo esc_html($types[0]->name); ?></strong></li>
                                <?php endif; ?>
                                <?php if ($meta['deadline']): ?>
                                    <li><span><?php _e('Deadline', 'easyapply'); ?></span><strong><?php echo esc_html(date('Y-m-d', strtotime($meta['deadline']))); ?></strong></li>
                                <?php endif; ?>
                            </ul>

                            <?php
                            $deadline_passed = ($meta['deadline'] && strtotime($meta['deadline']) < time());
                            ?>
                            <?php if ($deadline_passed): ?>
                                <div class="ea-alert ea-alert-warning">
                                    <?php _e('Job already expired and no longer accepting new applications.', 'easyapply'); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <aside class="ea-top-right">
                        <?php if (get_the_content()): ?>
                            <div class="ea-card">
                                <h3 class="ea-card-title"><?php _e('About Company', 'easyapply'); ?></h3>
                                <div class="ea-card-body">
                                    <?php the_content(); ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="ea-card">
                            <h3 class="ea-card-title"><?php _e('Skills', 'easyapply'); ?></h3>
                            <div class="ea-card-body ea-tags">
                                <?php
                                $chips = array();
                                if ($categories) { $chips[] = $categories[0]->name; }
                                if ($types) { $chips[] = $types[0]->name; }
                                if ($locations) { $chips[] = $locations[0]->name; }
                                foreach ($chips as $chip): ?>
                                    <span class="ea-tag"><?php echo esc_html($chip); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </aside>
                </section>

                <!-- Job Description / Requirements / Benefits -->
                <section class="ea-section">
                    <h2 class="ea-section-title"><?php _e('Job Description', 'easyapply'); ?></h2>
                    <div class="ea-section-body">
                        <?php echo apply_filters('the_content', get_post_field('post_content', $job_id)); ?>
                    </div>
                </section>

                <?php if (!empty($meta['requirements'])): ?>
                    <section class="ea-section">
                        <h3 class="ea-section-title"><?php _e('Requirements', 'easyapply'); ?></h3>
                        <div class="ea-section-body">
                            <?php echo wpautop(esc_html($meta['requirements'])); ?>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if (!empty($meta['benefits'])): ?>
                    <section class="ea-section">
                        <h3 class="ea-section-title"><?php _e('Benefits', 'easyapply'); ?></h3>
                        <div class="ea-section-body">
                            <?php echo wpautop(esc_html($meta['benefits'])); ?>
                        </div>
                    </section>
                <?php endif; ?>

                <?php
                $gallery_images = get_post_meta($job_id, '_easyapply_gallery_images', true);
                if (is_array($gallery_images) && !empty($gallery_images)):
                ?>
                    <section class="ea-section">
                        <h3 class="ea-section-title"><?php _e('Gallery', 'easyapply'); ?></h3>
                        <div class="ea-card-body ea-gallery" style="display:flex; flex-wrap:wrap; gap:12px;">
                            <?php foreach ($gallery_images as $img_id): ?>
                                <a href="<?php echo esc_url(wp_get_attachment_url($img_id)); ?>" target="_blank">
                                    <?php echo wp_get_attachment_image($img_id, 'medium', false, array('style' => 'border-radius:8px;border:1px solid #eee;')); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>

                <!-- Application Form -->
                <div class="ea-section ea-apply">
                    <h3 class="ea-section-title"><?php _e('Apply for this Position', 'easyapply'); ?></h3>
                    
                    <?php
                    // Check if job is still accepting applications
                    $deadline_passed = false;
                    if ($meta['deadline'] && strtotime($meta['deadline']) < time()) {
                        $deadline_passed = true;
                    }

                    // Check max applications
                    $max_reached = false;
                    if ($meta['max_applications']) {
                        $current_applications = EasyApply_Apply::get_job_applications($job_id);
                        if (count($current_applications) >= intval($meta['max_applications'])) {
                            $max_reached = true;
                        }
                    }

                    if ($deadline_passed): ?>
                        <div class="career-message career-message-warning">
                            <p><?php _e('This job posting is no longer accepting applications.', 'career-plugin'); ?></p>
                        </div>
                    <?php elseif ($max_reached): ?>
                        <div class="career-message career-message-warning">
                            <p><?php _e('This job posting has reached the maximum number of applications.', 'career-plugin'); ?></p>
                        </div>
                    <?php else: ?>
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
                                    <small><?php _e('Accepted formats: PDF, DOC, DOCX (Max 5MB)', 'easyapply'); ?></small>
                                </div>
                            </div>

                            <div class="career-form-group">
                                <label for="easyapply_cover_letter"><?php _e('Cover Letter', 'easyapply'); ?></label>
                                <textarea id="easyapply_cover_letter" name="easyapply_cover_letter" rows="6" placeholder="<?php _e('Tell us why you\'re interested in this position...', 'easyapply'); ?>"></textarea>
                            </div>

                            <div class="career-form-group">
                                <button type="submit" class="career-btn career-btn-primary career-btn-large">
                                    <?php _e('Submit Application', 'easyapply'); ?>
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>

                <!-- Related Jobs -->
                <?php
                $related_jobs = get_posts(array(
                    'post_type' => 'easyapply_job',
                    'post_status' => 'publish',
                    'posts_per_page' => 3,
                    'post__not_in' => array($job_id),
                    'meta_query' => array(
                        array(
                            'key' => '_easyapply_featured',
                            'value' => '1',
                            'compare' => '='
                        )
                    )
                ));

                if ($related_jobs): ?>
                    <section class="career-related-jobs">
                        <h3><?php _e('Other Opportunities', 'easyapply'); ?></h3>
                        <div class="career-jobs-listing career-layout-grid">
                            <?php foreach ($related_jobs as $related_job): ?>
                                <?php
                                $related_job_id = $related_job->ID;
                                $related_meta = EasyApply_Meta::get_job_meta($related_job_id);
                                $related_locations = get_the_terms($related_job_id, 'easyapply_location');
                                $related_types = get_the_terms($related_job_id, 'easyapply_type');
                                ?>

                                <div class="career-job-card">
                                    <div class="career-job-header">
                                        <h4 class="career-job-title">
                                            <a href="<?php echo get_permalink($related_job_id); ?>"><?php echo get_the_title($related_job_id); ?></a>
                                        </h4>
                                    </div>

                                    <div class="career-job-meta">
                                        <?php if ($related_meta['company']): ?>
                                            <div class="career-job-company"><?php echo esc_html($related_meta['company']); ?></div>
                                        <?php endif; ?>
                                        
                                        <?php if ($related_locations): ?>
                                            <div class="career-job-location">
                                                <i class="career-icon-location"></i>
                                                <?php echo esc_html($related_locations[0]->name); ?>
                                            </div>
                                        <?php endif; ?>

                                        <?php if ($related_types): ?>
                                            <div class="career-job-type">
                                                <i class="career-icon-type"></i>
                                                <?php echo esc_html($related_types[0]->name); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="career-job-footer">
                                        <a href="<?php echo get_permalink($related_job_id); ?>" class="career-btn career-btn-secondary">
                                            <?php _e('View Details', 'easyapply'); ?>
                                        </a>
                                    </div>
                                </div>

                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>

                <!-- Back to Jobs -->
                <div class="career-back-to-jobs">
                    <a href="<?php echo get_post_type_archive_link('easyapply_job'); ?>" class="career-btn career-btn-secondary">
                        <?php _e('← Back to All Jobs', 'easyapply'); ?>
                    </a>
                </div>

            </article>

        <?php endwhile; ?>
    </div>
</div>

<?php get_footer(); ?> 