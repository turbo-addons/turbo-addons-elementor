// tr-custom-alert.js
document.addEventListener('DOMContentLoaded', function () {
    // Use a delegation approach if the buttons are dynamically added
    document.body.addEventListener('click', function (event) {
        // Check if the clicked element has the class 'trad-fancy-alert-close-button'
        if (event.target.classList.contains('trad-fancy-alert-close-button')) {
            const alertContainer = event.target.closest('.trad-fancy-alert-container');
            if (alertContainer) {
                alertContainer.style.display = 'none';
            }
        }
    });
});
