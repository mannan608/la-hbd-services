
<form class="flex flex-col gap-4" action="{{ route('contact.store') }}" method="POST">
    @csrf

    {{-- Name --}}
    <div class="flex flex-col gap-2">
        <label for="name" class="text-xs font-bold uppercase tracking-wide text-neutral-800">
            Full Name <span class="text-red-500">*</span>
        </label>

        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name') }}"
            required
            autocomplete="name"
            placeholder="e.g. John Doe"
            class="h-11 w-full rounded-lg border border-neutral-300 bg-neutral-25 px-4 py-2.5 text-sm text-neutral-900 placeholder:text-neutral-400 transition-all duration-200 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-500/15"
        />

        @error('name')
            <p class="text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Phone --}}
    <div class="flex flex-col gap-2">
        <label for="phone" class="text-xs font-bold uppercase tracking-wide text-neutral-800">
            Phone Number <span class="text-red-500">*</span>
        </label>

        <input
            id="phone"
            name="phone"
            type="tel"
            value="{{ old('phone') }}"
            required
            autocomplete="tel"
            placeholder="e.g. 01978-855506"
            class="h-11 w-full rounded-lg border border-neutral-300 bg-neutral-25 px-4 py-2.5 text-sm text-neutral-900 placeholder:text-neutral-400 transition-all duration-200 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-500/15"
        />

        @error('phone')
            <p class="text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Email --}}
    <div class="flex flex-col gap-2">
        <label for="email" class="text-xs font-bold uppercase tracking-wide text-neutral-800">
            Email Address <span class="text-red-500">*</span>
        </label>

        <input
            id="email"
            name="email"
            type="email"
            value="{{ old('email') }}"
            required
            autocomplete="email"
            placeholder="name@example.com"
            class="h-11 w-full rounded-lg border border-neutral-300 bg-neutral-25 px-4 py-2.5 text-sm text-neutral-900 placeholder:text-neutral-400 transition-all duration-200 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-500/15"
        />

        @error('email')
            <p class="text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Course Interest --}}
    <div class="flex flex-col gap-2">
        <label for="course" class="text-xs font-bold uppercase tracking-wide text-neutral-800">
            Course Interest
        </label>

        <select
            id="course"
            name="course"
            class="h-11 w-full rounded-lg border border-neutral-300 bg-neutral-25 px-4 py-2.5 text-sm text-neutral-900 transition-all duration-200 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-500/15"
        >
            <option value="">Select your course interest</option>
            <option value="ielts" @selected(old('course') === 'ielts')>IELTS Preparation</option>
            <option value="pte" @selected(old('course') === 'pte')>PTE Preparation</option>
            <option value="speaking" @selected(old('course') === 'speaking')>Speaking English</option>
            <option value="writing_grammar" @selected(old('course') === 'writing_grammar')>Writing & Grammar</option>
        </select>

        @error('course')
            <p class="text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>


    {{-- Privacy Agreement --}}
    <div class="flex items-start gap-2.5 pt-1">
        <input
            id="agree"
            name="agree"
            type="checkbox"
            value="1"
            required
            @checked(old('agree'))
            class="mt-0.5 h-4 w-4 rounded border-neutral-300 accent-brand-500"
        />

        <label for="agree" class="cursor-pointer select-none text-sm leading-5 text-neutral-600">
            You agree to our
            <a href="#" target="_blank" class="font-semibold text-brand-600 hover:underline">
                Privacy Policy
            </a>
            and
            <a href="#" target="_blank" class="font-semibold text-brand-600 hover:underline">
                Terms & Conditions
            </a>.
        </label>
    </div>

    {{-- Submit --}}
    <button
        type="submit"
        class="group relative mt-3 flex w-full items-center justify-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-brand-600 via-brand-500 to-accent-two-600 px-6 py-4 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-brand-500/25 transition-all duration-300 hover:-translate-y-0.5 hover:from-brand-700 hover:to-accent-two-700 hover:shadow-brand-500/40 active:translate-y-0 focus:outline-none focus:ring-4 focus:ring-brand-500/25"
    >
        <svg class="relative h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
        </svg>

        <span>Get Started With Us</span>
    </button>

    {{-- Security Notice --}}
    <p class="flex items-center justify-center gap-1.5 text-center text-xs text-neutral-500">
        <svg class="h-3.5 w-3.5 text-accent-one-600" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd"
                d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                clip-rule="evenodd" />
        </svg>
        Your information is safe and will never be shared.
    </p>

</form>