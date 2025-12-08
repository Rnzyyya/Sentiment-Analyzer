/**
 * Enhanced Sentiment Analyzer JavaScript
 * Client-side functionality with real-time feedback and animations
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Form validation and submission
    const sentimentForm = document.getElementById('sentimentForm');
    const textInput = document.getElementById('text_input');
    const submitBtn = document.getElementById('submitBtn');
    const btnText = document.getElementById('btnText');
    const btnLoader = document.getElementById('btnLoader');
    const charCount = document.getElementById('char-count');
    
    if (sentimentForm) {
        sentimentForm.addEventListener('submit', function(e) {
            if (!textInput.value.trim()) {
                e.preventDefault();
                showNotification('Please enter some text to analyze.', 'error');
                textInput.focus();
                return false;
            }
            
            // Show loading state
            if (submitBtn) {
                submitBtn.disabled = true;
                btnText.textContent = 'Analyzing...';
                btnLoader.style.display = 'inline-block';
            }
        });
    }
    
    // Real-time character counter
    if (textInput && charCount) {
        function updateCharCount() {
            const length = textInput.value.length;
            const words = textInput.value.trim().split(/\s+/).filter(word => word.length > 0).length;
            charCount.textContent = `${length} characters • ${words} words`;
            
            // Change color based on length
            if (length > 1000) {
                charCount.style.color = 'var(--danger-color)';
            } else if (length > 500) {
                charCount.style.color = 'var(--warning-color)';
            } else {
                charCount.style.color = 'var(--text-secondary)';
            }
        }
        
        textInput.addEventListener('input', updateCharCount);
        updateCharCount(); // Initial count
    }
    
    // Auto-resize textarea
    if (textInput) {
        textInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
    }
    
    // Handle error messages from URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const error = urlParams.get('error');
    
    if (error === 'empty') {
        showNotification('Please enter text to analyze.', 'error');
    } else if (error === 'analysis_failed') {
        showNotification('Analysis failed. Please try again.', 'error');
    }
    
    // Animate result box if present
    const resultBox = document.querySelector('.result-box');
    if (resultBox) {
        // Animate confidence bar
        const confidenceFill = resultBox.querySelector('.confidence-fill');
        if (confidenceFill) {
            const width = confidenceFill.style.width;
            confidenceFill.style.width = '0%';
            setTimeout(() => {
                confidenceFill.style.width = width;
            }, 100);
        }
        
        // Scroll to result
        setTimeout(() => {
            resultBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 100);
    }
    
    // Add smooth scroll behavior
    document.documentElement.style.scrollBehavior = 'smooth';
});

/**
 * Show notification message with enhanced styling
 * @param {string} message - The message to display
 * @param {string} type - Type of notification (success, error, info)
 */
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existing = document.querySelectorAll('.notification');
    existing.forEach(n => n.remove());
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    
    // Add icon based on type
    const icons = {
        success: '✓',
        error: '✕',
        info: 'ℹ'
    };
    
    notification.innerHTML = `
        <span style="font-size: 1.25rem; font-weight: bold;">${icons[type] || icons.info}</span>
        <span>${message}</span>
    `;
    
    document.body.appendChild(notification);
    
    // Remove after 4 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease-out';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 300);
    }, 4000);
}
