<x-layout>
    @php
        $latestStatus = $incident->latestStatusLogs;
        $latitude = $incident->latitude ?? $incident->location?->latitude;
        $longitude = $incident->longitude ?? $incident->location?->longitude;

        if ($latestStatus->status === 'resolved') {
            $statusColor = 'bg-[#eaf5ee] text-[#397653]';
            $statusIcon = 'fa-circle-check';
        } elseif ($latestStatus->status === 'cancelled') {
            $statusColor = 'bg-[#fff0e8] text-[#b45f39]';
            $statusIcon = 'fa-circle-xmark';
        } else {
            $statusColor = 'bg-[#fceced] text-[#b14c56]';
            $statusIcon = 'fa-ban';
        }
    @endphp

    <div class="flex h-screen overflow-hidden">
        <x-responder-sidebar />

        <main class="ml-20 h-screen min-w-0 flex-1 overflow-y-auto bg-[#F8F4E3] md:ml-72">
            <div class="mx-auto max-w-[1500px] px-4 py-6 sm:px-8 lg:px-10 lg:py-9">
                <a href="{{ route('responder.incident-history') }}" class="inline-flex min-h-10 items-center gap-2 rounded-lg text-sm font-semibold text-[#606993] transition hover:text-[#252a3d] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#606993]">
                    <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>
                    Back to incident history
                </a>

                <header class="mb-7 mt-4 flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#606993]">Responder workspace</p>
                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#252a3d] sm:text-4xl">Incident history details<span class="text-[#ed8c69]">.</span></h1>
                        <p class="mt-2 text-sm leading-6 text-[#697087]">Review the report and its recorded response history.</p>
                    </div>
                    <div class="rounded-2xl border border-[#e8e4d7] bg-white/70 px-4 py-3">
                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#697087]">Incident reference</p>
                        <p class="mt-1 text-sm font-extrabold tracking-wide text-[#252a3d]">{{ $incident->reference_code }}</p>
                    </div>
                </header>

                <div class="grid items-start gap-5 lg:gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">
                    <section aria-labelledby="overview-heading" class="min-w-0 overflow-hidden rounded-3xl border border-[#e8e4d7] bg-white shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#ece9df] p-5 sm:p-6">
                            <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#fff0e8] text-xl text-[#cb6e45]">
                                    <i class="fa-solid fa-file-circle-check" aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-[#697087]">Incident overview</p>
                                    <h2 id="overview-heading" class="mt-1 text-lg font-extrabold leading-tight text-[#252a3d] sm:text-xl">{{ $incident->incidentType?->name ?? 'Unknown incident type' }}</h2>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-bold {{ $statusColor }}">
                                <i class="fa-solid {{ $statusIcon }}" aria-hidden="true"></i>
                                {{ ucfirst($latestStatus->status) }}
                            </span>
                        </div>
                        <div class="p-5 sm:p-6">
                            <dl class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <dt class="text-xs font-bold uppercase tracking-[0.1em] text-[#697087]">Location</dt>
                                    <dd class="mt-2 flex items-start gap-2 text-sm font-semibold leading-6 text-[#252a3d]">
                                        <i class="fa-solid fa-location-dot mt-1 text-[#606993]" aria-hidden="true"></i>
                                        {{ $incident->location?->name ?? 'Pinned location' }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-bold uppercase tracking-[0.1em] text-[#697087]">Reported at</dt>
                                    <dd class="mt-2 text-sm font-semibold leading-6 text-[#252a3d]">{{ $incident->created_at->copy()->setTimezone('Asia/Manila')->format('M j, Y · g:i A') }}</dd>
                                </div>
                            </dl>
                            <div class="mt-6 border-t border-[#ece9df] pt-5">
                                <h3 class="text-base font-bold text-[#252a3d]">Incident description</h3>
                                <p class="mt-3 whitespace-pre-line break-words text-sm leading-7 text-[#697087]">{{ $incident->description ?? 'No description provided.' }}</p>
                            </div>
                            <div class="mt-6 border-t border-[#ece9df] pt-5">
                                <h3 class="text-base font-bold text-[#252a3d]">Incident location</h3>
                                @if ($latitude !== null && $longitude !== null)
                                    <input type="hidden" id="history-latitude" value="{{ $latitude }}">
                                    <input type="hidden" id="history-longitude" value="{{ $longitude }}">
                                    <div id="incident_history_map" aria-label="Map of the incident location" class="relative z-0 mt-4 h-80 w-full overflow-hidden rounded-2xl border border-[#e8e4d7] sm:h-96"></div>
                                @else
                                    <div class="mt-4 rounded-2xl bg-[#faf9f5] p-6 text-center text-sm text-[#697087]">
                                        <i class="fa-solid fa-map-location-dot mb-3 block text-2xl text-[#8c93a8]" aria-hidden="true"></i>
                                        No map coordinates recorded for this incident.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </section>

                    <div class="space-y-5 lg:space-y-6">
                        <section aria-labelledby="outcome-heading" class="overflow-hidden rounded-3xl border border-[#dce0ee] bg-white shadow-sm">
                            <div class="border-b border-[#e3e6f0] bg-[#eef0f8] p-5 sm:p-6">
                                <h2 id="outcome-heading" class="flex items-center gap-2 text-lg font-extrabold text-[#252a3d]">
                                    <i class="fa-solid fa-clipboard-check text-sm text-[#606993]" aria-hidden="true"></i>
                                    Incident outcome
                                </h2>
                                <p class="mt-2 text-sm leading-6 text-[#697087]">This incident is closed. Its recorded details are shown below.</p>
                            </div>
                            <dl class="space-y-5 p-5 sm:p-6">
                                <div>
                                    <dt class="text-xs font-bold uppercase tracking-[0.1em] text-[#697087]">Final status</dt>
                                    <dd class="mt-2"><span class="inline-flex rounded-full px-3 py-1.5 text-xs font-bold {{ $statusColor }}">{{ ucfirst($latestStatus->status) }}</span></dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-bold uppercase tracking-[0.1em] text-[#697087]">Closed at</dt>
                                    <dd class="mt-2 text-sm font-semibold text-[#252a3d]">{{ $latestStatus->created_at->copy()->setTimezone('Asia/Manila')->format('M j, Y · g:i A') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-bold uppercase tracking-[0.1em] text-[#697087]">Closed by</dt>
                                    <dd class="mt-2 break-words text-sm font-semibold text-[#252a3d]">{{ $latestStatus->user ? trim($latestStatus->user->first_name . ' ' . $latestStatus->user->last_name) : 'Not recorded' }}</dd>
                                </div>
                            </dl>
                        </section>

                        <section aria-labelledby="reporter-heading" class="rounded-3xl border border-[#e8e4d7] bg-white p-5 shadow-sm sm:p-6">
                            <h2 id="reporter-heading" class="text-lg font-extrabold text-[#252a3d]">Reporter details</h2>
                            <div class="mt-5 flex items-center gap-3">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-[#606993]"><i class="fa-solid fa-user" aria-hidden="true"></i></span>
                                <div class="min-w-0">
                                    <p class="break-words text-sm font-bold text-[#252a3d]">{{ trim(($incident->reporter?->first_name ?? '') . ' ' . ($incident->reporter?->last_name ?? '')) ?: 'Unknown' }}</p>
                                    <p class="mt-1 text-xs text-[#697087]">{{ ucfirst(trim($incident->reporter?->reporter_type ?? '') ?: 'Unknown') }}</p>
                                </div>
                            </div>
                            <dl class="mt-5 border-t border-[#ece9df] pt-4 text-sm">
                                <div class="flex flex-wrap items-baseline justify-between gap-2">
                                    <dt class="text-[#697087]">Contact number</dt>
                                    <dd class="break-words font-semibold text-[#252a3d]">{{ trim($incident->reporter?->contact_number ?? '') ?: 'Unknown' }}</dd>
                                </div>
                            </dl>
                        </section>
                    </div>

                    <section aria-labelledby="attachment-heading" class="min-w-0 rounded-3xl border border-[#e8e4d7] bg-white p-5 shadow-sm sm:p-6 xl:col-span-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 id="attachment-heading" class="text-lg font-extrabold text-[#252a3d]">Incident photo</h2>
                            <span class="text-xs font-medium text-[#697087]">Reporter attachment</span>
                        </div>
                        @if ($incident->image_path)
                            <a href="{{ asset('storage/' . $incident->image_path) }}" target="_blank" rel="noopener noreferrer" class="mt-4 block rounded-2xl focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#606993]">
                                <img src="{{ asset('storage/' . $incident->image_path) }}" alt="Photo attached to incident {{ $incident->reference_code }}" loading="lazy" class="max-h-96 w-full rounded-2xl border border-[#e8e4d7] bg-[#faf9f5] object-contain">
                                <span class="mt-3 inline-flex items-center gap-2 text-xs font-bold text-[#606993]">Open full photo <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></span>
                            </a>
                        @else
                            <div class="mt-4 flex min-h-44 flex-col items-center justify-center rounded-2xl border border-dashed border-[#dfe2eb] bg-[#faf9f5] px-5 py-7 text-center">
                                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#efede5] text-xl text-[#8c93a8]"><i class="fa-regular fa-image" aria-hidden="true"></i></span>
                                <p class="mt-3 text-sm font-semibold text-[#252a3d]">No photo attached</p>
                                <p class="mt-1 text-xs leading-5 text-[#697087]">The reporter submitted a description only.</p>
                            </div>
                        @endif
                    </section>

                    <section aria-labelledby="timeline-heading" class="min-w-0 rounded-3xl border border-[#e8e4d7] bg-white p-5 shadow-sm sm:p-6 xl:col-span-2">
                        <h2 id="timeline-heading" class="text-lg font-extrabold text-[#252a3d]">Response timeline</h2>
                        <p class="mt-1 text-sm text-[#697087]">Status changes recorded for this incident, from first to last.</p>
                        <ol class="mt-6 grid gap-4 sm:grid-cols-2 2xl:grid-cols-4">
                            @foreach ($incident->statusLogs as $log)
                                <li class="flex items-start gap-3 rounded-2xl border border-[#ece9df] bg-[#faf9f5] p-4">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-sm text-[#606993]"><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i></span>
                                    <div class="min-w-0">
                                        <h3 class="text-sm font-bold text-[#252a3d]">{{ ucfirst($log->status) }}</h3>
                                        <p class="mt-1 break-words text-xs leading-5 text-[#697087]">{{ $log->user ? trim($log->user->first_name . ' ' . $log->user->last_name) : ($log->status === 'reported' ? 'Report received' : 'Responder not recorded') }}</p>
                                        <time datetime="{{ $log->created_at->toIso8601String() }}" class="mt-2 block text-xs font-bold leading-5 text-[#606993]">{{ $log->created_at->copy()->setTimezone('Asia/Manila')->format('M j, Y · g:i A') }}</time>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </section>
                </div>
            </div>
        </main>
    </div>
</x-layout>
