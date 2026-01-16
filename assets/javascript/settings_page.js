document.addEventListener('DOMContentLoaded', function() {
    const deleteConfirmInput = document.getElementById('deleteConfirmInput');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    const deleteAccountForm = document.getElementById('deleteAccountForm');
    
    // Get the username from the HTML data attribute instead of PHP
    const usernameElement = document.querySelector('[data-username]');
    const requiredUsername = usernameElement ? usernameElement.dataset.username : '';
    
    if (deleteConfirmInput && confirmDeleteBtn && requiredUsername) {
        deleteConfirmInput.addEventListener('keyup', function() {
            // Enable the delete button only if the typed username matches
            if (this.value === requiredUsername) {
                confirmDeleteBtn.disabled = false;
                confirmDeleteBtn.classList.remove('btn-secondary');
                confirmDeleteBtn.classList.add('btn-danger');
            } else {
                confirmDeleteBtn.disabled = true;
                confirmDeleteBtn.classList.remove('btn-danger');
                confirmDeleteBtn.classList.add('btn-secondary');
            }
        });
    }
    
    // Add profile picture preview functionality
    const profilePicInput = document.getElementById('profile_pic');
    const profilePicPreview = document.querySelector('.img-fluid.rounded-circle');
    
    if (profilePicInput && profilePicPreview) {
        profilePicInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validate file type
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Please select a valid image file (JPG, JPEG, PNG, or GIF).');
                    this.value = '';
                    return;
                }
                
                // Validate file size (5MB limit)
                if (file.size > 5000000) {
                    alert('File size must be less than 5MB.');
                    this.value = '';
                    return;
                }
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    profilePicPreview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Add form validation
    const profileForm = document.querySelector('form[action="update_user_profile.php"]');
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            const firstName = document.querySelector('input[name="user_firstname"]').value.trim();
            const lastName = document.querySelector('input[name="user_lastname"]').value.trim();
            const username = document.querySelector('input[name="user_username"]').value.trim();
            
            if (!firstName || !lastName || !username) {
                e.preventDefault();
                alert('Please fill in all required fields (First Name, Last Name, and Username).');
                return false;
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
            }
        });
    }
});