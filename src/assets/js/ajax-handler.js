/**
 * AJAX Handler Utility
 * Reusable functions for AJAX requests throughout the application
 */

const AjaxHandler = {
    /**
     * Make an AJAX POST request
     * @param {string} url - The endpoint URL
     * @param {object} data - Form data or object to send
     * @param {function} callback - Success callback function
     * @param {function} errorCallback - Error callback function
     */
    post: function(url, data, callback, errorCallback) {
        const formData = new FormData();
        
        // Convert object to FormData
        for (let key in data) {
            if (data.hasOwnProperty(key)) {
                formData.append(key, data[key]);
            }
        }

        fetch(url, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (callback) callback(data);
        })
        .catch(error => {
            if (errorCallback) {
                errorCallback(error);
            } else {
                console.error('AJAX Error:', error);
            }
        });
    },

    /**
     * Make an AJAX GET request
     * @param {string} url - The endpoint URL
     * @param {function} callback - Success callback function
     * @param {function} errorCallback - Error callback function
     */
    get: function(url, callback, errorCallback) {
        fetch(url, {
            method: 'GET'
        })
        .then(response => response.json())
        .then(data => {
            if (callback) callback(data);
        })
        .catch(error => {
            if (errorCallback) {
                errorCallback(error);
            } else {
                console.error('AJAX Error:', error);
            }
        });
    },

    /**
     * Submit a form via AJAX
     * @param {HTMLFormElement} form - The form element
     * @param {string} endpoint - The form endpoint
     * @param {function} successCallback - Success callback
     * @param {function} errorCallback - Error callback
     */
    submitForm: function(form, endpoint, successCallback, errorCallback) {
        const formData = new FormData(form);

        fetch(endpoint, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (successCallback) successCallback(data);
        })
        .catch(error => {
            if (errorCallback) {
                errorCallback(error);
            } else {
                console.error('Form submission error:', error);
            }
        });
    }
};

/**
 * Show notification/alert message
 * @param {string} message - The message text
 * @param {string} type - 'success', 'error', 'info', 'warning'
 * @param {number} duration - Duration in milliseconds (0 = permanent)
 */
function showNotification(message, type = 'info', duration = 3000) {
    const notification = document.createElement('div');
    const bgColor = {
        'success': 'bg-green-100 border-green-400 text-green-700',
        'error': 'bg-red-100 border-red-400 text-red-700',
        'info': 'bg-blue-100 border-blue-400 text-blue-700',
        'warning': 'bg-yellow-100 border-yellow-400 text-yellow-700'
    };

    notification.className = `border px-4 py-3 rounded relative mb-4 ${bgColor[type] || bgColor['info']}`;
    notification.innerHTML = message;

    // Add to top of main content or body
    const mainContent = document.querySelector('.main-content') || document.body;
    mainContent.insertBefore(notification, mainContent.firstChild);

    // Auto remove after duration
    if (duration > 0) {
        setTimeout(() => {
            notification.remove();
        }, duration);
    }

    return notification;
}

/**
 * Loading spinner
 */
function showSpinner(show = true) {
    let spinner = document.getElementById('loading-spinner');
    if (!spinner) {
        spinner = document.createElement('div');
        spinner.id = 'loading-spinner';
        spinner.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden';
        spinner.innerHTML = `
            <div class="bg-white rounded-lg p-8 flex flex-col items-center">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
                <p class="mt-4 text-gray-700">Loading...</p>
            </div>
        `;
        document.body.appendChild(spinner);
    }

    if (show) {
        spinner.classList.remove('hidden');
    } else {
        spinner.classList.add('hidden');
    }
}
