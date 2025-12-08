/**
 * Sentiment Analyzer JavaScript
 * Client-side functionality for the sentiment analyzer
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Form validation
    const sentimentForm = document.getElementById('sentimentForm');
    if (sentimentForm) {
        sentimentForm.addEventListener('submit', function(e) {
            const textInput = document.getElementById('text_input');
            
            if (!textInput.value.trim()) {
                e.preventDefault();
                alert('Please enter some text to analyze.');
                return false;
            }
            
            // Show loading state
            const submitBtn = sentimentForm.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Analyzing...';
            }
        });
    }
    
    // Character counter (optional)
    const textInput = document.getElementById('text_input');
    if (textInput) {
        textInput.addEventListener('input', function() {
            const length = this.value.length;
            // You can add a character counter display here if needed
            console.log('Character count:', length);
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
});

/**
 * Show notification message
 * @param {string} message - The message to display
 * @param {string} type - Type of notification (success, error, info)
 */
function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background-color: ${type === 'error' ? '#e74c3c' : '#3498db'};
        color: white;
        border-radius: 4px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        z-index: 1000;
        animation: slideIn 0.3s ease-out;
    `;
    
    document.body.appendChild(notification);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// Add animation styles
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
