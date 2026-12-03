<x-layout>

    <div class="flex h-screen overflow-hidden">
        <x-admin-sidebar />
        <main class="ml-20 h-screen min-w-0 flex-1 overflow-y-auto bg-[#F8F4E3] md:ml-72">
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
                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        <div>
                    <label for="admin-incident-search" class="text-sm font-bold text-[#252a3d]">Search reference</label>
                    <input id="admin-incident-search" name="search" type="search" placeholder="Search CA-2026-0000..." class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                </div>
                        <div>
                    <label for="admin-incident-status" class="text-sm font-bold text-[#252a3d]">Status</label>
                    <select id="admin-incident-status" name="status" class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                        <option value="">All statuses</option>
                        <option value="reported">Reported</option>
                        <option value="accepted">Accepted</option>
                        <option value="responding">Responding</option>
                        <option value="resolved">Resolved</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="invalid">Invalid</option>
                    </select>
                </div>
                        <div>
                    <label for="admin-incident-type" class="text-sm font-bold text-[#252a3d]">Incident type</label>
                    <select id="admin-incident-type" name="incident_type" class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                        <option value="">All types</option>
                        <option value="1">Medical Emergency</option>
                        <option value="2">Safety or Security Concern</option>
                        <option value="3">Property Damage</option>
                        <option value="4">Fire or Smoke</option>
                        <option value="5">Accident or Injury</option>
                        <option value="6">Theft</option>
                        <option value="7">Harassment or Bullying</option>
                        <option value="8">Other</option>
                    </select>
                </div>
                        <div>
                    <label for="admin-incident-from" class="text-sm font-bold text-[#252a3d]">From date</label>
                    <input id="admin-incident-from" name="from_date" type="date"  class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                </div>
                        <div>
                    <label for="admin-incident-to" class="text-sm font-bold text-[#252a3d]">To date</label>
                    <input id="admin-incident-to" name="to_date" type="date"  class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                </div>
                        <div class="flex items-end gap-2"><button type="button" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-[#606993] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#4d567e] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><i class="fa-solid fa-filter" aria-hidden="true"></i>Apply filters</button><button type="button" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-[#dfe2eb] px-3 py-2 text-xs font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">Reset</button></div>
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
                        <th scope="col" class="px-6 py-4 font-bold">Reporter</th>
                        <th scope="col" class="px-6 py-4 font-bold">Reported at</th>
                        <th scope="col" class="px-6 py-4 font-bold text-right">Action</th>
                    </tr>
                </thead>
                            <tbody class="divide-y divide-[#f0eee8]">
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="whitespace-nowrap px-6 py-4 font-bold text-[#606993]">CA-2026-0128</td>
                                    <td class="px-6 py-4 font-semibold text-[#252a3d]">Medical Emergency</td>
                                    <td class="px-6 py-4 text-[#697087]">Library</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold bg-[#fff0e8] text-[#b45f39]">Reported</span></td>
                                    <td class="px-6 py-4 text-[#697087]">Alex Reyes</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">10:25 AM</td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button" aria-label="View CA-2026-0128" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-[#dfe2eb] px-4 py-2 text-xs font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">View</button>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="whitespace-nowrap px-6 py-4 font-bold text-[#606993]">CA-2026-0127</td>
                                    <td class="px-6 py-4 font-semibold text-[#252a3d]">Safety or Security Concern</td>
                                    <td class="px-6 py-4 text-[#697087]">Main Gate</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold bg-[#fff6e3] text-[#ad7d24]">Accepted</span></td>
                                    <td class="px-6 py-4 text-[#697087]">Maria Santos</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">10:10 AM</td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button" aria-label="View CA-2026-0127" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-[#dfe2eb] px-4 py-2 text-xs font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">View</button>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="whitespace-nowrap px-6 py-4 font-bold text-[#606993]">CA-2026-0126</td>
                                    <td class="px-6 py-4 font-semibold text-[#252a3d]">Accident or Injury</td>
                                    <td class="px-6 py-4 text-[#697087]">Oval</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold bg-[#eef0f8] text-[#606993]">Responding</span></td>
                                    <td class="px-6 py-4 text-[#697087]">Luis Garcia</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">9:48 AM</td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button" aria-label="View CA-2026-0126" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-[#dfe2eb] px-4 py-2 text-xs font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">View</button>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="whitespace-nowrap px-6 py-4 font-bold text-[#606993]">CA-2026-0125</td>
                                    <td class="px-6 py-4 font-semibold text-[#252a3d]">Property Damage</td>
                                    <td class="px-6 py-4 text-[#697087]">MPC</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold bg-[#eaf3e9] text-[#587157]">Resolved</span></td>
                                    <td class="px-6 py-4 text-[#697087]">Ana Lopez</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">9:15 AM</td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button" aria-label="View CA-2026-0125" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-[#dfe2eb] px-4 py-2 text-xs font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">View</button>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="whitespace-nowrap px-6 py-4 font-bold text-[#606993]">CA-2026-0124</td>
                                    <td class="px-6 py-4 font-semibold text-[#252a3d]">Other</td>
                                    <td class="px-6 py-4 text-[#697087]">Canteen</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold bg-[#f0f1f5] text-[#697087]">Cancelled</span></td>
                                    <td class="px-6 py-4 text-[#697087]">Carla Mendoza</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">8:40 AM</td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button" aria-label="View CA-2026-0124" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-[#dfe2eb] px-4 py-2 text-xs font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">View</button>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="whitespace-nowrap px-6 py-4 font-bold text-[#606993]">CA-2026-0123</td>
                                    <td class="px-6 py-4 font-semibold text-[#252a3d]">Fire or Smoke</td>
                                    <td class="px-6 py-4 text-[#697087]">Science Hall</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold bg-[#fceced] text-[#b14c56]">Invalid</span></td>
                                    <td class="px-6 py-4 text-[#697087]">Mark Rivera</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">8:10 AM</td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button" aria-label="View CA-2026-0123" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-[#dfe2eb] px-4 py-2 text-xs font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">View</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#ece9df] px-5 py-4 sm:px-6">
                    <p class="text-sm text-[#697087]">Showing <span class="font-bold text-[#252a3d]">1&ndash;6</span> of <span class="font-bold text-[#252a3d]">128</span> records</p>
                    <nav aria-label="Pagination" class="flex items-center gap-1.5">
                        <button type="button" disabled aria-label="Previous page" class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-[#e5e7ed] text-[#b7bdcb]"><i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i></button>
                        <span aria-current="page" class="rounded-lg bg-[#606993] px-3 py-2 text-sm font-bold text-white">Page 1 of 22</span>
                        <button type="button" aria-label="Next page" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#dfe2eb] text-[#606993] transition hover:bg-[#eef0f8] disabled:cursor-not-allowed disabled:opacity-40"><i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i></button>
                    </nav>
                </div>
                </section>
            </div>
        </main>
    </div>
</x-layout>
