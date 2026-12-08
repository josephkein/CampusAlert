<x-layout>
    <div class="flex h-screen overflow-hidden">
        <x-responder-sidebar />

        <main class="ml-20 h-screen min-w-0 flex-1 overflow-y-auto bg-[#F8F4E3] md:ml-72">
            <div class="mx-auto max-w-[1500px] px-5 py-7 sm:px-8 lg:px-10 lg:py-9">
                <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#252a3d] sm:text-4xl">Active Incidents<span class="text-[#ed8c69]">.</span></h1>
                        <p class="mt-2 text-sm text-[#697087] sm:text-base">View and manage incidents that still need attention.</p>
                    </div>
                </header>

                <section aria-label="Incident filters" class="mb-6 rounded-2xl border border-[#e8e4d7] bg-white p-4 shadow-sm sm:p-5">
                    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_180px_200px_200px]">
                        <div>
                            <label for="incident-search" class="sr-only">Search reference</label>
                            <div class="relative">
                                <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-[#8c93aa]" aria-hidden="true"></i>
                                <input id="incident-search" type="search" placeholder="Search reference..." class="h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] pl-11 pr-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                            </div>
                        </div>
                        <div>
                            <label for="incident-status" class="sr-only">Filter by status</label>
                            <select id="incident-status" class="h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm font-medium text-[#697087] outline-none transition focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                                <option value="">All statuses</option>
                                <option value="reported">Reported</option>
                                <option value="accepted">Accepted</option>
                                <option value="responding">Responding</option>
                            </select>
                        </div>
                        <div>
                            <label for="incident_type" class="sr-only">Filter by type</label>
                            <select id="incident_type" class="h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm font-medium text-[#697087] outline-none transition focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                                <option value="">All types</option>
                            </select>
                        </div>
                        <div>
                            <label for="incident-assignment" class="sr-only">Filter by assignment</label>
                            <select id="incident-assignment" class="h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm font-medium text-[#697087] outline-none transition focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                                <option value="">All active incidents</option>
                                <option value="mine">Assigned to me</option>
                                <option value="unassigned">Unassigned</option>
                            </select>
                        </div>
                    </div>
                </section>

                <section aria-labelledby="incident-list-heading" class="overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#ece9df] px-5 py-5 sm:px-6">
                        <div>
                            <h2 id="incident-list-heading" class="text-xl font-extrabold text-[#252a3d]">Incident queue</h2>
                            <p class="mt-1 text-sm text-[#697087]">Latest reports across campus</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[850px] text-left text-sm">
                            <thead class="bg-[#faf9f5] text-xs uppercase tracking-[0.12em] text-[#697087]">
                                <tr>
                                    <th scope="col" class="px-6 py-4 font-bold">Reference</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Type</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Location</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Status</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Time</th>
                                    <th scope="col" class="px-6 py-4 text-right font-bold">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f0eee8]" id="incidents-active">
                                
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#ece9df] px-5 py-4 sm:px-6">
                        <p class="text-sm text-[#697087]" aria-live="polite">Showing <span class="font-bold text-[#252a3d]" id="incident-length">0-0</span> of <span class="font-bold text-[#252a3d]" id="total_incident">0</span> incidents</p>
                        <nav aria-label="Pagination" class="flex items-center gap-1.5">
                            <button id="active-previous" type="button" disabled aria-label="Previous page" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#dfe2eb] text-[#606993] transition hover:bg-[#eef0f8] disabled:cursor-not-allowed disabled:opacity-40"><i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i></button>
                            <span id="active-page-number" aria-current="page" class="rounded-lg bg-[#606993] px-3 py-2 text-sm font-bold text-white">Page 1 of 1</span>
                            <button id="active-next" type="button" disabled aria-label="Next page" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#dfe2eb] text-[#606993] transition hover:bg-[#eef0f8] disabled:cursor-not-allowed disabled:opacity-40"><i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i></button>
                        </nav>
                    </div>
                </section>
            </div>
        </main>
    </div>
</x-layout>
