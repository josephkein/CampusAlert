<aside class="fixed inset-y-0 left-0 z-30 w-20 overflow-hidden border-r border-[#dedacb] bg-[#F2EEDD] md:w-72">
    <div class="flex h-full flex-col px-3 py-5 md:px-4 md:py-6">
        <div class="flex items-center justify-center gap-3 px-1 md:justify-start md:px-3">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#606993] text-xl text-white shadow-lg shadow-[#606993]/20">
                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
            </span>
            <div class="hidden min-w-0 md:block">
                <p class="text-xl font-extrabold tracking-tight text-[#252a3d]">CampusAlert</p>
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#697087]">SLSU Admin</p>
            </div>
        </div>

        <nav aria-label="Admin navigation" class="mt-10">
            <p class="mb-3 hidden px-3 text-[10px] font-bold uppercase tracking-[0.2em] text-[#8c93aa] md:block">Workspace</p>
            <ul class="space-y-1.5">
                <li><a href="{{ route('admin.dashboard') }}" title="Dashboard" class="flex min-h-12 items-center justify-center gap-3 rounded-xl px-3 py-3 text-base font-semibold transition md:justify-start {{ request()->routeIs('admin.dashboard') ? 'bg-[#606993] text-white shadow-lg shadow-[#606993]/20' : 'text-[#697087] hover:bg-[#e5e2d7] hover:text-[#252a3d]' }}"><i class="fa-solid fa-house w-6 text-center" aria-hidden="true"></i><span class="hidden md:inline">Dashboard</span></a></li>
                <li><a href="{{ route('admin.all-incidents') }}" title="All Incidents" class="flex min-h-12 items-center justify-center gap-3 rounded-xl px-3 py-3 text-base font-semibold transition md:justify-start {{ request()->routeIs('admin.all-incidents') ? 'bg-[#606993] text-white shadow-lg shadow-[#606993]/20' : 'text-[#697087] hover:bg-[#e5e2d7] hover:text-[#252a3d]' }}"><i class="fa-solid fa-clipboard-list w-6 text-center" aria-hidden="true"></i><span class="hidden md:inline">All Incidents</span></a></li>
                <li><a href="{{ route('admin.users') }}" title="Responders Management" class="flex min-h-12 items-center justify-center gap-3 rounded-xl px-3 py-3 text-base font-semibold transition md:justify-start {{ request()->routeIs('admin.users') ? 'bg-[#606993] text-white shadow-lg shadow-[#606993]/20' : 'text-[#697087] hover:bg-[#e5e2d7] hover:text-[#252a3d]' }}"><i class="fa-solid fa-clipboard-list w-6 text-center" aria-hidden="true"></i><span class="hidden md:inline">Responders</span></a></li>                
                <li><a href="{{ route('admin.incident-types') }}" title="Incident Types" class="flex min-h-12 items-center justify-center gap-3 rounded-xl px-3 py-3 text-base font-semibold transition md:justify-start {{ request()->routeIs('admin.incident-types') ? 'bg-[#606993] text-white shadow-lg shadow-[#606993]/20' : 'text-[#697087] hover:bg-[#e5e2d7] hover:text-[#252a3d]' }}"><i class="fa-solid fa-list-check w-6 text-center" aria-hidden="true"></i><span class="hidden md:inline">Incident Types</span></a></li>
                <li><a href="{{ route('admin.locations') }}" title="Locations" class="flex min-h-12 items-center justify-center gap-3 rounded-xl px-3 py-3 text-base font-semibold transition md:justify-start {{ request()->routeIs('admin.locations') ? 'bg-[#606993] text-white shadow-lg shadow-[#606993]/20' : 'text-[#697087] hover:bg-[#e5e2d7] hover:text-[#252a3d]' }}"><i class="fa-solid fa-map-location-dot w-6 text-center" aria-hidden="true"></i><span class="hidden md:inline">Locations</span></a></li>
                <li><a href="{{ route('admin.activity-logs') }}" title="Activity Logs" class="flex min-h-12 items-center justify-center gap-3 rounded-xl px-3 py-3 text-base font-semibold transition md:justify-start {{ request()->routeIs('admin.activity-logs') ? 'bg-[#606993] text-white shadow-lg shadow-[#606993]/20' : 'text-[#697087] hover:bg-[#e5e2d7] hover:text-[#252a3d]' }}"><i class="fa-solid fa-user w-6 text-center" aria-hidden="true"></i><span class="hidden md:inline">Activity Logs</span></a></li>
                <li><a href="{{ route('admin.profile', ['id' => auth()->id()]) }}" title="Profile" class="flex min-h-12 items-center justify-center gap-3 rounded-xl px-3 py=3 text-base font-semibold transition md:justify-start {{ request()->routeIs('admin.profile') ? 'bg-[#606993] text-white shadow-lg shadow-[#606993]/20' : 'text-[#697087] hover:bg-[#e5e2d7] hover:text-[#252a3d]' }}"><i class="fa-solid fa-user w-6 text-center" aria-hidden="true"></i><span class="hidden md:inline">Profile</span></a></li>
            </ul>
        </nav>

        <div class="mt-auto border-t border-[#dedacb] pt-4">
            <div class="mb-3 hidden items-center gap-3 rounded-xl bg-white/70 p-3 md:flex">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#e5e8f3] font-bold text-[#606993]">{{ strtoupper(substr(auth()->user()?->first_name ?? '', 0, 1) . substr(auth()->user()?->last_name ?? '', 0, 1)) ?: 'A' }}</span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-bold text-[#252a3d]">{{ trim((auth()->user()?->first_name ?? '') . ' ' . (auth()->user()?->last_name ?? '')) ?: 'Admin' }}</p>
                    <p class="text-xs text-[#697087]">System administrator</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Logout" aria-label="Logout" class="flex min-h-12 w-full items-center justify-center gap-3 rounded-xl px-3 py-3 text-base font-semibold text-[#697087] transition hover:bg-[#e5e2d7] hover:text-[#252a3d] md:justify-start">
                    <i class="fa-solid fa-right-from-bracket w-6 text-center" aria-hidden="true"></i>
                    <span class="hidden md:inline">Logout</span>
                </button>
            </form>
        </div>
    </div>
</aside>
