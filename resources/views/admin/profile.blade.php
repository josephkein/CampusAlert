<x-layout>

    <div class="flex h-screen overflow-hidden">
        <x-admin-sidebar />
        <main id="admin-profile-page" class="ml-20 h-screen min-w-0 flex-1 overflow-y-auto bg-[#F8F4E3] md:ml-72">
            <div class="mx-auto max-w-[1500px] px-5 py-7 sm:px-8 lg:px-10 lg:py-9">
                <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#606993]">Admin workspace</p>
                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#252a3d] sm:text-4xl">Profile<span class="text-[#ed8c69]">.</span></h1>
                        <p class="mt-2 text-sm text-[#697087] sm:text-base">Manage your administrator account and password.</p>
                    </div>
                    
                </header>
                <div class="grid items-start gap-6 xl:grid-cols-[320px_minmax(0,1fr)]">
                    <div class="min-w-0 space-y-6">
                        <section aria-labelledby="admin-profile-name" class="overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm">
                            <div class="flex h-24 items-start justify-end bg-[#606993] p-5 text-white/20" aria-hidden="true"><i class="fa-solid fa-shield-halved text-5xl"></i></div>
                            <div class="px-6 pb-6">
                                <span class="relative -mt-10 flex h-20 w-20 items-center justify-center rounded-3xl border-4 border-white bg-[#eef0f8] text-2xl font-extrabold text-[#606993]">{{ strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1)) }}</span>
                                <h2 id="admin-profile-name" class="mt-4 break-words text-2xl font-extrabold tracking-tight text-[#252a3d]">{{ $user->first_name }} {{ $user->last_name }}</h2>
                                <p class="mt-1 break-words text-sm text-[#697087]">{{ $user->email }}</p>
                                <span class="mt-4 inline-flex items-center gap-2 rounded-full bg-[#eef0f8] px-3 py-1.5 text-xs font-bold text-[#606993]"><i class="fa-solid fa-user-shield" aria-hidden="true"></i>Administrator</span>
                                <dl class="mt-6 space-y-4 border-t border-[#ece9df] pt-5 text-sm">
                                    <div class="flex flex-wrap justify-between gap-2"><dt class="text-[#697087]">Workspace</dt><dd class="font-semibold text-[#252a3d]">Campus administration</dd></div>
                                    <div class="flex flex-wrap justify-between gap-2"><dt class="text-[#697087]">Member since</dt><dd class="font-semibold text-[#252a3d]">{{ $user->created_at->timezone('Asia/Manila')->format('F Y') }}</dd></div>
                                </dl>
                            </div>
                        </section>
                        <section aria-labelledby="admin-access-heading" class="rounded-[1.75rem] border border-[#dce0ee] bg-[#eef0f8] p-6">
                            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-lg text-[#606993]"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
                            <h2 id="admin-access-heading" class="mt-4 text-lg font-extrabold text-[#252a3d]">Administrative access</h2>
                            <p class="mt-2 text-sm leading-6 text-[#697087]">Manage campus reports, responder accounts, incident categories, and locations.</p>
                            <a href="/admin/activity-logs" class="mt-4 inline-flex min-h-11 items-center gap-2 text-sm font-bold text-[#606993] hover:underline">Review activity logs <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                        </section>
                    </div>
                    <div class="min-w-0 space-y-6">
                        <section aria-labelledby="admin-personal-heading" class="overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm">
                            <div class="flex items-start gap-3 border-b border-[#ece9df] px-5 py-5 sm:px-6">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#eef0f8] text-[#606993]"><i class="fa-regular fa-user" aria-hidden="true"></i></span>
                                <div><h2 id="admin-personal-heading" class="text-xl font-extrabold text-[#252a3d]">Personal information</h2><p class="mt-1 text-sm leading-6 text-[#697087]">Keep your account details up to date.</p></div>
                            </div>
                            <form id="admin-profile-form" method="POST" action="{{ route('admin.profile.update', ['id' => $user->id]) }}" aria-labelledby="admin-personal-heading">
                                @csrf
                                @method('PATCH')
                                <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
                                    <div>
                    <label for="admin-profile-first-name" class="text-sm font-bold text-[#252a3d]">First name</label>
                    <input id="admin-profile-first-name" name="first_name" type="text" value="{{ $user->first_name }}" required maxlength="255" autocomplete="given-name" class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                </div>
                                    <div>
                    <label for="admin-profile-last-name" class="text-sm font-bold text-[#252a3d]">Last name</label>
                    <input id="admin-profile-last-name" name="last_name" type="text" value="{{ $user->last_name }}" required maxlength="255" autocomplete="family-name" class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                </div>
                                    <div class="sm:col-span-2">
                                        <div>
                    <label for="admin-profile-email" class="text-sm font-bold text-[#252a3d]">Email address</label>
                    <input id="admin-profile-email" name="email" type="email" value="{{ $user->email }}" required maxlength="255" autocomplete="email" class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                </div>
                                    </div>
                                    <div>
                    <label for="admin-profile-role" class="text-sm font-bold text-[#252a3d]">Account role</label>
                    <input id="admin-profile-role" type="text" value="Administrator" readonly aria-describedby="admin-role-help" class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                </div>
                                    <div>
                    <label for="admin-profile-joined" class="text-sm font-bold text-[#252a3d]">Date joined</label>
                    <input id="admin-profile-joined" type="text" value="{{ $user->created_at->timezone('Asia/Manila')->format('F j, Y') }}" readonly class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                </div>
                                    <p id="admin-role-help" class="text-xs leading-5 text-[#8c93aa] sm:col-span-2">Your account role determines access to administrative features.</p>
                                </div>
                                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#ece9df] bg-[#faf9f5] px-5 py-4 sm:px-6">
                                    <p class="text-xs leading-5 text-[#8c93aa]">Review your details before saving changes.</p>
                                    <button id="admin-profile-save" type="submit" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-[#606993] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#4d567e] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><i class="fa-regular fa-floppy-disk" aria-hidden="true"></i>Save changes</button>
                                </div>
                            </form>
                        </section>
                        <section aria-labelledby="admin-security-heading" class="overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white shadow-sm">
                            <div class="flex items-start gap-3 border-b border-[#ece9df] px-5 py-5 sm:px-6">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#fff6e3] text-[#ad7d24]"><i class="fa-solid fa-lock" aria-hidden="true"></i></span>
                                <div><h2 id="admin-security-heading" class="text-xl font-extrabold text-[#252a3d]">Account security</h2><p class="mt-1 text-sm leading-6 text-[#697087]">Choose a strong, unique password for your administrator account.</p></div>
                            </div>
                            <form id="admin-password-form" method="POST" action="{{ route('admin.profile.password', ['id' => $user->id]) }}" aria-labelledby="admin-security-heading">
                                @csrf
                                @method('PATCH')
                                <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
                                    <div class="sm:col-span-2">
                                        <div>
                    <label for="admin-current-password" class="text-sm font-bold text-[#252a3d]">Current password</label>
                    <input id="admin-current-password" name="current_password" type="password" required autocomplete="current-password" placeholder="Enter your current password" class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                </div>
                                    </div>
                                    <div>
                    <label for="admin-new-password" class="text-sm font-bold text-[#252a3d]">New password</label>
                    <input id="admin-new-password" name="password" type="password" required maxlength="255" autocomplete="new-password" minlength="8" placeholder="At least 8 characters" class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                </div>
                                    <div>
                    <label for="admin-confirm-password" class="text-sm font-bold text-[#252a3d]">Confirm new password</label>
                    <input id="admin-confirm-password" name="password_confirmation" type="password" required maxlength="255" autocomplete="new-password" placeholder="Re-enter your new password" class="mt-2 h-12 w-full rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-sm text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                </div>
                                </div>
                                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#ece9df] bg-[#faf9f5] px-5 py-4 sm:px-6">
                                    <p class="max-w-sm text-xs leading-5 text-[#8c93aa]">Use a password that you do not use for other accounts.</p>
                                    <button id="admin-password-save" type="submit" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-[#606993] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#4d567e] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]"><i class="fa-solid fa-key text-xs" aria-hidden="true"></i>Update password</button>
                                </div>
                            </form>
                        </section>
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-layout>
