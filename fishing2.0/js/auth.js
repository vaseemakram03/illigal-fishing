// ============================================
// FISHGUARD - AUTHENTICATION JAVASCRIPT
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    // Login Form Validation
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const email = document.getElementById('email')?.value;
            const password = document.getElementById('password')?.value;
            let isValid = true;
            
            // Clear previous errors
            clearErrors();
            
            // Validate email
            if (!email || !validateEmail(email)) {
                showFieldError('email', 'Please enter a valid email address');
                isValid = false;
            }
            
            // Validate password
            if (!password || password.length < 6) {
                showFieldError('password', 'Password must be at least 6 characters');
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });
    }
    
    // Register Form Validation
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const name = document.getElementById('name')?.value;
            const email = document.getElementById('email')?.value;
            const password = document.getElementById('password')?.value;
            const confirmPassword = document.getElementById('confirm_password')?.value;
            let isValid = true;
            
            // Clear previous errors
            clearErrors();
            
            // Validate name
            if (!name || name.trim().length < 2) {
                showFieldError('name', 'Please enter your full name');
                isValid = false;
            }
            
            // Validate email
            if (!email || !validateEmail(email)) {
                showFieldError('email', 'Please enter a valid email address');
                isValid = false;
            }
            
            // Validate password
            if (!password || password.length < 6) {
                showFieldError('password', 'Password must be at least 6 characters');
                isValid = false;
            }
            
            // Validate password confirmation
            if (password !== confirmPassword) {
                showFieldError('confirm_password', 'Passwords do not match');
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });
    }
    
    // Password Strength Meter
    const passwordField = document.getElementById('password');
    if (passwordField) {
        passwordField.addEventListener('input', function() {
            updatePasswordStrength(this.value);
        });
    }
    
    // Show/Hide Password Toggle
    const togglePassword = document.querySelectorAll('.toggle-password');
    togglePassword.forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (input) {
                const type = input.type === 'password' ? 'text' : 'password';
                input.type = type;
                this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
            }
        });
    });
});

// Show Field Error
function showFieldError(fieldId, message) {
    const field = document.getElementById(fieldId);
    if (field) {
        field.classList.add('error');
        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error';
        errorDiv.textContent = message;
        errorDiv.style.cssText = `
            color: #ef4444;
            font-size: 0.75rem;
            margin-top: 0.25rem;
        `;
        field.parentNode.appendChild(errorDiv);
    }
}

// Clear All Errors
function clearErrors() {
    const errorFields = document.querySelectorAll('.field-error');
    errorFields.forEach(error => error.remove());
    
    const inputs = document.querySelectorAll('.error');
    inputs.forEach(input => input.classList.remove('error'));
}

// Update Password Strength
function updatePasswordStrength(password) {
    const strengthMeter = document.getElementById('password-strength');
    if (!strengthMeter) return;
    
    let strength = 0;
    let message = '';
    let color = '';
    
    // Check length
    if (password.length >= 8) strength++;
    if (password.length >= 12) strength++;
    
    // Check for numbers
    if (/\d/.test(password)) strength++;
    
    // Check for lowercase letters
    if (/[a-z]/.test(password)) strength++;
    
    // Check for uppercase letters
    if (/[A-Z]/.test(password)) strength++;
    
    // Check for special characters
    if (/[^A-Za-z0-9]/.test(password)) strength++;
    
    // Determine strength level
    if (password.length === 0) {
        message = '';
        color = '#e2e8f0';
    } else if (strength <= 2) {
        message = 'Weak';
        color = '#ef4444';
    } else if (strength <= 4) {
        message = 'Fair';
        color = '#f59e0b';
    } else if (strength <= 6) {
        message = 'Good';
        color = '#10b981';
    } else {
        message = 'Strong';
        color = '#059669';
    }
    
    strengthMeter.innerHTML = message;
    strengthMeter.style.color = color;
    
    // Update meter bar
    const meterBar = document.getElementById('strength-bar');
    if (meterBar) {
        const width = (strength / 7) * 100;
        meterBar.style.width = width + '%';
        meterBar.style.backgroundColor = color;
    }
}

// Check if User is Logged In
function isLoggedIn() {
    return localStorage.getItem('auth_token') !== null;
}

// Get Current User
function getCurrentUser() {
    const userStr = localStorage.getItem('current_user');
    return userStr ? JSON.parse(userStr) : null;
}

// Logout User
function logout() {
    localStorage.removeItem('auth_token');
    localStorage.removeItem('current_user');
    window.location.href = 'login.php';
}

// Redirect if Not Logged In
function requireAuth() {
    if (!isLoggedIn()) {
        window.location.href = 'login.php';
        return false;
    }
    return true;
}

// Redirect Based on Role
function redirectByRole(role) {
    switch(role) {
        case 'admin':
            window.location.href = 'admin/dashboard.php';
            break;
        case 'government':
            window.location.href = 'government/dashboard.php';
            break;
        default:
            window.location.href = 'user/dashboard.php';
    }
}

// Add password strength meter styles
const strengthStyles = document.createElement('style');
strengthStyles.textContent = `
    .password-strength-container {
        margin-top: 0.5rem;
    }
    .strength-bar {
        height: 4px;
        background: #e2e8f0;
        border-radius: 2px;
        overflow: hidden;
        margin-bottom: 0.25rem;
    }
    .strength-bar-fill {
        height: 100%;
        width: 0%;
        transition: width 0.3s ease;
    }
    .field-error {
        color: #ef4444;
        font-size: 0.75rem;
        margin-top: 0.25rem;
    }
    input.error {
        border-color: #ef4444 !important;
    }
`;
document.head.appendChild(strengthStyles);