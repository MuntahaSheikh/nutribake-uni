<!-- Auth Modal Backdrop Container -->
<div id="authModal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#2A1A14]/60 backdrop-blur-xs animate-in fade-in duration-150 overflow-y-auto"
    aria-modal="true"
    role="dialog"
    data-login-url="{{ route('auth.login') }}"
    data-register-url="{{ route('auth.register') }}">

    <div id="authModalBox" class="w-full max-w-md bg-white border border-[#E8DDCF] rounded-3xl p-6 sm:p-8 space-y-6 shadow-2xl relative my-auto">

        <!-- Modal Top Close & Logo -->
        <div class="flex items-center justify-between pb-3 border-b border-[#E8DDCF]">
            <div class="inline-flex items-center gap-2">
                <div class="w-8 h-8 rounded-xl bg-[#FAF0E4] border border-[#E8DDCF] p-1 flex items-center justify-center shrink-0">
                    <img alt="NutriBake Logo" class="w-full h-full object-contain" src="{{ asset('assets/images/NB-logo-BYZfbC-A.webp') }}" onerror="this.onerror=null;this.src='{{ asset('NB-logo.png') }}'">
                </div>
                <span class="font-serif text-lg text-[#3D261E]">Nutri<span class="italic text-[#C97D36]">Bake</span></span>
            </div>

            <button type="button" onclick="closeAuthModal()" class="p-1.5 rounded-full text-[#2A1F1B]/60 hover:text-[#3D261E] hover:bg-[#FAF7F2] transition-colors cursor-pointer" aria-label="Close modal">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18"></path>
                    <path d="m6 6 12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Injected Separate Form Partials -->
        @include('partials.auth.login-form')
        @include('partials.auth.register-form')

    </div>
</div>

<script>
    let authRedirectTarget = '';

    function openAuthModal(mode = 'signin', redirectTarget = '') {
        authRedirectTarget = redirectTarget || '';
        const modal = document.getElementById('authModal');
        if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            switchAuthTab(mode);
        }
    }

    function closeAuthModal() {
        authRedirectTarget = '';
        const modal = document.getElementById('authModal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }

    function switchAuthTab(tab) {
        const signinView = document.getElementById('auth-signin-view');
        const signupView = document.getElementById('auth-signup-view');
        const loginAlert = document.getElementById('loginAlertBox');
        const regAlert = document.getElementById('registerAlertBox');

        loginAlert?.classList.add('hidden');
        regAlert?.classList.add('hidden');

        document.querySelectorAll('.auth-field-error').forEach(el => {
            el.textContent = '';
            el.classList.add('hidden');
        });
        document.querySelectorAll('.auth-input').forEach(input => {
            input.classList.remove('border-rose-500', 'bg-rose-50/40');
            input.classList.add('border-[#E8DDCF]');
        });

        if (tab === 'signup') {
            signinView?.classList.add('hidden');
            signupView?.classList.remove('hidden');
        } else {
            signupView?.classList.add('hidden');
            signinView?.classList.remove('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('authModal');
        const modalBox = document.getElementById('authModalBox');
        const loginUrl = modal?.dataset.loginUrl || '';
        const registerUrl = modal?.dataset.registerUrl || '';

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
        const nameRegex = /^[a-zA-Z\u00C0-\u024F\s.'-]+$/;

        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('auth') === 'signin' && typeof openAuthModal === 'function') {
            openAuthModal('signin', urlParams.get('redirect') || '');
        }

        modal?.addEventListener('click', (e) => {
            if (modalBox && !modalBox.contains(e.target)) closeAuthModal();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) closeAuthModal();
        });

        // Show / Hide Password Toggles
        document.querySelectorAll('.toggle-password-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const targetId = btn.getAttribute('data-toggle-password');
                const input = document.getElementById(targetId);
                if (!input) return;
                input.type = input.type === 'password' ? 'text' : 'password';
            });
        });

        // Validation Helpers
        function setFieldError(prefix, field, message) {
            const errorEl = document.getElementById(`${prefix}-error-${field}`);
            const inputMap = {
                login: { email: 'loginEmail', password: 'loginPassword' },
                reg: {
                    name: 'regName',
                    email: 'regEmail',
                    password: 'regPassword',
                    password_confirmation: 'regPasswordConfirm',
                    nutrition_focus: 'regFocus'
                }
            };
            const inputEl = document.getElementById(inputMap[prefix]?.[field]);

            if (errorEl) {
                errorEl.textContent = message;
                errorEl.classList.remove('hidden');
            }
            if (inputEl) {
                inputEl.classList.remove('border-[#E8DDCF]');
                inputEl.classList.add('border-rose-500', 'bg-rose-50/40');
            }
        }

        function clearFieldError(prefix, field) {
            const errorEl = document.getElementById(`${prefix}-error-${field}`);
            const inputMap = {
                login: { email: 'loginEmail', password: 'loginPassword' },
                reg: {
                    name: 'regName',
                    email: 'regEmail',
                    password: 'regPassword',
                    password_confirmation: 'regPasswordConfirm',
                    nutrition_focus: 'regFocus'
                }
            };
            const inputEl = document.getElementById(inputMap[prefix]?.[field]);

            if (errorEl) {
                errorEl.textContent = '';
                errorEl.classList.add('hidden');
            }
            if (inputEl) {
                inputEl.classList.remove('border-rose-500', 'bg-rose-50/40');
                inputEl.classList.add('border-[#E8DDCF]');
            }
        }

        function clearAllErrors(form, prefix) {
            form.querySelectorAll('.auth-field-error').forEach(el => {
                el.textContent = '';
                el.classList.add('hidden');
            });
            form.querySelectorAll('.auth-input').forEach(input => {
                input.classList.remove('border-rose-500', 'bg-rose-50/40');
                input.classList.add('border-[#E8DDCF]');
            });
        }

        function showAlert(box, type, text) {
            if (!box) return;
            box.className = type === 'success'
                ? 'p-3 rounded-xl text-xs font-medium bg-[#EEF3EB] text-[#5E7252] border border-[#D4E0CD]'
                : 'p-3 rounded-xl text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200';
            box.textContent = text;
            box.classList.remove('hidden');
        }

        // ================= LOGIN VALIDATION & SUBMIT =================
        const loginForm = document.getElementById('ajaxLoginForm');
        const loginAlert = document.getElementById('loginAlertBox');
        const loginBtn = document.getElementById('loginSubmitBtn');
        const loginEmail = document.getElementById('loginEmail');
        const loginPassword = document.getElementById('loginPassword');

        function validateLoginForm() {
            let valid = true;
            const emailVal = (loginEmail?.value || '').trim();
            const passVal = loginPassword?.value || '';

            if (!emailVal) {
                setFieldError('login', 'email', 'Please enter your email address.');
                valid = false;
            } else if (!emailRegex.test(emailVal)) {
                setFieldError('login', 'email', 'Please enter a valid email address (e.g. name@example.com).');
                valid = false;
            }

            if (!passVal) {
                setFieldError('login', 'password', 'Please enter your password.');
                valid = false;
            } else if (passVal.length < 6) {
                setFieldError('login', 'password', 'Password must be at least 6 characters.');
                valid = false;
            }

            return valid;
        }

        loginEmail?.addEventListener('input', () => clearFieldError('login', 'email'));
        loginPassword?.addEventListener('input', () => clearFieldError('login', 'password'));

        document.getElementById('forgotPasswordBtn')?.addEventListener('click', () => {
            const emailVal = (loginEmail?.value || '').trim();
            if (!emailVal || !emailRegex.test(emailVal)) {
                setFieldError('login', 'email', 'Enter your registered email above to request a reset.');
                loginEmail?.focus();
                return;
            }
            showAlert(loginAlert, 'success', `If ${emailVal} is registered, reset instructions have been queued.`);
        });

        loginForm?.addEventListener('submit', async function(e) {
            e.preventDefault();
            clearAllErrors(loginForm, 'login');
            loginAlert?.classList.add('hidden');

            if (!validateLoginForm()) return;

            loginBtn.disabled = true;
            loginBtn.innerHTML = '<span>Signing in...</span>';

            const formData = new FormData(this);
            formData.set('email', (loginEmail?.value || '').trim().toLowerCase());
            if (authRedirectTarget) {
                formData.append('redirect_to', authRedirectTarget);
            }

            try {
                const response = await fetch(loginUrl, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json().catch(() => ({}));

                if (response.ok && data.success) {
                    showAlert(loginAlert, 'success', data.message);
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 700);
                } else {
                    if (data.errors) {
                        Object.entries(data.errors).forEach(([field, msgs]) => {
                            if (Array.isArray(msgs) && msgs[0]) {
                                setFieldError('login', field, msgs[0]);
                            }
                        });
                    }
                    showAlert(loginAlert, 'error', data.message || 'Invalid email or password.');
                }
            } catch (err) {
                showAlert(loginAlert, 'error', 'Network error occurred. Please try again.');
            } finally {
                loginBtn.disabled = false;
                loginBtn.innerHTML = '<span>Sign In to NutriBake</span>';
            }
        });

        // ================= REGISTER VALIDATION & SUBMIT =================
        const regForm = document.getElementById('ajaxRegisterForm');
        const regAlert = document.getElementById('registerAlertBox');
        const regBtn = document.getElementById('registerSubmitBtn');
        const regName = document.getElementById('regName');
        const regEmail = document.getElementById('regEmail');
        const regPassword = document.getElementById('regPassword');
        const regPasswordConfirm = document.getElementById('regPasswordConfirm');
        const checklist = document.getElementById('passwordRulesChecklist');

        function updatePasswordChecklist(val) {
            if (!checklist) return;
            const rules = {
                length: val.length >= 8,
                upper: /[A-Z]/.test(val),
                lower: /[a-z]/.test(val),
                number: /[0-9]/.test(val)
            };

            Object.entries(rules).forEach(([key, passed]) => {
                const el = checklist.querySelector(`[data-rule="${key}"]`);
                if (!el) return;
                const label = el.textContent.slice(2);
                el.textContent = (passed ? '✓ ' : '○ ') + label;
                el.className = passed
                    ? 'flex items-center gap-1 text-[#5E7252] font-semibold'
                    : 'flex items-center gap-1 text-[#2A1F1B]/55';
            });

            return rules;
        }

        function validateRegisterForm() {
            let valid = true;
            const nameVal = (regName?.value || '').trim();
            const emailVal = (regEmail?.value || '').trim();
            const passVal = regPassword?.value || '';
            const confirmVal = regPasswordConfirm?.value || '';

            if (!nameVal) {
                setFieldError('reg', 'name', 'Please enter your full name.');
                valid = false;
            } else if (nameVal.length < 2) {
                setFieldError('reg', 'name', 'Name must be at least 2 characters.');
                valid = false;
            } else if (!nameRegex.test(nameVal)) {
                setFieldError('reg', 'name', 'Name can only contain letters, spaces, dots, hyphens, or apostrophes.');
                valid = false;
            }

            if (!emailVal) {
                setFieldError('reg', 'email', 'Please enter your email address.');
                valid = false;
            } else if (!emailRegex.test(emailVal)) {
                setFieldError('reg', 'email', 'Please enter a valid email address.');
                valid = false;
            }

            const rules = updatePasswordChecklist(passVal) || {};
            if (!passVal) {
                setFieldError('reg', 'password', 'Please create a password.');
                valid = false;
            } else if (!rules.length || !rules.upper || !rules.lower || !rules.number) {
                setFieldError('reg', 'password', 'Password must be 8+ chars with uppercase, lowercase, and a number.');
                valid = false;
            }

            if (!confirmVal) {
                setFieldError('reg', 'password_confirmation', 'Please confirm your password.');
                valid = false;
            } else if (confirmVal !== passVal) {
                setFieldError('reg', 'password_confirmation', 'Passwords do not match.');
                valid = false;
            }

            return valid;
        }

        regName?.addEventListener('input', () => clearFieldError('reg', 'name'));
        regEmail?.addEventListener('input', () => clearFieldError('reg', 'email'));
        regPassword?.addEventListener('input', () => {
            clearFieldError('reg', 'password');
            updatePasswordChecklist(regPassword.value || '');
            if (regPasswordConfirm?.value && regPasswordConfirm.value === regPassword.value) {
                clearFieldError('reg', 'password_confirmation');
            }
        });
        regPasswordConfirm?.addEventListener('input', () => {
            if (regPasswordConfirm.value === regPassword?.value) {
                clearFieldError('reg', 'password_confirmation');
            }
        });

        regForm?.addEventListener('submit', async function(e) {
            e.preventDefault();
            clearAllErrors(regForm, 'reg');
            regAlert?.classList.add('hidden');

            if (!validateRegisterForm()) return;

            regBtn.disabled = true;
            regBtn.innerHTML = '<span>Creating Account...</span>';

            const formData = new FormData(this);
            formData.set('name', (regName?.value || '').trim());
            formData.set('email', (regEmail?.value || '').trim().toLowerCase());
            if (authRedirectTarget) {
                formData.append('redirect_to', authRedirectTarget);
            }

            try {
                const response = await fetch(registerUrl, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json().catch(() => ({}));

                if (response.ok && data.success) {
                    showAlert(regAlert, 'success', data.message);
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 700);
                } else {
                    if (data.errors) {
                        Object.entries(data.errors).forEach(([field, msgs]) => {
                            if (Array.isArray(msgs) && msgs[0]) {
                                setFieldError('reg', field, msgs[0]);
                            }
                        });
                    }
                    const firstError = data.errors ? Object.values(data.errors)[0][0] : data.message;
                    showAlert(regAlert, 'error', firstError || 'Please fix the highlighted fields.');
                }
            } catch (err) {
                showAlert(regAlert, 'error', 'Network error occurred. Please try again.');
            } finally {
                regBtn.disabled = false;
                regBtn.innerHTML = '<span>Register Account</span>';
            }
        });
    });
</script>