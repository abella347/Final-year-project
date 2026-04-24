document.addEventListener('DOMContentLoaded', () => {
    // Password toggle
    const toggleBtns = document.querySelectorAll('.toggle-password');
    toggleBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('input');
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });

    // Real-time validation for registration
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('confirm_password');
        const strengthBar = document.querySelector('.strength-bar');
        const strengthText = document.querySelector('.strength-text');

        emailInput.addEventListener('input', () => {
            const isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value);
            updateValidationIcon(emailInput, isValid);
        });

        passwordInput.addEventListener('input', () => {
            const val = passwordInput.value;
            let strength = 0;
            if (val.length >= 8) strength += 25;
            if (/[A-Z]/.test(val)) strength += 25;
            if (/[0-9]/.test(val)) strength += 25;
            if (/[^A-Za-z0-9]/.test(val)) strength += 25;

            strengthBar.style.width = strength + '%';
            if (strength <= 25) {
                strengthBar.style.background = 'var(--danger)';
                strengthText.textContent = 'Weak Password';
            } else if (strength <= 50) {
                strengthBar.style.background = 'var(--warning)';
                strengthText.textContent = 'Moderate Password';
            } else if (strength <= 75) {
                strengthBar.style.background = '#3b82f6';
                strengthText.textContent = 'Strong Password';
            } else {
                strengthBar.style.background = 'var(--success)';
                strengthText.textContent = 'Very Secure Password';
            }
        });

        confirmInput.addEventListener('input', () => {
            const isMatch = confirmInput.value === passwordInput.value && confirmInput.value !== '';
            updateValidationIcon(confirmInput, isMatch);
        });
    }

    function updateValidationIcon(input, isValid) {
        const wrapper = input.parentElement;
        let icon = wrapper.querySelector('.validation-icon');
        if (!icon) {
            icon = document.createElement('div');
            icon.className = 'validation-icon';
            wrapper.appendChild(icon);
        }
        
        if (input.value === '') {
            icon.innerHTML = '';
            return;
        }

        icon.innerHTML = isValid 
            ? '<i class="fas fa-check-circle" style="color: var(--success)"></i>' 
            : '<i class="fas fa-times-circle" style="color: var(--danger)"></i>';
    }

    // Loading state on submit
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (btn) {
                btn.classList.add('loading');
                btn.disabled = true;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            }
        });
    });
});
