/**
 * EasyApply Admin JavaScript
 * Version: 1.0.0
 */

(function($) {
    'use strict';

    // EasyApply Admin namespace
    window.EasyApplyAdmin = {
        
        // Initialize admin functionality
        init: function() {
            this.bindEvents();
            this.initApplicationActions();
            this.initSettingsForm();
            this.initExportFunctionality();
            this.initConfirmDialogs();
            this.initJobMetaMedia();
        },

        // Bind event handlers
        bindEvents: function() {
            $(document).on('click', '.career-btn-delete', this.handleDeleteApplication);
            $(document).on('click', '.career-btn-update-status', this.handleUpdateStatus);
            $(document).on('submit', '.career-export-form', this.handleExport);
            $(document).on('change', '.career-status-select', this.handleStatusChange);
            $(document).on('click', '.career-resume-download', this.handleResumeDownload);
        },

        // Initialize application actions
        initApplicationActions: function() {
            // Add status update functionality
            $('.career-status-select').each(function() {
                var $select = $(this);
                var $row = $select.closest('tr');
                var applicationId = $select.data('application-id');
                
                $select.on('change', function() {
                    var newStatus = $(this).val();
                    var notes = $row.find('.career-notes-input').val() || '';
                    
                    EasyApplyAdmin.updateApplicationStatus(applicationId, newStatus, notes);
                });
            });

            // Add bulk actions
            $('#career-bulk-actions').on('change', function() {
                var action = $(this).val();
                if (action) {
                    EasyApplyAdmin.handleBulkAction(action);
                }
            });
        },

        // Initialize settings form
        initSettingsForm: function() {
            $('.career-settings-form').on('submit', function(e) {
                // Validate settings before submission
                if (!EasyApplyAdmin.validateSettings($(this))) {
                    e.preventDefault();
                    return false;
                }
            });

            // Auto-save draft settings
            var settingsTimeout;
            $('.career-settings-form input, .career-settings-form textarea, .career-settings-form select').on('change', function() {
                clearTimeout(settingsTimeout);
                settingsTimeout = setTimeout(function() {
                    EasyApplyAdmin.autoSaveSettings();
                }, 2000);
            });
        },

        // Initialize export functionality
        initExportFunctionality: function() {
            $('.career-export-btn').on('click', function(e) {
                e.preventDefault();
                EasyApplyAdmin.showExportDialog();
            });
        },

        // Initialize confirmation dialogs
        initConfirmDialogs: function() {
            // Override default confirm with custom dialog
            window.easyapplyConfirm = function(message, callback) {
                EasyApplyAdmin.showConfirmDialog(message, callback);
            };
        },

        // Initialize media and color fields in Job meta box
        initJobMetaMedia: function() {
            // Color picker
            if (jQuery.fn.wpColorPicker) {
                jQuery('#easyapply_banner_color').wpColorPicker();
            }

            // Banner image
            jQuery('#easyapply_banner_image_button').on('click', function(e){
                e.preventDefault();
                var frame = wp.media({
                    title: (window.easyapply_admin_strings && easyapply_admin_strings.bannerTitle) || 'Select Banner',
                    button: { text: (window.easyapply_admin_strings && easyapply_admin_strings.bannerButton) || 'Use this image' },
                    multiple: false
                });
                frame.on('select', function(){
                    var att = frame.state().get('selection').first().toJSON();
                    jQuery('#easyapply_banner_image').val(att.url);
                });
                frame.open();
            });

            // Gallery images
            jQuery('#easyapply_gallery_images_button').on('click', function(e){
                e.preventDefault();
                var frame = wp.media({
                    title: (window.easyapply_admin_strings && easyapply_admin_strings.galleryTitle) || 'Select Gallery Images',
                    button: { text: (window.easyapply_admin_strings && easyapply_admin_strings.galleryButton) || 'Add' },
                    multiple: true
                });
                frame.on('select', function(){
                    var ids = [];
                    var preview = jQuery('#easyapply_gallery_preview').empty();
                    frame.state().get('selection').each(function(att){
                        att = att.toJSON();
                        ids.push(att.id);
                        var src = (att.sizes && att.sizes.thumbnail) ? att.sizes.thumbnail.url : att.url;
                        var img = jQuery('<img>').attr('src', src).css({width:'80px',height:'80px',objectFit:'cover',border:'1px solid #ddd',borderRadius:'4px'});
                        preview.append(img);
                    });
                    jQuery('#easyapply_gallery_images').val(ids.join(','));
                });
                frame.open();
            });
        },

        // Handle delete application
        handleDeleteApplication: function(e) {
            e.preventDefault();
            
            var $link = $(this);
            var applicationId = $link.data('application-id');
            var applicationName = $link.data('application-name');
            
            var message = 'Are you sure you want to delete the application from "' + applicationName + '"? This action cannot be undone.';
            
            EasyApplyAdmin.showConfirmDialog(message, function() {
                EasyApplyAdmin.deleteApplication(applicationId);
            });
        },

        // Handle update status
        handleUpdateStatus: function(e) {
            e.preventDefault();
            
            var $button = $(this);
            var applicationId = $button.data('application-id');
            var newStatus = $button.data('status');
            var notes = $button.closest('tr').find('.career-notes-input').val() || '';
            
            EasyApplyAdmin.updateApplicationStatus(applicationId, newStatus, notes);
        },

        // Handle status change
        handleStatusChange: function() {
            var $select = $(this);
            var applicationId = $select.data('application-id');
            var newStatus = $select.val();
            var $row = $select.closest('tr');
            var notes = $row.find('.career-notes-input').val() || '';
            
            EasyApplyAdmin.updateApplicationStatus(applicationId, newStatus, notes);
        },

        // Handle export
        handleExport: function(e) {
            e.preventDefault();
            
            var $form = $(this);
            var formData = new FormData($form[0]);
            formData.append('action', 'easyapply_export_applications');
            formData.append('nonce', easyapply_admin.nonce);
            
            EasyApplyAdmin.exportApplications(formData);
        },

        // Handle resume download
        handleResumeDownload: function(e) {
            var $link = $(this);
            var resumePath = $link.data('resume-path');
            
            if (!resumePath) {
                e.preventDefault();
                EasyApplyAdmin.showMessage('error', 'Resume file not found.');
                return false;
            }
        },

        // Update application status via Ajax
        updateApplicationStatus: function(applicationId, status, notes) {
            var $row = $('[data-application-id="' + applicationId + '"]').closest('tr');
            var $statusCell = $row.find('.career-status');
            var $loading = $('<span class="career-loading">Updating...</span>');
            
            // Show loading state
            $statusCell.html($loading);
            
            $.ajax({
                url: easyapply_admin.ajax_url,
                type: 'POST',
                data: {
                    action: 'easyapply_update_application_status',
                    nonce: easyapply_admin.nonce,
                    application_id: applicationId,
                    status: status,
                    notes: notes
                },
                success: function(response) {
                    if (response.success) {
                        // Update status display
                        var statusClass = 'career-status-' + status;
                        var statusLabel = EasyApplyAdmin.getStatusLabel(status);
                        $statusCell.html('<span class="career-status ' + statusClass + '">' + statusLabel + '</span>');
                        
                        EasyApplyAdmin.showMessage('success', response.data);
                        
                        // Update row styling
                        $row.removeClass('career-status-pending career-status-reviewed career-status-shortlisted career-status-interviewed career-status-hired career-status-rejected career-status-withdrawn');
                        $row.addClass('career-status-' + status);
                        
                    } else {
                        EasyApplyAdmin.showMessage('error', response.data);
                        // Revert status select
                        $row.find('.career-status-select').val($row.find('.career-status-select').data('original-status'));
                    }
                },
                error: function() {
                    EasyApplyAdmin.showMessage('error', 'Failed to update application status.');
                    // Revert status select
                    $row.find('.career-status-select').val($row.find('.career-status-select').data('original-status'));
                }
            });
        },

        // Delete application via Ajax
        deleteApplication: function(applicationId) {
            var $row = $('[data-application-id="' + applicationId + '"]').closest('tr');
            
            $.ajax({
                url: easyapply_admin.ajax_url,
                type: 'POST',
                data: {
                    action: 'easyapply_delete_application',
                    nonce: easyapply_admin.nonce,
                    application_id: applicationId
                },
                success: function(response) {
                    if (response.success) {
                        $row.fadeOut(function() {
                            $(this).remove();
                        });
                        EasyApplyAdmin.showMessage('success', response.data);
                    } else {
                        EasyApplyAdmin.showMessage('error', response.data);
                    }
                },
                error: function() {
                    EasyApplyAdmin.showMessage('error', 'Failed to delete application.');
                }
            });
        },

        // Export applications
        exportApplications: function(formData) {
            var $exportBtn = $('.career-export-btn');
            var originalText = $exportBtn.text();
            
            $exportBtn.prop('disabled', true).text('Exporting...');
            
            $.ajax({
                url: easyapply_admin.ajax_url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        // Create download link
                        var blob = new Blob([response.data], { type: 'text/csv' });
                        var url = window.URL.createObjectURL(blob);
                        var a = document.createElement('a');
                        a.href = url;
                        a.download = 'career-applications-' + new Date().toISOString().split('T')[0] + '.csv';
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                        window.URL.revokeObjectURL(url);
                        
                        EasyApplyAdmin.showMessage('success', 'Export completed successfully.');
                    } else {
                        EasyApplyAdmin.showMessage('error', response.data);
                    }
                },
                error: function() {
                    EasyApplyAdmin.showMessage('error', 'Failed to export applications.');
                },
                complete: function() {
                    $exportBtn.prop('disabled', false).text(originalText);
                }
            });
        },

        // Handle bulk actions
        handleBulkAction: function(action) {
            var selectedApplications = $('.career-application-checkbox:checked').map(function() {
                return $(this).val();
            }).get();
            
            if (selectedApplications.length === 0) {
                EasyApplyAdmin.showMessage('warning', 'Please select at least one application.');
                return;
            }
            
            switch (action) {
                case 'delete':
                    EasyApplyAdmin.bulkDeleteApplications(selectedApplications);
                    break;
                case 'export':
                    EasyApplyAdmin.bulkExportApplications(selectedApplications);
                    break;
                case 'update_status':
                    EasyApplyAdmin.showBulkStatusDialog(selectedApplications);
                    break;
            }
        },

        // Bulk delete applications
        bulkDeleteApplications: function(applicationIds) {
            var message = 'Are you sure you want to delete ' + applicationIds.length + ' application(s)? This action cannot be undone.';
            
            EasyApplyAdmin.showConfirmDialog(message, function() {
                                    $.ajax({
                        url: easyapply_admin.ajax_url,
                        type: 'POST',
                        data: {
                            action: 'easyapply_bulk_delete_applications',
                            nonce: easyapply_admin.nonce,
                            application_ids: applicationIds
                        },
                        success: function(response) {
                            if (response.success) {
                                applicationIds.forEach(function(id) {
                                    $('[data-application-id="' + id + '"]').closest('tr').fadeOut();
                                });
                                EasyApplyAdmin.showMessage('success', response.data);
                            } else {
                                EasyApplyAdmin.showMessage('error', response.data);
                            }
                        }
                    });
            });
        },

        // Show bulk status dialog
        showBulkStatusDialog: function(applicationIds) {
            var dialog = $('<div class="career-dialog">' +
                '<h3>Update Status</h3>' +
                '<p>Select new status for ' + applicationIds.length + ' application(s):</p>' +
                '<select class="career-bulk-status-select">' +
                '<option value="">Select Status</option>' +
                '<option value="pending">Pending Review</option>' +
                '<option value="reviewed">Reviewed</option>' +
                '<option value="shortlisted">Shortlisted</option>' +
                '<option value="interviewed">Interviewed</option>' +
                '<option value="hired">Hired</option>' +
                '<option value="rejected">Rejected</option>' +
                '<option value="withdrawn">Withdrawn</option>' +
                '</select>' +
                '<div class="career-dialog-actions">' +
                '<button class="button button-primary career-confirm-bulk-status">Update</button>' +
                '<button class="button career-cancel-dialog">Cancel</button>' +
                '</div>' +
                '</div>');
            
            $('body').append(dialog);
            
            dialog.find('.career-confirm-bulk-status').on('click', function() {
                var status = dialog.find('.career-bulk-status-select').val();
                if (status) {
                    EasyApplyAdmin.bulkUpdateStatus(applicationIds, status);
                    dialog.remove();
                }
            });
            
            dialog.find('.career-cancel-dialog').on('click', function() {
                dialog.remove();
            });
        },

        // Bulk update status
        bulkUpdateStatus: function(applicationIds, status) {
            $.ajax({
                url: easyapply_admin.ajax_url,
                type: 'POST',
                data: {
                    action: 'easyapply_bulk_update_status',
                    nonce: easyapply_admin.nonce,
                    application_ids: applicationIds,
                    status: status
                },
                success: function(response) {
                    if (response.success) {
                        applicationIds.forEach(function(id) {
                            var $row = $('[data-application-id="' + id + '"]').closest('tr');
                            var statusClass = 'career-status-' + status;
                            var statusLabel = EasyApplyAdmin.getStatusLabel(status);
                            $row.find('.career-status').html('<span class="career-status ' + statusClass + '">' + statusLabel + '</span>');
                            $row.find('.career-status-select').val(status);
                        });
                        EasyApplyAdmin.showMessage('success', response.data);
                    } else {
                        EasyApplyAdmin.showMessage('error', response.data);
                    }
                }
            });
        },

        // Validate settings form
        validateSettings: function($form) {
            var isValid = true;
            
            // Check required fields
            $form.find('[required]').each(function() {
                var $field = $(this);
                if (!$field.val().trim()) {
                    $field.addClass('error');
                    isValid = false;
                } else {
                    $field.removeClass('error');
                }
            });
            
            // Validate email
            var $email = $form.find('input[type="email"]');
            if ($email.length && $email.val()) {
                var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test($email.val())) {
                    $email.addClass('error');
                    isValid = false;
                }
            }
            
            if (!isValid) {
                EasyApplyAdmin.showMessage('error', 'Please fix the errors in the form.');
            }
            
            return isValid;
        },

        // Auto-save settings
        autoSaveSettings: function() {
            var $form = $('.career-settings-form');
            var formData = new FormData($form[0]);
            formData.append('action', 'easyapply_auto_save_settings');
            formData.append('nonce', easyapply_admin.nonce);
            
            $.ajax({
                url: easyapply_admin.ajax_url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        EasyApplyAdmin.showMessage('success', 'Settings auto-saved.', 2000);
                    }
                }
            });
        },

        // Show export dialog
        showExportDialog: function() {
            var dialog = $('<div class="career-dialog">' +
                '<h3>Export Applications</h3>' +
                '<form class="career-export-dialog-form">' +
                '<div class="career-form-group">' +
                '<label>Export Format:</label>' +
                '<select name="format">' +
                '<option value="csv">CSV</option>' +
                '<option value="excel">Excel</option>' +
                '</select>' +
                '</div>' +
                '<div class="career-form-group">' +
                '<label>Date Range:</label>' +
                '<select name="date_range">' +
                '<option value="all">All Time</option>' +
                '<option value="today">Today</option>' +
                '<option value="week">This Week</option>' +
                '<option value="month">This Month</option>' +
                '<option value="custom">Custom Range</option>' +
                '</select>' +
                '</div>' +
                '<div class="career-dialog-actions">' +
                '<button type="submit" class="button button-primary">Export</button>' +
                '<button type="button" class="button career-cancel-dialog">Cancel</button>' +
                '</div>' +
                '</form>' +
                '</div>');
            
            $('body').append(dialog);
            
            dialog.find('form').on('submit', function(e) {
                e.preventDefault();
                EasyApplyAdmin.handleExportDialog($(this));
                dialog.remove();
            });
            
            dialog.find('.career-cancel-dialog').on('click', function() {
                dialog.remove();
            });
        },

        // Handle export dialog
        handleExportDialog: function($form) {
            var formData = new FormData($form[0]);
            formData.append('action', 'easyapply_export_applications');
            formData.append('nonce', easyapply_admin.nonce);
            
            EasyApplyAdmin.exportApplications(formData);
        },

        // Show confirmation dialog
        showConfirmDialog: function(message, callback) {
            var dialog = $('<div class="career-dialog career-confirm-dialog">' +
                '<h3>Confirm Action</h3>' +
                '<p>' + message + '</p>' +
                '<div class="career-dialog-actions">' +
                '<button class="button button-primary career-confirm-yes">Yes</button>' +
                '<button class="button career-confirm-no">No</button>' +
                '</div>' +
                '</div>');
            
            $('body').append(dialog);
            
            dialog.find('.career-confirm-yes').on('click', function() {
                callback();
                dialog.remove();
            });
            
            dialog.find('.career-confirm-no').on('click', function() {
                dialog.remove();
            });
        },

        // Show message
        showMessage: function(type, message, duration) {
            duration = duration || 5000;
            
            var $message = $('<div class="career-notice career-notice-' + type + '">' + message + '</div>');
            
            // Remove existing messages
            $('.career-notice').remove();
            
            // Add new message
            $('.wrap').prepend($message);
            
            // Auto-hide after duration
            setTimeout(function() {
                $message.fadeOut(function() {
                    $(this).remove();
                });
            }, duration);
        },

        // Get status label
        getStatusLabel: function(status) {
            var labels = {
                'pending': 'Pending Review',
                'reviewed': 'Reviewed',
                'shortlisted': 'Shortlisted',
                'interviewed': 'Interviewed',
                'hired': 'Hired',
                'rejected': 'Rejected',
                'withdrawn': 'Withdrawn'
            };
            
            return labels[status] || status;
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
        }
    };

    // Initialize when DOM is ready
    $(document).ready(function() {
        EasyApplyAdmin.init();
    });

    // Add CSS for dialogs
    $('<style>')
        .prop('type', 'text/css')
        .html(`
            .career-dialog {
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: white;
                border: 1px solid #ddd;
                border-radius: 8px;
                padding: 24px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                z-index: 100000;
                min-width: 400px;
                max-width: 600px;
            }
            .career-dialog h3 {
                margin: 0 0 16px 0;
                color: #333;
            }
            .career-dialog p {
                margin: 0 0 20px 0;
                color: #666;
            }
            .career-dialog-actions {
                display: flex;
                gap: 12px;
                justify-content: flex-end;
            }
            .career-dialog select,
            .career-dialog input {
                width: 100%;
                margin-bottom: 16px;
            }
            .career-form-group.error input,
            .career-form-group.error textarea,
            .career-form-group.error select {
                border-color: #dc3545;
            }
        `)
        .appendTo('head');

})(jQuery); 