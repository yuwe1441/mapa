document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    const togglePassword = document.getElementById('toggle-password');
    const passwordInput = document.getElementById('password');
    
    // Password toggle functionality
    if (togglePassword && passwordInput) {
        const eyeIcon = togglePassword.querySelector('i');
        
        // Function to update the toggle state
        const updateToggleState = (isPassword) => {
            if (isPassword) {
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
                togglePassword.setAttribute('aria-label', 'Hide password');
                togglePassword.classList.add('active');
            } else {
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
                togglePassword.setAttribute('aria-label', 'Show password');
                togglePassword.classList.remove('active');
            }
        };
        
        // Initialize the toggle state
        updateToggleState(passwordInput.type === 'password');
        
        // Toggle password visibility
        const togglePasswordVisibility = (e) => {
            if (e) e.preventDefault();
            
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            updateToggleState(!isPassword);
            
            // Keep focus on the input for better UX
            passwordInput.focus();
        };
        
        // Add click event
        togglePassword.addEventListener('mousedown', function(e) {
            e.preventDefault();
            togglePasswordVisibility(e);
        });
        
        // Add keyboard support (space or enter)
        togglePassword.addEventListener('keydown', function(e) {
            if (e.key === ' ' || e.key === 'Enter') {
                e.preventDefault();
                togglePasswordVisibility(e);
            }
        });
        
        // Ensure proper tab order
        togglePassword.setAttribute('tabindex', '0');
    }
    
    // User type selection
    const adminOption = document.getElementById('admin-option');
    const deskOfficerOption = document.getElementById('desk-officer-option');
    const userTypeInput = document.getElementById('user_type');
    
    if (adminOption && deskOfficerOption && userTypeInput) {
        adminOption.addEventListener('click', function() {
            adminOption.classList.add('active');
            deskOfficerOption.classList.remove('active');
            userTypeInput.value = 'admin';
        });

        deskOfficerOption.addEventListener('click', function() {
            deskOfficerOption.classList.add('active');
            adminOption.classList.remove('active');
            userTypeInput.value = 'desk-officer';
        });
    }
    
    // Forgot password functionality
    const forgotPasswordLink = document.getElementById('forgot-password-link');
    const forgotPasswordModal = document.getElementById('forgot-password-modal');
    const closeModal = document.querySelector('.close-modal');
    const resetForm = document.getElementById('reset-password-form');
    const resetMessage = document.getElementById('reset-message');
    
    function closeForgotPasswordModal() {
        if (forgotPasswordModal) {
            forgotPasswordModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            if (resetMessage) {
                resetMessage.className = 'reset-message';
                resetMessage.textContent = '';
            }
            if (resetForm) resetForm.reset();
        }
    }
    
    if (forgotPasswordLink && forgotPasswordModal) {
        // Open modal
        forgotPasswordLink.addEventListener('click', function(e) {
            e.preventDefault();
            forgotPasswordModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        });
        
        // Close modal
        if (closeModal) {
            closeModal.addEventListener('click', closeForgotPasswordModal);
        }
        
        // Close when clicking outside
        window.addEventListener('click', function(e) {
            if (e.target === forgotPasswordModal) {
                closeForgotPasswordModal();
            }
        });
        
        // Handle reset form
        if (resetForm && resetMessage) {
            resetForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const email = document.getElementById('reset-email')?.value;
                const submitButton = this.querySelector('button[type="submit"]');
                
                if (email && submitButton) {
                    const originalText = submitButton.innerHTML;
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
                    
                    resetMessage.textContent = 'Processing your request...';
                    resetMessage.className = 'reset-message success';
                    
                    // Simulate API call
                    setTimeout(() => {
                        resetMessage.textContent = 'Password reset link has been sent to your email. Please check your inbox.';
                        resetForm.reset();
                        submitButton.disabled = false;
                        submitButton.innerHTML = originalText;
                    }, 1000);
                }
            });
        }
    }

    // Handle login form submission
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const submitButton = this.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
            }
        });
    }

    // Close forgot password modal function
    function closeForgotPasswordModal() {
        if (forgotPasswordModal) {
            forgotPasswordModal.style.display = 'none';
            document.body.style.overflow = 'auto';
            
            if (resetForm) resetForm.reset();
            if (resetMessage) {
                resetMessage.className = 'reset-message';
                resetMessage.textContent = '';
            }
        }
    }

    // Add loaded class to body when everything is ready
    document.body.classList.add('loaded');
});
