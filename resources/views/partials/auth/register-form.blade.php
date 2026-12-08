<!-- Dynamic Register Form Sub-Component -->
<div id="auth-signup-view" class="hidden space-y-5">
    <div class="text-left space-y-1">
        <h3 class="font-serif text-2xl text-[#3D261E] font-medium">Create Account</h3>
        <p class="text-xs text-[#2A1F1B]/60">Join NutriBake to track your daily fiber, save treats, and place pickup orders.</p>
    </div>

    <!-- Alert Box for Error / Success -->
    <div id="registerAlertBox" class="hidden p-3 rounded-xl text-xs font-medium"></div>

    <form id="ajaxRegisterForm" class="space-y-3.5" method="POST" action="{{ route('auth.register') }}" novalidate>
        @csrf

        <div class="space-y-1 text-left">
            <label for="regName" class="block text-xs font-bold text-[#3D261E]">Full Name *</label>
            <input
                type="text"
                name="name"
                id="regName"
                autocomplete="name"
                placeholder="e.g. Dr. Ayesha Noor"
                class="auth-input w-full px-3.5 py-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs text-[#2A1F1B] focus:outline-none focus:border-[#C97D36] transition-colors">
            <p id="reg-error-name" class="auth-field-error hidden text-[11px] text-rose-700 font-medium"></p>
        </div>

        <div class="space-y-1 text-left">
            <label for="regEmail" class="block text-xs font-bold text-[#3D261E]">Email Address *</label>
            <input
                type="email"
                name="email"
                id="regEmail"
                autocomplete="email"
                placeholder="name@institution.edu"
                class="auth-input w-full px-3.5 py-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs text-[#2A1F1B] focus:outline-none focus:border-[#C97D36] transition-colors">
            <p id="reg-error-email" class="auth-field-error hidden text-[11px] text-rose-700 font-medium"></p>
        </div>

        <div class="space-y-1 text-left">
            <label for="regPassword" class="block text-xs font-bold text-[#3D261E]">Password *</label>
            <div class="relative">
                <input
                    type="password"
                    name="password"
                    id="regPassword"
                    autocomplete="new-password"
                    placeholder="Minimum 8 characters"
                    class="auth-input w-full pl-3.5 pr-10 py-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs text-[#2A1F1B] focus:outline-none focus:border-[#C97D36] transition-colors">
                <button type="button" data-toggle-password="regPassword" class="toggle-password-btn absolute right-3 top-1/2 -translate-y-1/2 text-[#2A1F1B]/45 hover:text-[#3D261E] cursor-pointer" aria-label="Toggle password visibility">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                </button>
            </div>
            <!-- Live Password Strength Checklist -->
            <div class="grid grid-cols-2 gap-x-3 gap-y-1 pt-1 text-[10.5px] text-[#2A1F1B]/55" id="passwordRulesChecklist">
                <span data-rule="length" class="flex items-center gap-1">○ 8+ characters</span>
                <span data-rule="upper" class="flex items-center gap-1">○ 1 uppercase letter</span>
                <span data-rule="lower" class="flex items-center gap-1">○ 1 lowercase letter</span>
                <span data-rule="number" class="flex items-center gap-1">○ 1 number</span>
            </div>
            <p id="reg-error-password" class="auth-field-error hidden text-[11px] text-rose-700 font-medium"></p>
        </div>

        <div class="space-y-1 text-left">
            <label for="regPasswordConfirm" class="block text-xs font-bold text-[#3D261E]">Confirm Password *</label>
            <div class="relative">
                <input
                    type="password"
                    name="password_confirmation"
                    id="regPasswordConfirm"
                    autocomplete="new-password"
                    placeholder="Re-enter your password"
                    class="auth-input w-full pl-3.5 pr-10 py-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs text-[#2A1F1B] focus:outline-none focus:border-[#C97D36] transition-colors">
                <button type="button" data-toggle-password="regPasswordConfirm" class="toggle-password-btn absolute right-3 top-1/2 -translate-y-1/2 text-[#2A1F1B]/45 hover:text-[#3D261E] cursor-pointer" aria-label="Toggle confirm password visibility">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                </button>
            </div>
            <p id="reg-error-password_confirmation" class="auth-field-error hidden text-[11px] text-rose-700 font-medium"></p>
        </div>

        <div class="space-y-1 text-left">
            <label for="regFocus" class="block text-xs font-bold text-[#3D261E]">Nutrition Focus</label>
            <select name="nutrition_focus" id="regFocus" class="auth-input w-full px-3.5 py-2.5 bg-[#FAF7F2] border border-[#E8DDCF] rounded-xl text-xs text-[#2A1F1B] focus:outline-none focus:border-[#C97D36] transition-colors cursor-pointer">
                <option value="High Prebiotic Fiber (Gut Health)">High Prebiotic Fiber (Gut Health)</option>
                <option value="Balanced Glycemic Energy">Balanced Glycemic Energy</option>
                <option value="Family & Kids Wholesome Treats">Family &amp; Kids Wholesome Treats</option>
                <option value="Daily Digestive Wellness">Daily Digestive Wellness</option>
            </select>
            <p id="reg-error-nutrition_focus" class="auth-field-error hidden text-[11px] text-rose-700 font-medium"></p>
        </div>

        <button type="submit" id="registerSubmitBtn" class="w-full py-3 bg-[#3D261E] hover:bg-[#C97D36] disabled:opacity-60 disabled:cursor-not-allowed text-white text-xs font-semibold rounded-full shadow-sm transition-all mt-2 flex items-center justify-center gap-2 cursor-pointer">
            <span>Register Account</span>
        </button>
    </form>

    <div class="pt-3 border-t border-[#E8DDCF]/70 text-center text-xs text-[#2A1F1B]/70">
        <span>Already have an account?</span>
        <button type="button" onclick="switchAuthTab('signin')" class="text-[#C97D36] hover:text-[#3D261E] font-bold ml-1 hover:underline cursor-pointer">
            Sign In
        </button>
    </div>
</div>