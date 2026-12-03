{{-- Lead Capture Card Container --}}
<div class="grid grid-cols-1 overflow-hidden rounded-3xl border border-neutral-200 bg-white shadow-theme-lg lg:grid-cols-12"
    data-aos="fade-up" data-aos-duration="900">
    {{-- LEFT CONTENT --}}
    <div class="flex flex-col justify-between gap-8 bg-gradient-to-br from-brand-50 via-accent-two-50/75 to-accent-one-50/60 p-4 sm:p-6 md:p-8 lg:p-10 lg:col-span-7 border-b lg:border-b-0 lg:border-r border-neutral-200"
        data-aos="fade-right" data-aos-duration="900" data-aos-delay="200">

        <div class="flex flex-col gap-6">

            {{-- Internal Sub-Badge --}}
            <div
                class="inline-flex items-center gap-2 self-start rounded-full border border-neutral-200 bg-white/95 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider shadow-2xs backdrop-blur-md">
                <span class="flex h-2 w-2 rounded-full bg-red-500"></span>
                <span class="text-secondary-500">Dream IELTS & PTE Score</span>
            </div>

            {{-- Card Heading --}}
            <h3
                class="max-w-xl font-display text-2xl font-extrabold tracking-tight text-secondary-500 sm:text-3xl md:text-4xl lg:leading-tight">
                Your Dream Score Starts at
                <span
                    class="bg-gradient-to-r from-brand-600 via-accent-two-600 to-accent-one-600 bg-clip-text text-transparent">
                    HBD Language Academy
                </span>
            </h3>

            {{-- Lead Paragraph --}}
            <p class="max-w-xl text-base leading-relaxed text-neutral-600">
                Prepare with confidence and unlock global study, migration, or career opportunities. Get
                structured
                test preparation tailored to your strengths and target score.
            </p>

            {{-- Feature Bullet Points --}}
            <div class="mt-2 flex flex-col gap-2">

                <div
                    class="group flex items-start gap-4 rounded-2xl border border-transparent p-3 transition-all duration-300 hover:border-neutral-200 hover:bg-white hover:shadow-xs">
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-brand-700 transition-colors group-hover:bg-brand-600 group-hover:text-white">
                        <span class="material-symbols-outlined text-xl">workspace_premium</span>
                    </div>
                    <div class="flex flex-col">
                        <h4 class="text-sm font-bold text-neutral-900">Expert Guidance</h4>
                        <p class="mt-0.5 text-sm text-neutral-600">Learn from British Council-certified
                            trainers with personalized strategies for every preparation stage.</p>
                    </div>
                </div>

                <div
                    class="group flex items-start gap-4 rounded-2xl border border-transparent p-3 transition-all duration-300 hover:border-neutral-200 hover:bg-white hover:shadow-xs">
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-accent-two-100 text-accent-two-700 transition-colors group-hover:bg-accent-two-600 group-hover:text-white">
                        <span class="material-symbols-outlined text-xl">menu_book</span>
                    </div>
                    <div class="flex flex-col">
                        <h4 class="text-sm font-bold text-neutral-900">Complete Preparation</h4>
                        <p class="mt-0.5 text-sm text-neutral-600">Master Listening, Reading, Writing, and
                            Speaking through targeted practice modules and full mock exams.</p>
                    </div>
                </div>

                <div
                    class="group flex items-start gap-4 rounded-2xl border border-transparent p-3 transition-all duration-300 hover:border-neutral-200 hover:bg-white hover:shadow-xs">
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-accent-one-100 text-accent-one-700 transition-colors group-hover:bg-accent-one-600 group-hover:text-white">
                        <span class="material-symbols-outlined text-xl">schedule</span>
                    </div>
                    <div class="flex flex-col">
                        <h4 class="text-sm font-bold text-neutral-900">Flexible Schedule</h4>
                        <p class="mt-0.5 text-sm text-neutral-600">Choose online or in-person sessions tailored
                            to fit your daily routine and learning speed.</p>
                    </div>
                </div>

            </div>

        </div>

    </div>

    {{-- RIGHT FORM --}}
    <div class="flex flex-col gap-4 justify-center bg-white p-6 sm:p-8 md:p-10 lg:col-span-5" data-aos="fade-left"
        data-aos-duration="900" data-aos-delay="300">
        <div
            class="flex flex-col items-center justify-center gap-2 border-b border-neutral-200 pb-4 sm:items-start sm:justify-start sm:gap-2">

            <span class="text-center text-lg font-bold uppercase tracking-tight text-secondary-500 sm:text-left">
                Register with Us to Take the Next Step
            </span>

            <p class="text-center text-[10px] font-bold uppercase tracking-wider text-brand-600 sm:pt-1 sm:text-left">
                Direct dispatch to your primary inbox
            </p>

        </div>
        @include('frontend.pages.form.booking-form')
    </div>

</div>
