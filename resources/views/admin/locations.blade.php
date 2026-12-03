<x-layout>

    <div class="flex h-screen overflow-hidden">
        <x-admin-sidebar />
        <main class="ml-20 h-screen min-w-0 flex-1 overflow-y-auto bg-[#F8F4E3] md:ml-72">
            {{-- Hardcoded UI only. Filters, forms, actions, and pagination are ready for backend integration. --}}
            <div class="mx-auto max-w-[1500px] px-5 py-7 sm:px-8 lg:px-10 lg:py-9">
                <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#606993]">Admin workspace</p>
                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#252a3d] sm:text-4xl">Locations<span class="text-[#ed8c69]">.</span></h1>
                        <p class="mt-2 text-sm text-[#697087] sm:text-base">Manage the campus places available in the incident reporting dropdown.</p>
                    </div>
                    
                </header>
                <section aria-labelledby="admin-locations-heading" class="min-w-0 overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[#ece9df] px-5 py-5 sm:px-6">
                        <div>
                            <h2 id="admin-locations-heading" class="text-xl font-extrabold text-[#252a3d]">Campus directory</h2>
                            <p class="mt-1 text-sm text-[#697087]">Saved locations and their map coordinates</p>
                        </div>
                        <button type="button" class="ml-auto inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-[#606993] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#4d567e] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                            Add location
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[920px] text-left text-sm">
                            <caption class="sr-only">Campus locations with latitude, longitude, and associated incident counts</caption>
                            <thead class="bg-[#faf9f5] text-xs uppercase tracking-[0.12em] text-[#697087]">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-bold">Location</th>
                        <th scope="col" class="px-6 py-4 font-bold">Latitude</th>
                        <th scope="col" class="px-6 py-4 font-bold">Longitude</th>
                        <th scope="col" class="px-6 py-4 font-bold">Linked reports</th>
                        <th scope="col" class="px-6 py-4 font-bold text-right">Actions</th>
                    </tr>
                </thead>
                            <tbody class="divide-y divide-[#f0eee8]">
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-[#606993]"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span><span class="font-bold text-[#252a3d]">Library</span></div></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">10.391712</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">124.980549</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="rounded-full bg-[#eef0f8] px-3 py-1 text-xs font-bold text-[#606993]">28 reports</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex flex-wrap items-start justify-end gap-2">
                                            <a href="https://www.openstreetmap.org/?mlat=10.391712&amp;mlon=124.980549#map=18/10.391712/124.980549" target="_blank" rel="noopener noreferrer" aria-label="Open Library on OpenStreetMap in a new tab" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-[#dfe2eb] px-3 py-2 text-xs font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><i class="fa-solid fa-arrow-up-right-from-square text-[10px]" aria-hidden="true"></i>Map</a>
                                            <button type="button" aria-label="Edit Library" title="Edit Library" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-[#606993]"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span><span class="font-bold text-[#252a3d]">Main Gate</span></div></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">10.390785</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">124.980832</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="rounded-full bg-[#eef0f8] px-3 py-1 text-xs font-bold text-[#606993]">24 reports</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex flex-wrap items-start justify-end gap-2">
                                            <a href="https://www.openstreetmap.org/?mlat=10.390785&amp;mlon=124.980832#map=18/10.390785/124.980832" target="_blank" rel="noopener noreferrer" aria-label="Open Main Gate on OpenStreetMap in a new tab" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-[#dfe2eb] px-3 py-2 text-xs font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><i class="fa-solid fa-arrow-up-right-from-square text-[10px]" aria-hidden="true"></i>Map</a>
                                            <button type="button" aria-label="Edit Main Gate" title="Edit Main Gate" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-[#606993]"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span><span class="font-bold text-[#252a3d]">MPC</span></div></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">10.393380</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">124.979774</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="rounded-full bg-[#eef0f8] px-3 py-1 text-xs font-bold text-[#606993]">18 reports</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex flex-wrap items-start justify-end gap-2">
                                            <a href="https://www.openstreetmap.org/?mlat=10.393380&amp;mlon=124.979774#map=18/10.393380/124.979774" target="_blank" rel="noopener noreferrer" aria-label="Open MPC on OpenStreetMap in a new tab" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-[#dfe2eb] px-3 py-2 text-xs font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><i class="fa-solid fa-arrow-up-right-from-square text-[10px]" aria-hidden="true"></i>Map</a>
                                            <button type="button" aria-label="Edit MPC" title="Edit MPC" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-[#606993]"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span><span class="font-bold text-[#252a3d]">Oval</span></div></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">10.392833</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">124.979818</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="rounded-full bg-[#eef0f8] px-3 py-1 text-xs font-bold text-[#606993]">16 reports</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex flex-wrap items-start justify-end gap-2">
                                            <a href="https://www.openstreetmap.org/?mlat=10.392833&amp;mlon=124.979818#map=18/10.392833/124.979818" target="_blank" rel="noopener noreferrer" aria-label="Open Oval on OpenStreetMap in a new tab" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-[#dfe2eb] px-3 py-2 text-xs font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><i class="fa-solid fa-arrow-up-right-from-square text-[10px]" aria-hidden="true"></i>Map</a>
                                            <button type="button" aria-label="Edit Oval" title="Edit Oval" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-[#606993]"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span><span class="font-bold text-[#252a3d]">Canteen</span></div></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">10.391709</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">124.979698</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="rounded-full bg-[#eef0f8] px-3 py-1 text-xs font-bold text-[#606993]">14 reports</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex flex-wrap items-start justify-end gap-2">
                                            <a href="https://www.openstreetmap.org/?mlat=10.391709&amp;mlon=124.979698#map=18/10.391709/124.979698" target="_blank" rel="noopener noreferrer" aria-label="Open Canteen on OpenStreetMap in a new tab" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-[#dfe2eb] px-3 py-2 text-xs font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><i class="fa-solid fa-arrow-up-right-from-square text-[10px]" aria-hidden="true"></i>Map</a>
                                            <button type="button" aria-label="Edit Canteen" title="Edit Canteen" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-[#606993]"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span><span class="font-bold text-[#252a3d]">Science Hall</span></div></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">10.392145</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">124.980315</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="rounded-full bg-[#eef0f8] px-3 py-1 text-xs font-bold text-[#606993]">8 reports</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex flex-wrap items-start justify-end gap-2">
                                            <a href="https://www.openstreetmap.org/?mlat=10.392145&amp;mlon=124.980315#map=18/10.392145/124.980315" target="_blank" rel="noopener noreferrer" aria-label="Open Science Hall on OpenStreetMap in a new tab" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-[#dfe2eb] px-3 py-2 text-xs font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><i class="fa-solid fa-arrow-up-right-from-square text-[10px]" aria-hidden="true"></i>Map</a>
                                            <button type="button" aria-label="Edit Science Hall" title="Edit Science Hall" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#ece9df] px-5 py-4 sm:px-6">
                    <p class="text-sm text-[#697087]">Showing <span class="font-bold text-[#252a3d]">1&ndash;6</span> of <span class="font-bold text-[#252a3d]">12</span> records</p>
                    <nav aria-label="Pagination" class="flex items-center gap-1.5">
                        <button type="button" disabled aria-label="Previous page" class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-[#e5e7ed] text-[#b7bdcb]"><i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i></button>
                        <span aria-current="page" class="rounded-lg bg-[#606993] px-3 py-2 text-sm font-bold text-white">Page 1 of 2</span>
                        <button type="button" aria-label="Next page" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#dfe2eb] text-[#606993] transition hover:bg-[#eef0f8] disabled:cursor-not-allowed disabled:opacity-40"><i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i></button>
                    </nav>
                </div>
                </section>
                <div class="mt-5 flex items-start gap-3 rounded-2xl border border-[#e9dfc8] bg-[#fff6e3] p-4">
                    <i class="fa-solid fa-circle-info mt-1 text-[#ad7d24]" aria-hidden="true"></i>
                    <p class="text-sm leading-6 text-[#876a31]">Keep locations linked to past incidents so reports retain their original campus location.</p>
                </div>
            </div>
        </main>
    </div>
</x-layout>
