@props(['title', 'description'])

<x-layout>
    <main class="min-h-screen bg-[#F8F4E3]">
        <nav aria-label="Main navigation" class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-6 py-6 sm:px-10">
            <a href="/" class="inline-flex items-center gap-3 text-xl font-extrabold tracking-tight text-[#252a3d]">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl shadow-md">
                    <img src="{{ asset('images/campusAlert.png') }}" alt="" class="h-full w-full object-contain">
                </span>
                CampusAlert<span class="text-[#ed8c69]">.</span>
            </a>
            <a href="/" class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-[#dfe2eb] bg-white px-4 py-2 text-sm font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>
                Back to home
            </a>
        </nav>

        <div class="mx-auto max-w-6xl px-6 pb-12 pt-6 sm:px-10 sm:pt-10">
            <header class="mb-8 max-w-3xl">
                <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#606993]">Clear information. Responsible use.</p>
                <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-[#252a3d] sm:text-5xl">{{ $title }}<span class="text-[#ed8c69]">.</span></h1>
                <p class="mt-5 text-base leading-7 text-[#697087]">{{ $description }}</p>
                <p class="mt-4 text-xs font-semibold text-[#8c93aa]">Last updated: <time datetime="2026-12-03">December 3, 2026</time></p>
            </header>

            <nav aria-label="Privacy and terms" class="mb-6 flex flex-wrap gap-3 text-sm font-bold">
                <a href="{{ route('privacy-policy') }}" @if(request()->routeIs('privacy-policy')) aria-current="page" @endif class="inline-flex min-h-11 items-center gap-2 rounded-xl px-4 py-3 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993] {{ request()->routeIs('privacy-policy') ? 'bg-[#606993] text-white' : 'border border-[#dfe2eb] bg-white text-[#606993] hover:bg-[#eef0f8]' }}">
                    <i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Privacy Policy
                </a>
                <a href="{{ route('terms-of-use') }}" @if(request()->routeIs('terms-of-use')) aria-current="page" @endif class="inline-flex min-h-11 items-center gap-2 rounded-xl px-4 py-3 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993] {{ request()->routeIs('terms-of-use') ? 'bg-[#606993] text-white' : 'border border-[#dfe2eb] bg-white text-[#606993] hover:bg-[#eef0f8]' }}">
                    <i class="fa-regular fa-file-lines" aria-hidden="true"></i> Terms of Use
                </a>
            </nav>

            <article class="space-y-9 rounded-[1.75rem] border border-[#e8e4d7] bg-white p-6 text-sm leading-7 text-[#697087] shadow-sm sm:p-9 lg:p-12">
                {{ $slot }}
            </article>

            <footer class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-[#dedacb] pt-6 text-sm text-[#697087]">
                <p>Campus incident reporting and response.</p>
                <a href="/login" class="inline-flex min-h-11 items-center gap-2 font-bold text-[#606993] hover:underline">Responder &amp; admin login <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
            </footer>
        </div>
    </main>
</x-layout>
