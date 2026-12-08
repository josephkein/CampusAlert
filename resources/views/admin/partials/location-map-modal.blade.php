<dialog id="location-map-modal" aria-labelledby="location-map-title" aria-describedby="location-map-name" class="m-auto max-h-[calc(100dvh_-_2rem)] w-[calc(100%_-_2rem)] max-w-4xl overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white p-0 text-[#252a3d] shadow-2xl backdrop:bg-[#252a3d]/60 backdrop:backdrop-blur-sm">
    <div class="flex max-h-[calc(100dvh_-_2rem)] flex-col">
        <div class="flex shrink-0 items-start justify-between gap-3 border-b border-[#ece9df] px-5 py-5 sm:px-6">
            <div class="flex min-w-0 items-start gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#eef0f8] text-[#606993]">
                    <i class="fa-solid fa-map-location-dot" aria-hidden="true"></i>
                </span>
                <div class="min-w-0">
                    <h2 id="location-map-title" class="text-xl font-extrabold tracking-tight text-[#252a3d]">Location map</h2>
                    <p id="location-map-name" class="mt-1 break-words text-sm leading-6 text-[#697087]"></p>
                </div>
            </div>
            <button type="button" class="close-location-map flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-[#8c93aa] transition hover:bg-[#eef0f8] hover:text-[#606993] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]" aria-label="Close location map" autofocus>
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>

        <div class="min-h-0 overflow-y-auto overscroll-contain p-5 sm:p-6">
            <div id="admin-location-map" aria-label="Map of the selected campus location" class="h-[55dvh] min-h-44 w-full overflow-hidden rounded-2xl border border-[#dfe2eb] bg-[#faf9f5] sm:h-[60dvh]"></div>
            <p id="location-map-coordinates" class="mt-3 text-xs leading-5 text-[#697087]"></p>
        </div>

        <div class="flex shrink-0 justify-end border-t border-[#ece9df] bg-[#faf9f5] px-5 py-4 sm:px-6">
            <button type="button" class="close-location-map inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-[#dfe2eb] bg-white px-5 py-2.5 text-sm font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993] sm:w-auto">Close map</button>
        </div>
    </div>
</dialog>
