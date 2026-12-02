<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{asset('favicon.ico')}}">
    {{-- <title>{{ $title }}</title> --}}
    <x-frontend.seo-meta :page-title="trim($__env->yieldContent('title'))" />
    <link rel="stylesheet" href="{{ asset('css/front-end-custom.css') }}">
     @vite(['resources/css/app.css', 'resources/js/app.js'])

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    {{-- Also include AOS stylesheet at top of view for zero FOUC --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />

    <!-- Theme Store -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('theme', {
                init() {
                    const savedTheme = localStorage.getItem('theme');
                    const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' :
                        'light';
                    this.theme = savedTheme || systemTheme;
                    this.updateTheme();
                },
                theme: 'light',
                toggle() {
                    this.theme = this.theme === 'light' ? 'dark' : 'light';
                    localStorage.setItem('theme', this.theme);
                    this.updateTheme();
                },
                updateTheme() {
                    const html = document.documentElement;
                    const body = document.body;
                    if (this.theme === 'dark') {
                        html.classList.add('dark');
                        body.classList.add('dark', 'bg-neutral-900');
                    } else {
                        html.classList.remove('dark');
                        body.classList.remove('dark', 'bg-neutral-900');
                    }
                }
            });

            Alpine.store('sidebar', {
                // Initialize based on screen size
                isExpanded: window.innerWidth >= 1140, // true for desktop, false for mobile
                isMobileOpen: false,
                isHovered: false,

                toggleExpanded() {
                    this.isExpanded = !this.isExpanded;
                    // When toggling desktop sidebar, ensure mobile menu is closed
                    this.isMobileOpen = false;
                },

                toggleMobileOpen() {
                    this.isMobileOpen = !this.isMobileOpen;
                    // Don't modify isExpanded when toggling mobile menu
                },

                setMobileOpen(val) {
                    this.isMobileOpen = val;
                },

                setHovered(val) {
                    // Only allow hover effects on desktop when sidebar is collapsed
                    if (window.innerWidth >= 1140 && !this.isExpanded) {
                        this.isHovered = val;
                    }
                }
            });
        });
    </script>

    <!-- Apply dark mode immediately to prevent flash -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme');
            const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            const theme = savedTheme || systemTheme;
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
                document.body.classList.add('dark', 'bg-neutral-900');
            } else {
                document.documentElement.classList.remove('dark');
                // document.body.classList.remove('dark', 'bg-neutral-900');
            }
        })();
    </script>
</head>
<body class="min-h-screen flex flex-col">
    @if (session('success'))
        <div x-data="{ visible: true }" x-show="visible" x-transition
            x-init="setTimeout(() => visible = false, 5000)"
            role="status" aria-live="polite"
            class="fixed right-4 top-24 z-[100000] flex max-w-sm items-start gap-3 rounded-xl border border-green-200 bg-white p-4 shadow-xl sm:right-6">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-700" aria-hidden="true">✓</span>
            <div class="min-w-0 flex-1">
                <p class="font-semibold text-neutral-900">Request received</p>
                <p class="mt-0.5 text-sm text-neutral-600">{{ session('success') }}</p>
            </div>
            <button type="button" @click="visible = false" aria-label="Dismiss message" class="text-neutral-400 hover:text-neutral-700">×</button>
        </div>
    @endif
    @include('frontend.loader.global-loader')
    
    @include('frontend.layouts.navbar')

    <main class="grow">
       <div class="pt-18 md:pt-20">
         @yield('content')
       </div>
    </main>

    @include('frontend.layouts.footer')
@auth
    @if (auth()->user()->student)
        @include('frontend.layouts.mobile-navigation')
    @endif
@endauth

    @stack('scripts')
    <script src="{{ asset('assets/js/global-loader.js') }}"></script>
    <script src="https://code.iconify.design/iconify-icon/3.0.0/iconify-icon.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 900,
                    easing: 'ease-out-cubic',
                    once: true,
                    offset: 80
                });
            }
        });
        window.addEventListener('load', function() {
            if (typeof AOS !== 'undefined') {
                AOS.refresh();
            }
        });
        document.addEventListener('alpine:initialized', function() {
            if (typeof AOS !== 'undefined') {
                AOS.refresh();
            }
        });
    </script>

</body>
</html>
