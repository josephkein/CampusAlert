<x-layout>
    <div class="flex h-screen overflow-hidden">
        <x-responder-sidebar />

        <main id="notifications-page" class="ml-20 h-screen min-w-0 flex-1 overflow-y-auto bg-[#F8F4E3] md:ml-72">
            <div class="mx-auto max-w-[1500px] px-5 py-7 sm:px-8 lg:px-10 lg:py-9">
                <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#252a3d] sm:text-4xl">Notifications<span class="text-[#ed8c69]">.</span></h1>
                        <p class="mt-2 text-sm text-[#697087] sm:text-base">Newly reported campus incidents, ready for your review.</p>
                    </div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-[#dce0ee] bg-[#eef0f8] px-4 py-2 text-sm font-bold text-[#606993]">
                        <span class="h-2 w-2 rounded-full bg-[#606993]" aria-hidden="true"></span> <span data-notification-unread-count>0</span> unread reports
                    </span>
                </header>

                <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#dce0ee] bg-[#eef0f8] p-5">
                    <div>
                        <h2 class="font-bold text-[#252a3d]">Enable live notifications</h2>
                        <p class="mt-1 text-sm text-[#697087]">Get browser alerts when a new campus incident is reported.</p>
                        <p id="push-permission-message" role="status" class="mt-2 text-sm text-[#606993]"></p>
                    </div>
                    <button id="enable-notifications" type="button" class="inline-flex min-h-11 shrink-0 items-center gap-2 rounded-xl bg-[#606993] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#4d567e] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                        <i class="fa-solid fa-bell" aria-hidden="true"></i>
                        Enable notifications
                    </button>
                </div>

                <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_300px]">
                    <section aria-labelledby="inbox-heading" class="min-w-0 overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#ece9df] px-5 py-5 sm:px-6">
                            <div>
                                <h2 id="inbox-heading" class="text-xl font-extrabold text-[#252a3d]">New incident reports</h2>
                                <p class="mt-1 text-sm text-[#697087]">Notifications received when a campus incident is reported.</p>
                            </div>
                            <button id="notifications-mark-all-read" type="button" class="inline-flex min-h-11 items-center gap-2 rounded-xl px-3 py-2 text-sm font-bold text-[#606993] transition hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><i class="fa-solid fa-check-double" aria-hidden="true"></i> Mark all as read</button>
                        </div>

                        <div role="group" aria-label="Filter notifications" class="flex flex-wrap gap-2 border-b border-[#ece9df] px-5 py-4 sm:px-6">
                            <button type="button" data-filter="all" aria-pressed="true" class="min-h-10 rounded-xl bg-[#606993] px-4 py-2 text-sm font-bold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">All reports</button>
                            <button type="button" data-filter="unread" aria-pressed="false" class="inline-flex min-h-10 items-center gap-2 rounded-xl px-4 py-2 text-sm font-bold text-[#697087] transition hover:bg-[#eef0f8] hover:text-[#606993] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">Unread <span class="rounded-md bg-[#eef0f8] px-1.5 py-0.5 text-xs text-[#606993]" data-notification-unread-count>0</span></button>
                            <button type="button" data-filter="read" aria-pressed="false" class="min-h-10 rounded-xl px-4 py-2 text-sm font-bold text-[#697087] transition hover:bg-[#eef0f8] hover:text-[#606993] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">Read</button>
                        </div>

                        <div id="notifications-list" class="h-[500px] overflow-y-auto" aria-live="polite">
                            <p id="notifications-loading" hidden class="px-6 py-10 text-center text-sm text-[#697087]">Loading notifications...</p>
                            <ul class="divide-y divide-[#eceef5]" id="notification_ul"></ul>
                            <div id="notifications-empty" hidden class="px-6 py-14 text-center">
                                <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#eef0f8] text-2xl text-[#606993]"><i class="fa-regular fa-bell-slash" aria-hidden="true"></i></span>
                                <h3 class="mt-5 text-lg font-extrabold text-[#252a3d]">You're all caught up</h3>
                                <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-[#697087]">No report notifications match this filter.</p>
                            </div>
                            <div id="notifications-error" hidden class="px-6 py-10 text-center">
                                <p class="text-sm text-[#697087]">Unable to load notifications. Please try again.</p>
                                <button id="notifications-retry" type="button" class="mt-4 rounded-xl bg-[#606993] px-4 py-2 text-sm font-bold text-white">Try again</button>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#ece9df] px-5 py-4 sm:px-6">
                            <p class="text-sm text-[#697087]">Showing <span id="notifications-range" class="font-bold">0-0</span> of <span id="notifications-total" class="font-bold">0</span> notifications</p>
                            <nav aria-label="Notification pagination" class="flex items-center gap-1.5">
                                <button id="notifications-previous" type="button" disabled aria-label="Previous page" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#dfe2eb] text-[#606993] disabled:cursor-not-allowed disabled:opacity-40"><i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i></button>
                                <span id="notifications-page-number" class="rounded-lg bg-[#606993] px-3 py-2 text-sm font-bold text-white">Page 1 of 1</span>
                                <button id="notifications-next" type="button" disabled aria-label="Next page" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#dfe2eb] text-[#606993] disabled:cursor-not-allowed disabled:opacity-40"><i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i></button>
                            </nav>
                        </div>
                    </section>

                    <aside aria-label="Notification information" class="space-y-6">
                        <section aria-labelledby="updates-heading" class="rounded-[1.75rem] border border-[#e8e4d7] bg-white p-6 shadow-sm">
                            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#fff0e8] text-lg text-[#cb6e45]"><i class="fa-regular fa-bell" aria-hidden="true"></i></span>
                            <h2 id="updates-heading" class="mt-4 text-lg font-extrabold text-[#252a3d]">New reports only</h2>
                            <p class="mt-2 text-sm leading-6 text-[#697087]">Each notification lets you know a new incident has been reported on campus.</p>
                            <dl class="mt-5 space-y-5 border-t border-[#ece9df] pt-5">
                                <div class="flex items-start gap-3">
                                    <i class="fa-solid fa-flag mt-1 text-sm text-[#cb6e45]" aria-hidden="true"></i>
                                    <div><dt class="text-sm font-bold text-[#252a3d]">Review the report</dt><dd class="mt-1 text-xs leading-5 text-[#697087]">Use the reference, incident type, and location to identify the new report.</dd></div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <i class="fa-solid fa-check-double mt-1 text-sm text-[#606993]" aria-hidden="true"></i>
                                    <div><dt class="text-sm font-bold text-[#252a3d]">Read status</dt><dd class="mt-1 text-xs leading-5 text-[#697087]">Marking a notification as read records that you have seen it. Accept the incident from its details page to begin your response.</dd></div>
                                </div>
                            </dl>
                        </section>

                        <section aria-labelledby="response-heading" class="rounded-[1.75rem] border border-[#dce0ee] bg-[#eef0f8] p-6">
                            <h2 id="response-heading" class="text-lg font-extrabold text-[#252a3d]">Ready to respond?</h2>
                            <p class="mt-2 text-sm leading-6 text-[#697087]">Open active incidents to review campus reports and see where help is needed.</p>
                            <a href="{{ route('responder.active-incidents') }}" class="mt-5 flex min-h-11 items-center justify-between gap-3 rounded-xl bg-[#606993] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#4d567e] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#606993]">Active incidents <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                        </section>
                    </aside>
                </div>
            </div>
        </main>
    </div>
</x-layout>
