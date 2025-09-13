// Custom JavaScript for admin panel

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips if using Bootstrap
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
    
    // Example of enhancing EasyAdmin behavior
    const deleteButtons = document.querySelectorAll('button[data-action="delete"]');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('დარწმუნებული ხართ, რომ გსურთ წაშლა?')) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
    });
    
    console.log('PCS Admin panel custom JS loaded');
});
