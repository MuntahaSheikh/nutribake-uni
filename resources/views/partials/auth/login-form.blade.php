<!-- Dynamic Sign In Form Sub-Component -->
<div id="auth-signin-view" class="space-y-5">
    <div class="text-left space-y-1">
        <h3 class="font-serif text-2xl text-[#3D261E] font-medium">Welcome Back</h3>
        <p class="text-xs text-[#2A1F1B]/60">Sign in to access your fiber logs, saved treats, and orders.</p>
    </div>

    <!-- Alert Box for Error / Success -->
    <div id="loginAlertBox" class="hidden p-3 rounded-xl text-xs font-medium"></div>

    <form id="ajaxLoginForm" class="space-y-4" method="POST" action="{{ route('auth.login') }}" novalidate>
        @csrf
        <div class="space-y-1.5 text-left">
            <label for="loginEmail" class="block text-xs font-bold text-[#3D261E]">Email Address *</label>
            <input
                type="email"
                name="email"
                id="loginEmail"
                autocomplete="email"
                placeholder="name@institution.edu"
                class="auth-input w-full px-3.5 py-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs text-[#2A1F1B] focus:outline-none focus:border-[#C97D36] transition-colors">
            <p id="login-error-email" class="auth-field-error hidden text-[11px] text-rose-700 font-medium"></p>
        </div>

        <div class="space-y-1.5 text-left">
            <div class="flex items-center justify-between">
                <label for="loginPassword" class="block text-xs font-bold text-[#3D261E]">Password *</label>
                <button type="button" id="forgotPasswordBtn" class="text-[11px] text-[#C97D36] hover:underline font-medium cursor-pointer">Forgot password?</button>
            </div>
            <div class="relative">
                <input
                    type="password"
                    name="password"
                    id="loginPassword"
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="auth-input w-full pl-3.5 pr-10 py-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs text-[#2A1F1B] focus:outline-none focus:border-[#C97D36] transition-colors">
                <button type="button" data-toggle-password="loginPassword" class="toggle-password-btn absolute right-3 top-1/2 -translate-y-1/2 text-[#2A1F1B]/45 hover:text-[#3D261E] cursor-pointer" aria-label="Toggle password visibility">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                </button>
            </div>
            <p id="login-error-password" class="auth-field-error hidden text-[11px] text-rose-700 font-medium"></p>
        </div>

        <label class="inline-flex items-center gap-2 text-xs text-[#2A1F1B]/70 cursor-pointer select-none">
            <input type="checkbox" name="remember" value="1" class="accent-[#3D261E] rounded">
            <span>Keep me signed in</span>
        </label>

        <button type="submit" id="loginSubmitBtn" class="w-full py-3 bg-[#3D261E] hover:bg-[#C97D36] disabled:opacity-60 disabled:cursor-not-allowed text-white text-xs font-semibold rounded-full shadow-sm transition-all mt-2 flex items-center justify-center gap-2 cursor-pointer">
            <span>Sign In to NutriBake</span>
        </button>
    </form>

    <div class="pt-3 border-t border-[#E8DDCF]/70 text-center text-xs text-[#2A1F1B]/70">
        <span>Don't have an account?</span>
        <button type="button" onclick="switchAuthTab('signup')" class="text-[#C97D36] hover:text-[#3D261E] font-bold ml-1 hover:underline cursor-pointer">
            Create an Account
        </button>
    </div>
</div>