<x-layout>
    <main class="relative min-h-screen overflow-hidden bg-[#f8f4e3] py-6 sm:py-10" id="tracking-page">
        <div class="pointer-events-none absolute inset-0 opacity-[0.32]" style="background-image: linear-gradient(#60699318 1px, transparent 1px), linear-gradient(90deg, #60699318 1px, transparent 1px); background-size: 48px 48px;"></div>
        <div class="pointer-events-none absolute -right-28 top-24 h-72 w-72 rounded-full bg-[#e3d8b8] opacity-70 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 -left-20 h-64 w-64 rounded-full bg-[#d9def2]/60 blur-3xl"></div>

        <div class="relative z-10 mx-auto w-full max-w-4xl px-5 sm:px-8">
            <header class="flex items-center justify-between gap-4">
                <a href="/" class="inline-flex items-center gap-3 text-xl font-bold text-[#606993]">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl shadow-md">
                        <img src="images/campusAlert.png" alt="CampusAlert logo" class="h-full w-full object-contain">
                    </span>
                    CampusAlert
                </a>
                <span class="hidden rounded-full border border-[#606993]/15 bg-white/60 px-4 py-2 text-xs font-semibold uppercase tracking-[0.12em] text-[#606993] sm:inline-flex">Incident tracking</span>
            </header>

            <section class="mt-10 rounded-[1.5rem] border border-[#606993]/15 bg-white/75 p-6 shadow-[0_18px_45px_rgba(55,65,110,0.08)] backdrop-blur-sm sm:mt-14 sm:p-9">
                
                <input type="hidden" id="tracking-latitude" value="{{ $incident->latitude }}">
                <input type="hidden" id="tracking-longitude" value="{{ $incident->longitude }}">

                <div class="flex flex-col gap-6 border-b border-[#dfe2eb] pb-7 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.16em] text-[#606993]">Incident {{ $incident->reference_code }}</p>
                        <h1 class="mt-3 text-3xl font-bold tracking-tight text-[#252a3d] sm:text-4xl">{{ $incident->incidentType->name }}</h1>
                        <p class="mt-2 flex items-center gap-2 text-base text-[#697087]"><i class="fa-solid fa-location-dot text-[#606993]" aria-hidden="true"></i>{{ $incident->location->name ?? 'Unknown Location' }}@if(!$incident->location)<button id="view-map" type="button" aria-haspopup="dialog" aria-controls="incident-map" class="text-blue-500 cursor-pointer hover:underline">View on Map</button>@endif</p>
                    </div>
                    <div class="w-full rounded-2xl border border-[#606993]/15 bg-[#eef0f8]/70 px-5 py-4 sm:w-auto sm:min-w-44">
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#697087]">Current Status</p>
                        <p class="mt-1.5 flex items-center gap-2 font-bold text-[#606993]"><span class="h-2.5 w-2.5 rounded-full bg-[#606993]"></span>{{ $incident->statusLogs->last()->status }}</p>
                    </div>
                </div>

                <dl class="grid gap-4 py-7 text-sm sm:grid-cols-3 sm:gap-5">
                    <div class="rounded-xl bg-[#f8f4e3]/75 p-4">
                        <dt class="font-semibold text-[#697087]">Reported at</dt>
                        <dd class="mt-1 text-base font-bold text-[#252a3d]">{{ $incident->created_at->format('g:i A') }}</dd>
                    </div>
                    <div class="rounded-xl bg-[#f8f4e3]/75 p-4">
                        <dt class="font-semibold text-[#697087]">Location</dt>
                        <dd class="mt-1 text-base font-bold text-[#252a3d]">{{ $incident->location->name ?? 'Unknown Location' }}</dd>
                    </div>
                    <div class="rounded-xl bg-[#f8f4e3]/75 p-4">
                        <dt class="font-semibold text-[#697087]">Reference</dt>
                        <dd class="mt-1 text-base font-bold text-[#252a3d]">{{ $incident->reference_code }}</dd>
                    </div>
                </dl>

                <div class="border-t border-[#dfe2eb] pt-7">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold uppercase tracking-[0.16em] text-[#606993]">Status timeline</p>
                            <h2 class="mt-2 text-xl font-bold text-[#252a3d]">Your incident is being handled.</h2>
                        </div>
                        <i class="fa-solid fa-route hidden text-2xl text-[#606993]/45 sm:block" aria-hidden="true"></i>
                    </div>

                    <ol class="mt-7">
                        @if($incident->statusLogs->last()->status == 'reported' || $incident->statusLogs->last()->status == 'accepted' || $incident->statusLogs->last()->status == 'responding' || $incident->statusLogs->last()->status == 'resolved'):
                        <li class="relative flex gap-4 pb-7">
                            <span class="absolute bottom-0 left-4 top-9 border-l border-dashed border-[#606993]/25"></span>
                            <span class="relative z-10 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#d96c5f]/15 text-xs text-[#c85c50]"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                            <div class="min-w-0 pb-0.5"><div class="flex flex-wrap items-baseline gap-x-3 gap-y-1"><h3 class="font-bold text-[#252a3d]">Reported</h3><time class="text-sm font-medium text-[#c85c50]">{{ $incident->statusLogs->last()->created_at->format('g:i A') }}</time></div><p class="mt-1 text-sm leading-6 text-[#697087]">Your report was received.</p></div>
                        </li>
                        @endif
                        @if ($incident->statusLogs->last()->status == 'accepted' || $incident->statusLogs->last()->status == 'responding' || $incident->statusLogs->last()->status == 'resolved'):
                        <li class="relative flex gap-4 pb-7">
                            <span class="absolute bottom-0 left-4 top-9 border-l border-dashed border-[#606993]/25"></span>
                            <span class="relative z-10 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#e6a34a]/20 text-xs text-[#b77518]"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                            <div class="min-w-0 pb-0.5"><div class="flex flex-wrap items-baseline gap-x-3 gap-y-1"><h3 class="font-bold text-[#252a3d]">Accepted</h3><time class="text-sm font-medium text-[#b77518]">10:44 AM</time></div><p class="mt-1 text-sm leading-6 text-[#697087]">A campus responder accepted the incident.</p></div>
                        </li>
                        @endif
                        @if ($incident->statusLogs->last()->status == 'responding' || $incident->statusLogs->last()->status == 'resolved'):
                        <li class="relative flex gap-4 pb-7">
                            <span class="absolute bottom-0 left-4 top-9 border-l border-dashed border-[#606993]/25"></span>
                            <span class="relative z-10 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#606993]/12 text-xs text-[#606993]"><i class="fa-solid fa-person-walking" aria-hidden="true"></i></span>
                            <div class="min-w-0 pb-0.5"><div class="flex flex-wrap items-baseline gap-x-3 gap-y-1"><h3 class="font-bold text-[#252a3d]">Responding</h3><time class="text-sm font-medium text-[#606993]">10:46 AM</time></div><p class="mt-1 text-sm leading-6 text-[#697087]">Help is currently responding.</p></div>
                        </li>
                        @endif
                        @if($incident->statusLogs->last()->status == 'resolved'):
                        <li class="flex gap-4">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[#637d62]/30 bg-[#637d62]/10 text-xs text-[#587157]"><i class="fa-regular fa-circle" aria-hidden="true"></i></span>
                            <div class="min-w-0"><div class="flex flex-wrap items-baseline gap-x-3 gap-y-1"><h3 class="font-bold text-[#252a3d]">Resolved</h3><span class="text-sm font-medium text-[#587157]">Waiting</span></div><p class="mt-1 text-sm leading-6 text-[#697087]">This incident will be marked resolved once it has been handled.</p></div>
                        </li>
                        @endif
                    </ol>
                </div>
            </section>

            <a href="/" class="mt-7 inline-flex items-center gap-2 text-sm font-semibold text-[#606993] transition hover:text-[#444c78] hover:underline"><i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>Back to CampusAlert</a>
        </div>
    </main>
    <div id="incident-map" role="dialog" aria-modal="true" aria-labelledby="tracking-map-heading" class="fixed hidden inset-0 z-50 flex items-center justify-center bg-[#252a3d]/60 p-4 sm:p-6">
        <div class="flex max-h-[calc(100dvh-3rem)] w-full max-w-4xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#dfe2eb] px-4 py-3 sm:px-6">
                <h2 id="tracking-map-heading" class="font-bold text-[#252a3d]">Incident location</h2>
                <button id="tracking-map-back" type="button" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-[#eef0f8] px-4 py-2 text-sm font-bold text-[#606993] transition hover:bg-[#e1e5f2] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                    <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i> Back to tracking
                </button>
            </div>
            <div id="map" class="h-[70dvh] max-h-[640px] min-h-0 w-full"></div>
        </div>
    </div>
</x-layout>
