document.addEventListener('DOMContentLoaded', function() {
    // Find all buttons with the class 'copy-btn'
    const copyButtons = document.querySelectorAll('.copy-btn');

    copyButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Get the account number from the 'data-copy' attribute
            const textToCopy = this.dataset.copy;

            // Use the modern Navigator Clipboard API
            navigator.clipboard.writeText(textToCopy).then(() => {
                // Success feedback
                const originalIcon = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check text-success"></i>'; // Change icon to a checkmark

                // Revert the icon back after 2 seconds
                setTimeout(() => {
                    this.innerHTML = originalIcon;
                }, 2000);

            }).catch(err => {
                // Error feedback
                console.error('Failed to copy text: ', err);
                alert('Failed to copy text.');
            });
        });
    });
});