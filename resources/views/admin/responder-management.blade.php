<x-layout>

    <div class="flex h-screen overflow-hidden">
        <x-admin-sidebar />
        <main class="ml-20 h-screen min-w-0 flex-1 overflow-y-auto bg-[#F8F4E3] md:ml-72">
            {{-- Hardcoded UI only. Filters, forms, actions, and pagination are ready for backend integration. --}}
            <div class="mx-auto max-w-[1500px] px-5 py-7 sm:px-8 lg:px-10 lg:py-9">
                <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#606993]">Admin workspace</p>
                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#252a3d] sm:text-4xl">Responders<span class="text-[#ed8c69]">.</span></h1>
                        <p class="mt-2 text-sm text-[#697087] sm:text-base">Manage the accounts that handle campus incident reports.</p>
                    </div>
                    
                </header>
                    
                <section aria-label="Responder filters" class="rounded-[1.75rem] border border-[#e8e4d7] bg-white p-5 shadow-sm sm:p-5 mb-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <input id="admin-responder-search" name="search" type="search" placeholder="Search name or email..." class="h-12 w-full min-w-0 rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10 sm:w-auto sm:flex-1">
                        <select id="admin-responder-filter" name="status" class="h-12 w-auto flex-1 rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10 sm:flex-none">
                            <option value="">All accounts</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        <button type="button" class="inline-flex h-12 shrink-0 items-center justify-center gap-2 rounded-xl bg-[#606993] px-4 text-sm font-bold text-white transition hover:bg-[#4d567e] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                            Add responder
                        </button>
                    </div>
                </section>
                <section aria-labelledby="admin-responders-heading" class="min-w-0 overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm">
                    <div class="border-b border-[#ece9df] px-5 py-5 sm:px-6"><h2 id="admin-responders-heading" class="text-xl font-extrabold text-[#252a3d]">Responder directory</h2><p class="mt-1 text-sm text-[#697087]">Account status controls access to the responder workspace.</p></div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[850px] text-left text-sm">
                            <caption class="sr-only">Responder accounts with email addresses, account status, and join dates</caption>
                            <thead class="bg-[#faf9f5] text-xs uppercase tracking-[0.12em] text-[#697087]">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-bold">Responder</th>
                        <th scope="col" class="px-6 py-4 font-bold">Email address</th>
                        <th scope="col" class="px-6 py-4 font-bold">Account status</th>
                        <th scope="col" class="px-6 py-4 font-bold">Joined</th>
                        <th scope="col" class="px-6 py-4 font-bold text-right">Actions</th>
                    </tr>
                </thead>
                            <tbody class="divide-y divide-[#f0eee8]">
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-xs font-bold text-[#606993]">JD</span><div><p class="font-bold text-[#252a3d]">John Doe</p><p class="mt-1 text-xs text-[#8c93aa]">Responder</p></div></div></td>
                                    <td class="px-6 py-4 text-[#697087]">john.doe@campusalert.edu</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold bg-[#eaf3e9] text-[#587157]">Active</span></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">Aug 24, 2026</td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button type="button" aria-label="Edit John Doe" title="Edit John Doe" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" aria-label="Delete John Doe" title="Delete John Doe" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#f0d9dc] text-sm text-[#b14c56] transition hover:border-[#b14c56] hover:bg-[#fceced] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#b14c56]">
                                                <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-xs font-bold text-[#606993]">JC</span><div><p class="font-bold text-[#252a3d]">Jamie Cruz</p><p class="mt-1 text-xs text-[#8c93aa]">Responder</p></div></div></td>
                                    <td class="px-6 py-4 text-[#697087]">jamie.cruz@campusalert.edu</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold bg-[#eaf3e9] text-[#587157]">Active</span></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">Aug 25, 2026</td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button type="button" aria-label="Edit Jamie Cruz" title="Edit Jamie Cruz" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" aria-label="Delete Jamie Cruz" title="Delete Jamie Cruz" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#f0d9dc] text-sm text-[#b14c56] transition hover:border-[#b14c56] hover:bg-[#fceced] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#b14c56]">
                                                <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-xs font-bold text-[#606993]">MS</span><div><p class="font-bold text-[#252a3d]">Maria Santos</p><p class="mt-1 text-xs text-[#8c93aa]">Responder</p></div></div></td>
                                    <td class="px-6 py-4 text-[#697087]">maria.santos@campusalert.edu</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold bg-[#eaf3e9] text-[#587157]">Active</span></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">Sep 01, 2026</td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button type="button" aria-label="Edit Maria Santos" title="Edit Maria Santos" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" aria-label="Delete Maria Santos" title="Delete Maria Santos" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#f0d9dc] text-sm text-[#b14c56] transition hover:border-[#b14c56] hover:bg-[#fceced] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#b14c56]">
                                                <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-xs font-bold text-[#606993]">AR</span><div><p class="font-bold text-[#252a3d]">Alex Reyes</p><p class="mt-1 text-xs text-[#8c93aa]">Responder</p></div></div></td>
                                    <td class="px-6 py-4 text-[#697087]">alex.reyes@campusalert.edu</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold bg-[#eaf3e9] text-[#587157]">Active</span></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">Sep 03, 2026</td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button type="button" aria-label="Edit Alex Reyes" title="Edit Alex Reyes" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" aria-label="Delete Alex Reyes" title="Delete Alex Reyes" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#f0d9dc] text-sm text-[#b14c56] transition hover:border-[#b14c56] hover:bg-[#fceced] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#b14c56]">
                                                <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-xs font-bold text-[#606993]">MR</span><div><p class="font-bold text-[#252a3d]">Mark Rivera</p><p class="mt-1 text-xs text-[#8c93aa]">Responder</p></div></div></td>
                                    <td class="px-6 py-4 text-[#697087]">mark.rivera@campusalert.edu</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold bg-[#eaf3e9] text-[#587157]">Active</span></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">Sep 10, 2026</td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button type="button" aria-label="Edit Mark Rivera" title="Edit Mark Rivera" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" aria-label="Delete Mark Rivera" title="Delete Mark Rivera" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#f0d9dc] text-sm text-[#b14c56] transition hover:border-[#b14c56] hover:bg-[#fceced] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#b14c56]">
                                                <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-xs font-bold text-[#606993]">AL</span><div><p class="font-bold text-[#252a3d]">Ana Lopez</p><p class="mt-1 text-xs text-[#8c93aa]">Responder</p></div></div></td>
                                    <td class="px-6 py-4 text-[#697087]">ana.lopez@campusalert.edu</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold bg-[#eaf3e9] text-[#587157]">Active</span></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">Oct 02, 2026</td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button type="button" aria-label="Edit Ana Lopez" title="Edit Ana Lopez" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" aria-label="Delete Ana Lopez" title="Delete Ana Lopez" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#f0d9dc] text-sm text-[#b14c56] transition hover:border-[#b14c56] hover:bg-[#fceced] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#b14c56]">
                                                <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-xs font-bold text-[#606993]">LG</span><div><p class="font-bold text-[#252a3d]">Luis Garcia</p><p class="mt-1 text-xs text-[#8c93aa]">Responder</p></div></div></td>
                                    <td class="px-6 py-4 text-[#697087]">luis.garcia@campusalert.edu</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold bg-[#f0f1f5] text-[#697087]">Inactive</span></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">Oct 08, 2026</td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button type="button" aria-label="Edit Luis Garcia" title="Edit Luis Garcia" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" aria-label="Delete Luis Garcia" title="Delete Luis Garcia" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#f0d9dc] text-sm text-[#b14c56] transition hover:border-[#b14c56] hover:bg-[#fceced] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#b14c56]">
                                                <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-xs font-bold text-[#606993]">CM</span><div><p class="font-bold text-[#252a3d]">Carla Mendoza</p><p class="mt-1 text-xs text-[#8c93aa]">Responder</p></div></div></td>
                                    <td class="px-6 py-4 text-[#697087]">carla.mendoza@campusalert.edu</td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold bg-[#f0f1f5] text-[#697087]">Inactive</span></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">Oct 20, 2026</td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button type="button" aria-label="Edit Carla Mendoza" title="Edit Carla Mendoza" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" aria-label="Delete Carla Mendoza" title="Delete Carla Mendoza" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#f0d9dc] text-sm text-[#b14c56] transition hover:border-[#b14c56] hover:bg-[#fceced] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#b14c56]">
                                                <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#ece9df] px-5 py-4 sm:px-6">
                    <p class="text-sm text-[#697087]">Showing <span class="font-bold text-[#252a3d]">1&ndash;8</span> of <span class="font-bold text-[#252a3d]">8</span> records</p>
                    <nav aria-label="Pagination" class="flex items-center gap-1.5">
                        <button type="button" disabled aria-label="Previous page" class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-[#e5e7ed] text-[#b7bdcb]"><i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i></button>
                        <span aria-current="page" class="rounded-lg bg-[#606993] px-3 py-2 text-sm font-bold text-white">Page 1 of 1</span>
                        <button type="button" disabled aria-label="Next page" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#dfe2eb] text-[#606993] transition hover:bg-[#eef0f8] disabled:cursor-not-allowed disabled:opacity-40"><i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i></button>
                    </nav>
                </div>
                </section>
            </div>
        </main>
    </div>
</x-layout>
