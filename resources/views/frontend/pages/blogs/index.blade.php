@extends('frontend.layouts.app')

@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $blogThemes = [
        [
            'card' => 'hover:border-brand-300 hover:bg-brand-25/30',
            'badge' => 'bg-brand-50 text-brand-700 border-brand-200',
            'title' => 'group-hover:text-brand-600',
            'cta' => 'text-brand-600',
        ],
        [
            'card' => 'hover:border-accent-two-300 hover:bg-accent-two-25/30',
            'badge' => 'bg-accent-two-50 text-accent-two-800 border-accent-two-200',
            'title' => 'group-hover:text-accent-two-700',
            'cta' => 'text-accent-two-700',
        ],
        [
            'card' => 'hover:border-accent-one-300 hover:bg-accent-one-25/30',
            'badge' => 'bg-accent-one-50 text-accent-one-800 border-accent-one-200',
            'title' => 'group-hover:text-accent-one-700',
            'cta' => 'text-accent-one-700',
        ],
        [
            'card' => 'hover:border-red-300 hover:bg-red-25/30',
            'badge' => 'bg-red-50 text-red-700 border-red-200',
            'title' => 'group-hover:text-red-600',
            'cta' => 'text-red-600',
        ],
    ];
@endphp

@section('content')
    <section class="relative overflow-hidden bg-gradient-to-b from-brand-25 via-white to-accent-two-25/50 py-10 md:py-16">
        <div class="pointer-events-none absolute -left-24 top-10 h-80 w-80 rounded-full bg-brand-200/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 bottom-10 h-80 w-80 rounded-full bg-accent-one-200/25 blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-5 md:px-8">

            {{-- Section Header --}}
            <div class="mx-auto mb-12 max-w-3xl text-center">
                <span class="inline-flex items-center gap-2 rounded-full border border-accent-two-200 bg-accent-two-50 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-accent-two-800 shadow-xs">
                    <span class="h-2 w-2 rounded-full bg-accent-two-500"></span>
                    Academy Journal
                </span>
                <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-secondary-500 sm:text-4xl lg:text-5xl">
                    Latest Insights &amp; <span class="bg-gradient-to-r from-brand-600 via-accent-two-600 to-accent-one-600 bg-clip-text text-transparent">Study Tips</span>
                </h1>
                <p class="mt-4 text-base text-neutral-600">
                    Explore IELTS &amp; PTE strategies, vocabulary guides, and student success advice from our certified trainers.
                </p>
            </div>

            {{-- Blog Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse ($blogs as $blog)
                    @php
                        $image = $blog->featured_image
                            ? asset($blog->featured_image)
                            : asset('images/default-blog.jpg');
                        $theme = $blogThemes[$loop->index % count($blogThemes)];
                    @endphp
                    <a href="{{ route('blog-details', $blog->slug) }}" class="group block h-full">
                        <div class="flex h-full flex-col overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-theme-xs transition-all duration-300 hover:-translate-y-1.5 hover:shadow-theme-lg {{ $theme['card'] }}">
                            <div class="relative h-56 overflow-hidden border-b border-neutral-200 bg-neutral-100">
                                <img class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" src="{{ $image }}" alt="{{ $blog->title }}" />
                            </div>

                            {{-- Blog Content --}}
                            <div class="flex flex-1 flex-col justify-between p-6">
                                <div>
                                    <span class="mb-3 inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $theme['badge'] }}">
                                        By {{ $blog->author?->name ?? 'Admin' }}
                                    </span>

                                    <h2 class="mb-3 text-xl font-bold text-secondary-500 transition-colors line-clamp-1 {{ $theme['title'] }}">
                                        {{ $blog->title }}
                                    </h2>

                                    <p class="mb-4 text-sm text-neutral-600 md:text-base line-clamp-3">
                                        {{ Str::limit($blog->short_description, 120) }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-1.5 border-t border-neutral-200 pt-4 text-xs font-bold uppercase tracking-wider {{ $theme['cta'] }}">
                                    <span>Read Article</span>
                                    <span class="material-symbols-outlined !text-sm !leading-none transition-transform group-hover:translate-x-1">arrow_forward</span>
                                </div>
                            </div>
                        </div>
                    </a>

                @empty
                    <div class="col-span-full rounded-2xl border border-neutral-200 bg-white py-12 text-center shadow-theme-xs">
                        <p class="text-neutral-600">No blogs found.</p>
                    </div>
                @endforelse

            </div>

            {{-- Pagination --}}
            @if ($blogs instanceof \Illuminate\Pagination\AbstractPaginator)
                <div class="mt-10">
                    {{ $blogs->links() }}
                </div>
            @endif

        </div>
    </section>
@endsection
