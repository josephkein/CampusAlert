<x-layout>

    <div class="flex h-screen overflow-hidden">
        <x-admin-sidebar />
        <main class="ml-20 h-screen min-w-0 flex-1 overflow-y-auto bg-[#F8F4E3] md:ml-72">
            {{-- Hardcoded UI only. Filters, forms, actions, and pagination are ready for backend integration. --}}
            <div class="mx-auto max-w-[1500px] px-5 py-7 sm:px-8 lg:px-10 lg:py-9">
                <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#606993]">Admin workspace</p>
                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#252a3d] sm:text-4xl">Incident types<span class="text-[#ed8c69]">.</span></h1>
                        <p class="mt-2 text-sm text-[#697087] sm:text-base">Organize the predefined categories available when reporting an incident.</p>
                    </div>
                    
                </header>
                <section aria-labelledby="admin-types-heading" class="min-w-0 overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[#ece9df] px-5 py-5 sm:px-6">
                        <div>
                            <h2 id="admin-types-heading" class="text-xl font-extrabold text-[#252a3d]">Report categories</h2>
                            <p class="mt-1 text-sm text-[#697087]">Keep category names consistent across campus reports.</p>
                        </div>
                        <button type="button" class="ml-auto inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-[#606993] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#4d567e] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                            Add incident type
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[700px] text-left text-sm">
                            <caption class="sr-only">Predefined incident categories and the number of associated reports</caption>
                            <thead class="bg-[#faf9f5] text-xs uppercase tracking-[0.12em] text-[#697087]">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-bold">Incident type</th>
                        <th scope="col" class="px-6 py-4 font-bold">Linked reports</th>
                        <th scope="col" class="px-6 py-4 font-bold">Created</th>
                        <th scope="col" class="px-6 py-4 font-bold text-right">Action</th>
                    </tr>
                </thead>
                            <tbody class="divide-y divide-[#f0eee8]">
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#fff0e8] text-[#cb6e45]"><i class="fa-solid fa-kit-medical" aria-hidden="true"></i></span><span class="font-bold text-[#252a3d]">Medical Emergency</span></div></td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="rounded-full bg-[#eef0f8] px-3 py-1 text-xs font-bold text-[#606993]">46 reports</span></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">Aug 30, 2026</td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button" aria-label="Edit Medical Emergency" title="Edit Medical Emergency" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#fff0e8] text-[#cb6e45]"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span><span class="font-bold text-[#252a3d]">Safety or Security Concern</span></div></td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="rounded-full bg-[#eef0f8] px-3 py-1 text-xs font-bold text-[#606993]">32 reports</span></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">Aug 30, 2026</td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button" aria-label="Edit Safety or Security Concern" title="Edit Safety or Security Concern" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#fff0e8] text-[#cb6e45]"><i class="fa-solid fa-bandage" aria-hidden="true"></i></span><span class="font-bold text-[#252a3d]">Accident or Injury</span></div></td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="rounded-full bg-[#eef0f8] px-3 py-1 text-xs font-bold text-[#606993]">20 reports</span></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">Aug 30, 2026</td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button" aria-label="Edit Accident or Injury" title="Edit Accident or Injury" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#fff0e8] text-[#cb6e45]"><i class="fa-solid fa-building-circle-exclamation" aria-hidden="true"></i></span><span class="font-bold text-[#252a3d]">Property Damage</span></div></td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="rounded-full bg-[#eef0f8] px-3 py-1 text-xs font-bold text-[#606993]">14 reports</span></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">Aug 30, 2026</td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button" aria-label="Edit Property Damage" title="Edit Property Damage" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#fff0e8] text-[#cb6e45]"><i class="fa-solid fa-fire" aria-hidden="true"></i></span><span class="font-bold text-[#252a3d]">Fire or Smoke</span></div></td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="rounded-full bg-[#eef0f8] px-3 py-1 text-xs font-bold text-[#606993]">6 reports</span></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">Aug 30, 2026</td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button" aria-label="Edit Fire or Smoke" title="Edit Fire or Smoke" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#fff0e8] text-[#cb6e45]"><i class="fa-solid fa-lock" aria-hidden="true"></i></span><span class="font-bold text-[#252a3d]">Theft</span></div></td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="rounded-full bg-[#eef0f8] px-3 py-1 text-xs font-bold text-[#606993]">4 reports</span></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">Aug 30, 2026</td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button" aria-label="Edit Theft" title="Edit Theft" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#fff0e8] text-[#cb6e45]"><i class="fa-solid fa-hand" aria-hidden="true"></i></span><span class="font-bold text-[#252a3d]">Harassment or Bullying</span></div></td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="rounded-full bg-[#eef0f8] px-3 py-1 text-xs font-bold text-[#606993]">4 reports</span></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">Aug 30, 2026</td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button" aria-label="Edit Harassment or Bullying" title="Edit Harassment or Bullying" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr class="align-top transition hover:bg-[#fffaf4]">
                                    <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#fff0e8] text-[#cb6e45]"><i class="fa-solid fa-flag" aria-hidden="true"></i></span><span class="font-bold text-[#252a3d]">Other</span></div></td>
                                    <td class="px-6 py-4 text-[#697087]"><span class="rounded-full bg-[#eef0f8] px-3 py-1 text-xs font-bold text-[#606993]">2 reports</span></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-[#697087]">Aug 30, 2026</td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button" aria-label="Edit Other" title="Edit Other" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe2eb] text-sm text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                                            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                        </button>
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
                <div class="mt-5 flex items-start gap-3 rounded-2xl border border-[#e9dfc8] bg-[#fff6e3] p-4">
                    <i class="fa-solid fa-circle-info mt-1 text-[#ad7d24]" aria-hidden="true"></i>
                    <p class="text-sm leading-6 text-[#876a31]">Keep categories that are linked to existing reports so incident history stays complete.</p>
                </div>
            </div>
        </main>
    </div>
</x-layout>
