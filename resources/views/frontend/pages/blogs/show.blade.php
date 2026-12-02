@extends('frontend.layouts.app')

@php
    use Illuminate\Support\Facades\Storage;

    $image = $blog->featured_image
        ? asset($blog->featured_image)
        : asset('images/default-blog.jpg');
@endphp

@section('content')
<section class="min-h-screen bg-gradient-to-b from-brand-25 via-white to-accent-two-25/50 py-8 md:py-12">
    <div class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            {{-- Main Blog Content --}}
            <div class="lg:col-span-8">

                <article class="overflow-hidden rounded-3xl border border-neutral-200 bg-white shadow-theme-md blog-content">

                    {{-- Featured Image --}}
                    <img
                        src="{{ $image }}"
                        alt="{{ $blog->title }}"
                        class="w-full h-62.5 md:h-105 object-cover"
                    >

                    <div class="p-5 md:p-8 lg:p-10">

                        {{-- Meta Info --}}
                        <div class="mb-5 flex flex-wrap items-center gap-2.5 md:gap-3 text-xs sm:text-sm">
                            <span class="rounded-full border border-brand-200 bg-brand-50 px-3 py-1 font-semibold text-brand-700">
                                By {{ $blog->author?->name ?? 'Admin' }}
                            </span>

                            <span class="rounded-full border border-accent-two-200 bg-accent-two-50 px-3 py-1 font-semibold text-accent-two-800">
                                {{ $blog->created_at->format('d M, Y') }}
                            </span>

                            <span class="rounded-full border border-accent-one-200 bg-accent-one-50 px-3 py-1 font-semibold text-accent-one-800">
                                {{ $blog->views ?? 0 }} Views
                            </span>
                        </div>

                        {{-- Title --}}
                        <h1 class="mb-4 text-2xl font-extrabold leading-tight text-secondary-500 md:text-4xl">
                            {{ $blog->title }}
                        </h1>

                        {{-- Short Description --}}
                        <p class="mb-8 rounded-2xl border border-neutral-200 bg-brand-25/70 p-4 text-base leading-relaxed text-neutral-700 md:text-lg">
                            {{ $blog->short_description }}
                        </p>

                        {{-- Content --}}
                        <div class="prose max-w-none text-neutral-700 blog-content">
                            {!! $blog->content !!}
                        </div>

                    </div>

                </article>

            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-4">

                <div class="sticky top-24">

                    {{-- Latest Blogs --}}
                    <div class="rounded-3xl border border-neutral-200 bg-white p-6 shadow-theme-sm">

                        <h3 class="mb-5 border-b border-neutral-200 pb-3 text-xl font-extrabold text-secondary-500">
                            Latest <span class="text-brand-600">Posts</span>
                        </h3>

                        <div class="space-y-5">

                            @forelse($latestBlogs as $item)

                                @php
                                    $thumb = $item->featured_image
                                        ? asset('storage/' . $item->featured_image)
                                        : asset('images/default-blog.jpg');
                                @endphp

                                <a
                                    href="{{ route('blogs.show', $item->slug) }}"
                                    class="group flex gap-4 rounded-xl border border-transparent p-2 -mx-2 transition hover:border-brand-200 hover:bg-brand-25/60"
                                >

                                    <img
                                        src="{{ $thumb }}"
                                        alt="{{ $item->title }}"
                                        class="w-24 h-20 object-cover rounded-lg border border-neutral-200 shrink-0"
                                    >

                                    <div>

                                        <h4 class="font-bold text-neutral-900 group-hover:text-brand-600 transition line-clamp-2">
                                            {{ $item->title }}
                                        </h4>

                                        <p class="mt-2 text-xs font-medium text-accent-two-700">
                                            {{ $item->created_at->format('d M, Y') }}
                                        </p>

                                    </div>

                                </a>

                            @empty

                                <p class="text-neutral-500">
                                    No recent blogs found.
                                </p>

                            @endforelse

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</section>
@endsection