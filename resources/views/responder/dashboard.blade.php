<x-layout>
    <div class="flex h-screen overflow-hidden">
        <x-responder-sidebar />

        <main class="ml-20 h-screen min-w-0 flex-1 overflow-y-auto bg-[#F8F4E3] md:ml-72">
            <div class="mx-auto max-w-[1500px] px-5 py-7 sm:px-8 lg:px-10 lg:py-9">
                <header class="mb-7 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#252a3d] sm:text-4xl">Dashboard<span class="text-[#ed8c69]">.</span></h1>
                        <p class="mt-1 text-sm text-[#697087]">Your campus response, all in one view.</p>
                    </div>
                    <div class="relative flex items-center gap-3">
                        <a href="/responder/notifications" aria-label="View notifications" class="flex h-11 w-11 items-center justify-center text-3xl text-[#606993] transition hover:-translate-y-0.5"><i class="fa-solid fa-bell" aria-hidden="true"></i></a>
                        <span class="absolute -right-1 -top-1 flex h-6 w-6 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold leading-none text-white">{{ $incident['reported'] }}</span>
                    </div>
                </header>

                {{-- <section aria-labelledby="hero-heading" class="relative isolate mb-8 overflow-hidden rounded-[2rem] bg-[#303959] p-6 text-white shadow-xl shadow-[#303959]/15 sm:p-8 lg:p-10">
                    <div aria-hidden="true" class="pointer-events-none absolute -right-20 -top-32 -z-10 h-96 w-96 rounded-full bg-[#7381b6]/40 blur-3xl"></div>
                    <div aria-hidden="true" class="pointer-events-none absolute -bottom-44 left-1/3 -z-10 h-80 w-80 rounded-full bg-[#ed8c69]/20 blur-3xl"></div>
                    <div class="grid items-center gap-8 lg:grid-cols-[minmax(0,1.1fr)_minmax(280px,0.8fr)] lg:gap-12">
                        <div>
                            <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.16em] text-[#f3d8a6]"><span class="h-2 w-2 rounded-full bg-[#f3b66e]"></span> Response center</span>
                            <h2 id="hero-heading" class="mt-6 max-w-xl text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl lg:text-5xl">Stay ahead of<br><span class="text-[#f3b66e]">every alert.</span></h2>
                            <p class="mt-4 max-w-lg text-sm leading-6 text-[#d9deec] sm:text-base">New reports, active responses, and recent updates are ready when you need them.</p>
                            <a href="/responder/active-incidents" class="mt-7 inline-flex items-center gap-3 rounded-xl bg-white px-5 py-3 text-sm font-extrabold text-[#303959] shadow-lg shadow-black/10 transition hover:-translate-y-0.5 hover:bg-[#f5f0e5]"><span>Open active incidents</span><i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i></a>
                        </div>
                        <div class="rounded-[1.5rem] border border-white/20 bg-white/10 p-5 shadow-2xl shadow-[#1d2542]/20 backdrop-blur-sm sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#cfd6e9]">Waiting for review</p>
                                    <p class="mt-2 text-6xl font-extrabold leading-none text-white">02</p>
                                </div>
                                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#ed8c69] text-xl text-[#303959]"><i class="fa-solid fa-bolt" aria-hidden="true"></i></span>
                            </div>
                            <div class="mt-6 space-y-2 border-t border-white/20 pt-4">
                                <div class="flex items-center justify-between gap-3 rounded-xl bg-white/10 px-3 py-3"><span class="min-w-0 truncate text-sm font-semibold">Medical emergency</span><span class="shrink-0 text-xs text-[#d9deec]">9:42 AM</span></div>
                                <div class="flex items-center justify-between gap-3 rounded-xl bg-white/10 px-3 py-3"><span class="min-w-0 truncate text-sm font-semibold">Safety concern</span><span class="shrink-0 text-xs text-[#d9deec]">9:18 AM</span></div>
                            </div>
                        </div>
                    </div>
                </section> --}}

                <section aria-labelledby="overview-heading" class="mb-8">

                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        <article class="relative flex flex-col justify-between overflow-hidden rounded-2xl border border-[#eadccf] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                            <div class="absolute inset-x-0 top-0 h-1 bg-[#e48862]"></div>
                            <div class="flex items-start justify-between">
                                <h3 class="mt-2 font-bold text-[#252a3d]">Reported</h3>
                                <span class="rounded-xl bg-[#fff0e8] px-3 py-2 text-lg text-[#cb6e45]">
                                    <i class="fa-solid fa-flag" aria-hidden="true"></i>
                                </span>
                            </div>
                            <p class="text-4xl font-extrabold leading-none text-[#252a3d]">{{ $incident['reported'] }}</p>
                            
                            <p class="mt-1 text-sm text-[#697087]">New campus reports</p>
                        </article>
                        <article class="relative flex flex-col justify-between overflow-hidden rounded-2xl border border-[#e9dfc8] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                            <div class="absolute inset-x-0 top-0 h-1 bg-[#e2b45b]"></div>
                            <div class="flex items-start justify-between">
                                <h3 class="mt-2 font-bold text-[#252a3d]">Accepted</h3>
                                <span class="rounded-xl bg-[#fff6e3] px-3 py-2 text-lg text-[#ad7d24]">
                                    <i class="fa-solid fa-user-check" aria-hidden="true"></i>
                                </span>
                            </div>
                            <p class="text-4xl font-extrabold leading-none text-[#252a3d]">{{ $incident['accepted'] }}</p>
                            
                            <p class="mt-1 text-sm text-[#697087]">Ready for action</p>
                        </article>
                        <article class="relative flex flex-col justify-between overflow-hidden rounded-2xl border border-[#dcdfee] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                            <div class="absolute inset-x-0 top-0 h-1 bg-[#7888ba]"></div>
                            <div class="flex items-start justify-between">
                                <h3 class="mt-2 font-bold text-[#252a3d]">Responding</h3>
                                <span class="rounded-xl bg-[#eef0f8] px-3 py-2 text-lg text-[#606993]">
                                    <i class="fa-solid fa-person-running" aria-hidden="true"></i>
                                </span>
                            </div>
                            <p class="text-4xl font-extrabold leading-none text-[#252a3d]">{{ $incident['responding'] }}</p>

                            <p class="mt-1 text-sm text-[#697087]">Response in progress</p>
                        </article>
                        <article class="relative flex flex-col justify-between overflow-hidden rounded-2xl border border-[#d9e7d7] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                            <div class="absolute inset-x-0 top-0 h-1 bg-[#78a37a]"></div>
                            <div class="flex items-start justify-between">
                                <h3 class="mt-2 font-bold text-[#252a3d]">Resolved</h3>
                                <span class="rounded-xl bg-[#eaf3e9] px-3 py-2 text-lg text-[#587157]">
                                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                </span>
                            </div>
                            <p class="text-4xl font-extrabold leading-none text-[#252a3d]">{{ $incident['resolved'] }}</p>
                            <p class="mt-1 text-sm text-[#697087]">Incidents handled</p>
                        </article>
                    </div>
                </section>

                <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1.55fr)_minmax(300px,0.85fr)]">
                    <section aria-labelledby="feed-heading" class="overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#ece9df] px-5 py-5 sm:px-6">
                            <div><h2 id="feed-heading" class="mt-1 text-xl font-extrabold text-[#252a3d]">Latest incidents</h2></div>
                            <a href="/responder/active-incidents" class="inline-flex items-center gap-2 text-sm font-bold text-[#606993] hover:underline">View all <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                        </div>
                        <ul class="divide-y divide-[#f0eee8]">
                            <li class="flex flex-wrap items-center gap-4 px-5 py-5 transition hover:bg-[#fffaf4] sm:px-6">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#fff0e8] text-lg text-[#cb6e45]"><i class="fa-solid fa-kit-medical" aria-hidden="true"></i></span>
                                <div class="min-w-0 flex-1"><div class="flex flex-wrap items-center gap-2"><h3 class="font-bold text-[#252a3d]">Medical emergency</h3><span class="text-xs text-[#8c93aa]">CA-1024</span></div><p class="mt-1 text-sm text-[#697087]"><i class="fa-solid fa-location-dot mr-1 text-[#9ca4bc]" aria-hidden="true"></i> Library Entrance <span class="mx-1 text-[#c1c5d1]">/</span> 9:42 AM</p></div>
                                <span class="rounded-full bg-[#fff0e8] px-3 py-1.5 text-xs font-bold text-[#b45f39]">Reported</span>
                            </li>
                            <li class="flex flex-wrap items-center gap-4 px-5 py-5 transition hover:bg-[#fffaf4] sm:px-6">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#fff0e8] text-lg text-[#cb6e45]"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
                                <div class="min-w-0 flex-1"><div class="flex flex-wrap items-center gap-2"><h3 class="font-bold text-[#252a3d]">Safety concern</h3><span class="text-xs text-[#8c93aa]">CA-1023</span></div><p class="mt-1 text-sm text-[#697087]"><i class="fa-solid fa-location-dot mr-1 text-[#9ca4bc]" aria-hidden="true"></i> Engineering Building <span class="mx-1 text-[#c1c5d1]">/</span> 9:18 AM</p></div>
                                <span class="rounded-full bg-[#fff0e8] px-3 py-1.5 text-xs font-bold text-[#b45f39]">Reported</span>
                            </li>
                            <li class="flex flex-wrap items-center gap-4 px-5 py-5 transition hover:bg-[#fafbff] sm:px-6">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#fff6e3] text-lg text-[#ad7d24]"><i class="fa-solid fa-building-circle-exclamation" aria-hidden="true"></i></span>
                                <div class="min-w-0 flex-1"><div class="flex flex-wrap items-center gap-2"><h3 class="font-bold text-[#252a3d]">Property damage</h3><span class="text-xs text-[#8c93aa]">CA-1022</span></div><p class="mt-1 text-sm text-[#697087]"><i class="fa-solid fa-location-dot mr-1 text-[#9ca4bc]" aria-hidden="true"></i> Science Hall <span class="mx-1 text-[#c1c5d1]">/</span> 8:56 AM</p></div>
                                <span class="rounded-full bg-[#fff6e3] px-3 py-1.5 text-xs font-bold text-[#8d671c]">Accepted</span>
                            </li>
                            <li class="flex flex-wrap items-center gap-4 px-5 py-5 transition hover:bg-[#fafbff] sm:px-6">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#eef0f8] text-lg text-[#606993]"><i class="fa-solid fa-kit-medical" aria-hidden="true"></i></span>
                                <div class="min-w-0 flex-1"><div class="flex flex-wrap items-center gap-2"><h3 class="font-bold text-[#252a3d]">Medical emergency</h3><span class="text-xs text-[#8c93aa]">CA-1021</span></div><p class="mt-1 text-sm text-[#697087]"><i class="fa-solid fa-location-dot mr-1 text-[#9ca4bc]" aria-hidden="true"></i> Student Center <span class="mx-1 text-[#c1c5d1]">/</span> 8:35 AM</p></div>
                                <span class="rounded-full bg-[#eef0f8] px-3 py-1.5 text-xs font-bold text-[#606993]">Responding</span>
                            </li>
                        </ul>
                    </section>

                    <section aria-labelledby="activity-heading" class="overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm">
                        <div class="border-b border-[#ece9df] px-5 py-5 sm:px-6"><h2 id="activity-heading" class="mt-1 text-xl font-extrabold text-[#252a3d]">Recent activity</h2></div>
                        <ol class="space-y-0 px-5 py-1 sm:px-6">
                            <li class="flex gap-3 py-5"><span class="mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#fff0e8] text-xs text-[#cb6e45]"><i class="fa-solid fa-flag" aria-hidden="true"></i></span><div><p class="text-sm font-bold text-[#252a3d]">New report received</p><p class="mt-1 text-xs leading-5 text-[#697087]">Medical emergency at Library Entrance</p><p class="mt-2 text-xs font-bold text-[#a0a5b5]">9:42 AM</p></div></li>
                            <li class="flex gap-3 border-t border-[#f0eee8] py-5"><span class="mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#fff6e3] text-xs text-[#ad7d24]"><i class="fa-solid fa-user-check" aria-hidden="true"></i></span><div><p class="text-sm font-bold text-[#252a3d]">Report accepted</p><p class="mt-1 text-xs leading-5 text-[#697087]">Property damage at Science Hall</p><p class="mt-2 text-xs font-bold text-[#a0a5b5]">9:03 AM</p></div></li>
                            <li class="flex gap-3 border-t border-[#f0eee8] py-5"><span class="mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#eaf3e9] text-xs text-[#587157]"><i class="fa-solid fa-check" aria-hidden="true"></i></span><div><p class="text-sm font-bold text-[#252a3d]">Incident resolved</p><p class="mt-1 text-xs leading-5 text-[#697087]">CA-1019 at Main Gate</p><p class="mt-2 text-xs font-bold text-[#a0a5b5]">8:20 AM</p></div></li>
                        </ol>
                        <div class="px-5 pb-5 sm:px-6"><a href="/responder/incident-history" class="flex items-center justify-between rounded-xl bg-[#eef0f8] px-4 py-3 text-sm font-bold text-[#606993] transition hover:bg-[#e1e5f2]"><span>View incident history</span><i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a></div>
                    </section>
                </div>
            </div>
        </main>
    </div>
</x-layout>
