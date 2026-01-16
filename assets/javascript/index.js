document.addEventListener('DOMContentLoaded', function () {
    const loginForm = document.getElementById('login-form');
    const userInput = document.getElementById('user-input');
    const passwordInput = document.getElementById('password-input');
    const signInButton = document.getElementById('sign-in-button');
    const userError = document.getElementById('user-error');
    const passwordError = document.getElementById('password-error');

    // Forgot Password Elements
    const forgotPasswordModal = document.getElementById('forgot-password-modal');
    const forgotPasswordLink = document.getElementById('forgot-password-link');
    const closeModal = document.querySelector('.modal .close');
    const forgotPasswordForm = document.getElementById('forgot-password-form');
    const resetEmailInput = document.getElementById('reset-email-input');
    const sendResetButton = document.getElementById('send-reset-button');
    const buttonText = document.getElementById('button-text');
    const forgotMessage = document.getElementById('forgot-message');

    // --- STATE VARIABLES ---
    let isPasswordVisible = false;

    // --- HELPER FUNCTIONS ---
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function showMessage(element, message, isError = false) {
        element.style.display = 'block';
        element.textContent = message;
        element.className = isError ? 'error-message' : 'success-message';
    }

    function hideMessage(element) {
        element.style.display = 'none';
        element.textContent = '';
    }

    function setButtonLoading(button, textElement, isLoading) {
        if (isLoading) {
            button.disabled = true;
            textElement.innerHTML = '<span class="loading-spinner"></span>Sending...';
        } else {
            button.disabled = false;
            textElement.innerHTML = 'Send Reset Link';
        }
    }

    // Style error message elements safely
    if (userError && passwordError) {
        [userError, passwordError].forEach(error => {
            if (error) {
                error.style.color = 'red';
                error.style.fontSize = '12px';
                error.style.marginTop = '5px';
                error.style.marginBottom = '5px';
                error.style.display = 'none';
            }
        });
    }

    // --- LOGIN FORM SUBMISSION LOGIC ---
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            e.preventDefault();

            hideMessage(userError);
            hideMessage(passwordError);

            const selectedRole = document.querySelector('input[name="user_role"]:checked');
            if (!selectedRole) {
                showMessage(userError, 'Please select your role (Passenger or Driver).', true);
                return;
            }

            const userValue = userInput.value.trim();
            if (!userValue) {
                showMessage(userError, 'Please enter a username or email address.', true);
                return;
            }

            const formData = new FormData(loginForm);

            if (!isPasswordVisible) {
                formData.append('action', 'checkUser');
            } else {
                const passwordValue = passwordInput.value.trim();
                if (!passwordValue) {
                    showMessage(passwordError, 'Please enter your password.', true);
                    return;
                }
                formData.append('action', 'login');
            }

            fetch('index.php', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    if (!isPasswordVisible) {
                        passwordInput.style.display = 'block';
                        passwordInput.focus();
                        isPasswordVisible = true;
                        signInButton.textContent = 'Sign in';
                    } else {
                        if (data.redirect) {
                            window.location.href = data.redirect;
                        }
                    }
                } else {
                    const errorMessage = data.message || 'An error occurred.';
                    if (!isPasswordVisible) {
                        showMessage(userError, errorMessage, true);
                    } else {
                        showMessage(passwordError, errorMessage, true);
                    }
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                showMessage(userError, 'A network error occurred. Please try again later.', true);
            });
        });

        if (userInput) userInput.addEventListener('input', () => hideMessage(userError));
        if (passwordInput) passwordInput.addEventListener('input', () => hideMessage(passwordError));
    }

    // --- FORGOT PASSWORD MODAL LOGIC ---
    function resetModalState() {
        if (resetEmailInput) resetEmailInput.value = '';
        hideMessage(forgotMessage);
        setButtonLoading(sendResetButton, buttonText, false);
    }

    // Modal Event Listeners
    if (forgotPasswordLink && forgotPasswordModal && closeModal) {
        forgotPasswordLink.addEventListener('click', function (e) {
            e.preventDefault();
            forgotPasswordModal.style.display = 'block';
            resetModalState();
            // Focus on email input after modal is shown
            setTimeout(() => {
                if (resetEmailInput) resetEmailInput.focus();
            }, 100);
        });

        closeModal.addEventListener('click', function () {
            forgotPasswordModal.style.display = 'none';
            resetModalState();
        });

        // Close modal when clicking outside
        window.addEventListener('click', function (event) {
            if (event.target === forgotPasswordModal) {
                forgotPasswordModal.style.display = 'none';
                resetModalState();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && forgotPasswordModal.style.display === 'block') {
                forgotPasswordModal.style.display = 'none';
                resetModalState();
            }
        });
    }

    // Forgot Password Form Submission
    if (forgotPasswordForm) {
        forgotPasswordForm.addEventListener('submit', function (e) {
            e.preventDefault();
            
            const email = resetEmailInput ? resetEmailInput.value.trim() : '';
            
            // Validate email
            if (!email) {
                showMessage(forgotMessage, 'Please enter your email address.', true);
                return;
            }
            
            if (!isValidEmail(email)) {
                showMessage(forgotMessage, 'Please enter a valid email address.', true);
                return;
            }

            // Set loading state
            setButtonLoading(sendResetButton, buttonText, true);
            hideMessage(forgotMessage);

            // Prepare form data
            const formData = new FormData();
            formData.append('action', 'forgot-password');
            formData.append('forgot-email', email);

            console.log('Sending forgot password request for:', email); // Debug log

            // Send request
            fetch('index.php', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => {
                console.log('Response status:', response.status); // Debug log
                console.log('Response headers:', response.headers); // Debug log
                
                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    throw new Error('Response is not JSON. Server may have returned HTML error page.');
                }
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                return response.json();
            })
            .then(data => {
                console.log('Server response:', data); // Debug log
                setButtonLoading(sendResetButton, buttonText, false);
                
                if (data && data.status === 'success') {
                    showMessage(forgotMessage, data.message || 'Reset link sent successfully!', false);
                    
                    // If there's a reset link, show it prominently
                    if (data.reset_link) {
                        console.log('Reset link for testing:', data.reset_link);
                        
                        // Create a prominent button to open the reset link
                        const linkContainer = document.createElement('div');
                        linkContainer.style.cssText = `
                            margin-top: 15px;
                            padding: 15px;
                            background: linear-gradient(135deg, #28a745, #20c997);
                            border-radius: 8px;
                            text-align: center;
                        `;
                        
                        const linkButton = document.createElement('button');
                        linkButton.innerHTML = '<i class="fas fa-external-link-alt"></i> Open Password Reset Page';
                        linkButton.style.cssText = `
                            padding: 12px 20px;
                            background: white;
                            color: #28a745;
                            border: none;
                            border-radius: 6px;
                            cursor: pointer;
                            font-weight: 600;
                            font-size: 14px;
                            width: 100%;
                            transition: all 0.3s ease;
                        `;
                        
                        linkButton.onmouseover = function() {
                            this.style.background = '#f8f9fa';
                            this.style.transform = 'translateY(-1px)';
                        };
                        
                        linkButton.onmouseout = function() {
                            this.style.background = 'white';
                            this.style.transform = 'translateY(0)';
                        };
                        
                        linkButton.onclick = function() {
                            window.open(data.reset_link, '_blank');
                        };
                        
                        linkContainer.appendChild(linkButton);
                        forgotMessage.appendChild(linkContainer);
                    }
                    
                    // Auto-close modal after 5 seconds on success
                    setTimeout(() => {
                        if (forgotPasswordModal) {
                            forgotPasswordModal.style.display = 'none';
                            resetModalState();
                        }
                    }, 5000);
                } else {
                    const errorMsg = (data && data.message) ? data.message : 'An unknown error occurred.';
                    showMessage(forgotMessage, errorMsg, true);
                }
            })
            .catch(error => {
                console.error('Fetch error details:', error);
                setButtonLoading(sendResetButton, buttonText, false);
                
                let errorMessage = 'A network error occurred. Please try again later.';
                if (error.message.includes('JSON')) {
                    errorMessage = 'Server error occurred. Please check the console for details.';
                }
                
                showMessage(forgotMessage, errorMessage, true);
            });
        });
    }

    // Real-time email validation
    if (resetEmailInput) {
        resetEmailInput.addEventListener('input', function () {
            hideMessage(forgotMessage);
            
            const email = this.value.trim();
            if (email && !isValidEmail(email)) {
                this.style.borderColor = '#dc3545';
            } else {
                this.style.borderColor = '#e9ecef';
            }
        });

        // Clear validation styling on focus
        resetEmailInput.addEventListener('focus', function () {
            this.style.borderColor = '#007bff';
        });

        resetEmailInput.addEventListener('blur', function () {
            if (!this.value.trim()) {
                this.style.borderColor = '#e9ecef';
            }
        });
    }
});