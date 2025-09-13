// Mobile optimization scripts
document.addEventListener('DOMContentLoaded', function() {
    // Only run on mobile devices
    if (window.innerWidth <= 767.98) {
        // Detect horizontally scrollable elements
        detectScrollableElements();
        
        // Handle tables for better mobile experience
        makeTablesResponsive();
        
        // Improve form usability on mobile
        enhanceMobileForms();
        
        // Optimize images for mobile
        optimizeImagesForMobile();
        
        // Add pull-to-refresh hint
        addPullToRefreshHint();
    }
});

// Detect horizontally scrollable elements and show scroll indicator
function detectScrollableElements() {
    const scrollableElements = document.querySelectorAll('.table-responsive, .scrollable-tabs, .scroll-container');
    
    if (scrollableElements.length > 0) {
        const scrollIndicatorContainer = document.getElementById('mobile-scroll-indicator-container');
        
        if (scrollIndicatorContainer) {
            scrollIndicatorContainer.innerHTML = `
                <div class="mobile-scroll-indicator d-block d-md-none">
                    <div class="scroll-indicator-container">
                        <div class="scroll-indicator-text">
                            <i class="fas fa-hand-point-right me-1"></i> 
                            <span>გადაფურცლეთ მარჯვნივ</span>
                        </div>
                        <div class="scroll-indicator-animation">
                            <i class="fas fa-chevron-right"></i>
                            <i class="fas fa-chevron-right"></i>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </div>
                </div>
            `;
            
            // Hide indicator after 5 seconds
            setTimeout(() => {
                const indicator = document.querySelector('.mobile-scroll-indicator');
                if (indicator) {
                    indicator.style.animation = 'fadeOut 0.5s forwards';
                }
            }, 5000);
        }
    }
}

// Make tables more responsive
function makeTablesResponsive() {
    const tables = document.querySelectorAll('table:not(.table-responsive)');
    
    tables.forEach(table => {
        // Skip tables that are already in responsive containers
        if (table.closest('.table-responsive')) {
            return;
        }
        
        // Wrap table in responsive container
        const wrapper = document.createElement('div');
        wrapper.className = 'table-responsive';
        table.parentNode.insertBefore(wrapper, table);
        wrapper.appendChild(table);
        
        // Add mobile-friendly class to table
        table.classList.add('mobile-table');
        
        // Add swipe hint
        const hint = document.createElement('div');
        hint.className = 'swipe-hint d-block d-md-none mb-2';
        hint.innerHTML = '<i class="fas fa-arrows-left-right"></i> გადაფურცლეთ ცხრილი';
        wrapper.parentNode.insertBefore(hint, wrapper);
    });
}

// Enhance forms for mobile
function enhanceMobileForms() {
    // Make buttons more tappable
    const buttons = document.querySelectorAll('.btn:not(.btn-sm):not(.btn-lg)');
    buttons.forEach(button => {
        if (!button.classList.contains('btn-mobile-friendly')) {
            button.classList.add('btn-mobile-friendly');
        }
    });
    
    // Improve select elements
    const selects = document.querySelectorAll('select');
    selects.forEach(select => {
        select.classList.add('form-select');
        select.style.paddingTop = '10px';
        select.style.paddingBottom = '10px';
    });
    
    // Make form groups more spaced
    const formGroups = document.querySelectorAll('.form-group, .mb-3');
    formGroups.forEach(group => {
        group.style.marginBottom = '1.5rem';
    });
}

// Optimize images
function optimizeImagesForMobile() {
    const images = document.querySelectorAll('img:not([loading])');
    images.forEach(img => {
        // Add lazy loading to images below the fold
        img.setAttribute('loading', 'lazy');
        
        // Add decoding attribute
        img.setAttribute('decoding', 'async');
        
        // Make sure images don't overflow
        img.style.maxWidth = '100%';
        img.style.height = 'auto';
    });
}

// Add pull-to-refresh hint for mobile users
function addPullToRefreshHint() {
    let refreshing = false;
    
    window.addEventListener('touchstart', e => {
        // Only trigger on top of page
        if (window.scrollY === 0 && !refreshing) {
            const hint = document.createElement('div');
            hint.className = 'pull-refresh-hint';
            hint.innerHTML = '<i class="fas fa-arrow-down"></i> ჩამოწიეთ განახლებისთვის';
            hint.style.position = 'fixed';
            hint.style.top = '0';
            hint.style.left = '0';
            hint.style.width = '100%';
            hint.style.textAlign = 'center';
            hint.style.padding = '5px';
            hint.style.backgroundColor = 'rgba(52, 144, 220, 0.9)';
            hint.style.color = 'white';
            hint.style.fontSize = '0.875rem';
            hint.style.zIndex = '9999';
            hint.style.transform = 'translateY(-100%)';
            hint.style.transition = 'transform 0.3s ease';
            
            document.body.appendChild(hint);
            
            setTimeout(() => {
                hint.style.transform = 'translateY(0)';
            }, 10);
            
            setTimeout(() => {
                hint.style.transform = 'translateY(-100%)';
                setTimeout(() => {
                    document.body.removeChild(hint);
                }, 300);
            }, 2000);
        }
    });
    
    window.addEventListener('touchmove', () => {
        refreshing = true;
    });
    
    window.addEventListener('touchend', () => {
        setTimeout(() => {
            refreshing = false;
        }, 500);
    });
}