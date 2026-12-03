<x-layout>

    <div class="flex h-screen overflow-hidden">
        <x-admin-sidebar />
        <main class="ml-20 h-screen min-w-0 flex-1 overflow-y-auto bg-[#F8F4E3] md:ml-72">
            {{-- Hardcoded UI only. Filters, forms, actions, and pagination are ready for backend integration. --}}
            <div class="mx-auto max-w-[1500px] px-5 py-7 sm:px-8 lg:px-10 lg:py-9">
                <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#606993]">Admin workspace</p>
                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#252a3d] sm:text-4xl">Activity logs<span class="text-[#ed8c69]">.</span></h1>
                        <p class="mt-2 text-sm text-[#697087] sm:text-base">Review recorded actions by administrators, responders, and incident reporters.</p>
                    </div>
                    
                </header>
                <section aria-label="Activity filters" class="rounded-[1.75rem] border border-[#e8e4d7] bg-white p-5 shadow-sm sm:p-6 mb-6">
                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        <div>
                    <label for="admin-activity-search" class="text-sm font-bold text-[#252a3d]">Search activity</label>
                    <input id="admin-activity-search" name="search" type="search" placeholder="Search user, reference, or description..." class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                </div>
                        <div>
                    <label for="admin-activity-action" class="text-sm font-bold text-[#252a3d]">Action</label>
                    <select id="admin-activity-action" name="action" class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                        <option value="">All actions</option>
                        <option value="incident_reported">Incident reported</option>
                        <option value="incident_accepted">Incident accepted</option>
                        <option value="incident_responding">Response started</option>
                        <option value="incident_resolved">Incident resolved</option>
                        <option value="incident_cancelled">Incident cancelled</option>
                        <option value="incident_invalid">Incident marked invalid</option>
                        <option value="profile_updated">Profile updated</option>
                        <option value="responder_created">Responder created</option>
                        <option value="responder_updated">Responder updated</option>
                        <option value="location_updated">Location updated</option>
                        <option value="incident_type_updated">Incident type updated</option>
                    </select>
                </div>
                        <div>
                    <label for="admin-activity-role" class="text-sm font-bold text-[#252a3d]">User role</label>
                    <select id="admin-activity-role" name="role" class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                        <option value="">All roles</option>
                        <option value="admin">Administrator</option>
                        <option value="responder">Responder</option>
                        <option value="public">Public reporter</option>
                    </select>
                </div>
                        <div>
                    <label for="admin-activity-from" class="text-sm font-bold text-[#252a3d]">From date</label>
                    <input id="admin-activity-from" name="from_date" type="date"  class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                </div>
                        <div>
                    <label for="admin-activity-to" class="text-sm font-bold text-[#252a3d]">To date</label>
                    <input id="admin-activity-to" name="to_date" type="date"  class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                </div>
                        <div class="flex items-end gap-2"><button type="button" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-[#606993] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#4d567e] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><i class="fa-solid fa-filter" aria-hidden="true"></i>Apply filters</button><button type="button" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-[#dfe2eb] px-3 py-2 text-xs font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">Reset</button></div>
                    </div>
                </section>
                <section aria-labelledby="admin-activity-heading" class="min-w-0 overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#ece9df] px-5 py-5 sm:px-6">
                        <div><h2 id="admin-activity-heading" class="text-xl font-extrabold text-[#252a3d]">System activity</h2><p class="mt-1 text-sm text-[#697087]">Recorded actions, with the most recent first</p></div>
                        <span class="inline-flex items-center gap-2 rounded-full bg-[#eef0f8] px-3 py-1.5 text-xs font-bold text-[#606993]"><i class="fa-solid fa-lock text-[10px]" aria-hidden="true"></i>Activity record</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[1000px] text-left text-sm">
                            <caption class="sr-only">Activity log showing timestamps, actors, actions, affected records, and log references</caption>
                            <thead class="bg-[#faf9f5] text-xs uppercase tracking-[0.12em] text-[#697087]">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-bold">Date and time</th>
                        <th scope="col" class="px-6 py-4 font-bold">Performed by</th>
                        <th scope="col" class="px-6 py-4 font-bold">Action</th>
                        <th scope="col" class="px-6 py-4 font-bold">Details</th>
                        <th scope="col" class="px-6 py-4 font-bold text-right">Log reference</th>
                    </tr>
                </thead>
                            <tbody class="divide-y divide-[#f0eee8]">
                                <tr class="transition hover:bg-[#fffaf4]">
                                    <td class="whitespace-nowrap px-6 py-4"><time datetime="2026-12-02T10:25:00+08:00" class="font-semibold text-[#252a3d]">Dec 2, 2026</time><p class="mt-1 text-xs text-[#8c93aa]">10:25 AM</p></td>
                                    <td class="px-6 py-4"><p class="font-bold text-[#252a3d]">Guest reporter</p><p class="mt-1 text-xs text-[#8c93aa]">Public</p></td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-bold bg-[#fff0e8] text-[#b45f39]">Incident reported</span></td>
                                    <td class="px-6 py-4"><p class="font-semibold text-[#606993]">CA-2026-0128</p><p class="mt-1 max-w-md text-sm leading-6 text-[#697087]">A medical emergency was reported at the Library.</p></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-xs font-semibold text-[#8c93aa]">LOG-0186</td>
                                </tr>
                                <tr class="transition hover:bg-[#fffaf4]">
                                    <td class="whitespace-nowrap px-6 py-4"><time datetime="2026-12-02T10:18:00+08:00" class="font-semibold text-[#252a3d]">Dec 2, 2026</time><p class="mt-1 text-xs text-[#8c93aa]">10:18 AM</p></td>
                                    <td class="px-6 py-4"><p class="font-bold text-[#252a3d]">John Doe</p><p class="mt-1 text-xs text-[#8c93aa]">Responder</p></td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-bold bg-[#fff6e3] text-[#ad7d24]">Incident accepted</span></td>
                                    <td class="px-6 py-4"><p class="font-semibold text-[#606993]">CA-2026-0127</p><p class="mt-1 max-w-md text-sm leading-6 text-[#697087]">Accepted the safety report at Main Gate.</p></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-xs font-semibold text-[#8c93aa]">LOG-0185</td>
                                </tr>
                                <tr class="transition hover:bg-[#fffaf4]">
                                    <td class="whitespace-nowrap px-6 py-4"><time datetime="2026-12-02T10:02:00+08:00" class="font-semibold text-[#252a3d]">Dec 2, 2026</time><p class="mt-1 text-xs text-[#8c93aa]">10:02 AM</p></td>
                                    <td class="px-6 py-4"><p class="font-bold text-[#252a3d]">Jamie Cruz</p><p class="mt-1 text-xs text-[#8c93aa]">Responder</p></td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-bold bg-[#eef0f8] text-[#606993]">Response started</span></td>
                                    <td class="px-6 py-4"><p class="font-semibold text-[#606993]">CA-2026-0126</p><p class="mt-1 max-w-md text-sm leading-6 text-[#697087]">Started responding to the injury report at the Oval.</p></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-xs font-semibold text-[#8c93aa]">LOG-0184</td>
                                </tr>
                                <tr class="transition hover:bg-[#fffaf4]">
                                    <td class="whitespace-nowrap px-6 py-4"><time datetime="2026-12-02T09:45:00+08:00" class="font-semibold text-[#252a3d]">Dec 2, 2026</time><p class="mt-1 text-xs text-[#8c93aa]">9:45 AM</p></td>
                                    <td class="px-6 py-4"><p class="font-bold text-[#252a3d]">Joseph Honrada</p><p class="mt-1 text-xs text-[#8c93aa]">Administrator</p></td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-bold bg-[#eef0f8] text-[#606993]">Location updated</span></td>
                                    <td class="px-6 py-4"><p class="font-semibold text-[#606993]">Science Hall</p><p class="mt-1 max-w-md text-sm leading-6 text-[#697087]">Updated the location's saved map coordinates.</p></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-xs font-semibold text-[#8c93aa]">LOG-0183</td>
                                </tr>
                                <tr class="transition hover:bg-[#fffaf4]">
                                    <td class="whitespace-nowrap px-6 py-4"><time datetime="2026-12-02T09:35:00+08:00" class="font-semibold text-[#252a3d]">Dec 2, 2026</time><p class="mt-1 text-xs text-[#8c93aa]">9:35 AM</p></td>
                                    <td class="px-6 py-4"><p class="font-bold text-[#252a3d]">Joseph Honrada</p><p class="mt-1 text-xs text-[#8c93aa]">Administrator</p></td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-bold bg-[#f0f1f5] text-[#697087]">Responder updated</span></td>
                                    <td class="px-6 py-4"><p class="font-semibold text-[#606993]">John Doe</p><p class="mt-1 max-w-md text-sm leading-6 text-[#697087]">Updated the responder's account information.</p></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-xs font-semibold text-[#8c93aa]">LOG-0182</td>
                                </tr>
                                <tr class="transition hover:bg-[#fffaf4]">
                                    <td class="whitespace-nowrap px-6 py-4"><time datetime="2026-12-02T09:30:00+08:00" class="font-semibold text-[#252a3d]">Dec 2, 2026</time><p class="mt-1 text-xs text-[#8c93aa]">9:30 AM</p></td>
                                    <td class="px-6 py-4"><p class="font-bold text-[#252a3d]">Mark Rivera</p><p class="mt-1 text-xs text-[#8c93aa]">Responder</p></td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-bold bg-[#eaf3e9] text-[#587157]">Incident resolved</span></td>
                                    <td class="px-6 py-4"><p class="font-semibold text-[#606993]">CA-2026-0125</p><p class="mt-1 max-w-md text-sm leading-6 text-[#697087]">Resolved the property damage report at the MPC.</p></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-xs font-semibold text-[#8c93aa]">LOG-0181</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#ece9df] px-5 py-4 sm:px-6">
                    <p class="text-sm text-[#697087]">Showing <span class="font-bold text-[#252a3d]">1&ndash;6</span> of <span class="font-bold text-[#252a3d]">186</span> records</p>
                    <nav aria-label="Pagination" class="flex items-center gap-1.5">
                        <button type="button" disabled aria-label="Previous page" class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-[#e5e7ed] text-[#b7bdcb]"><i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i></button>
                        <span aria-current="page" class="rounded-lg bg-[#606993] px-3 py-2 text-sm font-bold text-white">Page 1 of 31</span>
                        <button type="button" aria-label="Next page" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#dfe2eb] text-[#606993] transition hover:bg-[#eef0f8] disabled:cursor-not-allowed disabled:opacity-40"><i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i></button>
                    </nav>
                </div>
                </section>
            </div>
        </main>
    </div>
</x-layout>
