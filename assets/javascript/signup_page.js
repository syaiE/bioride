document.addEventListener('DOMContentLoaded', function () {
    // Form elements
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    const passwordMatchMessage = document.getElementById('password-match-message');
    const form = document.getElementById('createAccountForm');
    const termsCheckbox = document.querySelector('input[name="agree_w_tnc"]');
    const genderInputs = document.querySelectorAll('input[name="gender"]');
    const driverFields = document.getElementById('driver-fields');
    const roleInputs = document.querySelectorAll('input[name="user_role"]');
    const passwordRequirements = document.querySelector('.password-requirements');
    const createAccountBtn = document.getElementById('createAccountBtn');
    const createDriverAccountBtn = document.getElementById('createDriverAccountBtn');
    const verificationEmailInput = document.getElementById('email');
    const verificationCodeSection = document.getElementById('verificationCodeSection');
    const verificationCodeInput = document.getElementById('verification_code');
    const verifyCodeBtn = document.getElementById('verifyCodeBtn');
    const resendCodeBtn = document.getElementById('resendCodeBtn');
    const sendVerificationCodeBtn = document.getElementById('sendVerificationCodeBtn');
    const idNumberInput = document.getElementById('id_number');
    const usernameInput = document.getElementById('username');

    // OTP state variables
    let verificationCodeSent = false;
    let verificationCodeVerified = false;
    let verificationCodeTimer = null;
    let resendTimer = null;
    let currentVerificationEmail = '';

    // Password validation criteria
    const passwordCriteria = {
        length: password => password.length >= 12,
        uppercase: password => /[A-Z]/.test(password),
        lowercase: password => /[a-z]/.test(password),
        number: password => /[0-9]/.test(password),
        special: password => /[!@#$%^&*(),.?":{}|<>]/.test(password)
    };

    // Enhanced message display function
    function showMessage(message, isError = false, duration = 5000) {
        // Remove existing messages first
        document.querySelectorAll('.message.dynamic-message').forEach(msg => msg.remove());

        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${isError ? 'error' : 'success'} dynamic-message alert alert-${isError ? 'danger' : 'success'} position-fixed`;
        messageDiv.style.cssText = `
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1050;
            min-width: 300px;
            max-width: 90vw;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-radius: 8px;
            font-weight: 500;
            animation: slideInFromTop 0.3s ease-out;
        `;
        messageDiv.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-${isError ? 'exclamation-triangle' : 'check-circle'} me-2"></i>
                ${message}
            </div>
        `;

        document.body.appendChild(messageDiv);

        // Auto-remove after specified duration
        setTimeout(() => {
            if (messageDiv.parentNode) {
                messageDiv.remove();
            }
        }, duration);
    }

    // Enhanced email validation
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email) && email.length <= 254;
    }

    // Username validation
    function validateUsername(username) {
        const usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;
        return usernameRegex.test(username);
    }

    // Show/hide password requirements
    if (passwordInput && passwordRequirements) {
        passwordInput.addEventListener('focus', function() {
            passwordRequirements.style.display = 'block';
        });

        passwordInput.addEventListener('blur', function() {
            if (!this.value) {
                passwordRequirements.style.display = 'none';
            }
        });
    }

    // Update password requirements UI
    function updatePasswordRequirements(password) {
        if (!passwordRequirements) return;
        
        for (const [criterion, validator] of Object.entries(passwordCriteria)) {
            const element = document.getElementById(criterion);
            if (!element) continue;
            const icon = element.querySelector('i');
            if (!icon) continue;

            if (validator(password)) {
                element.classList.remove('text-danger');
                element.classList.add('text-success');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-check');
            } else {
                element.classList.remove('text-success');
                element.classList.add('text-danger');
                icon.classList.remove('fa-check');
                icon.classList.add('fa-times');
            }
        }
    }

    // Enhanced password matching
    function checkPasswordMatch() {
        if (!passwordInput || !confirmPasswordInput || !passwordMatchMessage) return;
        
        const password = passwordInput.value;
        const confirmPassword = confirmPasswordInput.value;
        
        if (confirmPassword && password !== confirmPassword) {
            passwordMatchMessage.textContent = 'Passwords do not match';
            passwordMatchMessage.style.display = 'block';
            passwordMatchMessage.className = 'text-danger small mt-1';
            confirmPasswordInput.setCustomValidity('Passwords do not match');
            confirmPasswordInput.classList.add('is-invalid');
            confirmPasswordInput.classList.remove('is-valid');
        } else if (confirmPassword && password === confirmPassword) {
            passwordMatchMessage.textContent = 'Passwords match';
            passwordMatchMessage.style.display = 'block';
            passwordMatchMessage.className = 'text-success small mt-1';
            confirmPasswordInput.setCustomValidity('');
            confirmPasswordInput.classList.remove('is-invalid');
            confirmPasswordInput.classList.add('is-valid');
        } else if (!confirmPassword) {
            passwordMatchMessage.style.display = 'none';
            confirmPasswordInput.setCustomValidity('');
            confirmPasswordInput.classList.remove('is-invalid', 'is-valid');
        }
    }

    // Enhanced event listeners
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            updatePasswordRequirements(this.value);
            checkPasswordMatch();
        });
    }

    if (confirmPasswordInput) {
        confirmPasswordInput.addEventListener('input', checkPasswordMatch);
    }

    // Username validation (removed auto-check since backend doesn't have check_username action)
    if (usernameInput) {
        usernameInput.addEventListener('input', function() {
            const username = this.value.trim();
            if (username && validateUsername(username)) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else if (username) {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-valid', 'is-invalid');
            }
        });
    }

    // Enhanced role selection
    roleInputs.forEach(input => {
        input.addEventListener('change', function() {
            const isDriver = this.value === 'driver';
            
            if (driverFields) {
                driverFields.style.display = isDriver ? 'block' : 'none';
            }
            
            if (createAccountBtn) {
                createAccountBtn.style.display = isDriver ? 'none' : 'block';
            }
            if (createDriverAccountBtn) {
                createDriverAccountBtn.style.display = isDriver ? 'block' : 'none';
            }

            // Update required status for driver fields
            if (driverFields) {
                driverFields.querySelectorAll('input').forEach(driverInput => {
                    driverInput.required = isDriver;
                    if (isDriver) {
                        driverInput.classList.remove('is-valid', 'is-invalid');
                    }
                });
            }
        });
    });

    // Enhanced verification code sending
    async function sendVerificationCode(email) {
        if (!isValidEmail(email)) {
            showMessage('Please enter a valid email address.', true);
            if (verificationEmailInput) verificationEmailInput.focus();
            return false;
        }

        // Reset verification state if email changed
        if (currentVerificationEmail && currentVerificationEmail !== email) {
            verificationCodeVerified = false;
            resetVerificationUI();
        }
        
        currentVerificationEmail = email;
        
        if (sendVerificationCodeBtn) {
            sendVerificationCodeBtn.disabled = true;
            sendVerificationCodeBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Sending...';
        }

        try {
            const response = await fetch('insert.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=send_verification_code&email=${encodeURIComponent(email)}`
            });

            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }

            const contentType = response.headers.get("content-type");
            if (!contentType || !contentType.includes("application/json")) {
                const text = await response.text();
                console.error('Server response:', text);
                throw new Error('Server returned non-JSON response');
            }

            const data = await response.json();

            if (data.status === 'success') {
                showMessage(`Verification code sent to ${email}. Check your inbox and spam folder.`);
                verificationCodeSent = true;
                verificationCodeVerified = false;
                
                if (verificationCodeSection) {
                    verificationCodeSection.style.display = 'block';
                }
                if (verificationCodeInput) {
                    verificationCodeInput.value = '';
                    verificationCodeInput.focus();
                }
                
                startResendTimer();
                startVerificationCodeTimer();

                // Development helper (remove in production)
                if (data.debug_code) {
                    console.log('🔑 Verification code (DEV):', data.debug_code);
                }
                return true;
            } else {
                showMessage(data.message || 'Failed to send verification code. Please try again.', true);
                return false;
            }
        } catch (error) {
            console.error('Error sending verification code:', error);
            showMessage('Network error occurred. Please check your connection and try again.', true);
            return false;
        } finally {
            if (sendVerificationCodeBtn) {
                sendVerificationCodeBtn.disabled = false;
                sendVerificationCodeBtn.textContent = 'Send Verification Code';
            }
        }
    }

    // Enhanced verification code verification
    async function verifyVerificationCode(email, code) {
        if (!isValidEmail(email)) {
            showMessage('Invalid email address.', true);
            return false;
        }

        if (!/^\d{6}$/.test(code)) {
            showMessage('Please enter a valid 6-digit verification code.', true);
            if (verificationCodeInput) verificationCodeInput.focus();
            return false;
        }

        if (verifyCodeBtn) {
            verifyCodeBtn.disabled = true;
            verifyCodeBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Verifying...';
        }

        try {
            const response = await fetch('insert.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=verify_verification_code&email=${encodeURIComponent(email)}&code=${encodeURIComponent(code)}`
            });

            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }

            const data = await response.json();

            if (data.status === 'success') {
                showMessage('✅ Email verified successfully!');
                
                if (verificationCodeInput) {
                    verificationCodeInput.classList.add('is-valid');
                    verificationCodeInput.classList.remove('is-invalid');
                }
                
                if (verifyCodeBtn) {
                    verifyCodeBtn.innerHTML = '<i class="fas fa-check me-2"></i>Verified!';
                    verifyCodeBtn.classList.remove('btn-primary');
                    verifyCodeBtn.classList.add('btn-success');
                    verifyCodeBtn.disabled = true;
                }

                clearTimeout(verificationCodeTimer);
                clearTimeout(resendTimer);
                
                if (resendCodeBtn) {
                    resendCodeBtn.style.display = 'none';
                }
                
                verificationCodeVerified = true;
                
                // Disable email input after successful verification
                if (verificationEmailInput) {
                    verificationEmailInput.disabled = true;
                }
                if (sendVerificationCodeBtn) {
                    sendVerificationCodeBtn.style.display = 'none';
                }
                
                return true;
            } else {
                showMessage(data.message || 'Invalid or expired verification code.', true);
                if (verificationCodeInput) {
                    verificationCodeInput.classList.add('is-invalid');
                    verificationCodeInput.classList.remove('is-valid');
                    verificationCodeInput.select();
                }
                verificationCodeVerified = false;
                return false;
            }
        } catch (error) {
            console.error('Error verifying code:', error);
            showMessage('Network error occurred during verification. Please try again.', true);
            if (verificationCodeInput) {
                verificationCodeInput.classList.add('is-invalid');
            }
            verificationCodeVerified = false;
            return false;
        } finally {
            if (!verificationCodeVerified && verifyCodeBtn) {
                verifyCodeBtn.disabled = false;
                verifyCodeBtn.innerHTML = 'Verify Code';
            }
        }
    }

    // Reset verification UI
    function resetVerificationUI() {
        if (verificationCodeSection) {
            verificationCodeSection.style.display = 'none';
        }
        if (verificationCodeInput) {
            verificationCodeInput.value = '';
            verificationCodeInput.classList.remove('is-valid', 'is-invalid');
        }
        if (verifyCodeBtn) {
            verifyCodeBtn.innerHTML = 'Verify Code';
            verifyCodeBtn.classList.remove('btn-success');
            verifyCodeBtn.classList.add('btn-primary');
            verifyCodeBtn.disabled = false;
        }
        if (resendCodeBtn) {
            resendCodeBtn.style.display = 'none';
        }
        if (verificationEmailInput) {
            verificationEmailInput.disabled = false;
        }
        if (sendVerificationCodeBtn) {
            sendVerificationCodeBtn.style.display = 'inline-block';
        }
        
        clearTimeout(verificationCodeTimer);
        clearTimeout(resendTimer);
        
        verificationCodeSent = false;
        verificationCodeVerified = false;
    }

    // Enhanced resend timer
    function startResendTimer() {
        if (!resendCodeBtn) return;
        
        resendCodeBtn.style.display = 'inline-block';
        resendCodeBtn.disabled = true;
        let seconds = 60;
        resendCodeBtn.innerHTML = `<i class="fas fa-clock me-2"></i>Resend Code (${seconds}s)`;

        if (resendTimer) clearInterval(resendTimer);

        resendTimer = setInterval(() => {
            seconds--;
            if (seconds > 0) {
                resendCodeBtn.innerHTML = `<i class="fas fa-clock me-2"></i>Resend Code (${seconds}s)`;
            } else {
                clearInterval(resendTimer);
                resendCodeBtn.innerHTML = '<i class="fas fa-redo me-2"></i>Resend Code';
                resendCodeBtn.disabled = false;
            }
        }, 1000);
    }

    // Enhanced verification timer
    function startVerificationCodeTimer() {
        if (verificationCodeTimer) clearTimeout(verificationCodeTimer);

        verificationCodeTimer = setTimeout(() => {
            if (!verificationCodeVerified) {
                showMessage('Verification code expired. Please request a new one.', true);
                resetVerificationUI();
            }
        }, 1 * 60 * 1000); 
    }

    // Enhanced event listeners for verification
    if (sendVerificationCodeBtn) {
        sendVerificationCodeBtn.addEventListener('click', () => {
            if (verificationEmailInput) {
                const email = verificationEmailInput.value.trim();
                if (email) {
                    sendVerificationCode(email);
                } else {
                    showMessage('Please enter your email address first.', true);
                    verificationEmailInput.focus();
                }
            }
        });
    }

    if (verifyCodeBtn) {
        verifyCodeBtn.addEventListener('click', async () => {
            if (verificationEmailInput && verificationCodeInput) {
                const email = verificationEmailInput.value.trim();
                const code = verificationCodeInput.value.trim();
                await verifyVerificationCode(email, code);
            }
        });
    }

    if (resendCodeBtn) {
        resendCodeBtn.addEventListener('click', () => {
            if (verificationEmailInput) {
                const email = verificationEmailInput.value.trim();
                if (email) {
                    if (verificationCodeInput) {
                        verificationCodeInput.value = '';
                        verificationCodeInput.classList.remove('is-valid', 'is-invalid');
                    }
                    if (verifyCodeBtn) {
                        verifyCodeBtn.innerHTML = 'Verify Code';
                        verifyCodeBtn.classList.remove('btn-success');
                        verifyCodeBtn.classList.add('btn-primary');
                        verifyCodeBtn.disabled = false;
                    }
                    verificationCodeVerified = false;
                    
                    sendVerificationCode(email);
                }
            }
        });
    }

    // Enhanced email input validation
    if (verificationEmailInput) {
        verificationEmailInput.addEventListener('input', function() {
            const email = this.value.trim();
            
            // Reset verification if email changed
            if (currentVerificationEmail && currentVerificationEmail !== email && verificationCodeSent) {
                resetVerificationUI();
                showMessage('Email changed. Please verify your new email address.', false, 3000);
            }
            
            // Enable/disable send button
            if (sendVerificationCodeBtn) {
                sendVerificationCodeBtn.disabled = !email || !isValidEmail(email);
            }
            
            // Visual feedback
            if (email && isValidEmail(email)) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else if (email) {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-valid', 'is-invalid');
            }
        });

        // Initial state
        if (sendVerificationCodeBtn) {
            const initialEmail = verificationEmailInput.value.trim();
            sendVerificationCodeBtn.disabled = !initialEmail || !isValidEmail(initialEmail);
        }
    }

    // Enhanced verification code input
    if (verificationCodeInput) {
        verificationCodeInput.addEventListener('input', function() {
            // Auto-format and limit to 6 digits
            this.value = this.value.replace(/\D/g, '').substring(0, 6);
            
            // Auto-verify when 6 digits entered
            if (this.value.length === 6 && verificationEmailInput) {
                const email = verificationEmailInput.value.trim();
                if (email && isValidEmail(email)) {
                    verifyVerificationCode(email, this.value);
                }
            }
        });

        // Handle paste events
        verificationCodeInput.addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedText = (e.clipboardData || window.clipboardData).getData('text');
            const digits = pastedText.replace(/\D/g, '').substring(0, 6);
            this.value = digits;
            
            if (digits.length === 6 && verificationEmailInput) {
                const email = verificationEmailInput.value.trim();
                if (email && isValidEmail(email)) {
                    verifyVerificationCode(email, digits);
                }
            }
        });
    }

    // Enhanced form validation
    function validateForm() {
        const errors = [];

        // Role validation
        const selectedRole = document.querySelector('input[name="user_role"]:checked');
        if (!selectedRole) {
            errors.push('Please select your role (Passenger or Driver).');
        }

        // Email verification validation
        if (!verificationEmailInput || !verificationEmailInput.value.trim() || !isValidEmail(verificationEmailInput.value.trim())) {
            errors.push('Please enter a valid email address.');
        } else if (!verificationCodeSent) {
            errors.push('Please send a verification code to your email.');
        } else if (!verificationCodeVerified) {
            errors.push('Please verify your email address using the code sent.');
        }

        // Username validation
        const username = usernameInput ? usernameInput.value.trim() : '';
        if (!username) {
            errors.push('Please enter a username.');
        } else if (!validateUsername(username)) {
            errors.push('Username must be 3-20 characters long and contain only letters, numbers, and underscores.');
        }

        const firstName = form.elements['first_user_name']?.value.trim();
        const lastName = form.elements['last_user_name']?.value.trim();
        if (!firstName) errors.push('Please enter your first name.');
        if (!lastName) errors.push('Please enter your last name.');

        // ID number validation
        if (!idNumberInput || !idNumberInput.value.trim()) {
            errors.push('Please enter your identification number.');
        }

        // Gender validation
        const selectedGender = document.querySelector('input[name="gender"]:checked');
        if (!selectedGender) {
            errors.push('Please select your gender.');
        }

        // Password validation
        if (!passwordInput) {
            errors.push('Password field not found.');
        } else {
            const password = passwordInput.value;
            const allCriteriaMet = Object.values(passwordCriteria).every(validator => validator(password));
            if (!allCriteriaMet) {
                errors.push('Please ensure your password meets all security requirements.');
            }

            if (!confirmPasswordInput || password !== confirmPasswordInput.value) {
                errors.push('Passwords do not match. Please confirm your password.');
            }
        }

        // Driver-specific validation
        if (selectedRole && selectedRole.value === 'driver') {
            const licenseNumber = document.getElementById('license_number')?.value.trim();
            const vehicleNumber = document.getElementById('vehicle_number')?.value.trim();
            const vehicleModel = document.getElementById('vehicle_model')?.value.trim();

            if (!licenseNumber) errors.push('Please enter your license number.');
            if (!vehicleNumber) errors.push('Please enter your vehicle number.');
            if (!vehicleModel) errors.push('Please enter your vehicle model.');
        }

        // Terms and conditions validation
        if (!termsCheckbox || !termsCheckbox.checked) {
            errors.push('You must agree to the Terms & Conditions to create an account.');
        }

        // Show first error and focus relevant field
        if (errors.length > 0) {
            showMessage(errors[0], true);
            return false;
        }

        return true;
    }

    // Enhanced form submission
    if (form) {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            
            if (!validateForm()) {
                return;
            }

            const currentSubmitButton = document.querySelector('button[type="submit"]:not([style*="display: none"])');
            const originalButtonText = currentSubmitButton?.textContent || 'Create Account';
            
            if (currentSubmitButton) {
                currentSubmitButton.disabled = true;
                currentSubmitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Creating Account...';
            }

            const formData = new FormData(form);
            if (verificationEmailInput) {
                formData.set('email', verificationEmailInput.value.trim());
            }
            formData.append('action', 'create_account');

            try {
                const response = await fetch('insert.php', {
                    method: 'POST',
                    body: formData
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }

                const contentType = response.headers.get("content-type");
                if (!contentType || !contentType.includes("application/json")) {
                    const text = await response.text();
                    console.error('Non-JSON response:', text);
                    throw new Error('Server returned invalid response format.');
                }

                const data = await response.json();

                if (data.status === 'success') {
                    showMessage('🎉 Account created successfully! Redirecting to login page...', false, 3000);
                    
                    // Store user preference for better UX
                    localStorage.setItem('selectedRole', formData.get('user_role'));
                    localStorage.setItem('rememberedEmail', formData.get('email'));
                    
                    // Disable form to prevent double submission
                    form.style.pointerEvents = 'none';
                    form.style.opacity = '0.7';
                    
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 2000);
                } else {
                    throw new Error(data.message || 'Account creation failed.');
                }
            } catch (error) {
                console.error('Error creating account:', error);
                showMessage(`Account creation failed: ${error.message}`, true);
            } finally {
                if (currentSubmitButton) {
                    currentSubmitButton.disabled = false;
                    currentSubmitButton.innerHTML = originalButtonText;
                }
            }
        });
    }

    // Add CSS for animations
    if (!document.getElementById('signup-animations')) {
        const style = document.createElement('style');
        style.id = 'signup-animations';
        style.textContent = `
            @keyframes slideInFromTop {
                from {
                    transform: translateY(-100%);
                    opacity: 0;
                }
                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }
            .dynamic-message {
                animation: slideInFromTop 0.3s ease-out;
            }
        `;
        document.head.appendChild(style);
    }
});