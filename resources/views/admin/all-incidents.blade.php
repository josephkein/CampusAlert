<x-layout>

    <div class="flex h-screen overflow-hidden">
        <x-admin-sidebar />
        <main id="all-incident" class="ml-20 h-screen min-w-0 flex-1 overflow-y-auto bg-[#F8F4E3] md:ml-72">
            {{-- Hardcoded UI only. Filters, forms, actions, and pagination are ready for backend integration. --}}
            <div class="mx-auto max-w-[1500px] px-5 py-7 sm:px-8 lg:px-10 lg:py-9">
                <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#606993]">Admin workspace</p>
                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#252a3d] sm:text-4xl">All incidents<span class="text-[#ed8c69]">.</span></h1>
                        <p class="mt-2 text-sm text-[#697087] sm:text-base">Review campus reports and their complete response history.</p>
                    </div>
                    
                </header>
                <section aria-label="Incident filters" class="rounded-[1.75rem] border border-[#e8e4d7] bg-white p-5 shadow-sm sm:p-6 mb-6">
                <div class="flex gap-2">
                    <input id="admin-incident-search" name="search" type="search" placeholder="Search CA-2026-0000..." class="h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                    <select id="admin-incident-status" name="status" class="h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                            <option value="">All statuses</option>
                            <option value="reported">Reported</option>
                            <option value="accepted">Accepted</option>
                            <option value="responding">Responding</option>
                            <option value="resolved">Resolved</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="invalid">Invalid</option>
                        </select>
                        <select id="admin-incident-type" name="incident_type" class="h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                            <option value="">All types</option>
                        </select>
                    <div class="flex gap-2">
                        
                        <input id="admin-incident-from" name="from_date" type="date"  class="h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                        <input id="admin-incident-to" name="to_date" type="date"  class="h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                    </div>
                </div>
                </section>
                <section aria-labelledby="admin-incidents-heading" class="min-w-0 overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#ece9df] px-5 py-5 sm:px-6">
                        <div><h2 id="admin-incidents-heading" class="text-xl font-extrabold text-[#252a3d]">Incident records</h2><p class="mt-1 text-sm text-[#697087]">Newest incident reports across campus.</p></div>
                        <span class="rounded-full bg-[#eef0f8] px-3 py-1.5 text-xs font-bold text-[#606993]">128 reports</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[1050px] text-left text-sm">
                            <caption class="sr-only">Campus incident records including type, location, status, and reporter</caption>
                            <thead class="bg-[#faf9f5] text-xs uppercase tracking-[0.12em] text-[#697087]">
                                <tr>
                                    <th scope="col" class="px-6 py-4 font-bold">Reference</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Incident type</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Location</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Status</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Reported at</th>
                                    <th scope="col" class="px-6 py-4 font-bold text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f0eee8]" id="admin-tbody">
                               
                                
                            </tbody>
                        </table>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#ece9df] px-5 py-4 sm:px-6">
                    <p class="text-sm text-[#697087]" id="showingPageNo"></p>
                    <nav aria-label="Pagination" class="flex items-center gap-1.5">
                        <button type="button" id="admin-incident-previous" aria-label="Previous page" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#dfe2eb] text-[#606993] transition hover:bg-[#eef0f8] disabled:cursor-not-allowed disabled:opacity-40"><i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i></button>
                        <span aria-current="page" class="rounded-lg bg-[#606993] px-3 py-2 text-sm font-bold text-white" id="pageNo"></span>
                        <button type="button" id="admin-incident-next" aria-label="Next page" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#dfe2eb] text-[#606993] transition hover:bg-[#eef0f8] disabled:cursor-not-allowed disabled:opacity-40"><i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i></button>
                    </nav>
                </div>
                </section>
            </div>
        </main>
    </div>
</x-layout>
