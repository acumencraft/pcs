/**
 * PCS - Person • Crime • Society
 * Admin Panel JavaScript functionality
 */

// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide sidebar on small screens when clicking nav item
    const navLinks = document.querySelectorAll('#pcs-admin-sidebar .nav-link');
    const sidebar = document.getElementById('pcs-admin-sidebar');
    
    navLinks.forEach(function(link) {
        link.addEventListener('click', function() {
            if (window.innerWidth < 768) {
                const bsCollapse = new bootstrap.Collapse(sidebar);
                bsCollapse.hide();
            }
        });
    });
    
    // Bulk action checkboxes
    const bulkCheckAll = document.querySelector('.pcs-bulk-check-all');
    if (bulkCheckAll) {
        bulkCheckAll.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.pcs-bulk-check-item');
            checkboxes.forEach(function(checkbox) {
                checkbox.checked = bulkCheckAll.checked;
            });
            updateBulkActionButton();
        });
        
        const checkboxes = document.querySelectorAll('.pcs-bulk-check-item');
        checkboxes.forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                updateBulkActionButton();
                
                // Update "check all" state
                const allChecked = Array.from(checkboxes).every(function(cb) {
                    return cb.checked;
                });
                bulkCheckAll.checked = allChecked;
            });
        });
    }
    
    // Enable/disable bulk action button based on selection
    function updateBulkActionButton() {
        const bulkActionBtn = document.querySelector('.pcs-bulk-action-btn');
        if (bulkActionBtn) {
            const checkedCount = document.querySelectorAll('.pcs-bulk-check-item:checked').length;
            bulkActionBtn.disabled = checkedCount === 0;
            
            // Update count in button text if it has a data-text attribute
            if (bulkActionBtn.dataset.text) {
                bulkActionBtn.textContent = bulkActionBtn.dataset.text.replace('{count}', checkedCount);
            }
        }
    }
    
    // Confirm delete actions
    const confirmForms = document.querySelectorAll('.pcs-confirm-form');
    confirmForms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const message = form.dataset.confirmMessage || 'ნამდვილად გსურთ ამ მოქმედების შესრულება?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });
    
    // Rich text editors
    const richTextAreas = document.querySelectorAll('.pcs-rich-text');
    if (richTextAreas.length > 0 && typeof ClassicEditor !== 'undefined') {
        richTextAreas.forEach(function(textarea) {
            ClassicEditor
                .create(textarea, {
                    toolbar: [
                        'heading', '|', 
                        'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|', 
                        'indent', 'outdent', '|',
                        'blockQuote', 'insertTable', 'undo', 'redo'
                    ],
                    language: 'ka'
                })
                .catch(error => {
                    console.error(error);
                });
        });
    }
    
    // Date pickers
    const datePickers = document.querySelectorAll('.pcs-datepicker');
    if (datePickers.length > 0 && typeof flatpickr !== 'undefined') {
        datePickers.forEach(function(input) {
            flatpickr(input, {
                dateFormat: "Y-m-d",
                allowInput: true,
                locale: {
                    firstDayOfWeek: 1
                }
            });
        });
    }
    
    // File upload preview
    const fileInputs = document.querySelectorAll('.pcs-file-input');
    fileInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            const previewElement = document.querySelector(input.dataset.preview);
            if (previewElement && this.files && this.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewElement.src = e.target.result;
                    previewElement.style.display = 'block';
                };
                
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
    
    // Sortable lists
    const sortableLists = document.querySelectorAll('.pcs-sortable');
    if (sortableLists.length > 0 && typeof Sortable !== 'undefined') {
        sortableLists.forEach(function(list) {
            Sortable.create(list, {
                handle: '.pcs-sort-handle',
                animation: 150,
                onEnd: function(evt) {
                    // If there's a callback function defined, call it
                    if (typeof window.pcsSortableCallback === 'function') {
                        window.pcsSortableCallback(evt);
                    }
                }
            });
        });
    }
});