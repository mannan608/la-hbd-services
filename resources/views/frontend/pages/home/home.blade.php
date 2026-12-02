@extends('frontend.layouts.app')

@section('content')
    @include('frontend.pages.home.section.hero-slider')

    {{-- MARQUEE --}}
    @include('frontend.pages.common.patner')
    {{-- @include('frontend.pages.home.section.marquee') --}}

    
<section id="courses" class="relative w-full overflow-hidden bg-neutral-50 py-12 md:py-16 lg:py-20">

    {{-- Background Decorations --}}
    <div class="pointer-events-none absolute -left-28 top-12 h-72 w-72 rounded-full bg-brand-200/30 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-28 bottom-12 h-72 w-72 rounded-full bg-secondary-200/30 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Section Heading --}}
        <div class="mx-auto mb-12 max-w-3xl text-center md:mb-16">

            {{-- Badge --}}
            <span
                class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-brand-700 shadow-sm"
                data-aos="fade-up"
                data-aos-duration="600">

                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-brand-500 opacity-60"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-brand-500"></span>
                </span>

                Featured Programs
            </span>

            {{-- Title --}}
            <h2
                class="mt-5 text-3xl font-extrabold tracking-tight text-brand-950 sm:text-4xl lg:text-5xl"
                data-aos="fade-up"
                data-aos-duration="800">

                Our Comprehensive

                <span class="relative inline-block bg-gradient-to-r from-brand-600 via-brand-500 to-secondary-500 bg-clip-text text-transparent">
                    Courses

                    {{-- Decorative Underline --}}
                    <svg
                        class="absolute -bottom-2 left-0 w-full"
                        height="8"
                        viewBox="0 0 120 8"
                        fill="none"
                        preserveAspectRatio="none">

                        <path
                            d="M2 6C30 2 60 2 118 5"
                            stroke="url(#coursesGradient)"
                            stroke-width="3"
                            stroke-linecap="round" />

                        <defs>
                            <linearGradient
                                id="coursesGradient"
                                x1="0"
                                y1="0"
                                x2="120"
                                y2="0"
                                gradientUnits="userSpaceOnUse">

                                <stop offset="0" stop-color="#155b9d" />
                                <stop offset="1" stop-color="#22b5ff" />

                            </linearGradient>
                        </defs>
                    </svg>
                </span>
            </h2>

            {{-- Description --}}
            <p
                class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-neutral-600 md:text-lg"
                data-aos="fade-up"
                data-aos-duration="900">

                Expertly structured IELTS and PTE preparation designed to boost your skills, confidence, and exam performance.
            </p>
        </div>

        {{-- Courses Grid --}}
        @include('frontend.pages.common.courses', ['courses' => $courses])

    </div>
</section>


    {{-- COURSE PRICING & TABS SECTION --}}
    @include('frontend.pages.home.section.pricing')

    {{--  STUDENT PROSPECT SECTION --}}
    @include('frontend.pages.home.section.prospect')

    {{-- STUDENT STORY / TESTIMONIALS SECTION --}}
    @include('frontend.pages.common.student-story')

    {{-- WHY CHOOSE US SECTION --}}
    @include('frontend.pages.common.why')

    {{-- CALL TO ACTION SECTION --}}
    @include('frontend.pages.common.cta')
@endsection
