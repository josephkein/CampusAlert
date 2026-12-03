<x-layout>
    <div class="flex h-screen overflow-hidden">
        <x-admin-sidebar />

        <main class="ml-20 h-screen min-w-0 flex-1 overflow-y-auto bg-[#F8F4E3] md:ml-72">
            {{-- All dashboard values are hardcoded sample data. --}}
            <div class="mx-auto max-w-[1500px] px-5 py-7 sm:px-8 lg:px-10 lg:py-9">
                <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#606993]">Admin workspace</p>
                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#252a3d] sm:text-4xl">Dashboard<span class="text-[#ed8c69]">.</span></h1>
                        <p class="mt-2 text-sm text-[#697087] sm:text-base">An overview of campus reports, responders, and recent activity.</p>
                    </div>
                    <div class="flex items-center gap-3 rounded-xl border border-[#e8e4d7] bg-white/70 px-4 py-3">
                        <i class="fa-regular fa-calendar text-[#606993]" aria-hidden="true"></i>
                        <time datetime="2026-12-02" class="text-sm font-semibold text-[#697087]">Wednesday, December 2, 2026</time>
                    </div>
                </header>

                <section aria-label="Campus overview" class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <article class="relative overflow-hidden rounded-2xl border border-[#dce0ee] bg-white p-5 shadow-sm sm:p-6">
                        <div class="absolute inset-x-0 top-0 h-1 bg-[#606993]" aria-hidden="true"></div>
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-sm font-bold text-[#697087]">Total incidents</h2>
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#eef0f8] text-lg text-[#606993]"><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i></span>
                        </div>
                        <p class="mt-5 text-4xl font-extrabold tracking-tight text-[#252a3d]">128</p>
                        <p class="mt-2 text-xs leading-5 text-[#8c93aa]">All campus reports on record</p>
                    </article>
                    <article class="relative overflow-hidden rounded-2xl border border-[#eadccf] bg-white p-5 shadow-sm sm:p-6">
                        <div class="absolute inset-x-0 top-0 h-1 bg-[#ed8c69]" aria-hidden="true"></div>
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-sm font-bold text-[#697087]">Active incidents</h2>
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#fff0e8] text-lg text-[#cb6e45]"><i class="fa-solid fa-flag" aria-hidden="true"></i></span>
                        </div>
                        <p class="mt-5 text-4xl font-extrabold tracking-tight text-[#252a3d]">12</p>
                        <p class="mt-2 text-xs leading-5 text-[#8c93aa]">5 reported <span class="mx-1">&middot;</span> 3 accepted <span class="mx-1">&middot;</span> 4 responding</p>
                    </article>
                    <article class="relative overflow-hidden rounded-2xl border border-[#d9e7d7] bg-white p-5 shadow-sm sm:p-6">
                        <div class="absolute inset-x-0 top-0 h-1 bg-[#78a37a]" aria-hidden="true"></div>
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-sm font-bold text-[#697087]">Resolved incidents</h2>
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#eaf3e9] text-lg text-[#587157]"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span>
                        </div>
                        <p class="mt-5 text-4xl font-extrabold tracking-tight text-[#252a3d]">104</p>
                        <p class="mt-2 text-xs leading-5 text-[#8c93aa]"><span class="font-bold text-[#587157]">81%</span> of all reported incidents</p>
                    </article>
                    <article class="relative overflow-hidden rounded-2xl border border-[#e9dfc8] bg-white p-5 shadow-sm sm:p-6">
                        <div class="absolute inset-x-0 top-0 h-1 bg-[#e2b45b]" aria-hidden="true"></div>
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-sm font-bold text-[#697087]">Responders</h2>
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#fff6e3] text-lg text-[#ad7d24]"><i class="fa-solid fa-user-shield" aria-hidden="true"></i></span>
                        </div>
                        <p class="mt-5 text-4xl font-extrabold tracking-tight text-[#252a3d]">8</p>
                        <p class="mt-2 text-xs leading-5 text-[#8c93aa]">Registered campus responder accounts</p>
                    </article>
                </section>

                <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">
                    <section aria-labelledby="weekly-heading" class="min-w-0 rounded-[1.75rem] border border-[#e8e4d7] bg-white p-5 shadow-sm sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h2 id="weekly-heading" class="text-xl font-extrabold text-[#252a3d]">Reports this week</h2>
                                <p class="mt-1 text-sm text-[#697087]">November 26 &ndash; December 2, 2026</p>
                            </div>
                            <span class="rounded-full bg-[#eef0f8] px-3 py-1.5 text-xs font-bold text-[#606993]">84 reports</span>
                        </div>
                        <figure class="mt-6">
                            <figcaption class="sr-only">Daily incident reports: November 26, 8; November 27, 12; November 28, 7; November 29, 15; November 30, 10; December 1, 18; December 2, 14. Total: 84 reports.</figcaption>
                            <div aria-hidden="true" class="relative">
                                <div class="pointer-events-none absolute inset-x-0 bottom-9 top-5 flex flex-col justify-between">
                                    <div class="border-t border-dashed border-[#eceef5]"></div>
                                    <div class="border-t border-dashed border-[#eceef5]"></div>
                                    <div class="border-t border-dashed border-[#eceef5]"></div>
                                    <div class="border-t border-[#eceef5]"></div>
                                </div>
                                <div class="relative grid h-52 grid-cols-7 items-end gap-2 sm:gap-5">
                                    <div class="flex flex-col items-center gap-2"><span class="text-xs font-bold text-[#697087]">8</span><div class="h-16 w-full max-w-12 rounded-t-lg bg-[#dce0ee]"></div><span class="text-[10px] font-semibold leading-5 text-[#8c93aa] sm:text-xs">26 Nov</span></div>
                                    <div class="flex flex-col items-center gap-2"><span class="text-xs font-bold text-[#697087]">12</span><div class="h-24 w-full max-w-12 rounded-t-lg bg-[#aeb8d5]"></div><span class="text-[10px] font-semibold leading-5 text-[#8c93aa] sm:text-xs">27 Nov</span></div>
                                    <div class="flex flex-col items-center gap-2"><span class="text-xs font-bold text-[#697087]">7</span><div class="h-14 w-full max-w-12 rounded-t-lg bg-[#dce0ee]"></div><span class="text-[10px] font-semibold leading-5 text-[#8c93aa] sm:text-xs">28 Nov</span></div>
                                    <div class="flex flex-col items-center gap-2"><span class="text-xs font-bold text-[#697087]">15</span><div class="h-30 w-full max-w-12 rounded-t-lg bg-[#8c99c1]"></div><span class="text-[10px] font-semibold leading-5 text-[#8c93aa] sm:text-xs">29 Nov</span></div>
                                    <div class="flex flex-col items-center gap-2"><span class="text-xs font-bold text-[#697087]">10</span><div class="h-20 w-full max-w-12 rounded-t-lg bg-[#aeb8d5]"></div><span class="text-[10px] font-semibold leading-5 text-[#8c93aa] sm:text-xs">30 Nov</span></div>
                                    <div class="flex flex-col items-center gap-2"><span class="text-xs font-bold text-[#606993]">18</span><div class="h-36 w-full max-w-12 rounded-t-lg bg-[#606993]"></div><span class="text-[10px] font-semibold leading-5 text-[#8c93aa] sm:text-xs">01 Dec</span></div>
                                    <div class="flex flex-col items-center gap-2"><span class="text-xs font-bold text-[#cb6e45]">14</span><div class="h-28 w-full max-w-12 rounded-t-lg bg-[#ed8c69]"></div><span class="text-[10px] font-bold leading-5 text-[#cb6e45] sm:text-xs">02 Dec</span></div>
                                </div>
                            </div>
                        </figure>
                        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-[#ece9df] pt-4">
                            <p class="inline-flex items-center gap-2 text-xs text-[#697087]"><span class="h-2 w-2 rounded-full bg-[#606993]" aria-hidden="true"></span>New reports received each day</p>
                            <p class="text-xs font-semibold text-[#697087]">Daily average <span class="ml-1 font-extrabold text-[#252a3d]">12</span></p>
                        </div>
                    </section>

                    <section aria-labelledby="status-heading" class="rounded-[1.75rem] border border-[#e8e4d7] bg-white p-5 shadow-sm sm:p-6">
                        <h2 id="status-heading" class="text-xl font-extrabold text-[#252a3d]">Incident status</h2>
                        <p class="mt-1 text-sm text-[#697087]">Current status of all 128 reports</p>
                        <dl class="mt-6 space-y-4">
                            <div><div class="mb-2 flex items-center justify-between text-sm"><dt class="text-[#697087]">Reported</dt><dd class="font-bold text-[#252a3d]">5</dd></div><div aria-hidden="true" class="h-2 overflow-hidden rounded-full bg-[#f4f3ee]"><div class="h-full w-[3.91%] rounded-full bg-[#ed8c69]"></div></div></div>
                            <div><div class="mb-2 flex items-center justify-between text-sm"><dt class="text-[#697087]">Accepted</dt><dd class="font-bold text-[#252a3d]">3</dd></div><div aria-hidden="true" class="h-2 overflow-hidden rounded-full bg-[#f4f3ee]"><div class="h-full w-[2.34%] rounded-full bg-[#e2b45b]"></div></div></div>
                            <div><div class="mb-2 flex items-center justify-between text-sm"><dt class="text-[#697087]">Responding</dt><dd class="font-bold text-[#252a3d]">4</dd></div><div aria-hidden="true" class="h-2 overflow-hidden rounded-full bg-[#f4f3ee]"><div class="h-full w-[3.13%] rounded-full bg-[#7888ba]"></div></div></div>
                            <div><div class="mb-2 flex items-center justify-between text-sm"><dt class="text-[#697087]">Resolved</dt><dd class="font-bold text-[#252a3d]">104</dd></div><div aria-hidden="true" class="h-2 overflow-hidden rounded-full bg-[#f4f3ee]"><div class="h-full w-[81.25%] rounded-full bg-[#78a37a]"></div></div></div>
                            <div><div class="mb-2 flex items-center justify-between text-sm"><dt class="text-[#697087]">Cancelled</dt><dd class="font-bold text-[#252a3d]">8</dd></div><div aria-hidden="true" class="h-2 overflow-hidden rounded-full bg-[#f4f3ee]"><div class="h-full w-[6.25%] rounded-full bg-[#b3b8c6]"></div></div></div>
                            <div><div class="mb-2 flex items-center justify-between text-sm"><dt class="text-[#697087]">Invalid</dt><dd class="font-bold text-[#252a3d]">4</dd></div><div aria-hidden="true" class="h-2 overflow-hidden rounded-full bg-[#f4f3ee]"><div class="h-full w-[3.13%] rounded-full bg-[#c77b84]"></div></div></div>
                        </dl>
                    </section>

                    <section aria-labelledby="recent-incidents-heading" class="min-w-0 overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm xl:col-span-2">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#ece9df] px-5 py-5 sm:px-6">
                            <div><h2 id="recent-incidents-heading" class="text-xl font-extrabold text-[#252a3d]">Recent incidents</h2><p class="mt-1 text-sm text-[#697087]">The latest reports across campus</p></div>
                            <a href="/admin/all-incidents" class="inline-flex min-h-10 items-center gap-2 rounded-lg text-sm font-bold text-[#606993] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">View all incidents <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[760px] text-left text-sm">
                                <caption class="sr-only">Five recent incident reports from December 2, 2026</caption>
                                <thead class="bg-[#faf9f5] text-xs uppercase tracking-[0.12em] text-[#697087]">
                                    <tr><th scope="col" class="px-6 py-4 font-bold">Reference</th><th scope="col" class="px-6 py-4 font-bold">Incident type</th><th scope="col" class="px-6 py-4 font-bold">Location</th><th scope="col" class="px-6 py-4 font-bold">Status</th><th scope="col" class="px-6 py-4 text-right font-bold">Reported at</th></tr>
                                </thead>
                                <tbody class="divide-y divide-[#f0eee8]">
                                    <tr class="transition hover:bg-[#fffaf4]"><td class="whitespace-nowrap px-6 py-4 font-bold text-[#606993]">CA-2026-0128</td><td class="px-6 py-4 font-semibold text-[#252a3d]">Medical Emergency</td><td class="px-6 py-4 text-[#697087]">Library</td><td class="px-6 py-4"><span class="inline-flex rounded-full bg-[#fff0e8] px-3 py-1 text-xs font-bold text-[#b45f39]">Reported</span></td><td class="whitespace-nowrap px-6 py-4 text-right text-[#697087]">10:25 AM</td></tr>
                                    <tr class="transition hover:bg-[#fffaf4]"><td class="whitespace-nowrap px-6 py-4 font-bold text-[#606993]">CA-2026-0127</td><td class="px-6 py-4 font-semibold text-[#252a3d]">Safety or Security Concern</td><td class="px-6 py-4 text-[#697087]">Main Gate</td><td class="px-6 py-4"><span class="inline-flex rounded-full bg-[#fff6e3] px-3 py-1 text-xs font-bold text-[#ad7d24]">Accepted</span></td><td class="whitespace-nowrap px-6 py-4 text-right text-[#697087]">10:10 AM</td></tr>
                                    <tr class="transition hover:bg-[#fffaf4]"><td class="whitespace-nowrap px-6 py-4 font-bold text-[#606993]">CA-2026-0126</td><td class="px-6 py-4 font-semibold text-[#252a3d]">Accident or Injury</td><td class="px-6 py-4 text-[#697087]">Oval</td><td class="px-6 py-4"><span class="inline-flex rounded-full bg-[#eef0f8] px-3 py-1 text-xs font-bold text-[#606993]">Responding</span></td><td class="whitespace-nowrap px-6 py-4 text-right text-[#697087]">9:48 AM</td></tr>
                                    <tr class="transition hover:bg-[#fffaf4]"><td class="whitespace-nowrap px-6 py-4 font-bold text-[#606993]">CA-2026-0125</td><td class="px-6 py-4 font-semibold text-[#252a3d]">Property Damage</td><td class="px-6 py-4 text-[#697087]">MPC</td><td class="px-6 py-4"><span class="inline-flex rounded-full bg-[#eaf3e9] px-3 py-1 text-xs font-bold text-[#587157]">Resolved</span></td><td class="whitespace-nowrap px-6 py-4 text-right text-[#697087]">9:15 AM</td></tr>
                                    <tr class="transition hover:bg-[#fffaf4]"><td class="whitespace-nowrap px-6 py-4 font-bold text-[#606993]">CA-2026-0124</td><td class="px-6 py-4 font-semibold text-[#252a3d]">Other</td><td class="px-6 py-4 text-[#697087]">Canteen</td><td class="px-6 py-4"><span class="inline-flex rounded-full bg-[#f0f1f5] px-3 py-1 text-xs font-bold text-[#697087]">Cancelled</span></td><td class="whitespace-nowrap px-6 py-4 text-right text-[#697087]">8:40 AM</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <section aria-labelledby="activity-heading" class="min-w-0 overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#ece9df] px-5 py-5 sm:px-6">
                            <h2 id="activity-heading" class="text-xl font-extrabold text-[#252a3d]">Recent activity</h2>
                            <a href="/admin/activity-logs" class="inline-flex min-h-10 items-center gap-2 text-sm font-bold text-[#606993] hover:underline">View logs <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                        </div>
                        <ol class="divide-y divide-[#f0eee8] px-5 sm:px-6">
                            <li class="flex items-start gap-3 py-5"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#fff0e8] text-sm text-[#cb6e45]"><i class="fa-solid fa-flag" aria-hidden="true"></i></span><div class="min-w-0 flex-1"><p class="text-sm font-bold text-[#252a3d]">New incident reported</p><p class="mt-1 text-xs leading-5 text-[#697087]">Medical Emergency at the Library <span class="font-semibold">&middot; CA-2026-0128</span></p><p class="mt-2 text-xs font-semibold text-[#8c93aa]">Today, 10:25 AM</p></div></li>
                            <li class="flex items-start gap-3 py-5"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#fff6e3] text-sm text-[#ad7d24]"><i class="fa-solid fa-user-check" aria-hidden="true"></i></span><div class="min-w-0 flex-1"><p class="text-sm font-bold text-[#252a3d]">Incident accepted</p><p class="mt-1 text-xs leading-5 text-[#697087]">John Doe accepted the report at Main Gate <span class="font-semibold">&middot; CA-2026-0127</span></p><p class="mt-2 text-xs font-semibold text-[#8c93aa]">Today, 10:18 AM</p></div></li>
                            <li class="flex items-start gap-3 py-5"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-sm text-[#606993]"><i class="fa-solid fa-map-location-dot" aria-hidden="true"></i></span><div class="min-w-0 flex-1"><p class="text-sm font-bold text-[#252a3d]">Location updated</p><p class="mt-1 text-xs leading-5 text-[#697087]">Admin updated the location details for Science Hall.</p><p class="mt-2 text-xs font-semibold text-[#8c93aa]">Today, 9:30 AM</p></div></li>
                        </ol>
                    </section>

                    <section aria-labelledby="manage-heading" class="rounded-[1.75rem] border border-[#dce0ee] bg-[#eef0f8] p-5 sm:p-6">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-lg text-[#606993]"><i class="fa-solid fa-sliders" aria-hidden="true"></i></span>
                        <h2 id="manage-heading" class="mt-4 text-xl font-extrabold text-[#252a3d]">Manage your workspace</h2>
                        <p class="mt-2 text-sm leading-6 text-[#697087]">Keep your campus team and report information up to date.</p>
                        <div class="mt-5 space-y-3">
                            <a href="/admin/manage-responders" class="flex min-h-12 items-center justify-between gap-3 rounded-xl border border-[#dce0ee] bg-white px-4 py-3 text-sm font-bold text-[#606993] transition hover:border-[#606993] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><span class="flex items-center gap-3"><i class="fa-solid fa-user-shield w-4 text-center" aria-hidden="true"></i>Responders</span><i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                            <a href="/admin/incident-types" class="flex min-h-12 items-center justify-between gap-3 rounded-xl border border-[#dce0ee] bg-white px-4 py-3 text-sm font-bold text-[#606993] transition hover:border-[#606993] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><span class="flex items-center gap-3"><i class="fa-solid fa-list-check w-4 text-center" aria-hidden="true"></i>Incident types</span><span class="text-xs font-semibold text-[#8c93aa]">8 types <i class="fa-solid fa-arrow-right ml-2" aria-hidden="true"></i></span></a>
                            <a href="/admin/locations" class="flex min-h-12 items-center justify-between gap-3 rounded-xl border border-[#dce0ee] bg-white px-4 py-3 text-sm font-bold text-[#606993] transition hover:border-[#606993] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><span class="flex items-center gap-3"><i class="fa-solid fa-location-dot w-4 text-center" aria-hidden="true"></i>Locations</span><span class="text-xs font-semibold text-[#8c93aa]">12 locations <i class="fa-solid fa-arrow-right ml-2" aria-hidden="true"></i></span></a>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>
</x-layout>
