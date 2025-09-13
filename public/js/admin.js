// Custom admin JavaScript for PCS

document.addEventListener('DOMContentLoaded', function() {
    // Add language indicator badges to field labels
    const englishLabels = document.querySelectorAll('label[for$="title"], label[for$="content"], label[for$="description"], label[for$="abstract"], label[for$="summary"], label[for$="source"]');
    const georgianLabels = document.querySelectorAll('label[for$="title_ka"], label[for$="content_ka"], label[for$="description_ka"], label[for$="abstract_ka"], label[for$="summary_ka"], label[for$="source_ka"]');
    
    englishLabels.forEach(function(label) {
        if (!label.querySelector('.lang-en')) {
            const badge = document.createElement('span');
            badge.className = 'lang-en';
            badge.textContent = 'EN';
            label.appendChild(badge);
        }
    });
    
    georgianLabels.forEach(function(label) {
        if (!label.querySelector('.lang-ka')) {
            const badge = document.createElement('span');
            badge.className = 'lang-ka';
            badge.textContent = 'KA';
            label.appendChild(badge);
        }
    });
    
    // Group related fields
    const formGroups = document.querySelectorAll('.form-group');
    let currentGroup = null;
    let fieldGroup = null;
    
    formGroups.forEach(function(group) {
        const labelEl = group.querySelector('label');
        if (!labelEl) return;
        
        const label = labelEl.textContent;
        const baseFieldName = label.replace(' (EN)', '').replace(' (KA)', '');
        
        if (label.includes(' (EN)')) {
            fieldGroup = document.createElement('div');
            fieldGroup.className = 'field-group';
            group.parentNode.insertBefore(fieldGroup, group);
            fieldGroup.appendChild(group);
            currentGroup = baseFieldName;
        } else if (label.includes(' (KA)') && baseFieldName === currentGroup) {
            fieldGroup.appendChild(group);
            currentGroup = null;
        }
    });
    
    // Image preview enhancement
    const imageInputs = document.querySelectorAll('input[type="file"]');
    imageInputs.forEach(function(input) {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file && file.type.match('image.*')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    let preview = input.parentNode.querySelector('.image-preview');
                    if (!preview) {
                        preview = document.createElement('img');
                        preview.className = 'image-preview';
                        preview.style.marginTop = '10px';
                        input.parentNode.appendChild(preview);
                    }
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    });
});
