<x-layout>
    <main class="min-h-screen w-full px-6 py-10 lg:px-16">
        <div class="mx-auto grid min-h-[calc(100vh-5rem)] w-full max-w-6xl overflow-hidden rounded-[2rem] bg-white shadow-[0_24px_70px_rgba(55,65,110,0.14)] lg:grid-cols-2">
            <section class="relative flex flex-col justify-between overflow-hidden bg-[#eef0f8] p-8 sm:p-12 lg:p-14">
                <div class="absolute -left-20 -top-20 h-64 w-64 rounded-full bg-[#d9def2]"></div>
                <div class="absolute -bottom-24 -right-20 h-72 w-72 rounded-full bg-[#dfe4f6]"></div>

                <div class="relative z-10">
                    <a href="/" class="inline-flex items-center gap-3 text-2xl font-bold text-[#606993]">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl shadow-md">
                            <img src="images/campusAlert.png" alt="">
                        </span>
                        CampusAlert
                    </a>

                    <div class="mt-12 max-w-lg lg:mt-16">
                        <h1 class="text-4xl font-bold leading-tight text-[#252a3d] sm:text-5xl">Ready when campus needs you.</h1>
                        <p class="mt-5 text-base font-medium leading-7 text-[#697087] sm:text-lg">Sign in to receive incident alerts, coordinate responses, and keep your campus informed in real time.</p>
                    </div>
                </div>

                <div class="relative z-10 mt-10 flex justify-center lg:mt-4">
                    <img src="{{ asset('images/mascoot.png') }}" alt="CampusAlert mascot" class="h-auto max-h-72 w-auto object-contain sm:max-h-102">
                </div>
            </section>

            <section class="flex items-center justify-center px-7 py-12 sm:px-14 lg:px-16">
                <div class="w-full max-w-md">
                    <div class="mb-5">
                        <h2 class="text-3xl font-bold text-[#252a3d]">Welcome back!</h2>
                        <p class="mt-2 text-[#7a8093]">Sign in to your responder or admin account.</p>
                    </div>

                    <p class="hidden font-medium p-3 border border-red-400 bg-red-50 text-center rounded text-red-400 mb-5" id="incorrectCredentials"></p>

                    <form method="POST" class="space-y-5" id="login">
                        @csrf

                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-[#34394c]">Email address</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex w-12 items-center justify-center text-[#8c93aa]">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" autocomplete="email" placeholder="name@campus.edu" class="w-full rounded-xl border @error('email') border-red-400 @else border-[#dfe2eb] @enderror bg-[#fafbfe] py-3.5 pl-12 pr-4 text-[#252a3d] outline-none transition placeholder:text-[#a9adbc] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                            </div>
                            <p class="hidden mt-2 text-sm text-red-500" id="emailError">The email field must be a valid email address.</p>
                        </div>

                        <div>
                            <label for="password" class="mb-2 block text-sm font-semibold text-[#34394c]">Password</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex w-12 items-center justify-center text-[#8c93aa]">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                <input type="password" name="password" id="password" autocomplete="current-password" placeholder="Enter your password" class="w-full rounded-xl border @error('password') border-red-400 @else border-[#dfe2eb] @enderror bg-[#fafbfe] py-3.5 pl-12 pr-12 text-[#252a3d] outline-none transition placeholder:text-[#a9adbc] focus:border-[#606993] focus:bg-white focus:ring-4 focus:ring-[#606993]/10">
                                <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-[#8c93aa] transition hover:text-[#606993]" aria-label="Show password">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                            <p class="hidden mt-2 text-sm text-red-500" id="passwordError">The password field is required.</p>
                        </div>

                        <div class="flex items-center justify-between gap-4 text-sm">
                            <label for="remember" class="flex cursor-pointer items-center gap-2.5 text-[#62697d]">
                                <input type="checkbox" name="remember" id="remember" class="h-4 w-4 rounded border-[#c9cdda] accent-[#606993]">
                                Remember me
                            </label>
                            {{-- <a href="" class="font-semibold text-[#606993] transition hover:text-[#444c78] hover:underline">Forgot password?</a> --}}
                        </div>

                        <button id="signin" type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#606993] px-5 py-3.5 font-semibold text-white shadow-lg shadow-[#606993]/20 transition hover:-translate-y-0.5 hover:bg-[#515a83] focus:outline-none focus:ring-4 focus:ring-[#606993]/20 active:translate-y-0">
                            Sign in
                        </button>
                    </form>

                    <nav aria-label="Privacy and terms" class="mt-8 flex flex-wrap items-center justify-center gap-x-5 gap-y-3 text-sm font-semibold text-[#606993]">
                        <a href="{{ route('privacy-policy') }}" class="hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#606993]">Privacy Policy</a>
                        <a href="{{ route('terms-of-use') }}" class="hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#606993]">Terms of Use</a>
                    </nav>
                    <p class="mt-4 text-center text-xs leading-6 text-[#9297a8]">Account access is limited to authorized responders and administrators.</p>
                </div>
            </section>
        </div>
    </main>

</x-layout>
