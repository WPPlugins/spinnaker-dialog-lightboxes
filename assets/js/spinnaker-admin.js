/**
 * Spinnaker Dialog Lightboxes Admin JS
 * Handles PDF stats deletion functionality in the admin area.
 */
(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        const statsTable = document.querySelector('.pdf-stats-table');
        if (!statsTable) return;

        // Get localized data
        const adminData = window.spinnakerAdminData || {};
        const strings = adminData.strings || {};
        const ajaxUrl = adminData.ajax_url || ajaxurl;
        const nonce = adminData.nonce || '';

        statsTable.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('delete-row-btn')) {
                const button = e.target;
                const filename = button.dataset.filename;
                
                if (!filename) return;

                const confirmMessage = (strings.confirmDelete || 'Are you sure you want to delete the stats for') + 
                                      " '" + filename + "'? " + 
                                      (strings.cannotUndo || 'This action cannot be undone.');
                
                if (confirm(confirmMessage)) {
                    const formData = new URLSearchParams();
                    formData.append('action', 'spinnaker_delete_pdf_stats');
                    formData.append('filename', filename);
                    formData.append('nonce', nonce);

                    fetch(ajaxUrl, {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const row = button.closest('tr');
                            if (row) row.remove();
                            
                            const tbody = statsTable.querySelector('tbody');
                            if (tbody && tbody.children.length === 0) {
                                const noStatsText = strings.noStats || 'No PDF stats tracked yet.';
                                tbody.innerHTML = '<tr><td colspan="6">' + noStatsText + '</td></tr>';
                            }
                        } else {
                            const errorMsg = (strings.errorDeleting || 'Error deleting row:') + ' ' + 
                                           (data.data && data.data.message ? data.data.message : (strings.unknownError || 'Unknown error'));
                            alert(errorMsg);
                        }
                    })
                    .catch(error => {
                        console.error('Spinnaker Admin Error:', error);
                        alert(strings.errorOccurred || 'An error occurred. Please try again.');
                    });
                }
            }
        });
    });
})();

