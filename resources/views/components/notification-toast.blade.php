<div id="notification-toast" hidden role="status" aria-live="polite" class="fixed right-5 top-5 z-50 w-80 max-w-[calc(100vw-2.5rem)] rounded-2xl border border-[#dce0ee] bg-white p-5 shadow-lg">
    <div class="flex items-start gap-3">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#fff0e8] text-[#cb6e45]">
            <i class="fa-solid fa-bell" aria-hidden="true"></i>
        </span>
        <div class="min-w-0 flex-1">
            <p id="notification-toast-title" class="font-bold text-[#252a3d]">New incident reported</p>
            <p id="notification-toast-message" class="mt-2 break-words text-sm text-[#697087]"></p>
            <a id="notification-toast-link" class="mt-3 inline-block text-sm font-bold text-[#606993] hover:underline">View incident <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
        </div>
        <button id="notification-toast-close" type="button" aria-label="Dismiss notification" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[#697087] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-[#606993]">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </div>
</div>
