<dialog id="add-user-modal" aria-labelledby="add-user-title" class="m-auto max-h-[calc(100dvh_-_2rem)] w-[calc(100%_-_2rem)] max-w-2xl overflow-hidden rounded-[1.75rem] border border-[#e8e4d7] bg-white p-0 text-[#252a3d] shadow-2xl backdrop:bg-[#252a3d]/60 backdrop:backdrop-blur-sm">
    <form id="add-user-form" action="{{ route('admin.users.store') }}" method="POST" class="flex max-h-[calc(100dvh_-_2rem)] min-w-0 flex-col">
        @csrf
        <div class="flex shrink-0 items-start justify-between gap-3 border-b border-[#ece9df] px-5 py-5 sm:px-6">
            <div class="flex min-w-0 items-start gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#eef0f8] text-[#606993]">
                    <i class="fa-solid fa-user-shield" aria-hidden="true"></i>
                </span>
                <div class="min-w-0">
                    <h2 id="add-user-title" class="text-xl font-extrabold tracking-tight text-[#252a3d]">Add user</h2>
                    <p id="add-user-description" class="mt-1 text-sm leading-6 text-[#697087]">Create an account for a campus responder or administrator.</p>
                </div>
            </div>
            <button type="button" onclick="document.querySelector('#add-user-modal').close()" aria-label="Close add user dialog" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-[#8c93aa] transition hover:bg-[#eef0f8] hover:text-[#606993] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993]">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>

        <div class="min-h-0 flex-1 overflow-y-auto overscroll-contain p-5 sm:p-6">
            <div class="grid min-w-0 gap-5 sm:grid-cols-2">
                <div>
                    <label for="add-user-first-name" class="text-sm font-bold text-[#252a3d]">First name</label>
                    <input id="add-user-first-name" name="first_name" type="text" placeholder="Enter first name" required maxlength="255" autocomplete="given-name" autofocus class="mt-2 h-12 w-full min-w-0 rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-base text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10 sm:text-sm">
                </div>
                <div>
                    <label for="add-user-last-name" class="text-sm font-bold text-[#252a3d]">Last name</label>
                    <input id="add-user-last-name" name="last_name" type="text" placeholder="Enter last name" required maxlength="255" autocomplete="family-name" class="mt-2 h-12 w-full min-w-0 rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-base text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10 sm:text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label for="add-user-email" class="text-sm font-bold text-[#252a3d]">Email address</label>
                    <input id="add-user-email" name="email" type="email" placeholder="Enter email address" required maxlength="255" autocomplete="email" class="mt-2 h-12 w-full min-w-0 rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-base text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10 sm:text-sm">
                </div>
                <div>
                    <label for="add-user-password" class="text-sm font-bold text-[#252a3d]">Password</label>
                    <input id="add-user-password" name="password" type="password" placeholder="Enter a password" required minlength="8" maxlength="255" autocomplete="new-password" aria-describedby="add-user-password-help" class="mt-2 h-12 w-full min-w-0 rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-base text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10 sm:text-sm">
                    <p id="add-user-password-help" class="mt-2 text-xs leading-5 text-[#8c93aa]">Use at least 8 characters.</p>
                </div>
                <div>
                    <label for="add-user-password-confirmation" class="text-sm font-bold text-[#252a3d]">Confirm password</label>
                    <input id="add-user-password-confirmation" name="password_confirmation" type="password" placeholder="Re-enter the password" required minlength="8" maxlength="255" autocomplete="new-password" class="mt-2 h-12 w-full min-w-0 rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-base text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10 sm:text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label for="add-user-role" class="text-sm font-bold text-[#252a3d]">Account role</label>
                    <select id="add-user-role" name="role" aria-describedby="add-user-role-help" class="mt-2 h-12 w-full min-w-0 rounded-xl border border-[#dfe2eb] bg-[#fafbfe] px-4 text-base text-[#252a3d] outline-none transition placeholder:text-[#9ca4b7] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10 sm:text-sm">
                        <option value="responder">Responder</option>
                        <option value="admin">Administrator</option>
                    </select>
                    <p id="add-user-role-help" class="mt-2 text-xs leading-5 text-[#8c93aa]">The account role determines which workspace the user can access.</p>
                </div>
            </div>
        </div>

        <div class="flex shrink-0 flex-col-reverse gap-3 border-t border-[#ece9df] bg-[#faf9f5] px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
            <button type="button" onclick="document.querySelector('#add-user-modal').close()" class="inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-[#dfe2eb] bg-white px-5 py-2.5 text-sm font-bold text-[#606993] transition hover:border-[#606993] hover:bg-[#eef0f8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993] sm:w-auto">Cancel</button>
            <button id="add-user-save" type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-[#606993] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#4d567e] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#606993] disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                Add user
            </button>
        </div>
    </form>
</dialog>
