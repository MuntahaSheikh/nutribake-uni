@extends('layouts.app')

@section('title', 'NutriBake — Contact & Inquiries')
@section('meta_description', 'Contact NutriBake regarding functional bakery formulations, food chemistry assays, and academic research collaborations.')

@section('content')
<div class="py-12 sm:py-24 px-4 sm:px-8 lg:px-12 max-w-6xl mx-auto space-y-12 sm:space-y-20">

    <!-- Title & Description Header -->
    <div class="max-w-3xl space-y-3">
        <span class="font-display text-[11px] uppercase tracking-[0.16em] font-semibold text-[#5E7252] block">Academic &amp; Clinical Liaison</span>
        <h1 class="font-serif text-3xl sm:text-5xl lg:text-6xl font-normal text-[#3D261E] tracking-tight leading-[1.04] break-words">
            Contact &amp; <span class="italic">Inquiries</span>.
        </h1>
        <p class="text-sm sm:text-[15px] text-[#29211E]/80 leading-[1.7] pt-1">
            Reach out regarding our formulations, functional baking science, or research collaboration.
        </p>
    </div>

    <!-- Main Grid: Form on Left, Coordinates & FAQs on Right -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-12 lg:gap-16 items-start">

        <!-- Left: Dynamic Contact Inquiry Form -->
        <div class="lg:col-span-7 space-y-5">

            <!-- Inline Feedback Banner -->
            @if(session('contact_success'))
            <div id="contactFeedbackBanner" class="p-4 rounded-2xl bg-[#EEF3EB] border border-[#D4E0CD] text-xs text-[#3D261E] flex items-start gap-3">
                <span class="text-[#5E7252] font-bold text-sm leading-none mt-0.5">✓</span>
                <p class="leading-relaxed font-medium text-[#5E7252]">{{ session('contact_success') }}</p>
            </div>
            @else
            <div id="contactFeedbackBanner" class="hidden p-4 rounded-2xl text-xs flex items-start gap-3"></div>
            @endif

            <form id="contactInquiryForm" action="{{ route('contact.store') }}" method="POST" class="space-y-6" novalidate>
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="space-y-1.5">
                        <label for="contactName" class="font-mono text-[10.5px] uppercase tracking-wider font-semibold text-[#3D261E] block">Full Name *</label>
                        <input
                            id="contactName"
                            name="name"
                            value="{{ old('name', Auth::user()->name ?? '') }}"
                            maxlength="100"
                            autocomplete="name"
                            placeholder="Dr. / Prof. / Full Name"
                            class="contact-input w-full py-2.5 bg-transparent border-b text-xs sm:text-sm text-[#29211E] placeholder-[#2A1F1B]/40 focus:outline-none transition-colors border-[#3D261E]/20 focus:border-[#3D261E]"
                            type="text">
                        <p id="error-name" class="field-error @error('name') block @else hidden @enderror text-[11px] text-rose-700 font-medium pt-0.5">@error('name') {{ $message }} @enderror</p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="contactEmail" class="font-mono text-[10.5px] uppercase tracking-wider font-semibold text-[#3D261E] block">Email Address *</label>
                        <input
                            id="contactEmail"
                            name="email"
                            value="{{ old('email', Auth::user()->email ?? '') }}"
                            maxlength="255"
                            autocomplete="email"
                            placeholder="name@institution.edu"
                            class="contact-input w-full py-2.5 bg-transparent border-b text-xs sm:text-sm text-[#29211E] placeholder-[#2A1F1B]/40 focus:outline-none transition-colors border-[#3D261E]/20 focus:border-[#3D261E]"
                            type="email">
                        <p id="error-email" class="field-error @error('email') block @else hidden @enderror text-[11px] text-rose-700 font-medium pt-0.5">@error('email') {{ $message }} @enderror</p>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label for="contactTopic" class="font-mono text-[10.5px] uppercase tracking-wider font-semibold text-[#3D261E] block">Inquiry Topic</label>
                    <select id="contactTopic" name="topic" class="contact-input w-full py-2.5 bg-transparent border-b border-[#3D261E]/20 text-xs sm:text-sm text-[#3D261E] focus:outline-none focus:border-[#3D261E] cursor-pointer font-medium">
                        <option value="General Inquiry" {{ old('topic') === 'General Inquiry' ? 'selected' : '' }}>General Formulation Inquiry</option>
                        <option value="Academic Research" {{ old('topic') === 'Academic Research' ? 'selected' : '' }}>Academic &amp; Research Collaboration</option>
                        <option value="Nutrition Science" {{ old('topic') === 'Nutrition Science' ? 'selected' : '' }}>Nutritional Assays &amp; RS2 Data</option>
                        <option value="Tasting & Samples" {{ old('topic') === 'Tasting & Samples' ? 'selected' : '' }}>Sensory Trial &amp; Sampling Inquiry</option>
                    </select>
                    <p id="error-topic" class="field-error @error('topic') block @else hidden @enderror text-[11px] text-rose-700 font-medium pt-0.5">@error('topic') {{ $message }} @enderror</p>
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="contactMessage" class="font-mono text-[10.5px] uppercase tracking-wider font-semibold text-[#3D261E] block">Message *</label>
                        <span id="contactMessageCount" class="font-mono text-[10px] text-[#2A1F1B]/50">0 / 2000</span>
                    </div>
                    <textarea
                        id="contactMessage"
                        name="message"
                        rows="4"
                        maxlength="2000"
                        placeholder="Share details regarding your research, pilot program, or inquiry (min 10 characters)..."
                        class="contact-input w-full py-2.5 bg-transparent border-b text-xs sm:text-sm text-[#29211E] placeholder-[#2A1F1B]/40 focus:outline-none transition-colors resize-none leading-relaxed border-[#3D261E]/20 focus:border-[#3D261E]">{{ old('message') }}</textarea>
                    <p id="error-message" class="field-error @error('message') block @else hidden @enderror text-[11px] text-rose-700 font-medium pt-0.5">@error('message') {{ $message }} @enderror</p>
                </div>

                <button
                    type="submit"
                    id="contactSubmitBtn"
                    class="px-7 py-3.5 bg-[#3D261E] hover:bg-[#2A1C18] disabled:opacity-60 disabled:cursor-not-allowed text-[#FAF5ED] text-[11px] font-mono uppercase tracking-wider font-semibold rounded-full transition-all shadow-sm cursor-pointer inline-flex items-center gap-2">
                    <span id="contactSubmitText">Send Message</span>
                </button>
            </form>
        </div>

        <!-- Right: Lab Coordinates & Interactive Accordion FAQs -->
        <div class="lg:col-span-5 space-y-10">
            <!-- Lab Coordinates -->
            <div class="space-y-3 border-l-2 border-[#3D261E]/20 pl-6">
                <span class="font-display text-[10.5px] uppercase tracking-[0.16em] font-semibold text-[#5E7252] block">Academic Lab Coordinates</span>
                <p class="text-xs sm:text-[13.5px] text-[#29211E]/80 leading-[1.7]">
                    Department of Software Engineering<br>
                    University of Sindh, Jamshoro, Pakistan<br>
                    <a href="mailto:hello@nutribake.com" class="font-mono text-xs text-[#A96345] hover:underline mt-1.5 inline-block font-semibold">hello@nutribake.com</a>
                </p>
            </div>

            <!-- FAQs Accordion -->
            <div class="space-y-4 pt-4 border-t border-[#3D261E]/15">
                <span class="font-display text-[11px] uppercase tracking-[0.16em] font-semibold text-[#3D261E] block">Frequently Asked Questions</span>

                <div class="divide-y divide-[#3A2721]/15">
                    <!-- FAQ 1 -->
                    <div class="py-3 faq-item">
                        <button type="button" class="faq-toggle w-full flex items-center justify-between text-left py-1 group cursor-pointer" aria-expanded="true">
                            <span class="text-xs sm:text-[13px] font-medium text-[#3D261E] group-hover:text-[#A96345] transition-colors pr-2">Are NutriBake products available for retail purchase?</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="faq-icon rotate-180 text-[#3D261E] shrink-0 transition-transform duration-200">
                                <path d="m6 9 6 6 6-6"></path>
                            </svg>
                        </button>
                        <p class="faq-answer text-xs sm:text-[12.5px] text-[#29211E]/75 leading-[1.65] pt-2">
                            NutriBake is currently a functional food research and bakery formulation project developed at the University of Sindh. We are testing small artisanal trial batches and sensory profiles while exploring production partnerships.
                        </p>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="py-3 faq-item">
                        <button type="button" class="faq-toggle w-full flex items-center justify-between text-left py-1 group cursor-pointer" aria-expanded="false">
                            <span class="text-xs sm:text-[13px] font-medium text-[#3D261E] group-hover:text-[#A96345] transition-colors pr-2">What makes green banana flour different from banana fruit?</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="faq-icon text-[#3D261E]/60 shrink-0 transition-transform duration-200">
                                <path d="m6 9 6 6 6-6"></path>
                            </svg>
                        </button>
                        <p class="faq-answer hidden text-xs sm:text-[12.5px] text-[#29211E]/75 leading-[1.65] pt-2">
                            Unripe green bananas contain high concentrations of Type-2 Resistant Starch (RS2), rather than simple fructose and glucose sugars found in yellow ripe bananas. This starch resists digestion in the small intestine, acting as a powerful prebiotic in the colon.
                        </p>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="py-3 faq-item">
                        <button type="button" class="faq-toggle w-full flex items-center justify-between text-left py-1 group cursor-pointer" aria-expanded="false">
                            <span class="text-xs sm:text-[13px] font-medium text-[#3D261E] group-hover:text-[#A96345] transition-colors pr-2">How does your recommendation system work?</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="faq-icon text-[#3D261E]/60 shrink-0 transition-transform duration-200">
                                <path d="m6 9 6 6 6-6"></path>
                            </svg>
                        </button>
                        <p class="faq-answer hidden text-xs sm:text-[12.5px] text-[#29211E]/75 leading-[1.65] pt-2">
                            Our automated algorithm calculates scoring based on your age range, daily physical activity, targeted daily fiber gram targets, and food exclusions (nuts, dairy, gluten awareness) to match ideal formulations from our laboratory catalog.
                        </p>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="py-3 faq-item">
                        <button type="button" class="faq-toggle w-full flex items-center justify-between text-left py-1 group cursor-pointer" aria-expanded="false">
                            <span class="text-xs sm:text-[13px] font-medium text-[#3D261E] group-hover:text-[#A96345] transition-colors pr-2">Are these formulations suitable for children and families?</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="faq-icon text-[#3D261E]/60 shrink-0 transition-transform duration-200">
                                <path d="m6 9 6 6 6-6"></path>
                            </svg>
                        </button>
                        <p class="faq-answer hidden text-xs sm:text-[12.5px] text-[#29211E]/75 leading-[1.65] pt-2">
                            Yes. Every recipe replaces refined cane sugars with slow-burning whole fruit sugars from dates and resistant starches that support gentle digestion without spikes in blood sugar, making them ideal wholesome treats for all ages.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('contactInquiryForm');
        const submitBtn = document.getElementById('contactSubmitBtn');
        const submitText = document.getElementById('contactSubmitText');
        const banner = document.getElementById('contactFeedbackBanner');

        const nameInput = document.getElementById('contactName');
        const emailInput = document.getElementById('contactEmail');
        const topicInput = document.getElementById('contactTopic');
        const messageInput = document.getElementById('contactMessage');
        const messageCountEl = document.getElementById('contactMessageCount');

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
        const nameRegex = /^[a-zA-Z\u00C0-\u024F\s.'-]+$/;
        const allowedTopics = [
            'General Inquiry',
            'Academic Research',
            'Nutrition Science',
            'Tasting & Samples'
        ];

        const fieldInputMap = {
            name: nameInput,
            email: emailInput,
            topic: topicInput,
            message: messageInput
        };

        function updateCharCount() {
            if (!messageInput || !messageCountEl) return;
            const len = messageInput.value.length;
            messageCountEl.textContent = `${len} / 2000`;
            messageCountEl.classList.toggle('text-rose-700', len > 1900);
        }

        function setFieldError(field, message) {
            const errEl = document.getElementById('error-' + field);
            const inputEl = fieldInputMap[field];
            if (errEl) {
                errEl.textContent = message;
                errEl.classList.remove('hidden');
            }
            if (inputEl) {
                inputEl.classList.remove('border-[#3D261E]/20', 'focus:border-[#3D261E]');
                inputEl.classList.add('border-rose-500', 'focus:border-rose-600');
            }
        }

        function clearFieldError(field) {
            const errEl = document.getElementById('error-' + field);
            const inputEl = fieldInputMap[field];
            if (errEl) {
                errEl.textContent = '';
                errEl.classList.add('hidden');
            }
            if (inputEl) {
                inputEl.classList.remove('border-rose-500', 'focus:border-rose-600');
                inputEl.classList.add('border-[#3D261E]/20', 'focus:border-[#3D261E]');
            }
        }

        function clearAllErrors() {
            ['name', 'email', 'topic', 'message'].forEach(clearFieldError);
        }

        function validateContactForm() {
            let valid = true;
            const nameVal = (nameInput?.value || '').trim();
            const emailVal = (emailInput?.value || '').trim();
            const topicVal = topicInput?.value || '';
            const msgVal = (messageInput?.value || '').trim();

            if (!nameVal) {
                setFieldError('name', 'Please enter your full name.');
                valid = false;
            } else if (nameVal.length < 2) {
                setFieldError('name', 'Full name must be at least 2 characters.');
                valid = false;
            } else if (!nameRegex.test(nameVal)) {
                setFieldError('name', 'Name can only contain letters, spaces, dots, hyphens, or apostrophes.');
                valid = false;
            }

            if (!emailVal) {
                setFieldError('email', 'Please enter your email address.');
                valid = false;
            } else if (!emailRegex.test(emailVal)) {
                setFieldError('email', 'Please enter a valid email address (e.g. name@institution.edu).');
                valid = false;
            }

            if (topicVal && !allowedTopics.includes(topicVal)) {
                setFieldError('topic', 'Please select a valid inquiry topic.');
                valid = false;
            }

            if (!msgVal) {
                setFieldError('message', 'Please enter your message.');
                valid = false;
            } else if (msgVal.length < 10) {
                setFieldError('message', 'Please write at least 10 characters so our team can assist you properly.');
                valid = false;
            } else if (msgVal.length > 2000) {
                setFieldError('message', 'Message cannot exceed 2000 characters.');
                valid = false;
            }

            return valid;
        }

        function showBanner(type, text) {
            if (!banner) return;
            if (type === 'success') {
                banner.className = 'p-4 rounded-2xl bg-[#EEF3EB] border border-[#D4E0CD] text-xs text-[#5E7252] flex items-start gap-3';
                banner.innerHTML = `<span class="font-bold text-sm leading-none mt-0.5">✓</span><p class="leading-relaxed font-medium"></p>`;
            } else {
                banner.className = 'p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 flex items-start gap-3';
                banner.innerHTML = `<span class="font-bold text-sm leading-none mt-0.5">!</span><p class="leading-relaxed font-medium"></p>`;
            }
            const p = banner.querySelector('p');
            if (p) p.textContent = text;
        }

        nameInput?.addEventListener('input', () => clearFieldError('name'));
        emailInput?.addEventListener('input', () => clearFieldError('email'));
        topicInput?.addEventListener('change', () => clearFieldError('topic'));
        messageInput?.addEventListener('input', () => {
            clearFieldError('message');
            updateCharCount();
        });
        updateCharCount();

        form?.addEventListener('submit', async function(e) {
            e.preventDefault();
            clearAllErrors();
            banner?.classList.add('hidden');

            if (!validateContactForm()) {
                showBanner('error', 'Please fix the highlighted fields before sending.');
                return;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const formData = new FormData(form);
            formData.set('name', (nameInput?.value || '').trim());
            formData.set('email', (emailInput?.value || '').trim().toLowerCase());
            formData.set('message', (messageInput?.value || '').trim());

            if (submitBtn) submitBtn.disabled = true;
            if (submitText) submitText.textContent = 'Sending Message...';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json().catch(() => ({}));

                if (response.ok && data.success) {
                    showBanner('success', data.message || 'Thank you for contacting NutriBake. Our laboratory team will respond shortly.');
                    if (typeof showToast === 'function') {
                        showToast('success', 'Inquiry Sent', 'Your message has been logged with our lab team.');
                    }

                    if (messageInput) messageInput.value = '';
                    updateCharCount();
                } else if (response.status === 422 && data.errors) {
                    Object.entries(data.errors).forEach(([field, messages]) => {
                        if (Array.isArray(messages) && messages.length > 0) {
                            setFieldError(field, messages[0]);
                        }
                    });
                    showBanner('error', data.message || 'Please check the highlighted fields and try again.');
                } else {
                    showBanner('error', data.message || 'Unable to send your message right now. Please try again.');
                }
            } catch (err) {
                showBanner('error', 'Network error occurred while sending your inquiry. Please try again.');
            } finally {
                if (submitBtn) submitBtn.disabled = false;
                if (submitText) submitText.textContent = 'Send Message';
            }
        });

        // Interactive FAQs Accordion
        const faqToggles = document.querySelectorAll('.faq-toggle');

        faqToggles.forEach(toggle => {
            toggle.addEventListener('click', function() {
                const item = this.closest('.faq-item');
                const answer = item.querySelector('.faq-answer');
                const icon = item.querySelector('.faq-icon');

                const isHidden = answer.classList.contains('hidden');

                document.querySelectorAll('.faq-answer').forEach(ans => ans.classList.add('hidden'));
                document.querySelectorAll('.faq-icon').forEach(ic => ic.classList.remove('rotate-180'));
                document.querySelectorAll('.faq-toggle').forEach(btn => btn.setAttribute('aria-expanded', 'false'));

                if (isHidden) {
                    answer.classList.remove('hidden');
                    icon.classList.add('rotate-180');
                    this.setAttribute('aria-expanded', 'true');
                }
            });
        });
    });
</script>
@endpush