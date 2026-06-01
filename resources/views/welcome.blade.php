<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Multi User Portal') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#f6f8fb] font-sans text-slate-950 antialiased">
        @php
            $projectOwnerName = config('project.owner_name');
            $projectSignature = config('project.signature');
        @endphp

        <div class="min-h-screen overflow-hidden">
            <header class="mx-auto flex max-w-7xl items-center justify-between px-5 py-5 sm:px-6 lg:px-8">
                <a href="{{ url('/') }}" class="flex items-center gap-3" aria-label="Multi User Portal">
                    <span class="grid h-10 w-10 place-items-center rounded-lg bg-slate-950 text-sm font-black text-white shadow-sm">MU</span>
                    <span>
                        <span class="block text-base font-bold leading-tight">Multi User Portal</span>
                        <span class="flex items-center gap-1.5 text-xs font-semibold text-slate-500">
                            <span aria-hidden="true">◆</span>
                            <span>{{ $projectSignature }}</span>
                        </span>
                    </span>
                </a>

                <nav class="flex items-center gap-2">
                    <a href="{{ route('contents.public.index') }}" class="hidden rounded-lg px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-white hover:text-slate-950 sm:inline-flex">
                        Konten
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-lg bg-slate-950 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-950">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="rounded-lg bg-slate-950 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800">
                            Daftar
                        </a>
                    @endauth
                </nav>
            </header>

            <main>
                <section class="mx-auto grid max-w-7xl items-center gap-10 px-5 pb-16 pt-7 sm:px-6 lg:grid-cols-[0.92fr_1.08fr] lg:px-8 lg:pb-24 lg:pt-14">
                    <div class="max-w-2xl">
                        <div class="inline-flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm font-semibold text-emerald-800">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            Sistem role siap produksi · {{ $projectOwnerName }}
                        </div>

                        <h1 class="mt-7 max-w-4xl text-4xl font-black leading-[1.04] tracking-normal text-slate-950 sm:text-6xl">
                            Sistem multi-user yang rapi, aman, dan siap dipakai.
                        </h1>
                        <p class="mt-6 max-w-xl text-base leading-8 text-slate-600 sm:text-lg">
                            Satu aplikasi untuk Super Admin, Admin, dan User. Setiap role masuk ke dashboard yang tepat, mengakses menu yang relevan, dan bekerja tanpa kebingungan.
                        </p>

                        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-lg bg-slate-950 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-slate-900/10 transition hover:bg-slate-800">
                                Masuk ke Portal
                            </a>
                            <a href="{{ route('contents.public.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-950">
                                Lihat Konten Publik
                            </a>
                        </div>

                        <dl class="mt-10 grid max-w-xl grid-cols-3 gap-3">
                            <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                                <dt class="text-xs font-bold uppercase text-slate-500">Role</dt>
                                <dd class="mt-2 text-2xl font-black">3</dd>
                            </div>
                            <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                                <dt class="text-xs font-bold uppercase text-slate-500">Guard</dt>
                                <dd class="mt-2 text-2xl font-black">100%</dd>
                            </div>
                            <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                                <dt class="text-xs font-bold uppercase text-slate-500">Stack</dt>
                                <dd class="mt-2 text-2xl font-black">L12</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="relative">
                        <div class="rounded-lg border border-slate-200 bg-white shadow-2xl shadow-slate-900/12">
                            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                                <div>
                                    <p class="text-sm font-bold text-slate-950">Dashboard Super Admin</p>
                                    <p class="text-xs text-slate-500">Ringkasan sistem hari ini</p>
                                </div>
                                <div class="flex gap-1.5" aria-hidden="true">
                                    <span class="h-2.5 w-2.5 rounded-full bg-rose-400"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                                </div>
                            </div>

                            <div class="grid gap-0 lg:grid-cols-[210px_1fr]">
                                <aside class="hidden border-r border-slate-200 bg-slate-950 p-4 text-white lg:block">
                                    <div class="rounded-lg bg-white/10 px-3 py-3">
                                        <p class="text-xs text-slate-300">Masuk sebagai</p>
                                        <p class="mt-1 text-sm font-bold">Super Admin</p>
                                    </div>
                                    <div class="mt-5 space-y-2 text-sm">
                                        <div class="rounded-lg bg-cyan-500 px-3 py-2 font-semibold">Dashboard</div>
                                        <div class="rounded-lg px-3 py-2 text-slate-300">Kelola User</div>
                                        <div class="rounded-lg px-3 py-2 text-slate-300">Konten Publik</div>
                                        <div class="rounded-lg px-3 py-2 text-slate-300">Profil</div>
                                    </div>
                                </aside>

                                <div class="p-4 sm:p-6">
                                    <div class="grid gap-3 sm:grid-cols-4">
                                        <div class="rounded-lg border border-slate-200 p-4">
                                            <p class="text-xs font-semibold text-slate-500">Pengguna</p>
                                            <p class="mt-2 text-2xl font-black">128</p>
                                        </div>
                                        <div class="rounded-lg border border-slate-200 p-4">
                                            <p class="text-xs font-semibold text-slate-500">Admin</p>
                                            <p class="mt-2 text-2xl font-black">24</p>
                                        </div>
                                        <div class="rounded-lg border border-slate-200 p-4">
                                            <p class="text-xs font-semibold text-slate-500">User</p>
                                            <p class="mt-2 text-2xl font-black">104</p>
                                        </div>
                                        <div class="rounded-lg border border-slate-200 p-4">
                                            <p class="text-xs font-semibold text-slate-500">Konten</p>
                                            <p class="mt-2 text-2xl font-black">56</p>
                                        </div>
                                    </div>

                                    <div class="mt-5 grid gap-4 lg:grid-cols-[1.2fr_0.8fr]">
                                        <div class="rounded-lg border border-slate-200 p-4">
                                            <div class="flex items-center justify-between">
                                                <p class="font-bold">Aktivitas Role</p>
                                                <span class="rounded-md bg-emerald-50 px-2 py-1 text-xs font-bold text-emerald-700">Live</span>
                                            </div>
                                            <div class="mt-5 space-y-4">
                                                <div>
                                                    <div class="mb-2 flex justify-between text-xs font-semibold text-slate-500"><span>Super Admin</span><span>92%</span></div>
                                                    <div class="h-2 rounded-full bg-slate-100"><div class="h-2 w-[92%] rounded-full bg-slate-950"></div></div>
                                                </div>
                                                <div>
                                                    <div class="mb-2 flex justify-between text-xs font-semibold text-slate-500"><span>Admin</span><span>76%</span></div>
                                                    <div class="h-2 rounded-full bg-slate-100"><div class="h-2 w-[76%] rounded-full bg-cyan-500"></div></div>
                                                </div>
                                                <div>
                                                    <div class="mb-2 flex justify-between text-xs font-semibold text-slate-500"><span>User</span><span>88%</span></div>
                                                    <div class="h-2 rounded-full bg-slate-100"><div class="h-2 w-[88%] rounded-full bg-emerald-500"></div></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="rounded-lg border border-slate-200 p-4">
                                            <p class="font-bold">Akses cepat</p>
                                            <div class="mt-4 space-y-3">
                                                <div class="rounded-lg bg-slate-50 p-3">
                                                    <p class="text-sm font-bold">Role Middleware</p>
                                                    <p class="mt-1 text-xs text-slate-500">Akses dashboard terkunci per role.</p>
                                                </div>
                                                <div class="rounded-lg bg-slate-50 p-3">
                                                    <p class="text-sm font-bold">Manajemen User</p>
                                                    <p class="mt-1 text-xs text-slate-500">Admin mengelola akun dan role.</p>
                                                </div>
                                                <div class="rounded-lg bg-slate-50 p-3">
                                                    <p class="text-sm font-bold">Konten Admin</p>
                                                    <p class="mt-1 text-xs text-slate-500">Konten hanya bisa diedit pemilik.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="border-y border-slate-200 bg-white">
                    <div class="mx-auto grid max-w-7xl gap-5 px-5 py-10 sm:grid-cols-3 sm:px-6 lg:px-8">
                        <div>
                            <p class="text-sm font-black text-cyan-700">01</p>
                            <h2 class="mt-2 text-lg font-black">Routing presisi</h2>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Login mengantar user ke dashboard yang sesuai, tanpa menu asing.</p>
                        </div>
                        <div>
                            <p class="text-sm font-black text-emerald-700">02</p>
                            <h2 class="mt-2 text-lg font-black">Kontrol akses</h2>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Middleware role menjaga area super admin, admin, dan user tetap terpisah.</p>
                        </div>
                        <div>
                            <p class="text-sm font-black text-rose-700">03</p>
                            <h2 class="mt-2 text-lg font-black">Siap dikembangkan</h2>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Struktur Blade, controller, seeder, dan test dibuat bersih untuk fitur lanjut.</p>
                        </div>
                    </div>
                </section>
            </main>

            <footer class="border-t border-slate-200 bg-white">
                <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-5 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                    <span class="font-semibold text-slate-700">Multi User Portal</span>
                    <span class="flex items-center gap-1.5">
                        <span aria-hidden="true">◆</span>
                        <span>{{ $projectSignature }}</span>
                    </span>
                </div>
            </footer>
        </div>
    </body>
</html>
