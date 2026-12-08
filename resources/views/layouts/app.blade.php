<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'NutriBake — Functional Bakery & Nutrition Science')</title>

    <meta name="description" content="@yield('meta_description', 'NutriBake: Nutrition Meets Baking. Functional bakery formulations combining food science, sensory evaluation, and dietary recommendations.')">

    <link rel="icon" type="image/png" href="{{ asset('assets/images/NB-logo-BYZfbC-A.webp') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/NB-logo-BYZfbC-A.webp') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400..800;1,400..800&family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    <!-- Laravel Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .btn-sweet {
            border-radius: 999px;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            scrollbar-width: none;
        }

        [hidden] {
            display: none !important;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-[#FAF5ED] font-sans text-[#29211E] antialiased selection:bg-[#A96345] selection:text-[#FAF5ED]">

    <div class="min-h-screen flex flex-col">

        <!-- Reusable Navbar Partial -->
        @include('partials.navbar')

        <!-- Dynamic Page Content -->
        <main class="flex-1">
            @yield('content')
        </main>

        <!-- Reusable Footer Partial -->
        @include('partials.footer')

    </div>

    <!-- Mobile Drawer & Global Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const menuToggle = document.getElementById('menuToggle');
            const mobileMenu = document.getElementById('mobileMenu');

            if (menuToggle && mobileMenu) {
                menuToggle.addEventListener('click', () => {
                    const isOpen = !mobileMenu.classList.contains('hidden');

                    mobileMenu.classList.toggle('hidden', isOpen);
                    menuToggle.setAttribute('aria-expanded', String(!isOpen));
                });
            }
        });
    </script>

    @stack('scripts')

</body>

</html>