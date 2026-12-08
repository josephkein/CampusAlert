<dialog id="add-incident-type-modal" aria-labelledby="add-incident-type-title" aria-describedby="add-incident-type-description" class="m-auto max-h-[calc(100dvh_-_2rem)] w-[calc(100%_-_2rem)] max-w-lg overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white p-0 text-[#252a3d] shadow-2xl backdrop:bg-[#252a3d]/60 backdrop:backdrop-blur-sm">
    <form id="add-incident-type-form" action="{{ route('admin.incident-types.store') }}" method="POST" class="flex max-h-[calc(100dvh_-_2rem)] min-w-0 flex-col">
        @csrf
        <div class="flex shrink-0 items-start justify-between gap-3 border-b border-[#ece9df] px-5 py-5 sm:px-6">
            <div class="flex min-w-0 items-start gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#eef0f8] text-[#606993]">
                    <i class="fa-solid fa-tags" aria-hidden="true"></i>
                </span>
                <div class="min-w-0">
                    <h2 id="add-incident-type-title" class="text-xl font-extrabold tracking-tight text-[#252a3d]">Add incident type</h2>
                    <p id="add-incident-type-description" class="mt-1 text-sm leading-6 text-[#697087]">Create a category for campus incident reports.</p>
                </div>
            </div>
            <button type="button" onclick="document.querySelector('#add-incident-type-modal').close()" aria-label="Close add incident type dialog" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-[#8c93aa] transition hover:bg-[#eef0f8] hover:text-[#606993] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>

        <div class="min-h-0 flex-1 overflow-y-auto overscroll-contain p-5 sm:p-6">
            <div class="space-y-5">
                <div>
                    <label for="add-incident-type-name" class="text-sm font-bold text-[#252a3d]">Incident type name</label>
                    <input id="add-incident-type-name" name="name" type="text" placeholder="e.g. Medical Emergency" required maxlength="255" autofocus aria-describedby="add-incident-type-name-help" class="mt-2 h-12 w-full min-w-0 rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-base text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10 sm:text-sm">
                    <p id="add-incident-type-name-help" class="mt-2 text-xs leading-5 text-[#8c93aa]">Use a short, clear name that reporters can recognize.</p>
                </div>
            </div>
        </div>

        <div class="flex shrink-0 flex-col-reverse gap-3 border-t border-[#ece9df] bg-[#faf9f5] px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
            <button type="button" onclick="document.querySelector('#add-incident-type-modal').close()" class="inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-[#dfe2eb] bg-white px-5 py-2.5 text-sm font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993] sm:w-auto">Cancel</button>
            <button id="add-incident-type-save" type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-[#606993] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#4d567e] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993] disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                Add incident type
            </button>
        </div>
    </form>
</dialog>
