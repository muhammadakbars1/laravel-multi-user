<x-guest-layout>
    @php
        $projectOwnerName = config('project.owner_name');
        $projectSignature = config('project.signature');
    @endphp

    <div class="min-h-screen bg-[#f5f7fb]">
        <div class="mx-auto grid min-h-screen max-w-7xl lg:grid-cols-[0.95fr_1.05fr]">
            <section class="relative hidden overflow-hidden bg-slate-950 px-10 py-10 text-white lg:flex lg:flex-col lg:justify-between">
                <div>
                    <a href="{{ url('/') }}" class="flex items-center gap-3">
                        <span class="grid h-11 w-11 place-items-center rounded-lg bg-white text-sm font-black text-slate-950">MU</span>
                        <span>
                            <span class="block text-lg font-black leading-tight">Multi User Portal</span>
                            <span class="flex items-center gap-1.5 text-xs font-semibold text-cyan-200">
                                <span aria-hidden="true">◆</span>
                                <span>{{ $projectSignature }}</span>
                            </span>
                        </span>
                    </a>

                    <div class="mt-16 max-w-xl">
                        <p class="inline-flex rounded-lg bg-white/10 px-3 py-2 text-sm font-bold text-cyan-100">Secure multi-user workspace</p>
                        <h1 class="mt-6 text-5xl font-black leading-[1.04] tracking-normal">
                            Masuk sekali, bekerja sesuai role.
                        </h1>
                        <p class="mt-5 text-base leading-8 text-slate-300">
                            Dashboard super admin, admin, dan user dipisahkan dengan jelas. Akses lebih tenang, alur kerja lebih cepat.
                        </p>
                        <p class="mt-5 text-sm font-semibold text-cyan-200">
                            {{ $projectSignature }}
                        </p>
                    </div>
                </div>

                <div class="rounded-lg border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/20">
                    <div class="grid grid-cols-3 gap-3">
                        <div class="rounded-lg bg-white p-4 text-slate-950">
                            <p class="text-xs font-bold text-slate-500">Admin</p>
                            <p class="mt-2 text-2xl font-black">Full</p>
                        </div>
                        <div class="rounded-lg bg-cyan-400 p-4 text-slate-950">
                            <p class="text-xs font-bold text-cyan-950/70">Admin</p>
                            <p class="mt-2 text-2xl font-black">CRUD</p>
                        </div>
                        <div class="rounded-lg bg-emerald-400 p-4 text-slate-950">
                            <p class="text-xs font-bold text-emerald-950/70">User</p>
                            <p class="mt-2 text-2xl font-black">Read</p>
                        </div>
                    </div>

                    <div class="mt-5 rounded-lg bg-slate-900 p-4">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-bold text-slate-200">Role access health</span>
                            <span class="rounded-md bg-emerald-400/15 px-2 py-1 text-xs font-bold text-emerald-200">Protected</span>
                        </div>
                        <div class="mt-4 h-2 rounded-full bg-white/10">
                            <div class="h-2 w-[87%] rounded-full bg-cyan-400"></div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-8">
                <div class="w-full max-w-md">
                    <div class="mb-8 flex items-center justify-between lg:hidden">
                        <a href="{{ url('/') }}" class="flex items-center gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-lg bg-slate-950 text-xs font-black text-white">MU</span>
                            <span>
                                <span class="block font-black leading-tight">Multi User Portal</span>
                                <span class="flex items-center gap-1.5 text-xs font-semibold text-slate-500">
                                    <span aria-hidden="true">◆</span>
                                    <span>{{ $projectSignature }}</span>
                                </span>
                            </span>
                        </a>
                        <a href="{{ route('contents.public.index') }}" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-bold text-slate-600 shadow-sm">
                            Konten
                        </a>
                    </div>

                    <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-xl shadow-slate-900/8 sm:p-8">
                        <div>
                            <p class="text-sm font-bold text-cyan-700">Selamat datang kembali</p>
                            <h2 class="mt-2 text-3xl font-black tracking-normal text-slate-950">Login Portal</h2>
                            <p class="mt-3 text-sm leading-6 text-slate-500">Gunakan akun yang sudah dibuat admin, atau akun demo dari seeder.</p>
                        </div>

                        <x-auth-session-status class="mt-5" :status="session('status')" />

                        <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-5">
                            @csrf

                            <div>
                                <label for="email" class="block text-sm font-bold text-slate-700">Email</label>
                                <input
                                    id="email"
                                    class="mt-2 block w-full rounded-lg border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-cyan-500 focus:ring-cyan-500"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="superadmin@example.test"
                                >
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <div>
                                <div class="flex items-center justify-between">
                                    <label for="password" class="block text-sm font-bold text-slate-700">Password</label>
                                    @if (Route::has('password.request'))
                                        <a class="text-sm font-bold text-cyan-700 transition hover:text-cyan-900" href="{{ route('password.request') }}">
                                            Lupa password?
                                        </a>
                                    @endif
                                </div>
                                <input
                                    id="password"
                                    class="mt-2 block w-full rounded-lg border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-cyan-500 focus:ring-cyan-500"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan password"
                                >
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <div class="flex items-center justify-between gap-4">
                                <label for="remember_me" class="inline-flex items-center">
                                    <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-cyan-600 shadow-sm focus:ring-cyan-500" name="remember">
                                    <span class="ms-2 text-sm font-medium text-slate-600">Ingat saya</span>
                                </label>
                                <a href="{{ route('register') }}" class="text-sm font-bold text-slate-700 transition hover:text-slate-950">
                                    Daftar
                                </a>
                            </div>

                            <button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-slate-950 px-5 py-3 text-sm font-black text-white shadow-lg shadow-slate-900/10 transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2">
                                Masuk
                            </button>
                        </form>
                    </div>

                    <div class="mt-5 grid gap-3 sm:grid-cols-3">
                        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                            <p class="text-xs font-black text-slate-500">ADMIN</p>
                            <p class="mt-2 break-words text-sm font-bold text-slate-900">superadmin@example.test</p>
                        </div>
                        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                            <p class="text-xs font-black text-slate-500">DOSEN</p>
                            <p class="mt-2 break-words text-sm font-bold text-slate-900">admin@example.test</p>
                        </div>
                        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                            <p class="text-xs font-black text-slate-500">USER</p>
                            <p class="mt-2 break-words text-sm font-bold text-slate-900">user@example.test</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-guest-layout>
