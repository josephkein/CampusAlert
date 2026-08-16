<x-layout>
    <main class="relative min-h-screen overflow-hidden bg-[#f8f4e3]">
        <div class="pointer-events-none absolute inset-0 opacity-[0.32]" style="background-image: linear-gradient(#60699318 1px, transparent 1px), linear-gradient(90deg, #60699318 1px, transparent 1px); background-size: 48px 48px;"></div>
        <div class="pointer-events-none absolute -left-24 -top-28 h-96 w-96 rounded-full bg-[#dce1f4] blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-40 -right-28 h-[30rem] w-[30rem] rounded-full bg-[#e3d8b8] opacity-70 blur-3xl"></div>
        <div class="pointer-events-none absolute right-[12%] top-[16%] h-28 w-28 rounded-full border border-[#606993]/15"></div>
        <div class="pointer-events-none absolute right-[16%] top-[20%] h-12 w-12 rounded-full bg-[#606993]/10"></div>

        <nav class="relative z-10 mx-auto flex w-full max-w-7xl items-center justify-between px-6 py-7 sm:px-10 lg:px-16">
            <a href="/" class="inline-flex items-center gap-3 text-xl font-bold text-[#606993]">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#606993] text-white shadow-lg shadow-[#606993]/20">
                    <i class="fa-solid fa-bell"></i>
                </span>
                CampusAlert
            </a>
            {{-- <a href="/login" class="hidden items-center gap-2 rounded-full border border-[#606993]/20 bg-white/60 px-5 py-2.5 text-sm font-semibold text-[#606993] backdrop-blur-sm transition hover:border-[#606993]/40 hover:bg-white sm:inline-flex">
                Responder access
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a> --}}
        </nav>

        <section id="home" class="relative z-10 mx-auto flex min-h-[calc(100vh-6rem)] w-full max-w-7xl items-center justify-center px-6 pb-20 pt-10 sm:px-10 lg:px-16">
            <div class="flex max-w-5xl flex-col items-center text-center">
                <div class="mb-7 inline-flex items-center gap-2 rounded-full border border-[#606993]/15 bg-white/70 px-4 py-2 text-sm font-semibold text-[#606993] shadow-sm backdrop-blur-sm">
                    {{-- <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                    </span> --}}
                    Campus Emergency Response System
                </div>

                <h1 class="max-w-5xl text-5xl font-bold leading-[1.05] tracking-tight text-[#252a3d] sm:text-6xl lg:text-7xl">
                    Campus incidents deserve
                    <span class="relative inline-block text-[#606993]">
                        faster responses.
                        <svg class="absolute -bottom-3 left-0 h-3 w-full text-[#b7bddb]" viewBox="0 0 420 14" fill="none" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M3 10C99 2 289 2 417 7" stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
                        </svg>
                    </span>
                </h1>

                <p class="mt-9 max-w-3xl text-lg leading-8 text-[#697087] sm:text-xl">
                    Quickly report incidents inside the campus and notify designated school responders in real time—so the right help can act sooner.
                </p>

                <div class="mt-10 flex w-full flex-col justify-center gap-4 sm:w-auto sm:flex-row">
                    <button class="group inline-flex items-center justify-center rounded-xl bg-[#606993] px-7 py-4 text-base font-semibold text-white shadow-xl shadow-[#606993]/20 transition duration-300 hover:-translate-y-1 hover:bg-[#515a83]">
                        <i class="fa-solid fa-triangle-exclamation mr-2.5"></i>
                        Report incident
                        <i class="fa-solid fa-arrow-right ml-3 text-xs transition-transform group-hover:translate-x-1"></i>
                    </button>
                    <a href="/login" class="inline-flex items-center justify-center rounded-xl border border-[#606993]/30 bg-white/65 px-7 py-4 text-base font-semibold text-[#606993] backdrop-blur-sm transition duration-300 hover:-translate-y-1 hover:border-[#606993] hover:bg-white">
                        <i class="fa-solid fa-arrow-right-to-bracket mr-2.5"></i>
                        Responder login
                    </a>
                </div>

                {{-- <div class="mt-14 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-sm font-medium text-[#7a8093]">
                    <span class="flex items-center gap-2"><i class="fa-solid fa-bolt text-[#606993]"></i> Instant alerts</span>
                    <span class="flex items-center gap-2"><i class="fa-solid fa-location-dot text-[#606993]"></i> Location-aware reports</span>
                    <span class="flex items-center gap-2"><i class="fa-solid fa-shield-halved text-[#606993]"></i> Trusted responders</span>
                </div> --}}
            </div>
        </section>
    </main>
</x-layout>
