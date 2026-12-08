<x-layout>
    <div class="flex h-screen overflow-hidden">
        <x-admin-sidebar />

        <main id="admin-dashboard" class="ml-20 h-screen min-w-0 flex-1 overflow-y-auto bg-[#F8F4E3] md:ml-72">
            {{-- Dashboard values are provided by IncidentController::adminDashboard(). --}}
            <div class="mx-auto max-w-[1500px] px-5 py-7 sm:px-8 lg:px-10 lg:py-9">
                <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#606993]">Admin workspace</p>
                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#252a3d] sm:text-4xl">Dashboard<span class="text-[#ed8c69]">.</span></h1>
                        <p class="mt-2 text-sm text-[#697087] sm:text-base">An overview of campus reports, responders, and recent activity.</p>
                    </div>
                    <div class="flex items-center gap-3 rounded-xl border border-[#e8e4d7] bg-white/70 px-4 py-3">
                        <i class="fa-regular fa-calendar text-[#606993]" aria-hidden="true"></i>
                        <time datetime="{{ $incident['today']->toDateString() }}" class="text-sm font-semibold text-[#697087]">{{ $incident['today']->format('l, F j, Y') }}</time>
                    </div>
                </header>

                <section aria-label="Campus overview" class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <article class="relative overflow-hidden rounded-2xl border border-[#dce0ee] bg-white p-5 shadow-sm sm:p-6">
                        <div class="absolute inset-x-0 top-0 h-1 bg-[#606993]" aria-hidden="true"></div>
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-sm font-bold text-[#697087]">Total incidents</h2>
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#eef0f8] text-lg text-[#606993]"><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i></span>
                        </div>
                        <p class="mt-5 text-4xl font-extrabold tracking-tight text-[#252a3d]">{{ $incident['total'] }}</p>
                        <p class="mt-2 text-xs leading-5 text-[#8c93aa]">All campus reports on record</p>
                    </article>
                    <article class="relative overflow-hidden rounded-2xl border border-[#eadccf] bg-white p-5 shadow-sm sm:p-6">
                        <div class="absolute inset-x-0 top-0 h-1 bg-[#ed8c69]" aria-hidden="true"></div>
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-sm font-bold text-[#697087]">Active incidents</h2>
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#fff0e8] text-lg text-[#cb6e45]"><i class="fa-solid fa-flag" aria-hidden="true"></i></span>
                        </div>
                        <p class="mt-5 text-4xl font-extrabold tracking-tight text-[#252a3d]">{{ $incident['active'] }}</p>
                        <p class="mt-2 text-xs leading-5 text-[#8c93aa]">{{ $incident['statusCounts']['reported'] }} reported <span class="mx-1">&middot;</span> {{ $incident['statusCounts']['accepted'] }} accepted <span class="mx-1">&middot;</span> {{ $incident['statusCounts']['responding'] }} responding</p>
                    </article>
                    <article class="relative overflow-hidden rounded-2xl border border-[#d9e7d7] bg-white p-5 shadow-sm sm:p-6">
                        <div class="absolute inset-x-0 top-0 h-1 bg-[#78a37a]" aria-hidden="true"></div>
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-sm font-bold text-[#697087]">Resolved incidents</h2>
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#eaf3e9] text-lg text-[#587157]"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span>
                        </div>
                        <p class="mt-5 text-4xl font-extrabold tracking-tight text-[#252a3d]">{{ $incident['resolved'] }}</p>
                        <p class="mt-2 text-xs leading-5 text-[#8c93aa]"><span class="font-bold text-[#587157]">{{ $incident['resolvedPercentage'] }}%</span> of all reported incidents</p>
                    </article>
                    <article class="relative overflow-hidden rounded-2xl border border-[#e9dfc8] bg-white p-5 shadow-sm sm:p-6">
                        <div class="absolute inset-x-0 top-0 h-1 bg-[#e2b45b]" aria-hidden="true"></div>
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-sm font-bold text-[#697087]">Responders</h2>
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#fff6e3] text-lg text-[#ad7d24]"><i class="fa-solid fa-user-shield" aria-hidden="true"></i></span>
                        </div>
                        <p class="mt-5 text-4xl font-extrabold tracking-tight text-[#252a3d]">{{ $incident['responders'] }}</p>
                        <p class="mt-2 text-xs leading-5 text-[#8c93aa]">Registered campus responder accounts</p>
                    </article>
                </section>

                <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">
                    <section aria-labelledby="weekly-heading" class="min-w-0 rounded-[1.75rem] border border-[#e8e4d7] bg-white p-5 shadow-sm sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h2 id="weekly-heading" class="text-xl font-extrabold text-[#252a3d]">Reports in the last 7 days</h2>
                                <p class="mt-1 text-sm text-[#697087]">{{ $incident['startDate']->format('M j') }} &ndash; {{ $incident['today']->format('M j, Y') }}</p>
                            </div>
                            <span class="rounded-full bg-[#eef0f8] px-3 py-1.5 text-xs font-bold text-[#606993]">{{ $incident['weeklyTotal'] }} reports</span>
                        </div>
                        <figure class="mt-6">
                            <figcaption id="admin-chart-description" class="sr-only">
                                Daily incident reports over the last seven days.
                                @foreach ($incident['chartData']['labels'] as $index => $label)
                                    {{ $label }}: {{ $incident['chartData']['counts'][$index] }} reports.
                                @endforeach
                            </figcaption>
                            <div class="relative h-60 w-full sm:h-72">
                                <canvas id="admin-reports-chart" role="img" aria-label="Daily incident reports" aria-describedby="admin-chart-description"></canvas>
                            </div>
                            <p id="admin-chart-unavailable" class="mt-3 hidden text-sm text-[#697087]">The chart is unavailable. You can view the daily totals below.</p>
                            @if ($incident['weeklyTotal'] === 0)
                                <p class="mt-3 text-center text-sm text-[#697087]">No reports in the last seven days.</p>
                            @endif
                            <details class="mt-4 text-xs text-[#697087]">
                                <summary class="cursor-pointer font-semibold text-[#606993]">View daily totals</summary>
                                <dl class="mt-3 grid grid-cols-4 gap-3 sm:grid-cols-7">
                                    @foreach ($incident['chartData']['labels'] as $index => $label)
                                        <div>
                                            <dt>{{ $label }}</dt>
                                            <dd class="mt-1 font-bold text-[#252a3d]">{{ $incident['chartData']['counts'][$index] }}</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            </details>
                        </figure>
                        <script id="admin-chart-data" type="application/json">@json($incident['chartData'])</script>
                        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-[#ece9df] pt-4">
                            <p class="inline-flex items-center gap-2 text-xs text-[#697087]"><span class="h-2 w-2 rounded-full bg-[#606993]" aria-hidden="true"></span>New reports received each day</p>
                            <p class="text-xs font-semibold text-[#697087]">Daily average <span class="ml-1 font-extrabold text-[#252a3d]">{{ $incident['dailyAverage'] }}</span></p>
                        </div>
                    </section>

                    <section aria-labelledby="status-heading" class="rounded-[1.75rem] border border-[#e8e4d7] bg-white p-5 shadow-sm sm:p-6">
                        <h2 id="status-heading" class="text-xl font-extrabold text-[#252a3d]">Incident status</h2>
                        <p class="mt-1 text-sm text-[#697087]">Current status of all {{ $incident['total'] }} reports</p>
                        <dl class="mt-6 space-y-4">
                            @foreach ($incident['statusCounts'] as $status => $count)
                                @php
                                    $percentage = 0;

                                    if ($incident['total'] > 0){
                                        $percentage = round($count / $incident['total'] * 100, 2);
                                    }
                                @endphp
                                <div>
                                    <div class="mb-2 flex items-center justify-between text-sm">
                                        <dt class="text-[#697087]">{{ ucfirst($status) }}</dt>
                                        <dd class="font-bold text-[#252a3d]">{{ $count }}</dd>
                                    </div>
                                    <div aria-hidden="true" class="h-2 overflow-hidden rounded-full bg-[#f4f3ee]">
                                        <div style="width: {{ $percentage }}%; background-color: {{ $incident['statusColors'][$status] }}" class="h-full rounded-full"></div>
                                    </div>
                                </div>
                            @endforeach
                        </dl>
                    </section>

                    <section aria-labelledby="recent-incidents-heading" class="min-w-0 overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm xl:col-span-2">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#ece9df] px-5 py-5 sm:px-6">
                            <div><h2 id="recent-incidents-heading" class="text-xl font-extrabold text-[#252a3d]">Recent incidents</h2><p class="mt-1 text-sm text-[#697087]">The latest reports across campus</p></div>
                            <a href="/admin/all-incidents" class="inline-flex min-h-10 items-center gap-2 rounded-lg text-sm font-bold text-[#606993] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">View all incidents <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[760px] text-left text-sm">
                                <caption class="sr-only">Latest incident reports across campus</caption>
                                <thead class="bg-[#faf9f5] text-xs uppercase tracking-[0.12em] text-[#697087]">
                                    <tr><th scope="col" class="px-6 py-4 font-bold">Reference</th><th scope="col" class="px-6 py-4 font-bold">Incident type</th><th scope="col" class="px-6 py-4 font-bold">Location</th><th scope="col" class="px-6 py-4 font-bold">Status</th><th scope="col" class="px-6 py-4 text-right font-bold">Reported at</th></tr>
                                </thead>
                                <tbody class="divide-y divide-[#f0eee8]">
                                    @forelse ($incident['recentIncidents'] as $report)
                                        <tr class="transition hover:bg-[#fffaf4]">
                                            <td class="whitespace-nowrap px-6 py-4 font-bold text-[#606993]">
                                                <a href="{{ route('admin.incident-details', $report->id) }}" class="hover:underline">{{ $report->reference_code }}</a>
                                            </td>
                                            <td class="px-6 py-4 font-semibold text-[#252a3d]">{{ $report->incidentType?->name ?? 'Unknown incident type' }}</td>
                                            <td class="px-6 py-4 text-[#697087]">{{ $report->location?->name ?? 'Pinned location' }}</td>
                                            <td class="px-6 py-4">
                                                <span class="inline-flex rounded-full bg-[#eef0f8] px-3 py-1 text-xs font-bold capitalize text-[#606993]">{{ $report->latestStatusLogs?->status ?? 'Not recorded' }}</span>
                                            </td>
                                            <td class="whitespace-nowrap px-6 py-4 text-right text-[#697087]">{{ $report->created_at->copy()->timezone('Asia/Manila')->format('M j, g:i A') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="px-6 py-10 text-center text-[#697087]">No incidents reported yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <section aria-labelledby="activity-heading" class="min-w-0 overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#ece9df] px-5 py-5 sm:px-6">
                            <h2 id="activity-heading" class="text-xl font-extrabold text-[#252a3d]">Recent activity</h2>
                            <a href="/admin/activity-logs" class="inline-flex min-h-10 items-center gap-2 text-sm font-bold text-[#606993] hover:underline">View logs <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                        </div>
                        <ol class="divide-y divide-[#f0eee8] px-5 sm:px-6">
                            @forelse ($incident['recentActivities'] as $activity)
                                <li class="flex items-start gap-3 py-5">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-sm text-[#606993]">
                                        <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-bold text-[#252a3d]">{{ $activity->action }}</p>
                                        <p class="mt-1 break-words text-xs leading-5 text-[#697087]">{{ $activity->description }}</p>
                                        <p class="mt-1 text-xs text-[#697087]">
                                            @if ($activity->user)
                                                {{ $activity->user->first_name }} {{ $activity->user->last_name }}
                                            @else
                                                Unknown actor
                                            @endif
                                        </p>
                                        <time datetime="{{ $activity->created_at->toIso8601String() }}" class="mt-2 block text-xs font-semibold text-[#8c93aa]">{{ $activity->created_at->copy()->timezone('Asia/Manila')->format('M j, Y, g:i A') }}</time>
                                    </div>
                                </li>
                            @empty
                                <li class="py-8 text-center text-sm text-[#697087]">No activity recorded yet.</li>
                            @endforelse
                        </ol>
                    </section>

                    <section aria-labelledby="manage-heading" class="rounded-[1.75rem] border border-[#dce0ee] bg-[#eef0f8] p-5 sm:p-6">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-lg text-[#606993]"><i class="fa-solid fa-sliders" aria-hidden="true"></i></span>
                        <h2 id="manage-heading" class="mt-4 text-xl font-extrabold text-[#252a3d]">Manage your workspace</h2>
                        <p class="mt-2 text-sm leading-6 text-[#697087]">Keep your campus team and report information up to date.</p>
                        <div class="mt-5 space-y-3">
                            <a href="/admin/users" class="flex min-h-12 items-center justify-between gap-3 rounded-xl border border-[#dce0ee] bg-white px-4 py-3 text-sm font-bold text-[#606993] transition hover:border-[#606993] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><span class="flex items-center gap-3"><i class="fa-solid fa-user-shield w-4 text-center" aria-hidden="true"></i>Responders</span><i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                            <a href="/admin/incident-types" class="flex min-h-12 items-center justify-between gap-3 rounded-xl border border-[#dce0ee] bg-white px-4 py-3 text-sm font-bold text-[#606993] transition hover:border-[#606993] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><span class="flex items-center gap-3"><i class="fa-solid fa-list-check w-4 text-center" aria-hidden="true"></i>Incident types</span><span class="text-xs font-semibold text-[#8c93aa]">{{ $incident['typeCount'] }} types <i class="fa-solid fa-arrow-right ml-2" aria-hidden="true"></i></span></a>
                            <a href="/admin/locations" class="flex min-h-12 items-center justify-between gap-3 rounded-xl border border-[#dce0ee] bg-white px-4 py-3 text-sm font-bold text-[#606993] transition hover:border-[#606993] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><span class="flex items-center gap-3"><i class="fa-solid fa-location-dot w-4 text-center" aria-hidden="true"></i>Locations</span><span class="text-xs font-semibold text-[#8c93aa]">{{ $incident['locationCount'] }} locations <i class="fa-solid fa-arrow-right ml-2" aria-hidden="true"></i></span></a>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>
</x-layout>
