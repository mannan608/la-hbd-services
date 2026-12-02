@php
    $courseThemes = [
        [
            'card' => 'hover:border-brand-300 hover:bg-brand-25/40',
            'bar' => 'from-brand-500 to-accent-two-500',
            'badge' => 'bg-brand-600 shadow-brand-600/30',
            'title' => 'group-hover:text-brand-600',
            'button' => 'border-brand-500 bg-brand-50 text-brand-700 hover:bg-brand-600 hover:text-white focus:ring-brand-500/20',
        ],
        [
            'card' => 'hover:border-accent-two-300 hover:bg-accent-two-25/40',
            'bar' => 'from-accent-two-500 to-accent-one-500',
            'badge' => 'bg-accent-two-700 shadow-accent-two-700/30',
            'title' => 'group-hover:text-accent-two-700',
            'button' => 'border-accent-two-600 bg-accent-two-50 text-accent-two-800 hover:bg-accent-two-700 hover:text-white focus:ring-accent-two-500/20',
        ],
        [
            'card' => 'hover:border-accent-one-300 hover:bg-accent-one-25/40',
            'bar' => 'from-accent-one-500 to-brand-500',
            'badge' => 'bg-accent-one-700 shadow-accent-one-700/30',
            'title' => 'group-hover:text-accent-one-700',
            'button' => 'border-accent-one-600 bg-accent-one-50 text-accent-one-800 hover:bg-accent-one-700 hover:text-white focus:ring-accent-one-500/20',
        ],
        [
            'card' => 'hover:border-red-300 hover:bg-red-25/40',
            'bar' => 'from-red-500 to-brand-500',
            'badge' => 'bg-red-600 shadow-red-600/30',
            'title' => 'group-hover:text-red-600',
            'button' => 'border-red-500 bg-red-50 text-red-700 hover:bg-red-600 hover:text-white focus:ring-red-500/20',
        ],
    ];
@endphp

<div class="grid grid-cols-1 gap-6 md:grid-cols-2 md:gap-8">

    @foreach ($courses as $course)
        @php
            $theme = $courseThemes[$loop->index % count($courseThemes)];
        @endphp

        <div
            class="group relative flex cursor-pointer flex-col overflow-hidden rounded-2xl border border-neutral-200 bg-white shadow-theme-xs transition-all duration-300 ease-out hover:-translate-y-1.5 hover:shadow-theme-lg {{ $theme['card'] }}"
        >
          

            {{-- Course Image --}}
            <div class="relative h-56 overflow-hidden border-b border-neutral-200 bg-neutral-100">

                <img
                    src="{{ asset($course['image']) }}"
                    alt="{{ $course['name'] }}"
                    class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                />

                {{-- Course Badge --}}
                @if ($course['essential'] && $course['premium'])
                    <div
                        class="absolute left-3 top-3 rounded-lg px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white shadow-md {{ $theme['badge'] }}">
                        Essential & Premium
                    </div>
                @elseif ($course['essential'])
                    <div
                        class="absolute left-3 top-3 rounded-lg px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white shadow-md {{ $theme['badge'] }}">
                        Essential
                    </div>
                @elseif ($course['premium'])
                    <div
                        class="absolute left-3 top-3 rounded-lg px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white shadow-md {{ $theme['badge'] }}">
                        Premium
                    </div>
                @endif

            </div>

            {{-- Course Content --}}
            <div class="flex flex-1 flex-col justify-between gap-6 p-6 sm:p-7">

                <div class="flex flex-col gap-3">

                    <h3
                        class="font-display text-xl font-bold uppercase leading-tight tracking-tight text-secondary-500 transition-colors {{ $theme['title'] }}">
                        {{ $course['name'] }}
                    </h3>

                    <p class="line-clamp-3 text-sm leading-relaxed text-neutral-600">
                        {{ $course['description'] }}
                    </p>

                </div>

                {{-- Footer --}}
                <div class="flex items-center justify-between border-t border-neutral-200 pt-5">

                    {{-- Online Status --}}
                    <div class="flex items-center gap-2 text-xs font-semibold text-neutral-700">
                        <span
                            class="flex h-2.5 w-2.5 rounded-full {{ $course['online'] ? 'bg-accent-one-500 shadow-xs' : 'bg-neutral-400' }}">
                        </span>

                        {{ $course['online'] ? 'Online Available' : 'On-Campus Only' }}
                    </div>

                    {{-- Read More --}}
                    <a
                        href="{{ url('/courses/' . $course['slug']) }}"
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl border px-4 py-2 text-xs font-bold uppercase tracking-wider transition-all duration-300 hover:shadow-theme-sm focus:outline-none focus:ring-4 {{ $theme['button'] }}">

                        <span>Read More</span>

                        <span class="material-symbols-outlined !text-sm !leading-none transition-transform duration-300 group-hover:translate-x-1">
                            chevron_right
                        </span>

                    </a>

                </div>

            </div>

        </div>
    @endforeach

</div>