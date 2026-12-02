@extends('frontend.layouts.app')

@section('content')

    <section class="relative overflow-hidden bg-gradient-to-b from-brand-25 via-white to-accent-two-25/60 py-10 md:py-16">
    <div class="pointer-events-none absolute -left-24 top-10 h-80 w-80 rounded-full bg-brand-200/25 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-24 bottom-10 h-80 w-80 rounded-full bg-accent-two-200/25 blur-3xl"></div>

    <div class="relative mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8"> 
        <!-- Main Content -->
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-[1fr_560px] lg:gap-12">

            <!-- Left Content -->
            <div class="flex flex-col justify-center">

                <!-- Intro -->
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-brand-700 shadow-xs">
                        <span class="h-2 w-2 rounded-full bg-brand-500"></span>
                        Let's Talk
                    </span>

                    <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-secondary-500 sm:text-4xl lg:text-5xl">
                        We’re here to <span class="bg-gradient-to-r from-brand-600 via-accent-two-600 to-accent-one-600 bg-clip-text text-transparent">help you.</span>
                    </h1>

                    <p class="mt-4 text-sm leading-relaxed text-neutral-600 sm:text-base">
                        Whether you have a question about our services, need
                        assistance, or simply want to share your thoughts,
                        feel free to reach out. Our team is ready to listen.
                    </p>
                </div>


                <!-- Contact Information -->
                <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <!-- Email (Brand) -->
                    <div
                        class="group rounded-2xl border border-neutral-200 bg-white p-5 shadow-theme-xs transition-all duration-300 hover:-translate-y-1 hover:border-brand-300 hover:bg-brand-25/40 hover:shadow-theme-lg">

                        <div class="flex items-start gap-4">
                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-brand-700 transition-colors group-hover:bg-brand-600 group-hover:text-white">
                                
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="h-5 w-5">
                                    <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p class="text-sm font-bold text-secondary-500">
                                    Email Us
                                </p>

                                <p class="mt-1 break-all text-sm text-neutral-600">
                                    info@hbdlanguageacademy.com
                                </p>
                            </div>
                        </div>
                    </div>


                    <!-- Phone (Accent Two) -->
                    <div
                        class="group rounded-2xl border border-neutral-200 bg-white p-5 shadow-theme-xs transition-all duration-300 hover:-translate-y-1 hover:border-accent-two-300 hover:bg-accent-two-25/40 hover:shadow-theme-lg">

                        <div class="flex items-start gap-4">
                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-accent-two-100 text-accent-two-700 transition-colors group-hover:bg-accent-two-600 group-hover:text-white">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="h-5 w-5">
                                    <path
                                        d="M22 16.92v3a2 2 0 0 1-2.18 2
                                        19.79 19.79 0 0 1-8.63-3.07
                                        19.5 19.5 0 0 1-6-6
                                        19.79 19.79 0 0 1-3.07-8.67
                                        A2 2 0 0 1 4.11 2h3
                                        a2 2 0 0 1 2 1.72
                                        12.84 12.84 0 0 0 .7 2.81
                                        2 2 0 0 1-.45 2.11L8.09 9.91
                                        a16 16 0 0 0 6 6l1.27-1.27
                                        a2 2 0 0 1 2.11-.45
                                        12.84 12.84 0 0 0 2.81.7
                                        A2 2 0 0 1 22 16.92z">
                                    </path>
                                </svg>
                            </div>

                            <div>
                                <p class="text-sm font-bold text-secondary-500">
                                    Call Us
                                </p>

                                <p class="mt-1 text-sm text-neutral-600">
                                  01978-855506
                                </p>
                            </div>
                        </div>
                    </div>


                    <!-- Location (Accent One) -->
                    <div
                        class="group rounded-2xl border border-neutral-200 bg-white p-5 shadow-theme-xs transition-all duration-300 hover:-translate-y-1 hover:border-accent-one-300 hover:bg-accent-one-25/40 hover:shadow-theme-lg">

                        <div class="flex items-start gap-4">
                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-accent-one-100 text-accent-one-700 transition-colors group-hover:bg-accent-one-600 group-hover:text-white">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="h-5 w-5">
                                    <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                            </div>

                            <div>
                                <p class="text-sm font-bold text-secondary-500">
                                    Our Location
                                </p>

                                <p class="mt-1 text-sm leading-6 text-neutral-600">
                                    Standard Center, 27/1, 7th Floor, New Eskaton Road, Dhaka-1000
                                </p>
                            </div>
                        </div>
                    </div>


                    <!-- Working Hours (Red) -->
                    <div
                        class="group rounded-2xl border border-neutral-200 bg-white p-5 shadow-theme-xs transition-all duration-300 hover:-translate-y-1 hover:border-red-300 hover:bg-red-25/40 hover:shadow-theme-lg">

                        <div class="flex items-start gap-4">
                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-700 transition-colors group-hover:bg-red-600 group-hover:text-white">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="h-5 w-5">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                            </div>

                            <div>
                                <p class="text-sm font-bold text-secondary-500">
                                    Working Hours
                                </p>

                                <p class="mt-1 text-sm leading-6 text-neutral-600">
                                    Sat - Thu · 9:00 AM - 5:00 PM
                                </p>
                            </div>
                        </div>
                    </div>

                </div>


                <!-- Bottom Highlight -->
                <div
                    class="mt-8 flex items-center gap-4 rounded-2xl border border-accent-one-200 bg-gradient-to-r from-accent-one-50 to-brand-50 p-4 lg:p-5">

                    <div
                        class="flex h-10 w-10 lg:h-12 lg:w-12 shrink-0 items-center justify-center rounded-full bg-accent-one-600 text-white shadow-sm">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="h-5 w-5">
                            <path d="M20 6 9 17l-5-5"></path>
                        </svg>
                    </div>

                    <div>
                        <p class="font-bold text-secondary-500 text-[15px]">
                            We usually respond within 24 hours.
                        </p>

                        <p class="mt-1 text-sm text-neutral-600">
                            Your message matters to us.
                        </p>
                    </div>
                </div>

            </div>


            <!-- Contact Form -->
            <div id="get-in-touch-form" class="relative mt-0 md:mt-8 lg:mt-10">

                <!-- Decorative background -->
                <div
                    class="absolute -inset-2 -z-10 rounded-[2rem] bg-gradient-to-tr from-brand-500/15 via-accent-two-500/15 to-accent-one-500/15 blur-xl">
                </div>

                <div
                    class="rounded-3xl border border-neutral-200 bg-white p-6 shadow-theme-xl sm:p-7 lg:p-8">

                    <!-- Form Header -->
                    <div class="mb-6 border-b border-neutral-200 pb-5">
                        <div
                            class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-brand-600 to-accent-two-600 text-white shadow-md shadow-brand-500/25">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="h-6 w-6">
                                <path d="m22 2-7 20-4-9-9-4Z"></path>
                                <path d="M22 2 11 13"></path>
                            </svg>
                        </div>

                        <h2 class="text-xl font-extrabold text-secondary-500 sm:text-2xl">
                            Any Questions? Ask Us!
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-neutral-600">
                            Fill out the form below and we’ll get back to you shortly.
                        </p>
                    </div>

                    <!-- Existing Form Component -->
                    <x-frontend.get-in-touch />

                </div>
            </div>

        </div>
    </div>
</section>


@endsection