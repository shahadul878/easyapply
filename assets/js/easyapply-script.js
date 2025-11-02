/**
 * EasyApply Frontend JavaScript
 * Version: 1.0.0
 */

(function($) {
    'use strict';

    // EasyApply namespace
    window.EasyApply = {
        
        // Initialize plugin
        init: function() {
            this.bindEvents();
            this.initAjaxFiltering();
            this.initApplicationForm();
            this.initFileUpload();
        },

        // Bind event handlers
        bindEvents: function() {
            $(document).on('click', '.career-btn', this.handleButtonClick);
            $(document).on('submit', '.career-apply-form', this.handleApplicationSubmit);
            $(document).on('change', '.career-filter-form select', this.handleFilterChange);
            $(document).on('click', '.career-pagination .page-numbers', this.handlePaginationClick);
        },

        // Handle button clicks
        handleButtonClick: function(e) {
            var $button = $(this);
            var action = $button.data('action');

            if (action === 'filter') {
                e.preventDefault();
                EasyApply.filterJobs();
            }
        },

        // Initialize Ajax filtering
        initAjaxFiltering: function() {
            if (typeof easyapply_ajax === 'undefined') {
                return;
            }

            // Auto-filter on select change if enabled
            if (easyapply_ajax.auto_filter) {
                $(document).on('change', '.career-filter-form select', function() {
                    EasyApply.filterJobs();
                });
            }
        },

        // Handle filter form submission
        handleFilterChange: function(e) {
            if (typeof easyapply_ajax !== 'undefined' && easyapply_ajax.auto_filter) {
                e.preventDefault();
                EasyApply.filterJobs();
            }
        },

        // Filter jobs via Ajax
        filterJobs: function() {
            var $form = $('.career-filter-form');
            var $container = $('.career-jobs-listing');
            var $loading = $('.career-loading');

            if (!$form.length || !$container.length) {
                return;
            }

            // Show loading state
            $container.html('<div class="career-loading">' + career_ajax.loading_text + '</div>');

            // Get form data
            var formData = new FormData($form[0]);
            formData.append('action', 'easyapply_filter_jobs');
            formData.append('nonce', easyapply_ajax.nonce);

            // Make Ajax request
            $.ajax({
                url: easyapply_ajax.ajax_url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        EasyApply.renderJobs(response.data.jobs);
                        EasyApply.updatePagination(response.data);
                    } else {
                        $container.html('<div class="career-message career-message-error">' + response.data + '</div>');
                    }
                },
                error: function() {
                    $container.html('<div class="career-message career-message-error">' + easyapply_ajax.error_text + '</div>');
                }
            });
        },

        // Render jobs in container
        renderJobs: function(jobs) {
            var $container = $('.career-jobs-listing');
            var html = '';

            if (jobs.length === 0) {
                html = '<div class="career-no-jobs"><p>' + easyapply_ajax.no_jobs_text + '</p></div>';
            } else {
                jobs.forEach(function(job) {
                    html += EasyApply.renderJobCard(job);
                });
            }

            $container.html(html);
        },

        // Render single job card
        renderJobCard: function(job) {
            var badges = '';
            if (job.featured) {
                badges += '<span class="career-badge career-featured-badge">Featured</span>';
            }
            if (job.urgent) {
                badges += '<span class="career-badge career-urgent-badge">Urgent</span>';
            }

            var categories = job.categories && job.categories.length > 0 ? job.categories[0] : '';
            var locations = job.locations && job.locations.length > 0 ? job.locations[0] : '';
            var types = job.types && job.types.length > 0 ? job.types[0] : '';

            return `
                <div class="career-job-card">
                    <div class="career-job-header">
                        <h3 class="career-job-title">
                            <a href="${job.permalink}">${job.title}</a>
                        </h3>
                        <div class="career-job-badges">
                            ${badges}
                        </div>
                    </div>
                    <div class="career-job-meta">
                        ${job.company ? '<div class="career-job-company">' + job.company + '</div>' : ''}
                        ${locations ? '<div class="career-job-location">' + locations + '</div>' : ''}
                        ${types ? '<div class="career-job-type">' + types + '</div>' : ''}
                        ${job.salary ? '<div class="career-job-salary">' + job.salary + '</div>' : ''}
                    </div>
                    <div class="career-job-excerpt">
                        ${job.excerpt}
                    </div>
                    <div class="career-job-footer">
                        <a href="${job.permalink}" class="career-btn career-btn-primary">
                            View Details
                        </a>
                        <span class="career-job-date">${job.date}</span>
                    </div>
                </div>
            `;
        },

        // Update pagination
        updatePagination: function(data) {
            var $pagination = $('.career-pagination');
            
            if (data.total_pages <= 1) {
                $pagination.hide();
                return;
            }

            var html = '';
            for (var i = 1; i <= data.total_pages; i++) {
                var currentClass = i === data.current_page ? 'current' : '';
                html += '<a href="#" class="page-numbers ' + currentClass + '" data-page="' + i + '">' + i + '</a>';
            }

            $pagination.html(html).show();
        },

        // Handle pagination clicks
        handlePaginationClick: function(e) {
            e.preventDefault();
            var page = $(this).data('page');
            EasyApply.loadPage(page);
        },

        // Load specific page
        loadPage: function(page) {
            var $form = $('.career-filter-form');
            var formData = new FormData($form[0]);
            formData.append('action', 'easyapply_filter_jobs');
            formData.append('nonce', easyapply_ajax.nonce);
            formData.append('page', page);

            var $container = $('.career-jobs-listing');
            $container.html('<div class="career-loading">' + easyapply_ajax.loading_text + '</div>');

            $.ajax({
                url: easyapply_ajax.ajax_url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        EasyApply.renderJobs(response.data.jobs);
                        EasyApply.updatePagination(response.data);
                        $('html, body').animate({
                            scrollTop: $container.offset().top - 100
                        }, 500);
                    }
                }
            });
        },

        // Initialize application form
        initApplicationForm: function() {
            $('.career-apply-form').each(function() {
                var $form = $(this);
                var $submitBtn = $form.find('button[type="submit"]');
                
                // Store original button text
                $submitBtn.data('original-text', $submitBtn.text());
            });
        },

        // Handle application form submission
        handleApplicationSubmit: function(e) {
            e.preventDefault();
            
            var $form = $(this);
            var $submitBtn = $form.find('button[type="submit"]');
            var originalText = $submitBtn.data('original-text');
            
            // Validate form
            if (!EasyApply.validateApplicationForm($form)) {
                return false;
            }

            // Show loading state
            $submitBtn.prop('disabled', true).text(easyapply_ajax.loading_text);

            // Get form data
            var formData = new FormData($form[0]);
            formData.append('action', 'easyapply_submit_application');
            formData.append('nonce', easyapply_ajax.nonce);

            // Make Ajax request
            $.ajax({
                url: easyapply_ajax.ajax_url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        EasyApply.showMessage('success', response.data.message);
                        $form[0].reset();
                        $form.find('.career-form-group').removeClass('has-error');
                    } else {
                        EasyApply.showMessage('error', response.data);
                    }
                },
                error: function() {
                    EasyApply.showMessage('error', easyapply_ajax.error_text);
                },
                complete: function() {
                    $submitBtn.prop('disabled', false).text(originalText);
                }
            });
        },

        // Validate application form
        validateApplicationForm: function($form) {
            var isValid = true;
            $form.find('.career-form-group').removeClass('has-error');

            // Required fields
            $form.find('[required]').each(function() {
                var $field = $(this);
                var value = $field.val().trim();
                
                if (!value) {
                    $field.closest('.career-form-group').addClass('has-error');
                    isValid = false;
                }
            });

            // Email validation
            var $email = $form.find('input[type="email"]');
            if ($email.length && $email.val()) {
                var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test($email.val())) {
                    $email.closest('.career-form-group').addClass('has-error');
                    isValid = false;
                }
            }

            // File validation
            var $file = $form.find('input[type="file"]');
            if ($file.length && $file[0].files.length > 0) {
                var file = $file[0].files[0];
                var allowedTypes = ['pdf', 'doc', 'docx'];
                var extension = file.name.split('.').pop().toLowerCase();
                
                if (allowedTypes.indexOf(extension) === -1) {
                    $file.closest('.career-form-group').addClass('has-error');
                    EasyApply.showMessage('error', 'Please upload a PDF, DOC, or DOCX file.');
                    isValid = false;
                }
                
                if (file.size > 5 * 1024 * 1024) { // 5MB
                    $file.closest('.career-form-group').addClass('has-error');
                    EasyApply.showMessage('error', 'File size must be less than 5MB.');
                    isValid = false;
                }
            }

            return isValid;
        },

        // Initialize file upload
        initFileUpload: function() {
            $('input[type="file"]').on('change', function() {
                var $input = $(this);
                var $group = $input.closest('.career-form-group');
                var file = this.files[0];
                
                if (file) {
                    // Show file info
                    var fileInfo = file.name + ' (' + EasyApply.formatFileSize(file.size) + ')';
                    $group.find('.file-info').remove();
                    $input.after('<div class="file-info">' + fileInfo + '</div>');
                    
                    // Remove error state
                    $group.removeClass('has-error');
                }
            });
        },

        // Format file size
        formatFileSize: function(bytes) {
            if (bytes === 0) return '0 Bytes';
            var k = 1024;
            var sizes = ['Bytes', 'KB', 'MB', 'GB'];
            var i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        },

        // Show message
        showMessage: function(type, message) {
            var $message = $('<div class="career-message career-message-' + type + '">' + message + '</div>');
            
            // Remove existing messages
            $('.career-message').remove();
            
            // Add new message
            $('body').prepend($message);
            
            // Auto-hide after 5 seconds
            setTimeout(function() {
                $message.fadeOut(function() {
                    $(this).remove();
                });
            }, 5000);
        },

        // Utility: Debounce function
        debounce: function(func, wait, immediate) {
            var timeout;
            return function() {
                var context = this, args = arguments;
                var later = function() {
                    timeout = null;
                    if (!immediate) func.apply(context, args);
                };
                var callNow = immediate && !timeout;
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
                if (callNow) func.apply(context, args);
            };
        },

        // Utility: Throttle function
        throttle: function(func, limit) {
            var inThrottle;
            return function() {
                var args = arguments;
                var context = this;
                if (!inThrottle) {
                    func.apply(context, args);
                    inThrottle = true;
                    setTimeout(function() {
                        inThrottle = false;
                    }, limit);
                }
            };
        }
    };

    // Initialize when DOM is ready
    $(document).ready(function() {
        EasyApply.init();
    });

    // Handle window resize with debounce
    $(window).on('resize', EasyApply.debounce(function() {
        // Handle responsive behavior
        if ($(window).width() <= 768) {
            $('.career-form-row').css('grid-template-columns', '1fr');
        } else {
            $('.career-form-row').css('grid-template-columns', '1fr 1fr');
        }
    }, 250));

})(jQuery); 