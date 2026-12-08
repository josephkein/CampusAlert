<x-layout>

    <div class="flex h-screen overflow-hidden">
        <x-admin-sidebar />
        <main id="activity-logs" class="ml-20 h-screen min-w-0 flex-1 overflow-y-auto bg-[#F8F4E3] md:ml-72">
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
                    
                <div class="flex gap-2">
                    <select id="admin-activity-role" name="role" class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                        <option value="">All roles</option>
                        <option value="admin">Administrator</option>
                        <option value="responder">Responder</option>
                    </select>
                    <input id="admin-activity-from" name="from_date" type="date"  class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                    <input id="admin-activity-to" name="to_date" type="date"  class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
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
                    </tr>
                </thead>
                            <tbody class="divide-y divide-[#f0eee8]" id="activity-tbody">
                               
                                
                            </tbody>
                        </table>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#ece9df] px-5 py-4 sm:px-6">
                    <p class="text-sm text-[#697087]" id="pageShowing"></p>
                    <nav aria-label="Pagination" class="flex items-center gap-1.5">
                        <button id="admin-activity-previous" type="button" aria-label="Previous page" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#dfe2eb] text-[#606993] transition hover:bg-[#eef0f8] disabled:cursor-not-allowed disabled:opacity-40"><i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i></button>
                        <span aria-current="page" id="pageOf" class="rounded-lg bg-[#606993] px-3 py-2 text-sm font-bold text-white"></span>
                        <button id="admin-activity-next" type="button" aria-label="Next page" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#dfe2eb] text-[#606993] transition hover:bg-[#eef0f8] disabled:cursor-not-allowed disabled:opacity-40"><i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i></button>
                    </nav>
                </div>
                </section>
            </div>
        </main>
    </div>
</x-layout>
