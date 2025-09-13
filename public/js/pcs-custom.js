/**
 * PCS - Person • Crime • Society
 * Custom JavaScript functionality
 */

// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Navigation scroll effect
    const navbar = document.querySelector('.pcs-navbar');
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 10) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // ვიყენებთ Bootstrap 5-ის ჩაშენებულ dropdown ფუნქციონალს
    // აღარ არის საჭირო dropdown-toggle-ების ხელით მართვა
    
    // Form validation
    const forms = document.querySelectorAll('.pcs-needs-validation');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // ახალი ენის გადამრთველი კოდი, რომელიც არ ცვლის Bootstrap ფუნქციონალს
    // ეს მხოლოდ მარტივი ენის ჩვენების ცვლილებისთვისაა საიტზე, 
    // რეალური ენის გადართვა ლინკებზე დაჭერით მოხდება
    const langElements = {
        ka: document.querySelectorAll('.lang-ka'),
        en: document.querySelectorAll('.lang-en')
    };
    
    // ვაჩვენოთ კონტენტი მიმდინარე ენაზე
    const currentLang = document.documentElement.lang || 'ka';
    if (langElements[currentLang]) {
        langElements[currentLang].forEach(el => el.style.display = 'block');
    }
    
    // სხვა ენებზე კონტენტი დავმალოთ
    Object.keys(langElements).forEach(lang => {
        if (lang !== currentLang && langElements[lang]) {
            langElements[lang].forEach(el => el.style.display = 'none');
        }
    });
});