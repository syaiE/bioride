document.addEventListener('DOMContentLoaded', function() {
    // Only run the script if we are on the reset form page
    const passwordInput = document.getElementById('new-password');
    if (!passwordInput) return;

    const resetBtn = document.getElementById('resetBtn');
    const expiryTimer = document.getElementById('expiry-timer');
    
    const requirements = {
        length: document.getElementById('length'),
        uppercase: document.getElementById('uppercase'),
        lowercase: document.getElementById('lowercase'),
        number: document.getElementById('number'),
        special: document.getElementById('special')
    };

    // --- COUNTDOWN TIMER ---
    if (expiryTimer && window.resetSecondsLeft > 0) {
        let timeLeft = window.resetSecondsLeft;
        
        const updateCountdown = () => {
            if (timeLeft <= 0) {
                expiryTimer.innerHTML = '<strong><i class="fas fa-times-circle"></i> This link has expired.</strong>';
                passwordInput.disabled = true;
                resetBtn.disabled = true;
                clearInterval(timerInterval);
                return;
            }
            const minutes = Math.floor(timeLeft / 60);
            const seconds = (timeLeft % 60).toString().padStart(2, '0');
            expiryTimer.innerHTML = `<i class="far fa-clock"></i> Link expires in: <strong>${minutes}:${seconds}</strong>`;
            timeLeft--;
        };
        
        updateCountdown();
        const timerInterval = setInterval(updateCountdown, 1000);
    } else if (expiryTimer) {
         expiryTimer.innerHTML = '<strong><i class="fas fa-times-circle"></i> This link has expired.</strong>';
    }

    // --- PASSWORD VALIDATION ---
    passwordInput.addEventListener('input', function() {
        const password = this.value;
        let allValid = true;

        const checks = {
            length: password.length >= 12,
            uppercase: /[A-Z]/.test(password),
            lowercase: /[a-z]/.test(password),
            number: /[0-9]/.test(password),
            special: /[!@#$%^&*(),.?":{}|<>]/.test(password)
        };

        for (const key in checks) {
            updateRequirement(requirements[key], checks[key]);
            if (!checks[key]) allValid = false;
        }

        resetBtn.disabled = !allValid;
    });

    function updateRequirement(element, isValid) {
        if (!element) return;
        const icon = element.querySelector('i');
        if (isValid) {
            element.className = 'requirement valid';
            icon.className = 'fas fa-check-circle';
        } else {
            element.className = 'requirement invalid';
            icon.className = 'fas fa-times-circle';
        }
    }
    
    // --- FORM SUBMISSION UX ---
    const form = passwordInput.closest('form');
    if(form) {
        form.addEventListener('submit', function() {
            // Provide visual feedback when the button is clicked
            if (!resetBtn.disabled) {
                resetBtn.disabled = true;
                resetBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Resetting...';
            }
        });
    }
});