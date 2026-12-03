<x-layout>
    <div class="flex h-screen overflow-hidden">
        <x-responder-sidebar />

        <main class="ml-20 h-screen min-w-0 flex-1 overflow-y-auto bg-[#F8F4E3] md:ml-72" id="profile-page">
            {{-- Profile page content --}}
            {{-- Frontend layout with sample account details. Connect the fields and buttons to your profile logic. --}}
            <div class="mx-auto max-w-[1500px] px-5 py-7 sm:px-8 lg:px-10 lg:py-9">
                <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#252a3d] sm:text-4xl">Profile<span class="text-[#ed8c69]">.</span></h1>
                        <p class="mt-2 text-sm text-[#697087] sm:text-base">Manage your personal information and account security.</p>
                    </div>
            
                </header>

                <div class="grid items-start gap-6 xl:grid-cols-[320px_minmax(0,1fr)]">
                    <div class="min-w-0 space-y-6">
                        <section aria-labelledby="profile-name" class="overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm">
                            <div class="flex h-24 items-start justify-end bg-[#606993] p-5 text-white/20" aria-hidden="true">
                                <i class="fa-solid fa-shield-halved text-5xl"></i>
                            </div>
                            <div class="px-6 pb-6">
                                <span class="relative -mt-10 flex h-20 w-20 items-center justify-center rounded-3xl border-4 border-white bg-[#eef0f8] text-2xl font-extrabold text-[#606993]">AR</span>
                                <h2 id="profile-name" class="mt-4 break-words text-2xl font-extrabold tracking-tight text-[#252a3d]">{{ ucfirst($user->first_name) }} {{ ucfirst($user->last_name) }}</h2>
                                <p class="mt-1 break-words text-sm text-[#697087]">{{ $user->email }}</p>
                                <span class="mt-4 inline-flex items-center gap-2 rounded-full bg-[#eef0f8] px-3 py-1.5 text-xs font-bold text-[#606993]">
                                    <i class="fa-solid fa-shield-halved" aria-hidden="true"></i> {{ ucfirst($user->role) }}
                                </span>
                                <dl class="mt-6 space-y-4 border-t border-[#ece9df] pt-5 text-sm">
                                    <div class="flex flex-wrap justify-between gap-2">
                                        <dt class="text-[#697087]">Team</dt>
                                        <dd class="font-semibold text-[#252a3d]">Campus response</dd>
                                    </div>
                                    <div class="flex flex-wrap justify-between gap-2">
                                        <dt class="text-[#697087]">Member since</dt>
                                        <dd class="font-semibold text-[#252a3d]">{{ $user->created_at->format('Y') }}</dd>
                                    </div>
                                </dl>
                            </div>
                        </section>

                        <section aria-labelledby="team-heading" class="rounded-[1.75rem] border border-[#dce0ee] bg-[#eef0f8] p-6">
                            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-lg text-[#606993]"><i class="fa-solid fa-people-group" aria-hidden="true"></i></span>
                            <h2 id="team-heading" class="mt-4 text-lg font-extrabold text-[#252a3d]">Here for the campus.</h2>
                            <p class="mt-2 text-sm leading-6 text-[#697087]">Stay connected to your team and help make campus a safer place, one response at a time.</p>
                            <a href="{{ route('responder.active-incidents') }}" class="mt-4 inline-flex min-h-11 items-center gap-2 text-sm font-bold text-[#606993] hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#606993]">View active incidents <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                        </section>
                    </div>

                    <div class="min-w-0 space-y-6">
                        <section aria-labelledby="personal-details-heading" class="overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm">
                            <div class="flex items-start gap-3 border-b border-[#ece9df] px-5 py-5 sm:px-6">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#eef0f8] text-[#606993]"><i class="fa-regular fa-user" aria-hidden="true"></i></span>
                                <div>
                                    <h2 id="personal-details-heading" class="text-xl font-extrabold text-[#252a3d]">Personal information</h2>
                                    <p class="mt-1 text-sm leading-6 text-[#697087]">Keep your responder account details up to date.</p>
                                </div>
                            </div>
                            
                            <form method="POST" id="updateProfile" action="{{  route('responder.profile', ['id' => $user->id]) }}">
                                @csrf
                                @method('PATCH')

                                <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
            
                                    <div>
                                        <label for="profile-first-name" class="text-sm font-bold text-[#252a3d]">First name</label>
                                        <input id="profile-first-name" name="first_name" type="text" value="{{ $user->first_name }}" autocomplete="given-name" class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                                    </div>
                                    <div>
                                        <label for="profile-last-name" class="text-sm font-bold text-[#252a3d]">Last name</label>
                                        <input id="profile-last-name" name="last_name" type="text" value="{{ $user->last_name }}" autocomplete="family-name" class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="profile-email" class="text-sm font-bold text-[#252a3d]">Email address</label>
                                        <div class="relative mt-2">
                                            <i class="fa-regular fa-envelope pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-[#8c93aa]" aria-hidden="true"></i>
                                            <input id="profile-email" name="email" type="email" value="{{ $user->email }}" autocomplete="email" class="h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] pl-11 pr-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                                        </div>
                                    </div>
                                    <div>
                                        <label for="profile-role" class="text-sm font-bold text-[#252a3d]">Account role</label>
                                        <div class="relative mt-2">
                                            <input id="profile-role" type="text" value="Responder" readonly aria-describedby="profile-role-help" class="h-12 w-full rounded-xl border border-[#e5e7ed] bg-[#f5f6fa] pl-4 pr-11 text-sm text-[#697087] outline-none focus:border-[#606993] focus:ring-4 focus:ring-[#606993]/10">
                                            <i class="fa-solid fa-lock pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-[#9ca4b7]" aria-hidden="true"></i>
                                        </div>
                                        <p id="profile-role-help" class="mt-2 text-xs leading-5 text-[#8c93aa]">Your role is managed by an administrator.</p>
                                    </div>
                                    <div>
                                        <label for="profile-joined" class="text-sm font-bold text-[#252a3d]">Date joined</label>
                                        <input id="profile-joined" type="text" value="{{ $user->created_at->format('F j, Y') }}" readonly class="mt-2 h-12 w-full rounded-xl border border-[#e5e7ed] bg-[#f5f6fa] px-4 text-sm text-[#697087] outline-none focus:border-[#606993] focus:ring-4 focus:ring-[#606993]/10">
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#ece9df] bg-[#faf9f5] px-5 py-4 sm:px-6">
                                    <p class="text-xs leading-5 text-[#8c93aa]">Review your details before saving your changes.</p>
                                    <div class="flex flex-wrap gap-2">
                                        <button id="profile-cancel" type="button" class="min-h-11 rounded-xl border border-[#dfe2eb] bg-white px-4 py-2.5 text-sm font-bold text-[#697087] transition hover:border-[#606993] hover:text-[#606993] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">Cancel</button>
                                        <button id="profile-save" type="submit" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-[#606993] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#4d567e] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><i class="fa-regular fa-floppy-disk" aria-hidden="true"></i> Save changes</button>
                                    </div>
                                </div>
                            </form>
                        </section>

                        <section aria-labelledby="security-heading" class="overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm">
                            <div class="flex items-start gap-3 border-b border-[#ece9df] px-5 py-5 sm:px-6">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#fff6e3] text-[#ad7d24]"><i class="fa-solid fa-lock" aria-hidden="true"></i></span>
                                <div>
                                    <h2 id="security-heading" class="text-xl font-extrabold text-[#252a3d]">Account security</h2>
                                    <p class="mt-1 text-sm leading-6 text-[#697087]">Choose a strong password to protect your account.</p>
                                </div>
                            </div>

                            <form id="updatePassword" method="POST" action="{{ route('responder.profile.password', ['id' => $user->id]) }}">
                                @csrf
                                @method('PATCH')
                                <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
                                    <div class="sm:col-span-2">
                                        <label for="profile-current-password" class="text-sm font-bold text-[#252a3d]">Current password</label>
                                        <input id="profile-current-password" name="current_password" type="password" required autocomplete="current-password" placeholder="Enter your current password" class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                                    </div>
                                    <div>
                                        <label for="profile-new-password" class="text-sm font-bold text-[#252a3d]">New password</label>
                                        <input id="profile-new-password" name="password" type="password" required minlength="8" maxlength="255" autocomplete="new-password" placeholder="Enter a new password" class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                                    </div>
                                    <div>
                                        <label for="profile-confirm-password" class="text-sm font-bold text-[#252a3d]">Confirm new password</label>
                                        <input id="profile-confirm-password" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Re-enter your new password" class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#ece9df] bg-[#faf9f5] px-5 py-4 sm:px-6">
                                    <p class="max-w-sm text-xs leading-5 text-[#8c93aa]">Use a unique password that you do not use for other accounts.</p>
                                    <button id="profile-update-password" type="submit" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-[#606993] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#4d567e] disabled:opacity-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><i class="fa-solid fa-key text-xs" aria-hidden="true"></i> Update password</button>
                                </div>
                            </form>
                        </section>
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-layout>
