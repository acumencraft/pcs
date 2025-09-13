// Performance Feedback JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Calculate and display page load time
    const performanceData = window.performance.timing;
    const pageLoadTime = (performanceData.loadEventEnd - performanceData.navigationStart) / 1000;
    
    const loadTimeEl = document.getElementById('page-load-time');
    if (loadTimeEl) {
        loadTimeEl.textContent = pageLoadTime.toFixed(2) + 's';
    }
    
    // Show feedback popup after page load (delayed by 5 seconds)
    setTimeout(() => {
        const feedbackEl = document.getElementById('performance-feedback');
        if (feedbackEl) {
            feedbackEl.style.display = 'block';
        }
    }, 5000);
    
    // Handle rating button clicks
    const ratingButtons = document.querySelectorAll('.feedback-btn');
    ratingButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Highlight selected button
            ratingButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Store the rating
            const rating = this.getAttribute('data-rating');
            document.querySelector('.feedback-comment-container').style.display = 'block';
            
            // Store in session
            sessionStorage.setItem('performance_rating', rating);
        });
    });
    
    // Handle close button
    const closeButton = document.querySelector('#performance-feedback .btn-close');
    if (closeButton) {
        closeButton.addEventListener('click', function() {
            document.getElementById('performance-feedback').style.display = 'none';
            // Don't show again in this session
            sessionStorage.setItem('feedback_dismissed', 'true');
        });
    }
    
    // Handle submit button
    const submitButton = document.querySelector('.submit-feedback');
    if (submitButton) {
        submitButton.addEventListener('click', function() {
            const rating = sessionStorage.getItem('performance_rating');
            const comment = document.getElementById('performance-feedback-comment').value;
            const pageUrl = window.location.pathname;
            const loadTime = pageLoadTime;
            
            // Send data to server
            fetch('/api/performance-feedback', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    rating: rating,
                    comment: comment,
                    page: pageUrl,
                    loadTime: loadTime,
                    userAgent: navigator.userAgent
                })
            })
            .then(response => response.json())
            .then(data => {
                // Show success message
                document.querySelector('.feedback-comment-container').style.display = 'none';
                document.querySelector('.feedback-success').style.display = 'block';
                
                // Hide after a few seconds
                setTimeout(() => {
                    document.getElementById('performance-feedback').style.display = 'none';
                }, 3000);
                
                // Don't show again in this session
                sessionStorage.setItem('feedback_submitted', 'true');
            })
            .catch(error => {
                console.error('Error submitting feedback:', error);
            });
        });
    }
    
    // Don't show if already dismissed or submitted
    if (sessionStorage.getItem('feedback_dismissed') === 'true' || 
        sessionStorage.getItem('feedback_submitted') === 'true') {
        const feedbackEl = document.getElementById('performance-feedback');
        if (feedbackEl) {
            feedbackEl.style.display = 'none';
        }
    }
});