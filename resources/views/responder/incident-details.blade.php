<x-layout>
    @php
        $latestStatus = $incident->latestStatusLogs;
        $status = $latestStatus?->status;
        $latitude = $incident->latitude ?? $incident->location?->latitude;
        $longitude = $incident->longitude ?? $incident->location?->longitude;
    @endphp
    <div class="flex h-screen overflow-hidden">
        <x-responder-sidebar />

        <main class="ml-20 h-screen min-w-0 flex-1 overflow-y-auto bg-[#F8F4E3] md:ml-72">
            <div class="mx-auto max-w-[1500px] px-4 py-6 sm:px-8 lg:px-10 lg:py-9">
                <a href="/responder/active-incidents" class="inline-flex min-h-10 items-center gap-2 rounded-lg text-sm font-semibold text-[#606993] transition hover:text-[#252a3d] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#606993]">
                    <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>
                    Back to active incidents
                </a>

                <header class="mb-7 mt-4 flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#606993]">Responder workspace</p>
                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#252a3d] sm:text-4xl">Incident details<span class="text-[#ed8c69]">.</span></h1>
                        <p class="mt-2 text-sm leading-6 text-[#697087]">Review the report and coordinate your response.</p>
                    </div>
                    <div class="rounded-2xl border border-[#e8e4d7] bg-white/70 px-4 py-3">
                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#697087]">Incident reference</p>
                        <p class="mt-1 text-sm font-extrabold tracking-wide text-[#252a3d]">{{ $incident->reference_code }}</p>
                    </div>
                </header>

                <div class="grid items-start gap-5 lg:gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">
                    <section aria-labelledby="overview-heading" class="min-w-0 overflow-hidden rounded-3xl border border-[#e8e4d7] bg-white shadow-sm xl:col-start-1 xl:row-start-1">
                        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#ece9df] p-5 sm:p-6">
                            <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#fff0e8] text-xl text-[#cb6e45]">
                                    <i class="fa-solid fa-kit-medical" aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-[#697087]">Incident overview</p>
                                    <h2 id="overview-heading" class="mt-1 text-lg font-extrabold leading-tight text-[#252a3d] sm:text-xl">{{ $incident->incidentType?->name ?? 'Unknown incident type' }}</h2>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-2 rounded-full bg-[#fff0e8] px-3 py-1.5 text-xs font-bold text-[#b45f39]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#cb6e45]" aria-hidden="true"></span>
                                {{ ucfirst($status ?? 'No status recorded') }}
                            </span>
                        </div>
                        <div class="p-5 sm:p-6">
                            <dl class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <dt class="text-xs font-bold uppercase tracking-[0.1em] text-[#697087]">Location</dt>
                                    <dd class="mt-2 flex items-start gap-2 text-sm font-semibold leading-6 text-[#252a3d]">
                                        <i class="fa-solid fa-location-dot mt-1 text-[#606993]" aria-hidden="true"></i>
                                        {{ $incident->location->name ?? 'No location provided' }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-bold uppercase tracking-[0.1em] text-[#697087]">Reported at</dt>
                                    <dd class="mt-2 text-sm font-semibold leading-6 text-[#252a3d]">{{ $incident->created_at->copy()->setTimezone('Asia/Manila')->format('M j, Y · g:i A') }}</dd>
                                </div>
                            </dl>

                            <div class="mt-6 border-t border-[#ece9df] pt-5">
                                <h3 class="text-base font-bold text-[#252a3d]">Incident description</h3>
                                <p class="mt-3 text-sm leading-7 text-[#697087]">{{ $incident->description ?? 'No description provided' }}</p>
                            </div>

                            <div class="mt-5 flex items-start gap-3 rounded-xl bg-[#faf9f5] p-4">
                                <i class="fa-solid fa-map-pin mt-1 text-sm text-[#ad7d24]" aria-hidden="true"></i>
                                <div class="w-full">
                                    <p class="text-xs font-bold text-[#252a3d]">Location landmark</p>
                                    @if ($latitude !== null && $longitude !== null)
                                        <input type="hidden" value="{{ $latitude }}" id="incident-detail-latitude">
                                        <input type="hidden" value="{{ $longitude }}" id="incident-detail-longitude">
                                        <div class="relative z-0 mt-3 h-80 overflow-hidden rounded-xl" id="incident_detail_map" aria-label="Incident location map"></div>
                                    @else
                                        <p class="mt-3 text-sm text-[#697087]">No map coordinates recorded.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </section>

                    <section aria-labelledby="actions-heading" class="overflow-hidden rounded-3xl border border-[#dce0ee] bg-white shadow-sm xl:col-start-2 xl:row-start-1">
                        <div class="border-b border-[#e3e6f0] bg-[#eef0f8] p-5 sm:p-6">
                            <div class="flex items-center gap-2 text-[#606993]">
                                <i class="fa-solid fa-shield-halved text-sm" aria-hidden="true"></i>
                                <h2 id="actions-heading" class="text-lg font-extrabold text-[#252a3d]">Response actions</h2>
                            </div>
                            <p class="mt-2 text-sm leading-6 text-[#697087]">{{ $status === 'reported' ? 'Accept this incident to begin your response.' : 'Continue the response using the next available action.' }}</p>
                        </div>
                        <form id="incident-response-form" action="{{ route('responder.incident-status', ['id' => $incident->id]) }}" method="POST" class="space-y-3 p-5 sm:p-6">
                            @csrf
                            @method('PATCH')
                            @if ($status === 'reported')
                            <button type="submit" name="status" value="accepted" class="flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#606993] px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#4d567f] disabled:opacity-50 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#606993]">
                                <i class="fa-solid fa-user-check" aria-hidden="true"></i>
                                Accept incident
                            </button>
                            <button type="submit" name="status" value="invalid" class="flex min-h-12 w-full items-center justify-center gap-2 rounded-xl border border-red-500 bg-[#f8f9fc] px-4 py-3 text-sm font-semibold text-red-500 disabled:opacity-50">
                                <i class="fa-solid fa-ban text-red-500" aria-hidden="true"></i>
                                Mark as Invalid
                            </button>
                            <button type="submit" name="status" value="cancelled" class="flex min-h-12 w-full items-center justify-center gap-2 rounded-xl border border-orange-500 bg-[#f8f9fc] px-4 py-3 text-sm font-semibold text-orange-500 disabled:opacity-50">
                                <i class="fa-solid fa-circle-xmark text-orange-500" aria-hidden="true"></i>
                                Cancel incident
                            </button>
                            @elseif (in_array($status, ['accepted', 'responding']) && $latestStatus->user_id == auth()->id())
                                @if ($status === 'accepted')
                                    <button type="submit" name="status" value="responding" class="flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#606993] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#4d567f] disabled:opacity-50"><i class="fa-solid fa-person-running" aria-hidden="true"></i> Responding</button>
                                @else
                                    <button type="submit" name="status" value="resolved" class="flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#397653] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#2d6043] disabled:opacity-50"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Mark as resolved</button>
                                @endif
                            @elseif (in_array($status, ['accepted', 'responding']))
                                <p class="text-sm leading-6 text-[#697087]">Another responder is handling this incident.</p>
                            @else
                                <p class="text-sm leading-6 text-[#697087]">No response actions are available.</p>
                            @endif
                        </form>
                    </section>

                    <section aria-labelledby="attachment-heading" class="min-w-0 rounded-3xl border border-[#e8e4d7] bg-white p-5 shadow-sm sm:p-6 xl:col-start-1 xl:row-start-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 id="attachment-heading" class="text-lg font-extrabold text-[#252a3d]">Incident photo</h2>
                            <span class="text-xs font-medium text-[#697087]">Reporter attachment</span>
                        </div>
                        @if ($incident->image_path)
                            <a href="{{ asset('storage/' . $incident->image_path) }}" target="_blank" rel="noopener noreferrer" class="mt-4 block">
                                <img src="{{ asset('storage/' . $incident->image_path) }}" alt="Photo attached to incident {{ $incident->reference_code }}" class="max-h-96 w-full rounded-2xl bg-[#faf9f5] object-contain">
                                <span class="mt-3 block text-xs font-bold text-[#606993]">Open full photo</span>
                            </a>
                        @else
                        <div class="mt-4 flex min-h-44 flex-col items-center justify-center rounded-2xl border border-dashed border-[#dfe2eb] bg-[#faf9f5] px-5 py-7 text-center">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#efede5] text-xl text-[#8c93a8]">
                                <i class="fa-regular fa-image" aria-hidden="true"></i>
                            </span>
                            <p class="mt-3 text-sm font-semibold text-[#252a3d]">No photo attached</p>
                            <p class="mt-1 text-xs leading-5 text-[#697087]">The reporter submitted a description only.</p>
                        </div>
                        @endif
                    </section>
                    

                    <section aria-labelledby="reporter-heading" class="rounded-3xl border border-[#e8e4d7] bg-white p-5 shadow-sm sm:p-6 xl:col-start-2 xl:row-start-2">
                        <h2 id="reporter-heading" class="text-lg font-extrabold text-[#252a3d]">Reporter details</h2>
                        <div class="mt-5 flex items-center gap-3">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-sm font-bold text-[#606993]"><i class="fa-solid fa-user" aria-hidden="true"></i></span>
                            <div class="min-w-0">
                                <p class="break-words text-sm font-bold text-[#252a3d]">{{ trim(($incident->reporter?->first_name ?? '') . ' ' . ($incident->reporter?->last_name ?? '')) ?: 'Unknown' }}</p>
                                <p class="mt-1 text-xs text-[#697087]">{{ ucfirst(trim($incident->reporter?->reporter_type ?? '') ?: 'Unknown') }}</p>
                            </div>
                        </div>
                        <dl class="mt-5 space-y-3 border-t border-[#ece9df] pt-4 text-sm">
                            <div class="flex flex-wrap items-baseline justify-between gap-2">
                                <dt class="text-[#697087]">Contact number</dt>
                                <dd class="font-semibold text-[#252a3d]">{{ trim($incident->reporter?->contact_number ?? '') ?: 'Unknown' }}</dd>
                            </div>
                        </dl>
                    </section>

                    <section aria-labelledby="timeline-heading" class="min-w-0 rounded-3xl border border-[#e8e4d7] bg-white p-5 shadow-sm sm:p-6 xl:col-span-2 xl:row-start-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h2 id="timeline-heading" class="text-lg font-extrabold text-[#252a3d]">Response timeline</h2>
                                <p class="mt-1 text-sm text-[#697087]">Follow the progress of this incident.</p>
                            </div>
                            <span class="rounded-full bg-[#faf9f5] px-3 py-1.5 text-xs font-semibold text-[#697087]">{{ $incident->created_at->copy()->setTimezone('Asia/Manila')->format('M j, Y') }}</span>
                        </div>
                        <ol class="mt-6 grid gap-5 sm:grid-cols-2 2xl:grid-cols-4">
                            @forelse ($incident->statusLogs as $log)
                            <li class="flex items-start gap-3 rounded-2xl border border-[#ece9df] bg-[#faf9f5] p-4">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#eef0f8] text-sm text-[#606993]"><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i></span>
                                <div>
                                    <h3 class="text-sm font-bold text-[#252a3d]">{{ ucfirst($log->status) }}</h3>
                                    <p class="mt-1 break-words text-xs leading-5 text-[#697087]">{{ $log->user ? trim($log->user->first_name . ' ' . $log->user->last_name) : ($log->status === 'reported' ? 'Report received' : 'Responder not recorded') }}</p>
                                    <time datetime="{{ $log->created_at->toIso8601String() }}" class="mt-2 block text-xs font-bold text-[#606993]">{{ $log->created_at->copy()->setTimezone('Asia/Manila')->format('M j, Y · g:i A') }}</time>
                                </div>
                            </li>
                            @empty
                                <li class="text-sm text-[#697087]">No status changes recorded.</li>
                            @endforelse
                        </ol>
                    </section>
                </div>
            </div>
        </main>
    </div>
</x-layout>
