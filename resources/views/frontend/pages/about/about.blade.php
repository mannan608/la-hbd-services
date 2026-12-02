@extends('frontend.layouts.app')

@section('content')
    <section class="relative overflow-hidden bg-gradient-to-br from-secondary-500 via-brand-950 to-brand-900 py-14 md:py-20">
        <div class="pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full bg-accent-two-500/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 right-0 h-80 w-80 rounded-full bg-accent-one-500/15 blur-3xl"></div>

        <div class="relative mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl">
                <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-accent-two-400/35 bg-accent-two-500/15 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-accent-two-200 backdrop-blur-md">
                    <span class="h-2 w-2 rounded-full bg-accent-one-400"></span>
                    Who We Are
                </span>

                <h1
                    class="mb-5 font-display text-3xl font-extrabold leading-[1.08] tracking-tight text-white sm:text-4xl lg:text-5xl">
                    About <span class="bg-gradient-to-r from-accent-two-300 via-white to-accent-one-300 bg-clip-text text-transparent">HBD Language Academy</span>
                </h1>

                <p class="max-w-2xl text-sm leading-7 text-neutral-200 sm:text-base">
                    Helping you achieve higher scores and brighter global opportunities.
                </p>

            </div>
        </div>
    </section>

    @include('frontend.pages.about.section')

    <!-- OUR MISSION ,Vision AND VALUES -->
    <section class="relative overflow-hidden bg-gradient-to-b from-brand-25 via-white to-accent-two-25/60 py-16 sm:py-20 lg:py-24">
        <div class="pointer-events-none absolute -left-24 top-16 h-72 w-72 rounded-full bg-brand-200/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 bottom-16 h-72 w-72 rounded-full bg-accent-one-200/25 blur-3xl"></div>

        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Section Heading --}}
            <div class="mx-auto mb-10 max-w-2xl text-center sm:mb-14">
                <div
                    class="mb-4 inline-flex items-center gap-2 rounded-full border border-accent-two-200 bg-accent-two-50 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-accent-two-800 shadow-xs">
                    <span class="h-2 w-2 rounded-full bg-accent-two-500"></span>
                    Our Mission & Vision
                </div>

                <h2 class="text-3xl font-extrabold tracking-tight text-secondary-500 sm:text-4xl lg:text-5xl">
                    What We <span class="bg-gradient-to-r from-brand-600 via-accent-two-600 to-accent-one-600 bg-clip-text text-transparent">Stand For</span>
                </h2>

                <p class="mx-auto mt-4 max-w-xl text-sm leading-7 text-neutral-600 sm:text-base">
                    Everything we do is guided by a clear purpose, a shared vision,
                    and values that put our learners first.
                </p>

            </div>

            {{-- Foundation Cards --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-3 lg:gap-6">
                {{-- Mission --}}
                <article
                    class="group relative overflow-hidden rounded-3xl border border-neutral-200 bg-white p-6 shadow-theme-xs transition-all duration-300 hover:-translate-y-1 hover:border-brand-300 hover:bg-brand-25/40 hover:shadow-theme-xl sm:p-8">

                    <div class="relative">

                        {{-- Card Header --}}
                        <div class="flex items-start justify-between">

                            <div
                                class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-100 text-brand-700 transition-all duration-300 group-hover:scale-105 group-hover:bg-brand-600 group-hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                                    class="h-7 w-7">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <circle cx="12" cy="12" r="6"></circle>
                                    <circle cx="12" cy="12" r="2"></circle>
                                </svg>
                            </div>

                            <span
                                class="font-mono text-4xl font-black text-brand-100 transition-colors duration-300 group-hover:text-brand-200">
                                01
                            </span>

                        </div>

                        {{-- Content --}}
                        <div class="mt-8">

                            <p class="text-xs font-bold uppercase tracking-widest text-brand-600">
                                Our Purpose
                            </p>

                            <h3 class="mt-2 text-2xl font-bold tracking-tight text-secondary-500 sm:text-3xl">
                                Mission
                            </h3>

                            <p class="mt-4 text-sm leading-7 text-neutral-600 sm:text-base">
                                We help students achieve their academic and career goals through quality English education,
                                practical learning, and dedicated guidance.
                            </p>

                        </div>


                        {{-- Bottom Line --}}
                        <div class="mt-8 flex items-center gap-2 text-xs font-semibold text-neutral-500">
                            <span
                                class="h-0.5 w-8 bg-brand-300 transition-all duration-300 group-hover:w-12 group-hover:bg-brand-600"></span>
                            Purpose driven
                        </div>

                    </div>
                </article>


                {{-- Vision --}}
                <article
                    class="group relative overflow-hidden rounded-3xl border border-neutral-200 bg-white p-6 shadow-theme-xs transition-all duration-300 hover:-translate-y-1 hover:border-accent-two-300 hover:bg-accent-two-25/40 hover:shadow-theme-xl sm:p-8">

                    <div class="relative">

                        {{-- Card Header --}}
                        <div class="flex items-start justify-between">

                            <div
                                class="flex h-14 w-14 items-center justify-center rounded-2xl bg-accent-two-100 text-accent-two-700 transition-all duration-300 group-hover:scale-105 group-hover:bg-accent-two-600 group-hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                                    class="h-7 w-7">
                                    <path
                                        d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z">
                                    </path>
                                    <path d="M20 2v4"></path>
                                    <path d="M22 4h-4"></path>
                                    <circle cx="4" cy="20" r="2"></circle>
                                </svg>
                            </div>

                            <span
                                class="font-mono text-4xl font-black text-accent-two-100 transition-colors duration-300 group-hover:text-accent-two-200">
                                02
                            </span>

                        </div>

                        {{-- Content --}}
                        <div class="mt-8">

                            <p class="text-xs font-bold uppercase tracking-widest text-accent-two-700">
                                Where We're Going
                            </p>

                            <h3 class="mt-2 text-2xl font-bold tracking-tight text-secondary-500 sm:text-3xl">
                                Vision
                            </h3>

                            <p class="mt-4 text-sm leading-7 text-neutral-600 sm:text-base">
                                We aim to empower individuals with the English skills, confidence, and knowledge they need
                                to build brighter futures and succeed globally.
                            </p>

                        </div>


                        {{-- Bottom Line --}}
                        <div class="mt-8 flex items-center gap-2 text-xs font-semibold text-neutral-500">
                            <span
                                class="h-0.5 w-8 bg-accent-two-300 transition-all duration-300 group-hover:w-12 group-hover:bg-accent-two-600"></span>
                            Future focused
                        </div>

                    </div>
                </article>


                {{-- Values --}}
                <article
                    class="group relative overflow-hidden rounded-3xl border border-neutral-200 bg-white p-6 shadow-theme-xs transition-all duration-300 hover:-translate-y-1 hover:border-accent-one-300 hover:bg-accent-one-25/40 hover:shadow-theme-xl sm:p-8">

                    <div class="relative">

                        {{-- Card Header --}}
                        <div class="flex items-start justify-between">

                            <div
                                class="flex h-14 w-14 items-center justify-center rounded-2xl bg-accent-one-100 text-accent-one-700 transition-all duration-300 group-hover:scale-105 group-hover:bg-accent-one-600 group-hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                                    class="h-7 w-7">
                                    <path
                                        d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526">
                                    </path>
                                    <circle cx="12" cy="8" r="6"></circle>
                                </svg>
                            </div>

                            <span
                                class="font-mono text-4xl font-black text-accent-one-100 transition-colors duration-300 group-hover:text-accent-one-200">
                                03
                            </span>

                        </div>


                        {{-- Content --}}
                        <div class="mt-8">

                            <p class="text-xs font-bold uppercase tracking-widest text-accent-one-700">
                                What Guides Us
                            </p>

                            <h3 class="mt-2 text-2xl font-bold tracking-tight text-secondary-500 sm:text-3xl">
                                Values
                            </h3>

                            <p class="mt-4 text-sm leading-7 text-neutral-600 sm:text-base">
                                We believe in personalized learning, quality education, integrity, and continuous
                                improvement, helping every learner reach their full potential.
                            </p>

                        </div>


                        {{-- Bottom Line --}}
                        <div class="mt-8 flex items-center gap-2 text-xs font-semibold text-neutral-500">
                            <span
                                class="h-0.5 w-8 bg-accent-one-300 transition-all duration-300 group-hover:w-12 group-hover:bg-accent-one-600"></span>
                            Learner first
                        </div>

                    </div>
                </article>

            </div>

        </div>

    </section>

    <section class="bg-gradient-to-b from-accent-two-25/60 via-white to-brand-25/60 py-16 sm:py-20 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <header class="mx-auto max-w-2xl px-4 mb-12 text-center">

                <div
                    class="mb-4 inline-flex items-center gap-2 rounded-full border border-red-200 bg-red-50 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-red-700 shadow-xs">
                    <span class="h-2 w-2 rounded-full bg-red-500"></span>
                    Our commitment
                </div>

                <!-- Main Heading -->
                <h2
                    class="text-2xl sm:text-3xl font-extrabold tracking-tight text-secondary-500 md:text-4xl lg:text-5xl uppercase">
                    Our promises <span class="bg-gradient-to-r from-brand-600 via-accent-two-600 to-red-600 bg-clip-text text-transparent">to you</span>
                </h2>

                <!-- Subheading Description -->
                <p
                    class="mx-auto mt-4 max-w-2xl text-base text-neutral-600 sm:text-lg transition-all duration-700 delay-300">
                    We are committed to making your journey simpler, clearer, and more rewarding from the first
                    consultation to your future abroad.
                </p>
            </header>
            <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-12">

                {{-- Image --}}
                <div class="lg:col-span-6">
                    <div class="group relative overflow-hidden rounded-[1.5rem] border border-neutral-200 shadow-theme-lg">
                        <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1000&q=80"
                            alt="Consultation Meeting"
                            class="h-[320px] w-full object-cover transition duration-700 group-hover:scale-105 sm:h-[380px]" />

                        {{-- Image Overlay --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-secondary-500/70 via-transparent to-transparent">
                        </div>

                        {{-- Image Caption --}}
                        <div class="absolute bottom-5 left-5 right-5">
                            <div
                                class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-secondary-500/75 px-4 py-2 text-sm font-medium text-white backdrop-blur-md">
                                <span class="h-2 w-2 rounded-full bg-accent-one-400"></span>
                                Your journey, our commitment
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Content --}}
                <div class="lg:col-span-6">
                    <!-- 2x2 Feature Grid -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <!-- Feature 1 (Brand) -->
                        <div class="group rounded-3xl border border-neutral-200 bg-white p-6 shadow-theme-xs transition-all duration-300 hover:-translate-y-1 hover:border-brand-300 hover:bg-brand-25/50 hover:shadow-theme-lg"
                            data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-100 text-brand-700 transition-colors group-hover:bg-brand-600 group-hover:text-white">
                                    <span class="material-symbols-outlined text-2xl">workspace_premium</span>
                                </div>
                                <h4 class="text-base font-bold text-secondary-500">Expert Trainers</h4>
                            </div>

                            <p class="mt-3 text-sm leading-relaxed text-neutral-600">
                                Supported by 10,000+ students as the most reliable source for authentic IELTS and PTE score
                                acceleration.
                            </p>
                        </div>

                        <!-- Feature 2 (Accent Two) -->
                        <div class="group rounded-3xl border border-neutral-200 bg-white p-6 shadow-theme-xs transition-all duration-300 hover:-translate-y-1 hover:border-accent-two-300 hover:bg-accent-two-25/50 hover:shadow-theme-lg"
                            data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-accent-two-100 text-accent-two-700 transition-colors group-hover:bg-accent-two-600 group-hover:text-white">
                                    <span class="material-symbols-outlined text-2xl">assignment_turned_in</span>
                                </div>
                                <h4 class="text-base font-bold text-secondary-500">Realistic Mock Tests</h4>
                            </div>
                            <p class="mt-3 text-sm leading-relaxed text-neutral-600">
                                Computer-based practice, real exam simulations, and regular mock tests to build confidence and improve performance.
                            </p>
                        </div>

                        <!-- Feature 3 (Accent One) -->
                        <div class="group rounded-3xl border border-neutral-200 bg-white p-6 shadow-theme-xs transition-all duration-300 hover:-translate-y-1 hover:border-accent-one-300 hover:bg-accent-one-25/50 hover:shadow-theme-lg"
                            data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-accent-one-100 text-accent-one-700 transition-colors group-hover:bg-accent-one-600 group-hover:text-white">
                                    <span class="material-symbols-outlined text-2xl">schedule</span>
                                </div>
                                <h4 class="text-base font-bold text-secondary-500">Student Success</h4>
                            </div>
                            <p class="mt-3 text-sm leading-relaxed text-neutral-600">
                                A results-driven approach focused on helping students achieve their target scores and reach their global education and career goals.
                            </p>
                        </div>

                        <!-- Feature 4 (Red) -->
                        <div class="group rounded-3xl border border-neutral-200 bg-white p-6 shadow-theme-xs transition-all duration-300 hover:-translate-y-1 hover:border-red-300 hover:bg-red-25/50 hover:shadow-theme-lg"
                            data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-red-100 text-red-700 transition-colors group-hover:bg-red-600 group-hover:text-white">
                                    <span class="material-symbols-outlined text-2xl">menu_book</span>
                                </div>
                                <h4 class="text-base font-bold text-secondary-500">Resources</h4>
                            </div>
                            <p class="mt-3 text-sm leading-relaxed text-neutral-600">
                                Exclusive access to premium IELTS preparation ebooks, vocabulary builders, and advanced
                                grammar materials.
                            </p>
                        </div>

                    </div>

                </div>
            </div>


        </div>
    </section>

    <!-- CEO MESSAGE -->

    @include('frontend.pages.common.ceo')
    @include('frontend.pages.common.cta')
@endsection
