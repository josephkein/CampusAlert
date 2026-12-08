<x-layout>
    <main id="home" class="min-h-screen overflow-hidden bg-[#F8F4E3]">
        <nav class="relative z-10 mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-6 py-5 sm:px-10 lg:px-16" aria-label="Main navigation">
            <a href="#home" class="inline-flex items-center gap-3 text-xl font-extrabold tracking-tight text-[#252a3d]">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl shadow-md"><img src="/images/campusAlert.png" alt="" class="h-full w-full object-contain"></span>
                CampusAlert<span class="text-[#ed8c69]">.</span>
            </a>
            <div class="hidden items-center gap-7 text-sm font-bold text-[#697087] lg:flex">
                <a href="#how-it-works" class="transition hover:text-[#606993]">How it works</a>
                <a href="#incident-types" class="transition hover:text-[#606993]">What you can report</a>
                <button type="button" data-track-modal-open class="transition hover:text-[#606993]">Track a report</button>
            </div>
            <a href="/login" class="inline-flex items-center gap-2 rounded-xl border border-[#606993]/20 bg-white px-4 py-2.5 text-sm font-bold text-[#606993] shadow-sm transition hover:-translate-y-0.5 hover:border-[#606993]/50 hover:shadow-md"><span class="hidden sm:inline">Responder login</span><span class="sm:hidden">Login</span><i class="fa-solid fa-arrow-right-to-bracket text-xs" aria-hidden="true"></i></a>
        </nav>

        <section class="relative mx-auto grid w-full max-w-7xl items-center gap-10 px-6 pb-16 pt-8 sm:px-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-12 lg:px-16 lg:pb-24 lg:pt-12">
            <div class="relative z-10 max-w-2xl">
                <h1 class="mt-7 text-5xl font-extrabold leading-[1.06] tracking-tight text-[#252a3d] sm:text-6xl xl:text-7xl">When something happens, <span class="text-[#606993]">help starts here<span class="text-[#ed8c69]">.</span></span></h1>
                <p class="mt-7 max-w-xl text-lg leading-8 text-[#697087]">Report a campus incident in minutes. Give responders the details they need, then follow your report as it moves toward resolution.</p>
                <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                    <button type="button" data-report-modal-open class="inline-flex items-center justify-center gap-3 rounded-xl bg-[#606993] px-6 py-4 text-sm font-extrabold text-white shadow-xl shadow-[#606993]/20 transition hover:-translate-y-1 hover:bg-[#515a83]"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Report an incident <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></button>
                    <button type="button" data-track-modal-open class="inline-flex items-center justify-center gap-3 rounded-xl border border-[#606993]/20 bg-white px-6 py-4 text-sm font-extrabold text-[#606993] shadow-sm transition hover:-translate-y-1 hover:shadow-md"><i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i> Track my report</button>
                </div>
                <p class="mt-7 flex items-start gap-2 text-sm leading-6 text-[#697087]"><i class="fa-solid fa-circle-info mt-1 text-[#606993]" aria-hidden="true"></i> For immediate, life-threatening danger, contact local emergency services first.</p>
            </div>
            <div class="relative isolate min-h-[420px] rounded-[2rem] sm:min-h-[520px] lg:min-h-[600px]">

                <div aria-hidden="true" class="absolute inset-6 rounded-[1.5rem] border border-white/60"></div>
                <div class="absolute left-5 top-5 z-20 rounded-2xl border border-white/70 bg-white/85 px-4 py-3 shadow-lg shadow-[#252a3d]/10 backdrop-blur-sm sm:left-7 sm:top-7"><p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#8c93aa]">CampusAlert</p><p class="mt-1 text-sm font-extrabold text-[#252a3d]">Ready when you need us</p></div>
                <img src="/images/mascoot.png" alt="CampusAlert responder mascot" class="absolute -bottom-12 left-1/2 z-10 h-[430px] max-w-none -translate-x-1/2 object-contain sm:-bottom-16 sm:h-[560px] lg:h-[650px]">
                <div class="absolute bottom-5 right-5 z-20 flex items-center gap-3 rounded-2xl border border-white/70 bg-white/90 px-4 py-3 shadow-xl shadow-[#252a3d]/15 backdrop-blur-sm sm:bottom-7 sm:right-7"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#eaf3e9] text-[#587157]"><i class="fa-solid fa-shield-heart" aria-hidden="true"></i></span><div><p class="text-xs font-extrabold text-[#252a3d]">Report. Track. Respond.</p><p class="text-[11px] text-[#697087]">One clear path to help</p></div></div>
            </div>
        </section>

        <section aria-label="CampusAlert benefits" class="bg-[#303959] text-white">
            <div class="mx-auto grid max-w-7xl gap-0 px-6 py-6 sm:px-10 md:grid-cols-3 lg:px-16">
                <div class="flex items-center gap-4 border-b border-white/15 py-4 md:border-b-0 md:border-r md:pr-6"><span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/10 text-[#f3b66e]"><i class="fa-solid fa-bolt" aria-hidden="true"></i></span><div><p class="font-bold">Report quickly</p><p class="mt-0.5 text-sm text-[#cdd3e5]">Share what happened and where.</p></div></div>
                <div class="flex items-center gap-4 border-b border-white/15 py-4 md:border-b-0 md:border-r md:px-6"><span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/10 text-[#f3b66e]"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span><div><p class="font-bold">Give clear details</p><p class="mt-0.5 text-sm text-[#cdd3e5]">Help responders locate the incident.</p></div></div>
                <div class="flex items-center gap-4 py-4 md:pl-6"><span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/10 text-[#f3b66e]"><i class="fa-solid fa-route" aria-hidden="true"></i></span><div><p class="font-bold">Follow the response</p><p class="mt-0.5 text-sm text-[#cdd3e5]">Check progress with your code.</p></div></div>
            </div>
        </section>

        <section id="how-it-works" class="mx-auto grid w-full max-w-7xl gap-10 px-6 py-20 sm:px-10 sm:py-24 lg:grid-cols-[0.75fr_1.25fr] lg:gap-16 lg:px-16">
            <div class="lg:pt-5"><p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#606993]">Simple from start to finish</p><h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-[#252a3d] sm:text-4xl">From your report to a real response.</h2><p class="mt-5 max-w-md text-base leading-7 text-[#697087]">Every step has a clear status, so you know what is happening after you send a report.</p><button type="button" data-report-modal-open class="mt-7 inline-flex items-center gap-2 text-sm font-extrabold text-[#606993] hover:underline">Start a report <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></button></div>
            <div class="grid gap-4 sm:grid-cols-2">
                <article class="rounded-[1.5rem] border border-[#e8e4d7] bg-white p-6 shadow-sm"><div class="flex items-start justify-between"><span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#fff0e8] text-[#cb6e45]"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i></span><span class="text-3xl font-extrabold text-[#e9e7e0]">01</span></div><h3 class="mt-6 text-lg font-extrabold text-[#252a3d]">Report</h3><p class="mt-2 text-sm leading-6 text-[#697087]">Tell us what happened, where it happened, and how to contact you.</p></article>
                <article class="rounded-[1.5rem] border border-[#e8e4d7] bg-white p-6 shadow-sm"><div class="flex items-start justify-between"><span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#fff6e3] text-[#ad7d24]"><i class="fa-solid fa-bell" aria-hidden="true"></i></span><span class="text-3xl font-extrabold text-[#e9e7e0]">02</span></div><h3 class="mt-6 text-lg font-extrabold text-[#252a3d]">Alert</h3><p class="mt-2 text-sm leading-6 text-[#697087]">Your report reaches the campus response team for review.</p></article>
                <article class="rounded-[1.5rem] border border-[#e8e4d7] bg-white p-6 shadow-sm"><div class="flex items-start justify-between"><span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#eef0f8] text-[#606993]"><i class="fa-solid fa-person-running" aria-hidden="true"></i></span><span class="text-3xl font-extrabold text-[#e9e7e0]">03</span></div><h3 class="mt-6 text-lg font-extrabold text-[#252a3d]">Respond</h3><p class="mt-2 text-sm leading-6 text-[#697087]">A responder accepts the incident and takes action.</p></article>
                <article class="rounded-[1.5rem] border border-[#e8e4d7] bg-white p-6 shadow-sm"><div class="flex items-start justify-between"><span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#eaf3e9] text-[#587157]"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span><span class="text-3xl font-extrabold text-[#e9e7e0]">04</span></div><h3 class="mt-6 text-lg font-extrabold text-[#252a3d]">Resolve</h3><p class="mt-2 text-sm leading-6 text-[#697087]">The incident is marked resolved when it has been handled.</p></article>
            </div>
        </section>

        <section id="incident-types" class="bg-[#eae9e1] px-6 py-20 sm:px-10 sm:py-24 lg:px-16">
            <div class="mx-auto max-w-7xl"><div class="flex flex-wrap items-end justify-between gap-6"><div class="max-w-2xl"><p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#606993]">What you can report</p><h2 class="mt-4 text-3xl font-extrabold tracking-tight text-[#252a3d] sm:text-4xl">The right details for the right help.</h2><p class="mt-4 text-base leading-7 text-[#697087]">Pick the category closest to the situation. You can add more context in your description.</p></div><button type="button" data-report-modal-open class="inline-flex items-center gap-2 rounded-xl bg-[#606993] px-5 py-3 text-sm font-extrabold text-white transition hover:bg-[#515a83]">Create a report <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></button></div>
                <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <article class="rounded-[1.5rem] bg-white p-6 shadow-sm"><span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#fff0e8] text-xl text-[#cb6e45]"><i class="fa-solid fa-kit-medical" aria-hidden="true"></i></span><h3 class="mt-8 text-lg font-extrabold text-[#252a3d]">Medical emergency</h3><p class="mt-2 text-sm leading-6 text-[#697087]">Someone needs immediate medical attention.</p></article>
                    <article class="rounded-[1.5rem] bg-white p-6 shadow-sm"><span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#eef0f8] text-xl text-[#606993]"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span><h3 class="mt-8 text-lg font-extrabold text-[#252a3d]">Safety concern</h3><p class="mt-2 text-sm leading-6 text-[#697087]">A situation may put people on campus at risk.</p></article>
                    <article class="rounded-[1.5rem] bg-white p-6 shadow-sm"><span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#fff6e3] text-xl text-[#ad7d24]"><i class="fa-solid fa-building-circle-exclamation" aria-hidden="true"></i></span><h3 class="mt-8 text-lg font-extrabold text-[#252a3d]">Property damage</h3><p class="mt-2 text-sm leading-6 text-[#697087]">A building or campus property has been damaged.</p></article>
                    <article class="rounded-[1.5rem] bg-white p-6 shadow-sm"><span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#eaf3e9] text-xl text-[#587157]"><i class="fa-solid fa-ellipsis" aria-hidden="true"></i></span><h3 class="mt-8 text-lg font-extrabold text-[#252a3d]">Other</h3><p class="mt-2 text-sm leading-6 text-[#697087]">Share any other incident that needs attention.</p></article>
                </div>
            </div>
        </section>

        <section class="mx-auto grid w-full max-w-7xl items-center gap-10 px-6 py-20 sm:px-10 sm:py-24 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16 lg:px-16">
            <div><p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#606993]">Stay informed</p><h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-[#252a3d] sm:text-4xl">Know where your report stands.</h2><p class="mt-5 max-w-md text-base leading-7 text-[#697087]">Use your reference code to follow each update from submission to resolution.</p><button type="button" data-track-modal-open class="mt-7 inline-flex items-center gap-2 text-sm font-extrabold text-[#606993] hover:underline">Track an existing report <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></button></div>
            <div class="rounded-[1.75rem] bg-[#303959] p-6 text-white shadow-xl shadow-[#303959]/15 sm:p-8"><div class="mb-6 flex items-center justify-between gap-3"><div><p class="text-xs font-bold uppercase tracking-[0.18em] text-[#cdd3e5]">Report journey</p><h3 class="mt-1 text-lg font-extrabold">Clear updates at every step</h3></div><i class="fa-solid fa-route text-xl text-[#f3b66e]" aria-hidden="true"></i></div><ol class="space-y-3"><li class="flex items-center gap-3 rounded-xl bg-white/10 px-4 py-3"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#ed8c69] text-xs font-extrabold text-[#252a3d]">1</span><span class="font-semibold">Reported</span><span class="ml-auto text-xs text-[#cdd3e5]">Received</span></li><li class="flex items-center gap-3 rounded-xl bg-white/10 px-4 py-3"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#f3b66e] text-xs font-extrabold text-[#252a3d]">2</span><span class="font-semibold">Accepted</span><span class="ml-auto text-xs text-[#cdd3e5]">Assigned</span></li><li class="flex items-center gap-3 rounded-xl bg-white/10 px-4 py-3"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#aebbe3] text-xs font-extrabold text-[#252a3d]">3</span><span class="font-semibold">Responding</span><span class="ml-auto text-xs text-[#cdd3e5]">In progress</span></li><li class="flex items-center gap-3 rounded-xl bg-white/10 px-4 py-3"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#b7d5b7] text-xs font-extrabold text-[#252a3d]">4</span><span class="font-semibold">Resolved</span><span class="ml-auto text-xs text-[#cdd3e5]">Handled</span></li></ol></div>
        </section>

        <section class="px-6 pb-20 sm:px-10 sm:pb-24 lg:px-16"><div class="relative mx-auto max-w-7xl overflow-hidden rounded-[2rem] bg-[#f0dfce] px-6 py-12 sm:px-10 lg:px-14 lg:py-14"><div aria-hidden="true" class="absolute -right-20 -top-24 h-72 w-72 rounded-full bg-[#edb790]/35"></div><div class="relative z-10 flex flex-wrap items-center justify-between gap-8"><div class="max-w-2xl"><p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#9b654d]">We're here to help</p><h2 class="mt-3 text-3xl font-extrabold tracking-tight text-[#252a3d] sm:text-4xl">See something that needs attention?</h2><p class="mt-3 text-base leading-7 text-[#655f61]">Share the details you know so campus responders can take the next step.</p></div><button type="button" data-report-modal-open class="inline-flex items-center gap-3 rounded-xl bg-[#303959] px-6 py-4 text-sm font-extrabold text-white shadow-lg shadow-[#303959]/20 transition hover:-translate-y-1 hover:bg-[#515a83]">Report an incident <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></button></div></div></section>

        <footer class="border-t border-[#dedacb] px-6 py-10 sm:px-10 lg:px-16">
            <div class="mx-auto flex max-w-7xl flex-col justify-between gap-7 md:flex-row md:items-end">
                <div>
                    <a href="#home" class="inline-flex items-center gap-3 text-xl font-extrabold text-[#252a3d]"><span class="flex h-10 w-10 overflow-hidden rounded-xl"><img src="/images/campusAlert.png" alt="" class="h-full w-full object-contain"></span>CampusAlert<span class="text-[#ed8c69]">.</span></a>
                    <p class="mt-3 max-w-sm text-sm leading-6 text-[#697087]">Campus incident reporting and response for SLSU Main Campus.</p>
                </div>
                <nav aria-label="Footer navigation" class="flex flex-wrap gap-x-5 gap-y-3 text-sm font-bold text-[#606993]">
                    <a href="#home" class="hover:underline">Home</a>
                    <a href="#how-it-works" class="hover:underline">How it works</a>
                    <a href="#incident-types" class="hover:underline">Incident types</a>
                    <button type="button" data-track-modal-open class="hover:underline">Track report</button>
                    <a href="/login" class="hover:underline">Responder login</a>
                    <a href="{{ route('privacy-policy') }}" class="hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#606993]">Privacy Policy</a>
                    <a href="{{ route('terms-of-use') }}" class="hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#606993]">Terms of Use</a>
                </nav>
            </div>
        </footer>

        <div id="report-modal" class="fixed inset-0 z-50 hidden h-dvh items-center justify-center bg-[#252a3d]/60 p-3 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="report-modal-title">
            <div data-report-modal-backdrop class="absolute inset-0"></div>

            <section class="relative flex h-full max-h-[56rem] min-h-0 min-w-0 w-full max-w-4xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl shadow-[#252a3d]/25 sm:rounded-[2rem] lg:grid lg:grid-cols-[minmax(0,0.78fr)_minmax(0,1.22fr)]" aria-describedby="report-modal-description">
                <aside class="relative hidden overflow-hidden bg-[#eef0f8] p-9 lg:flex lg:flex-col">
                    <div class="absolute -left-20 -top-20 h-56 w-56 rounded-full bg-[#d9def2]"></div>
                    <div class="absolute -bottom-24 -right-20 h-64 w-64 rounded-full bg-[#dfe4f6]"></div>
                    <div class="relative z-10">
                        <div class="inline-flex items-center gap-2.5 text-lg font-bold text-[#606993]">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl shadow-md">
                                <img src="images/campusAlert.png" alt="CampusAlert logo" class="h-full w-full object-contain">
                            </span>
                            CampusAlert
                        </div>
                        <div class="mt-14">
                            <h3 class="mt-5 text-3xl font-bold leading-tight tracking-tight text-[#252a3d]">Help starts with your report.</h3>
                            <p class="mt-4 text-sm leading-6 text-[#697087]">Share the details you know. Your report helps campus responders act quickly and with care.</p>
                        </div>
                    </div>
                    <p class="relative z-10 mt-auto text-xs leading-5 text-[#697087]">For immediate, life-threatening emergencies, contact local emergency services first.</p>
                </aside>

                <div class="flex h-full min-h-0 min-w-0 flex-1 flex-col">
                    <header class="flex shrink-0 items-start justify-between gap-3 border-b border-[#dfe2eb] px-4 py-4 sm:px-8 sm:py-6">
                        <div class="min-w-0">
                            <div class="mb-2 flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.14em] text-[#606993] lg:hidden"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> CampusAlert</div>
                            <h2 id="report-modal-title" tabindex="-1" class="text-xl font-bold tracking-tight text-[#252a3d] outline-none sm:text-3xl">Report an Incident</h2>
                            <p id="report-modal-description" class="mt-1.5 text-sm leading-5 text-[#697087] sm:leading-6">Tell responders what happened so they can respond quickly.</p>
                        </div>
                        <button type="button" data-report-modal-close class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-[#8c93aa] transition hover:bg-[#eef0f8] hover:text-[#606993]" aria-label="Close report incident form">
                            <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
                        </button>
                    </header>

                    <form class="min-h-0 min-w-0 flex-1 overflow-y-auto overscroll-y-contain px-4 py-5 pb-[max(1.25rem,env(safe-area-inset-bottom))] sm:px-8 sm:py-6" method="POST" enctype="multipart/form-data" id="incident-report-form">
                        @csrf
                        <div class="grid gap-5 sm:grid-cols-2">
                            <label class="block min-w-0 text-sm font-semibold text-[#34394c]">
                                First Name <i class="text-gray-500">(Optional)</i>
                                <span class="relative mt-2 block"><span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-[#8c93aa]"><i class="fa-regular fa-user" aria-hidden="true"></i></span><input type="text" name="first_name" id="first_name" autocomplete="given-name" placeholder="First name" class="h-11 min-w-0 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] pl-11 pr-3.5 text-base text-[#252a3d] sm:text-sm outline-none transition placeholder:text-[#a9adbc] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10"></span>
                            </label>
                            <label class="block min-w-0 text-sm font-semibold text-[#34394c]">
                                Last Name <i class="text-gray-500">(Optional)</i>
                                <span class="relative mt-2 block"><span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-[#8c93aa]">
                                    <i class="fa-regular fa-user" aria-hidden="true"></i>
                                </span>
                                <input type="text" name="last_name" id="last_name" autocomplete="family-name" placeholder="Last name" class="h-11 min-w-0 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] pl-11 pr-3.5 text-base text-[#252a3d] sm:text-sm outline-none transition placeholder:text-[#a9adbc] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                            </span>
                            </label>
                        </div>

                        <div class="mt-5 grid gap-5 sm:grid-cols-2">
                            <label class="block min-w-0 text-sm font-semibold text-[#34394c]">Reporter Type
                                <select name="reporter_type" id="reporter_type" class="mt-2 h-11 min-w-0 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-3.5 text-base text-[#252a3d] sm:text-sm outline-none transition focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                                    <option value="student">Student</option>
                                    <option value="employee">Employee</option>
                                    <option value="visitor">Visitor</option></select>
                            </label>
                            <label class="block min-w-0 text-sm font-semibold text-[#34394c]">Contact Number <i class="text-gray-500">(Optional)</i>
                                <span class="relative mt-2 block">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-[#8c93aa]">
                                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                                    </span>
                                    <input type="tel" name="contact_number" id="contact_number" autocomplete="tel" placeholder="Contact number" class="h-11 min-w-0 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] pl-11 pr-3.5 text-base text-[#252a3d] sm:text-sm outline-none transition placeholder:text-[#a9adbc] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                                </span>
                            </label>
                        </div>

                        <div class="mt-5 grid gap-5 sm:grid-cols-2">
                            <label class="block min-w-0 text-sm font-semibold text-[#34394c]">Incident Type
                                <select name="incident_type" id="incident_type" class="mt-2 h-11 min-w-0 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-3.5 text-base text-[#697087] sm:text-sm outline-none transition focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                                    
                                </select>
                            </label>
                            <label class="block min-w-0 text-sm font-semibold text-[#34394c]">
                                <span>Location</span>
                                <select name="locations" id="locations" class="mt-2 h-11 min-w-0 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-3.5 text-base text-[#697087] sm:text-sm outline-none transition focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                                    
                                </select>
                            </label>
                        </div>

                        

                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">

                        <div id="map" class="mt-5 hidden h-56 w-full overflow-hidden rounded-xl border border-[#dfe2eb] bg-[#fafbfe] sm:h-64">
                            {{-- <p class="text-sm text-[#697087]">Map will be displayed here based on the selected location.</p> --}}

                        </div>

                        <button type="button" id="currentLocationBtn" class="mt-5 hidden min-h-11 flex w-full items-center justify-center gap-2 rounded-xl bg-green-500 px-4 py-3 text-sm text-white transition hover:-translate-y-0.5 hover:bg-green-600 focus:ring-4 focus:ring-green-500/20">
                            <i class="fa-solid fa-location-crosshairs text-white"></i>Use current location
                        </button>

                        <label class="mt-5 block text-sm font-semibold text-[#34394c]">Description
                            <textarea name="description" id="description" rows="4" required maxlength="255" placeholder="Briefly describe what happened..." class="mt-2 min-h-28 w-full resize-y rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-3.5 py-3 text-base text-[#252a3d] outline-none transition placeholder:text-[#a9adbc] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10 sm:text-sm"></textarea>
                        </label>

                        <div class="mt-5"><span class="text-sm font-semibold text-[#34394c]">Photo <span class="font-normal text-[#8c93aa]">(Optional)</span></span>
                            <label class="relative mt-2 flex cursor-pointer items-center gap-3 rounded-xl border border-dashed border-[#c9cdda] bg-[#fafbfe] px-4 py-4 transition hover:border-[#606993] hover:bg-[#eef0f8]/45 focus-within:border-[#606993] focus-within:ring-4 focus-within:ring-[#606993]/10">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#606993]/10 text-[#606993]">
                                    <i class="fa-solid fa-arrow-up-from-bracket" aria-hidden="true"></i>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-semibold text-[#606993]" id="image_name">Upload an image</span>
                                    <span class="mt-0.5 block text-xs text-[#8c93aa]">One image file only</span>
                                </span>
                                <input type="file" name="photo" id="photo" aria-label="Upload an incident photo (optional)" class="absolute inset-0 h-full w-full cursor-pointer opacity-0" accept="image/jpeg,image/png,image/jpg">
                            </label>
                        </div>

                        <div class="mt-7 border-t border-[#dfe2eb] pt-5">
                            <p id="incident-privacy-notice" class="rounded-xl border border-[#dce0ee] bg-[#eef0f8] p-4 text-xs leading-6 text-[#697087]">
                                <strong class="font-bold text-[#252a3d]">Before submitting:</strong> We use your report, location, and any optional name, contact details or photo to review and respond to the incident. Share only what is necessary. Reference-code tracking is public, and uploaded photo links may be accessible without sign-in.
                                Read the <a href="{{ route('privacy-policy') }}" target="_blank" rel="noopener noreferrer" class="font-bold text-[#606993] underline underline-offset-2">Privacy Policy<span class="sr-only"> (opens in a new tab)</span></a>
                                and <a href="{{ route('terms-of-use') }}" target="_blank" rel="noopener noreferrer" class="font-bold text-[#606993] underline underline-offset-2">Terms of Use<span class="sr-only"> (opens in a new tab)</span></a>.
                            </p>
                            <div class="mt-4 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                                <button type="button" data-report-modal-close class="min-h-11 min-w-0 w-full rounded-xl border border-[#dfe2eb] bg-white px-5 py-3 text-sm font-semibold text-[#606993] transition hover:border-[#606993]/45 hover:bg-[#eef0f8]/50 sm:w-auto">Cancel</button>
                                <button type="submit" aria-describedby="incident-privacy-notice" class="min-h-11 min-w-0 w-full rounded-xl bg-[#606993] px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-[#606993]/20 transition hover:-translate-y-0.5 hover:bg-[#515a83] sm:w-auto" id="submitBtn">Submit Report</button>
                            </div>
                        </div>
                    </form>
                </div>
            </section>
        </div>

        <div id="track-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#252a3d]/60 p-5 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="track-modal-title" aria-describedby="track-modal-description">
            <div data-track-modal-backdrop class="absolute inset-0"></div>

            <section class="relative w-full max-w-md rounded-2xl border border-white/35 bg-white shadow-2xl shadow-[#252a3d]/25 sm:rounded-[1.5rem]">
                <header class="flex items-start justify-between px-6 pb-2 pt-6 sm:px-7 sm:pt-7">
                    <div class="pr-5">
                        <h2 id="track-modal-title" class="text-2xl font-bold tracking-tight text-[#252a3d]">Track your incident</h2>
                        <p id="track-modal-description" class="mt-2 text-sm leading-6 text-[#697087]">Enter the reference code provided after submitting your report.</p>
                    </div>
                    <button type="button" data-track-modal-close class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-[#8c93aa] transition hover:bg-[#eef0f8] hover:text-[#606993]" aria-label="Close track incident dialog">
                        <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
                    </button>
                </header>

                <form class="px-6 pb-6 pt-5 sm:px-7 sm:pb-7" method="GET" id="track_form">
                    <label for="reference-code" class="block text-sm font-semibold text-[#34394c]">Reference Code</label>
                    <span class="relative mt-2 block">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-[#8c93aa]"><i class="fa-solid fa-ticket" aria-hidden="true"></i></span>
                        <input id="reference-code" type="text" name="reference_code" autocomplete="off" placeholder="CA-2026-0042" class="h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] pl-11 pr-3.5 text-[#252a3d] outline-none transition placeholder:text-[#a9adbc] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                    </span>
                    <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <button type="button" data-track-modal-close class="rounded-xl px-4 py-3 text-sm font-semibold text-[#606993] transition hover:bg-[#eef0f8]/70">Cancel</button>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#606993] px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-[#606993]/20 transition hover:-translate-y-0.5 hover:bg-[#515a83]"><span>Track Incident</span><i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></button>
                    </div>
                </form>
            </section>
        </div>
    </main>

</x-layout>
