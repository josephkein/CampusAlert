<x-layout>

    <div class="flex h-screen overflow-hidden">
        <x-admin-sidebar />
        <main id="users-management" data-current-user-id="{{ auth()->id() }}" class="ml-20 h-screen min-w-0 flex-1 overflow-y-auto bg-[#F8F4E3] md:ml-72">
            <div class="mx-auto max-w-[1500px] px-5 py-7 sm:px-8 lg:px-10 lg:py-9">
                <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#606993]">Admin workspace</p>
                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#252a3d] sm:text-4xl">Users<span class="text-[#ed8c69]">.</span></h1>
                        <p class="mt-2 text-sm text-[#697087] sm:text-base">Manage the accounts that handle campus incident reports.</p>
                    </div>
                    
                </header>
                    
                <section aria-label="User filters" class="rounded-[1.75rem] border border-[#e8e4d7] bg-white p-5 shadow-sm sm:p-5 mb-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <input id="admin-user-search" name="search" type="search" placeholder="Search name or email..." class="h-12 w-full min-w-0 rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10 sm:w-auto sm:flex-1">
                        <select id="admin-user-role" name="role" aria-label="Filter by account role" class="h-12 w-auto flex-1 rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10 sm:flex-none">
                            <option value="">All roles</option>
                            <option value="responder">Responder</option>
                            <option value="admin">Administrator</option>
                        </select>
                        <button type="button" id="add-user-button" class="inline-flex h-12 shrink-0 items-center justify-center gap-2 rounded-xl bg-[#606993] px-4 text-sm font-bold text-white transition hover:bg-[#4d567e] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                            Add user
                        </button>
                    </div>
                </section>
                <section aria-labelledby="admin-users-heading" class="min-w-0 overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm">
                    <div class="border-b border-[#ece9df] px-5 py-5 sm:px-6"><h2 id="admin-users-heading" class="text-xl font-extrabold text-[#252a3d]">User directory</h2><p class="mt-1 text-sm text-[#697087]">Review account roles and access to the campus workspaces.</p></div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[850px] text-left text-sm">
                            <caption class="sr-only">User accounts with email addresses, account role, and join dates</caption>
                            <thead class="bg-[#faf9f5] text-xs uppercase tracking-[0.12em] text-[#697087]">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-bold">User</th>
                        <th scope="col" class="px-6 py-4 font-bold">Email address</th>
                        <th scope="col" class="px-6 py-4 font-bold">Account role</th>
                        <th scope="col" class="px-6 py-4 font-bold">Joined</th>
                        <th scope="col" class="px-6 py-4 font-bold text-right">Actions</th>
                    </tr>
                </thead>
                            <tbody class="divide-y divide-[#f0eee8]" id="users-tbody">
                                
                                
                            </tbody>
                        </table>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#ece9df] px-5 py-4 sm:px-6">
                    <p id="admin-user-summary" aria-live="polite" class="text-sm text-[#697087]">Loading users...</p>
                    <nav aria-label="Pagination" class="flex items-center gap-1.5">
                        <button id="admin-user-previous" type="button" disabled aria-label="Previous page" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#dfe2eb] text-[#606993] transition hover:bg-[#eef0f8] disabled:cursor-not-allowed disabled:opacity-40"><i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i></button>
                        <span id="admin-user-page" aria-current="page" class="rounded-lg bg-[#606993] px-3 py-2 text-sm font-bold text-white">Page 1 of 1</span>
                        <button id="admin-user-next" type="button" disabled aria-label="Next page" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#dfe2eb] text-[#606993] transition hover:bg-[#eef0f8] disabled:cursor-not-allowed disabled:opacity-40"><i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i></button>
                    </nav>
                </div>
                </section>
            </div>
        </main>
    </div>

    @include('admin.partials.add-user-modal')
    @include('admin.partials.edit-user-modal')

</x-layout>
