class AjaxHandler {
    static post(url, data, callback) {
        const formData = new FormData();
        for (const key in data) {
            formData.append(key, data[key]);
        }

        fetch(url, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => callback(data))
        .catch(error => {
            console.error('Error:', error);
            callback({ success: false, message: 'Network error' });
        });
    }
}

function showNotification(message, type, duration = 3000) {
    const container = document.getElementById('notification-container');
    if (!container) return;

    const notification = document.createElement('div');
    notification.className = `p-4 mb-4 rounded-lg ${type === 'success' ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-red-100 text-red-800 border border-red-200'}`;
    notification.innerHTML = `<p>${message}</p>`;

    container.appendChild(notification);

    setTimeout(() => {
        notification.remove();
    }, duration);
}

function showSpinner(show) {
    // Implement spinner if needed, for now just log
    console.log('Spinner:', show);
}