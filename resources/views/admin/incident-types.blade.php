<x-layout>

    <div class="flex h-screen overflow-hidden">
        <x-admin-sidebar />
        <main id="admin-incident-types" class="ml-20 h-screen min-w-0 flex-1 overflow-y-auto bg-[#F8F4E3] md:ml-72">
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
                        <button id="add-incident-type-button" type="button" aria-controls="add-incident-type-modal" aria-haspopup="dialog" class="ml-auto inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-[#606993] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#4d567e] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                            Add incident type
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[700px] text-left text-sm">
                            <caption class="sr-only">Incident types with creation dates and edit actions</caption>
                            <thead class="bg-[#faf9f5] text-xs uppercase tracking-[0.12em] text-[#697087]">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-bold">Incident type</th>
                        <th scope="col" class="px-6 py-4 font-bold">Created</th>
                        <th scope="col" class="px-6 py-4 font-bold text-right">Action</th>
                    </tr>
                </thead>
                            <tbody id="incident-types-tbody" class="divide-y divide-[#f0eee8]"></tbody>
                        </table>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#ece9df] px-5 py-4 sm:px-6">
                    <p id="admin-incident-type-summary" aria-live="polite" class="text-sm text-[#697087]">Loading incident types...</p>
                    <nav aria-label="Pagination" class="flex items-center gap-1.5">
                        <button id="admin-incident-type-previous" type="button" disabled aria-label="Previous page" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#dfe2eb] text-[#606993] transition hover:bg-[#eef0f8] disabled:cursor-not-allowed disabled:opacity-40"><i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i></button>
                        <span id="admin-incident-type-page" aria-current="page" class="rounded-lg bg-[#606993] px-3 py-2 text-sm font-bold text-white">Page 1 of 1</span>
                        <button id="admin-incident-type-next" type="button" disabled aria-label="Next page" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#dfe2eb] text-[#606993] transition hover:bg-[#eef0f8] disabled:cursor-not-allowed disabled:opacity-40"><i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i></button>
                    </nav>
                </div>
                </section>
               
            </div>
        </main>
    </div>

    @include('admin.partials.add-incident-type-modal')
    @include('admin.partials.edit-incident-type-modal')
</x-layout>
