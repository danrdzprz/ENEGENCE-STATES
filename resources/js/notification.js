/**
 * Displays a global Bootstrap Toast notification.
 * @param {string} message - The text content to display.
 * @param {string} type - 'success' or 'danger' (error).
 */
function showNotification(message, type = 'success') {
    const container = document.querySelector('.toast-container');
    if (!container) return;

    // Set configuration variables based on status type
    const bgClass = type === 'success' ? 'bg-success' : 'bg-danger';
    const iconClass = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
    const headerTitle = type === 'success' ? 'Success' : 'Error';

    // Unique ID to manage individual instances
    const toastId = 'toast-' + Date.now();

    // Create the raw Bootstrap HTML layout structure
    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-white ${bgClass} border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4000">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center">
                    <i class="bi ${iconClass} me-2 fs-5"></i>
                    <div>${message}</div>
                </div>
                <button type="button" class="btn-close btn-close-white m-auto me-2" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;

    // Append to the wrapper container
    container.insertAdjacentHTML('beforeend', toastHtml);

    // Initialize and trigger the specific DOM instance using Bootstrap's API
    const toastElement = document.getElementById(toastId);
    const bootstrapToast = new bootstrap.Toast(toastElement);
    bootstrapToast.show();

    // Remove the element completely from the DOM after it hides to save browser memory
    toastElement.addEventListener('hidden.bs.toast', function () {
        toastElement.remove();
    });
}

export default showNotification;