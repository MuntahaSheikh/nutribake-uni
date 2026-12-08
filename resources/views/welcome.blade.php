@extends('layouts.app')

@section('title', 'NutriBake — Pilot Formulations & Bakery Documentation')
@section('meta_description', 'NutriBake pilot formulations: NutriBalls, Cocolina Cookies, and Banana Flour Cupcakes with transparent preliminary nutritional estimates and preparation standards.')

@section('content')
<div class="space-y-0">
    <!-- 1. Hero Section (Dynamic CMS) -->
    @include('partials.home.hero')

    <!-- 2. Products Showcase (Dynamic Products) -->
    @include('partials.home.products-showcase')

    <!-- 3. The Raw Matter / Ingredients -->
    @include('partials.home.raw-matter')

    <!-- 4. Nutritional Transparency -->
    @include('partials.home.transparency')

    <!-- 5. Recommendations CTA -->
    @include('partials.home.recommendations-cta')

    <!-- 6. Philosophy / About -->
    @include('partials.home.philosophy')
</div>
@endsection

@push('scripts')
<script>
    // Smooth scroll to product with visual highlight
    function scrollToProduct(elementId) {
        const target = document.getElementById(elementId);
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
            target.classList.add('ring-2', 'ring-[#C97D36]', 'transition-all');
            setTimeout(() => {
                target.classList.remove('ring-2', 'ring-[#C97D36]');
            }, 1800);
        }
    }

    // Sensory Promise Interactive Switcher Logic (Preserves centered icon + title)
    document.addEventListener('DOMContentLoaded', () => {
        const promiseButtons = document.querySelectorAll('.promise-btn');
        const iconElem = document.getElementById('promiseIcon');
        const titleElem = document.getElementById('promiseTitle');
        const descElem = document.getElementById('promiseDesc');

        promiseButtons.forEach(button => {
            button.addEventListener('click', () => {
                promiseButtons.forEach(btn => {
                    btn.className = "promise-btn p-2.5 rounded-2xl flex flex-col items-center justify-center text-center transition-all border bg-white/70 hover:bg-white border-[#E8DDCF]/80 cursor-pointer";
                });

                button.className = "promise-btn p-2.5 rounded-2xl flex flex-col items-center justify-center text-center transition-all border bg-white border-[#C97D36] shadow-sm ring-1 ring-[#C97D36]/20 cursor-pointer";

                if (iconElem) iconElem.textContent = button.dataset.icon;
                if (titleElem) titleElem.textContent = button.dataset.title;
                if (descElem) descElem.textContent = button.dataset.desc;
            });
        });
    });
</script>
@endpush