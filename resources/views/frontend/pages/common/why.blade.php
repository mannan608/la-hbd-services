<!-- Alpine.js & Google Material Symbols required -->
<section 
    x-data="{
        steps: [
            {
                id: 1,
                num: '01',
                title: 'Lectures, Tips & Strategies',
                subtitle: 'Expert guidance & planning',
                icon: 'auto_awesome',
                badgeClass: 'bg-brand-500'
            },
            {
                id: 2,
                num: '02',
                title: 'Topic-wise Lab Drills',
                subtitle: 'Hands-on practice sessions',
                icon: 'terminal',
                badgeClass: 'bg-accent-two-600'
            },
            {
                id: 3,
                num: '03',
                title: 'Improvement Sessions',
                subtitle: 'Performance-focused reviews',
                icon: 'insights',
                badgeClass: 'bg-accent-one-600'
            }
        ]
    }" 
    class="relative overflow-hidden bg-gradient-to-b from-accent-one-25/50 via-brand-25/70 to-white py-12 md:py-16 lg:py-20">

    <div class="pointer-events-none absolute -left-28 top-16 h-80 w-80 rounded-full bg-accent-one-200/25 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-28 bottom-16 h-80 w-80 rounded-full bg-brand-200/25 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- Standardized Section Header -->
        <div class="mx-auto max-w-3xl text-center mb-12 md:mb-16">
            <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-brand-700 shadow-xs" data-aos="fade-up" data-aos-duration="600">
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-brand-500 opacity-60"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-brand-500"></span>
                </span>
                Why Choose HBD Language Academy
            </span>

            <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-secondary-500 sm:text-4xl lg:text-5xl" data-aos="fade-up" data-aos-duration="800">
                Why Over <span class="relative inline-block bg-gradient-to-r from-brand-600 via-accent-two-600 to-accent-one-600 bg-clip-text text-transparent">
                    10,000+ Students Trust Us
                    <svg class="absolute -bottom-2 left-0 w-full" height="8" viewBox="0 0 120 8" fill="none" preserveAspectRatio="none">
                        <path d="M2 6C30 2 60 2 118 5" stroke="url(#uGradWhy)" stroke-width="3" stroke-linecap="round" />
                        <defs>
                            <linearGradient id="uGradWhy" x1="0" y1="0" x2="120" y2="0" gradientUnits="userSpaceOnUse">
                                <stop stop-color="var(--color-brand-500)" />
                                <stop offset="0.5" stop-color="var(--color-accent-two-500)" />
                                <stop offset="1" stop-color="var(--color-accent-one-500)" />
                            </linearGradient>
                        </defs>
                    </svg>
                </span> for IELTS & PTE Success
            </h2>

            <p class="mt-4 text-base leading-relaxed text-neutral-600 md:text-lg" data-aos="fade-up" data-aos-duration="900">
                At HBD Language Academy, British Council & Pearson-certified instructors guide students using a proven
                3-step interactive learning approach for guaranteed test-day performance.
            </p>
        </div>

        <!-- MAIN LAYOUT: DUAL COLUMN -->
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-stretch">

            <!-- LEFT COLUMN: PREMIUM BRAND CARD & METHODOLOGY -->
            <div class="relative flex flex-col justify-between overflow-hidden rounded-3xl border border-brand-800 bg-gradient-to-br from-secondary-500 via-brand-900 to-brand-950 p-6 sm:p-8 text-white shadow-theme-xl lg:col-span-5 lg:p-10" data-aos="fade-right" data-aos-duration="900">
                <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-accent-two-500/20 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-16 -left-16 h-48 w-48 rounded-full bg-accent-one-500/15 blur-3xl"></div>

                <div class="relative">
                    <!-- Badge & Title -->
                    <div class="flex items-center justify-between border-b border-white/15 pb-5">
                        <div class="inline-flex items-center gap-2 rounded-lg border border-accent-two-400/35 bg-accent-two-500/20 px-3 py-1 text-xs font-bold uppercase tracking-wider text-accent-two-200">
                            <span class="material-symbols-outlined text-sm">workspace_premium</span>
                            <span>Truly Premium</span>
                        </div>
                        <span class="text-xs font-semibold text-accent-one-300">10,000+ Alumni</span>
                    </div>

                    <h3 class="mt-6 text-2xl font-bold tracking-tight text-white lg:text-3xl">
                        A Proven 3-Step Interactive Methodology
                    </h3>
                    <p class="mt-2 text-xs text-neutral-300">
                        Explore how our structured phases guide you step by step to your target band score.
                    </p>
                   
                    <!-- Interactive Step List -->
                     <div class="mt-8 flex flex-col gap-3">
                        <template x-for="step in steps" :key="step.id">
                            <div
                                class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-xs transition-all duration-300 hover:border-accent-two-400/50 hover:bg-white/15">
                                <!-- Step Header -->
                                <div class="flex items-center gap-3.5">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-xs font-black text-white shadow-md"
                                        :class="step.badgeClass"
                                        x-text="step.num"></div>
                                    <div>
                                        <h4 class="text-sm font-bold text-white" x-text="step.title"></h4>
                                        <p class="text-[11px] text-neutral-300" x-text="step.subtitle"></p>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Accreditation Footnote -->
                <div class="relative mt-8 flex items-center gap-4 rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-xs">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-accent-one-500/25 text-accent-one-300">
                        <span class="material-symbols-outlined text-xl">verified</span>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-white">Certified Instructors</p>
                        <p class="text-[11px] text-neutral-300">British Council & Pearson-certified master trainers</p>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: FEATURES GRID & PROMO BANNER -->
            <div class="flex flex-col justify-between gap-6 lg:col-span-7" data-aos="fade-left" data-aos-duration="900">

                <!-- 2x2 Feature Grid -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <!-- Feature 1 (Brand) -->
                    <div class="group rounded-3xl border border-neutral-200 bg-white p-6 shadow-theme-xs transition-all duration-300 hover:-translate-y-1 hover:border-brand-300 hover:bg-brand-25/50 hover:shadow-theme-lg" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-100 text-brand-700 transition-colors group-hover:bg-brand-600 group-hover:text-white">
                            <span class="material-symbols-outlined text-2xl">workspace_premium</span>
                        </div>
                        <h4 class="mt-4 text-base font-bold text-secondary-500">Proven Results</h4>
                        <p class="mt-1 text-xs leading-relaxed text-neutral-600">
                            Supported by 10,000+ students as the most reliable source for authentic IELTS and PTE score acceleration.
                        </p>
                    </div>

                    <!-- Feature 2 (Accent Two) -->
                    <div class="group rounded-3xl border border-neutral-200 bg-white p-6 shadow-theme-xs transition-all duration-300 hover:-translate-y-1 hover:border-accent-two-300 hover:bg-accent-two-25/50 hover:shadow-theme-lg" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-accent-two-100 text-accent-two-700 transition-colors group-hover:bg-accent-two-600 group-hover:text-white">
                            <span class="material-symbols-outlined text-2xl">assignment_turned_in</span>
                        </div>
                        <h4 class="mt-4 text-base font-bold text-secondary-500">Realistic Mock Tests</h4>
                        <p class="mt-1 text-xs leading-relaxed text-neutral-600">
                            Exact software simulations that mirror the real exam format to build test-taking stamina and time precision.
                        </p>
                    </div>

                    <!-- Feature 3 (Accent One) -->
                    <div class="group rounded-3xl border border-neutral-200 bg-white p-6 shadow-theme-xs transition-all duration-300 hover:-translate-y-1 hover:border-accent-one-300 hover:bg-accent-one-25/50 hover:shadow-theme-lg" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-accent-one-100 text-accent-one-700 transition-colors group-hover:bg-accent-one-600 group-hover:text-white">
                            <span class="material-symbols-outlined text-2xl">schedule</span>
                        </div>
                        <h4 class="mt-4 text-base font-bold text-secondary-500">Flexible Learning</h4>
                        <p class="mt-1 text-xs leading-relaxed text-neutral-600">
                            Interactive online classes and hands-on campus sessions designed to fit seamlessly into work or study routines.
                        </p>
                    </div>

                    <!-- Feature 4 (Red) -->
                    <div class="group rounded-3xl border border-neutral-200 bg-white p-6 shadow-theme-xs transition-all duration-300 hover:-translate-y-1 hover:border-red-300 hover:bg-red-25/50 hover:shadow-theme-lg" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-red-100 text-red-700 transition-colors group-hover:bg-red-600 group-hover:text-white">
                            <span class="material-symbols-outlined text-2xl">menu_book</span>
                        </div>
                        <h4 class="mt-4 text-base font-bold text-secondary-500">Comprehensive Resources</h4>
                        <p class="mt-1 text-xs leading-relaxed text-neutral-600">
                            Exclusive access to premium IELTS preparation ebooks, vocabulary builders, and advanced grammar materials.
                        </p>
                    </div>

                </div>

                <!-- SPECIAL LIMITED TIME OFFER BANNER -->
                <div class="relative overflow-hidden rounded-3xl border border-brand-600/40 bg-gradient-to-r from-secondary-500 via-brand-800 to-brand-700 p-6 text-white shadow-theme-xl sm:p-8" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                    <!-- Subtle Glow -->
                    <div class="pointer-events-none absolute -right-12 -top-12 h-40 w-40 rounded-full bg-accent-two-400/25 blur-2xl"></div>
                    <div class="pointer-events-none absolute -bottom-12 left-1/3 h-36 w-36 rounded-full bg-red-500/20 blur-2xl"></div>

                    <div class="relative z-10 flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                        <div class="max-w-md">
                             <div
                                class="inline-flex items-center gap-1.5 rounded-md bg-gradient-to-r from-red-500 to-red-600 px-2.5 py-1 text-[10px] font-black uppercase tracking-wider text-white shadow-sm">
                                <span class="material-symbols-outlined text-xs">local_offer</span>
                                <span>Limited Time Offer</span>
                            </div>

                            <h4 class="mt-2.5 text-xl font-black tracking-tight text-white sm:text-2xl">
                                Save ৳1,000 or Claim Free Mock Tests!
                            </h4>

                            <p class="mt-1.5 text-xs text-neutral-200 leading-relaxed">
                                Get direct 1-on-1 evaluation from experienced IELTS mentors. Enroll today to claim your discount or test pass.
                            </p>
                        </div>

                        <div class="shrink-0">
                            <a 
                                href="#prospectus"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-6 py-3.5 text-xs font-extrabold uppercase tracking-wider text-secondary-500 shadow-lg transition-all duration-300 hover:bg-accent-two-50 hover:-translate-y-0.5 active:scale-[0.98]"
                            >
                                <span>Claim for Offer</span>
                                <span class="material-symbols-outlined text-base text-brand-600">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>
