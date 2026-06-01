<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-100 text-slate-900">
        @php
            $user = auth()->user();
            $projectOwnerName = config('project.owner_name');
            $projectSignature = config('project.signature');

            $menuItems = [
                ['label' => 'Konten Publik', 'route' => 'contents.public.index', 'patterns' => ['contents.public.*'], 'icon' => 'globe'],
            ];

            if ($user?->hasRole('super_admin')) {
                $menuItems = array_merge([
                    ['label' => 'Dashboard Super Admin', 'route' => 'super-admin.dashboard', 'patterns' => ['super-admin.dashboard'], 'icon' => 'dashboard'],
                    ['label' => 'Kelola User', 'route' => 'super-admin.users.index', 'patterns' => ['super-admin.users.*'], 'icon' => 'users'],
                ], $menuItems);
            }

            if ($user?->hasRole('admin')) {
                $menuItems = array_merge([
                    ['label' => 'Dashboard Admin', 'route' => 'admin.dashboard', 'patterns' => ['admin.dashboard'], 'icon' => 'dashboard'],
                    ['label' => 'Kelola Konten', 'route' => 'admin.contents.index', 'patterns' => ['admin.contents.*'], 'icon' => 'document'],
                ], $menuItems);
            }

            if ($user?->hasRole('user')) {
                $menuItems = array_merge([
                    ['label' => 'Dashboard User', 'route' => 'user.dashboard', 'patterns' => ['user.dashboard'], 'icon' => 'dashboard'],
                ], $menuItems);
            }

            $formattedBalance = $user ? 'Rp '.number_format((float) $user->balance, 2, ',', '.') : null;
        @endphp

        <div
            x-data="{
                sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true',
                mobileMenuOpen: false,
                sidebarAccountOpen: false,
                mobileAccountOpen: false,
            }"
            x-effect="localStorage.setItem('sidebarCollapsed', sidebarCollapsed)"
            @keydown.escape.window="mobileMenuOpen = false; sidebarAccountOpen = false; mobileAccountOpen = false"
            class="min-h-screen lg:flex"
        >
            <aside
                class="relative hidden lg:flex lg:flex-col bg-slate-900 text-slate-100 transition-all duration-200"
                :class="sidebarCollapsed ? 'lg:w-20' : 'lg:w-72'"
            >
                <button
                    type="button"
                    class="absolute -right-3 top-7 z-20 grid h-7 w-7 place-items-center rounded-full border border-slate-700 bg-slate-900 text-slate-300 shadow-lg shadow-slate-950/20 transition hover:border-cyan-400 hover:bg-cyan-500 hover:text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:ring-offset-2 focus:ring-offset-slate-900"
                    @click="sidebarCollapsed = ! sidebarCollapsed"
                    :aria-label="sidebarCollapsed ? 'Perbesar menu' : 'Minimize menu'"
                    :title="sidebarCollapsed ? 'Perbesar menu' : 'Minimize menu'"
                >
                    <svg x-show="! sidebarCollapsed" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 0 1-.02 1.06L9.06 10l3.71 3.71a.75.75 0 1 1-1.06 1.06l-4.24-4.24a.75.75 0 0 1 0-1.06l4.24-4.24a.75.75 0 0 1 1.08 0Z" clip-rule="evenodd" />
                    </svg>
                    <svg x-show="sidebarCollapsed" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L10.94 10 7.23 6.29a.75.75 0 1 1 1.06-1.06l4.24 4.24a.75.75 0 0 1 0 1.06l-4.24 4.24a.75.75 0 0 1-1.08 0Z" clip-rule="evenodd" />
                    </svg>
                </button>

                <div class="border-b border-slate-800 px-4 py-5">
                    <div class="flex items-center" :class="sidebarCollapsed ? 'justify-center' : 'justify-start'">
                        <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3" :class="sidebarCollapsed ? 'justify-center' : 'justify-start'">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-cyan-500 text-sm font-black text-white">MU</span>
                            <span x-show="! sidebarCollapsed" x-cloak class="min-w-0">
                                <span class="block text-xs uppercase tracking-widest text-slate-400">Sistem Multi User</span>
                                <span class="mt-1 block truncate text-xl font-bold">Multi User Portal</span>
                                <span class="mt-1 flex items-center gap-1.5 text-xs font-semibold text-cyan-200">
                                    <span aria-hidden="true">◆</span>
                                    <span class="truncate">{{ $projectSignature }}</span>
                                </span>
                            </span>
                        </a>
                    </div>
                </div>
                <nav class="flex-1 space-y-2 px-3 py-6">
                    @foreach ($menuItems as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            title="{{ $item['label'] }}"
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs(...$item['patterns']) ? 'bg-cyan-500 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                            :class="sidebarCollapsed ? 'justify-center' : 'justify-start'"
                        >
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-md bg-white/10">
                                <x-nav-icon :name="$item['icon']" />
                            </span>
                            <span x-show="! sidebarCollapsed" x-cloak class="truncate">
                                {{ $item['label'] }}
                            </span>
                        </a>
                    @endforeach
                </nav>
                <div class="relative border-t border-slate-800 px-4 py-4 text-sm text-slate-300" @click.outside="sidebarAccountOpen = false">
                    <div x-show="! sidebarCollapsed" x-cloak class="mb-3 rounded-lg border border-slate-800 bg-slate-950/40 px-3 py-2">
                        <span class="block text-[11px] font-bold uppercase tracking-wide text-slate-500">Credit</span>
                        <span class="block truncate text-sm font-semibold text-slate-200">{{ $projectOwnerName }}</span>
                    </div>

                    @auth
                        <button
                            type="button"
                            class="flex w-full items-center gap-3 rounded-lg text-left transition hover:bg-slate-800"
                            :class="sidebarCollapsed ? 'justify-center p-0 hover:bg-transparent' : 'justify-start bg-slate-800/70 p-3'"
                            @click="sidebarAccountOpen = ! sidebarAccountOpen"
                            :title="sidebarCollapsed ? '{{ $user->name }}' : 'Menu akun'"
                            aria-haspopup="menu"
                        >
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-slate-800 text-xs font-black text-white" :class="sidebarCollapsed ? '' : 'bg-slate-700'">
                                {{ mb_substr($user->name, 0, 1) }}
                            </span>
                            <span x-show="! sidebarCollapsed" x-cloak class="min-w-0">
                                <span class="block truncate font-semibold">{{ $user->name }}</span>
                                <span class="block truncate text-slate-400">{{ $user->email }}</span>
                                <span class="mt-1 block text-xs font-bold text-cyan-200">{{ $formattedBalance }}</span>
                            </span>
                            <svg x-show="! sidebarCollapsed" x-cloak xmlns="http://www.w3.org/2000/svg" class="ms-auto h-4 w-4 shrink-0 text-slate-400 transition" :class="sidebarAccountOpen ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div
                            x-show="sidebarAccountOpen && ! sidebarCollapsed"
                            x-cloak
                            x-transition
                            class="mt-3 grid grid-cols-2 gap-2"
                            role="menu"
                        >
                            <a href="{{ route('profile.edit') }}" class="inline-flex items-center justify-center rounded-lg bg-slate-800 px-3 py-2 text-sm font-semibold text-slate-100 transition hover:bg-slate-700" role="menuitem">
                                Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-rose-500 px-3 py-2 text-sm font-semibold text-white transition hover:bg-rose-600" role="menuitem">
                                    Keluar
                                </button>
                            </form>
                        </div>

                        <div
                            x-show="sidebarAccountOpen && sidebarCollapsed"
                            x-cloak
                            x-transition
                            class="absolute bottom-4 left-full z-30 ms-3 w-48 overflow-hidden rounded-xl border border-slate-700 bg-slate-900 shadow-xl shadow-slate-950/30"
                            role="menu"
                        >
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-3 text-sm font-semibold text-slate-100 transition hover:bg-slate-800" role="menuitem">
                                Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-3 text-left text-sm font-semibold text-rose-200 transition hover:bg-rose-500 hover:text-white" role="menuitem">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="flex items-center gap-3 font-semibold text-white hover:text-cyan-200" :class="sidebarCollapsed ? 'justify-center' : 'justify-start'">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-slate-800 text-xs font-black">IN</span>
                            <span x-show="! sidebarCollapsed" x-cloak>Masuk ke Portal</span>
                        </a>
                    @endauth
                </div>
            </aside>

            <div class="flex-1">
                <header class="bg-white border-b border-slate-200">
                    <div class="mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between gap-4">
                        <div class="flex min-w-0 items-center gap-3">
                            <button
                                type="button"
                                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:bg-slate-50 lg:hidden"
                                @click="mobileMenuOpen = true"
                                aria-label="Buka menu"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                    <path d="M4 7h16" />
                                    <path d="M4 12h16" />
                                    <path d="M4 17h16" />
                                </svg>
                            </button>

                            <div class="min-w-0">
                            @isset($header)
                                <div class="truncate text-lg font-semibold sm:text-xl">{{ $header }}</div>
                            @else
                                <h2 class="truncate text-lg font-semibold sm:text-xl">Dashboard</h2>
                            @endisset
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                            <a href="{{ route('contents.public.index') }}" class="hidden sm:inline-flex px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-sm font-medium">
                                Konten Publik
                            </a>
                            @guest
                                <a href="{{ route('login') }}" class="inline-flex px-3 py-2 rounded-lg bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-medium">
                                    Masuk
                                </a>
                            @endguest
                        </div>
                    </div>
                </header>

                <div x-show="mobileMenuOpen" x-cloak class="fixed inset-0 z-40 lg:hidden" aria-modal="true" role="dialog">
                    <div
                        x-show="mobileMenuOpen"
                        x-transition.opacity
                        class="absolute inset-0 bg-slate-950/50"
                        @click="mobileMenuOpen = false"
                    ></div>

                    <aside
                        x-show="mobileMenuOpen"
                        x-transition:enter="transition duration-200 ease-out"
                        x-transition:enter-start="-translate-x-full"
                        x-transition:enter-end="translate-x-0"
                        x-transition:leave="transition duration-150 ease-in"
                        x-transition:leave-start="translate-x-0"
                        x-transition:leave-end="-translate-x-full"
                        class="relative flex h-full w-[min(88vw,22rem)] flex-col bg-slate-900 text-slate-100 shadow-2xl"
                    >
                        <div class="flex items-center justify-between border-b border-slate-800 px-5 py-5">
                            <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3" @click="mobileMenuOpen = false">
                                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-cyan-500 text-sm font-black text-white">MU</span>
                                <span class="min-w-0">
                                <span class="block text-xs uppercase tracking-widest text-slate-400">Sistem Multi User</span>
                                <span class="mt-1 block truncate text-lg font-bold">Multi User Portal</span>
                                <span class="mt-1 flex items-center gap-1.5 text-xs font-semibold text-cyan-200">
                                    <span aria-hidden="true">◆</span>
                                    <span class="truncate">{{ $projectSignature }}</span>
                                </span>
                            </span>
                        </a>

                            <button
                                type="button"
                                class="grid h-10 w-10 place-items-center rounded-lg text-slate-300 transition hover:bg-slate-800 hover:text-white"
                                @click="mobileMenuOpen = false"
                                aria-label="Tutup menu"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                    <path d="M18 6 6 18" />
                                    <path d="m6 6 12 12" />
                                </svg>
                            </button>
                        </div>

                        <nav class="flex-1 space-y-2 overflow-y-auto px-4 py-5">
                            @foreach ($menuItems as $item)
                                <a
                                    href="{{ route($item['route']) }}"
                                    class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold transition {{ request()->routeIs(...$item['patterns']) ? 'bg-cyan-500 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                                    @click="mobileMenuOpen = false"
                                >
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-md bg-white/10">
                                        <x-nav-icon :name="$item['icon']" />
                                    </span>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </a>
                            @endforeach
                        </nav>

                        <div class="border-t border-slate-800 px-4 py-4">
                            <div class="mb-3 rounded-lg border border-slate-800 bg-slate-950/40 px-3 py-2">
                                <span class="block text-[11px] font-bold uppercase tracking-wide text-slate-500">Credit</span>
                                <span class="flex items-center gap-1.5 text-sm font-semibold text-slate-200">
                                    <span aria-hidden="true">◆</span>
                                    <span class="truncate">{{ $projectSignature }}</span>
                                </span>
                            </div>

                            @auth
                                <button
                                    type="button"
                                    class="mb-3 flex w-full items-center gap-3 rounded-lg bg-slate-800/70 p-3 text-left transition hover:bg-slate-800"
                                    @click="mobileAccountOpen = ! mobileAccountOpen"
                                    aria-haspopup="menu"
                                >
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-slate-700 text-xs font-black text-white">
                                        {{ mb_substr($user->name, 0, 1) }}
                                    </span>
                                    <span class="min-w-0 text-sm">
                                        <span class="block truncate font-semibold">{{ $user->name }}</span>
                                        <span class="block truncate text-slate-400">{{ $user->email }}</span>
                                        <span class="mt-1 block text-xs font-bold text-cyan-200">{{ $formattedBalance }}</span>
                                    </span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="ms-auto h-4 w-4 shrink-0 text-slate-400 transition" :class="mobileAccountOpen ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                    </svg>
                                </button>

                                <div x-show="mobileAccountOpen" x-cloak x-transition role="menu">
                                    <a href="{{ route('profile.edit') }}" class="mb-2 flex w-full items-center gap-3 rounded-lg px-3 py-3 text-left text-sm font-semibold text-slate-200 transition hover:bg-slate-800 hover:text-white" @click="mobileMenuOpen = false" role="menuitem">
                                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-md bg-white/10">
                                            <x-nav-icon name="profile" />
                                        </span>
                                        Profile
                                    </a>

                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-3 text-left text-sm font-semibold text-rose-200 transition hover:bg-rose-500 hover:text-white" role="menuitem">
                                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-md bg-white/10">
                                                <x-nav-icon name="logout" />
                                            </span>
                                            Keluar
                                        </button>
                                    </form>
                                </div>
                            @else
                                <a href="{{ route('login') }}" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold text-white transition hover:bg-slate-800" @click="mobileMenuOpen = false">
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-md bg-white/10">
                                        <x-nav-icon name="profile" />
                                    </span>
                                    Masuk ke Portal
                                </a>
                            @endauth
                        </div>
                    </aside>
                </div>

                <main class="p-4 sm:p-6 lg:p-8">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
