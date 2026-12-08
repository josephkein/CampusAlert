<dialog id="edit-location-modal" aria-labelledby="edit-location-title" aria-describedby="edit-location-description" class="m-auto max-h-[calc(100dvh_-_2rem)] w-[calc(100%_-_2rem)] max-w-xl overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white p-0 text-[#252a3d] shadow-2xl backdrop:bg-[#252a3d]/60 backdrop:backdrop-blur-sm">
    <form id="edit-location-form" method="POST" class="flex max-h-[calc(100dvh_-_2rem)] min-w-0 flex-col">
        @csrf
        @method('PATCH')
        <div class="flex shrink-0 items-start justify-between gap-3 border-b border-[#ece9df] px-5 py-5 sm:px-6">
            <div class="flex min-w-0 items-start gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#eef0f8] text-[#606993]">
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                </span>
                <div class="min-w-0">
                    <h2 id="edit-location-title" class="text-xl font-extrabold tracking-tight text-[#252a3d]">Edit location</h2>
                    <p id="edit-location-description" class="mt-1 text-sm leading-6 text-[#697087]">Update this campus place and its map coordinates.</p>
                </div>
            </div>
            <button type="button" onclick="document.querySelector('#edit-location-modal').close()" aria-label="Close edit location dialog" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-[#8c93aa] transition hover:bg-[#eef0f8] hover:text-[#606993] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>

        <div class="min-h-0 flex-1 overflow-y-auto overscroll-contain p-5 sm:p-6">
            <div class="space-y-5">
                <div>
                    <label for="edit-location-name" class="text-sm font-bold text-[#252a3d]">Location name</label>
                    <input id="edit-location-name" name="name" type="text" placeholder="e.g. Library" required maxlength="255" autofocus class="mt-2 h-12 w-full min-w-0 rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-base text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10 sm:text-sm">
                </div>
                <div class="grid min-w-0 gap-5 sm:grid-cols-2">
                <div>
                    <label for="edit-location-latitude" class="text-sm font-bold text-[#252a3d]">Latitude</label>
                    <input id="edit-location-latitude" name="latitude" type="number" placeholder="e.g. 10.391712" required step="any" min="-90" max="90" aria-describedby="edit-location-latitude-help" class="mt-2 h-12 w-full min-w-0 rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-base text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10 sm:text-sm">
                    <p id="edit-location-latitude-help" class="mt-2 text-xs leading-5 text-[#8c93aa]">A number between -90 and 90.</p>
                </div>
                <div>
                    <label for="edit-location-longitude" class="text-sm font-bold text-[#252a3d]">Longitude</label>
                    <input id="edit-location-longitude" name="longitude" type="number" placeholder="e.g. 124.980549" required step="any" min="-180" max="180" aria-describedby="edit-location-longitude-help" class="mt-2 h-12 w-full min-w-0 rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-base text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10 sm:text-sm">
                    <p id="edit-location-longitude-help" class="mt-2 text-xs leading-5 text-[#8c93aa]">A number between -180 and 180.</p>
                </div>
                </div>
                <div class="flex items-start gap-3 rounded-2xl border border-[#dce0ee] bg-[#eef0f8] p-4">
                    <i class="fa-solid fa-map-location-dot mt-1 text-[#606993]" aria-hidden="true"></i>
                    <p class="text-sm leading-6 text-[#697087]">Use the coordinates of the campus place so responders can locate reports accurately.</p>
                </div>
            </div>
        </div>

        <div class="flex shrink-0 flex-col-reverse gap-3 border-t border-[#ece9df] bg-[#faf9f5] px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
            <button type="button" onclick="document.querySelector('#edit-location-modal').close()" class="inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-[#dfe2eb] bg-white px-5 py-2.5 text-sm font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993] sm:w-auto">Cancel</button>
            <button id="edit-location-save" type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-[#606993] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#4d567e] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993] disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto">
                <i class="fa-solid fa-check" aria-hidden="true"></i>
                Save changes
            </button>
        </div>
    </form>
</dialog>
