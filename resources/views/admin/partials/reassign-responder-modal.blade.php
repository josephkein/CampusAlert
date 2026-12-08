<dialog id="reassign-responder-modal" aria-labelledby="reassign-responder-title" class="m-auto max-h-[calc(100dvh_-_2rem)] w-[calc(100%_-_2rem)] max-w-xl overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white p-0 text-[#252a3d] shadow-2xl backdrop:bg-[#252a3d]/60 backdrop:backdrop-blur-sm">
    <form id="reassign-responder-form" action="{{ route('admin.incident-reassign', $incident->id) }}" method="POST" class="flex max-h-[calc(100dvh_-_2rem)] min-w-0 flex-col">
        @csrf
        @method('PATCH')
        <input type="hidden" name="status_log_id" value="{{ $latestStatus->id }}">

        <div class="flex shrink-0 items-start justify-between gap-3 border-b border-[#ece9df] px-5 py-5 sm:px-6">
            <div>
                <h2 id="reassign-responder-title" class="text-xl font-extrabold tracking-tight text-[#252a3d]">Reassign responder</h2>
                <p class="mt-1 break-words text-sm leading-6 text-[#697087]">Transfer responsibility for {{ $incident->reference_code }}.</p>
            </div>
            <button id="reassign-responder-close" type="button" aria-label="Close reassignment dialog" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-[#8c93aa] hover:bg-[#eef0f8] hover:text-[#606993] disabled:opacity-50">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>

        <div class="min-h-0 flex-1 space-y-5 overflow-y-auto overscroll-contain p-5 sm:p-6">
            <p class="break-words rounded-xl bg-[#eef0f8] p-4 text-sm leading-6 text-[#697087]">Current responder: <span class="font-bold text-[#252a3d]">{{ $latestStatus->user ? trim($latestStatus->user->first_name . ' ' . $latestStatus->user->last_name) : 'Unavailable responder' }}</span></p>
            <div>
                <label for="reassign-responder-id" class="text-sm font-bold text-[#252a3d]">New responder</label>
                <select id="reassign-responder-id" name="responder_id" required autofocus class="mt-2 h-12 w-full min-w-0 rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-base text-[#252a3d] outline-none focus:border-[#606993] focus:ring-4 focus:ring-[#606993]/10 sm:text-sm">
                    <option value="">Select a responder</option>
                    @foreach ($responders as $responder)
                        <option value="{{ $responder->id }}">{{ trim($responder->first_name . ' ' . $responder->last_name) }} (#{{ $responder->id }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="reassign-responder-reason" class="text-sm font-bold text-[#252a3d]">Reason for reassignment</label>
                <textarea id="reassign-responder-reason" name="reason" rows="3" required maxlength="140" placeholder="e.g. The current responder's shift has ended." class="mt-2 w-full min-w-0 resize-y rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 py-3 text-base text-[#252a3d] outline-none placeholder:text-[#9ca4b7] focus:border-[#606993] focus:ring-4 focus:ring-[#606993]/10 sm:text-sm"></textarea>
                <p class="mt-2 text-xs leading-5 text-[#8c93aa]">Up to 140 characters. The reason is recorded in activity logs. The incident keeps its current status.</p>
            </div>
        </div>

        <div class="flex shrink-0 flex-col-reverse gap-3 border-t border-[#ece9df] bg-[#faf9f5] px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
            <button id="reassign-responder-cancel" type="button" class="min-h-11 rounded-xl border border-[#dfe2eb] bg-white px-5 py-2.5 text-sm font-bold text-[#606993] hover:bg-[#eef0f8] disabled:opacity-50">Cancel</button>
            <button id="reassign-responder-save" type="submit" class="min-h-11 rounded-xl bg-[#606993] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#4d567e] disabled:cursor-not-allowed disabled:opacity-50">Confirm reassignment</button>
        </div>
    </form>
</dialog>
