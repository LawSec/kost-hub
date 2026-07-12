<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Kost-Hub' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 antialiased flex flex-col lg:flex-row">

    <header class="lg:hidden bg-zinc-50 dark:bg-zinc-950 border-b border-zinc-200 dark:border-zinc-800 px-4 py-3 flex items-center justify-between sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <flux:heading size="lg" class="font-black tracking-wider text-blue-600">Kost-Hub</flux:heading>
        </div>

        @auth
        <div class="flex items-center gap-2">
            <flux:dropdown position="bottom" align="end">
                <flux:button variant="ghost" size="sm" icon="bars-3" aria-label="Menu" />
                <flux:menu class="w-56">
                    <div class="px-3 py-2 text-xs text-zinc-400 border-b border-zinc-100 dark:border-zinc-800 mb-1">
                        Menu Navigasi (<span class="capitalize">{{ auth()->user()?->role ?? 'Tamu' }}</span>)
                    </div>

                    <flux:menu.item icon="home" href="/dashboard" wire:navigate>Dashboard</flux:menu.item>
                    
                    @if(auth()->user()?->role === 'pemilik')
                        <flux:menu.item icon="squares-2x2" href="/kamar" wire:navigate>Manajemen Kamar</flux:menu.item>
                        <flux:menu.item icon="user-group" href="/penghuni" wire:navigate>Data Penghuni</flux:menu.item>
                        <flux:menu.item icon="credit-card" href="/tagihan-masuk" wire:navigate>Manajemen Tagihan</flux:menu.item>
                        <flux:navlist.item icon="banknotes" href="/pengeluaran" wire:navigate>Pengeluaran Kost</flux:navlist.item>
                    @endif

                    @if(auth()->user()?->role === 'penghuni')
                        <flux:menu.item icon="credit-card" href="/tagihan" wire:navigate>Tagihan Saya</flux:menu.item>
                        <flux:menu.item icon="cog-6-tooth" href="/pengaturan" wire:navigate>Pengaturan Akun</flux:menu.item>
                    @endif

                    <flux:menu.separator />
                    
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item icon="arrow-right-start-on-rectangle" type="submit" class="text-red-600 hover:text-red-700 w-full text-left">
                            Keluar Akun
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>

            <flux:dropdown position="bottom" align="end">
                <flux:profile 
                    avatar="{{ auth()->user()?->avatar ? asset('storage/' . auth()->user()->avatar) : '' }}" 
                    initials="{{ auth()->user()?->avatar ? '' : strtoupper(substr(auth()->user()?->name ?? 'U', 0, 2)) }}" 
                    class="cursor-pointer !w-8 !h-8"
                />
                <flux:menu class="w-48">
                    <div class="px-3 py-2 text-xs font-semibold text-zinc-700 dark:text-zinc-300 truncate">
                        {{ auth()->user()?->name }}
                    </div>
                    @if(auth()->user()?->role === 'penghuni')
                        <flux:menu.item icon="cog-6-tooth" href="/pengaturan" wire:navigate>Pengaturan</flux:menu.item>
                    @endif
                    <flux:menu.separator />
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <flux:menu.item icon="arrow-right-start-on-rectangle" type="submit" class="text-red-600 hover:text-red-700 w-full text-left">
                            Keluar Akun
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </div>
        @endauth
    </header>

    @auth
    <aside class="hidden lg:flex flex-col w-64 bg-zinc-50 dark:bg-zinc-950 border-r border-zinc-200 dark:border-zinc-800 min-h-screen p-4 shrink-0 sticky top-0">
        <div class="flex items-center gap-2 mb-6 px-2">
            <flux:heading size="xl" class="font-black tracking-wider text-blue-600">Kost-Hub</flux:heading>
        </div>

        <flux:navlist vertical class="space-y-1 flex-1">
            <flux:navlist.item icon="home" href="/dashboard" wire:navigate>Dashboard</flux:navlist.item>
            
            @if(auth()->user()?->role === 'pemilik')
                <flux:navlist.item icon="squares-2x2" href="/kamar" wire:navigate>Manajemen Kamar</flux:navlist.item>
                <flux:navlist.item icon="user-group" href="/penghuni" wire:navigate>Data Penghuni</flux:navlist.item>
                <flux:navlist.item icon="credit-card" href="/tagihan-masuk" wire:navigate>Manajemen Tagihan</flux:navlist.item>
                <flux:navlist.item icon="banknotes" href="/pengeluaran" wire:navigate>Pengeluaran Kost</flux:navlist.item>
            @endif

            @if(auth()->user()?->role === 'penghuni')
                <flux:navlist.item icon="credit-card" href="/tagihan" wire:navigate>Tagihan Saya</flux:navlist.item>
                <flux:navlist.item icon="cog-6-tooth" href="/pengaturan" wire:navigate>Pengaturan Akun</flux:navlist.item>
            @endif
        </flux:navlist>

        <div class="mt-auto pt-4 border-t border-zinc-200 dark:border-zinc-800">
            <flux:dropdown position="top" align="start" class="w-full">
                <flux:profile 
                    avatar="{{ auth()->user()?->avatar ? asset('storage/' . auth()->user()->avatar) : '' }}" 
                    initials="{{ auth()->user()?->avatar ? '' : strtoupper(substr(auth()->user()?->name ?? 'U', 0, 2)) }}" 
                    name="{{ auth()->user()?->name }}" 
                    class="cursor-pointer w-full hover:bg-zinc-100 dark:hover:bg-zinc-800/50 p-2 rounded-lg transition"
                />
                <flux:menu class="w-56">
                    <div class="px-3 py-2 text-xs text-zinc-400 border-b border-zinc-100 dark:border-zinc-800 mb-1">
                        Role: <span class="font-semibold capitalize text-zinc-700 dark:text-zinc-300">{{ auth()->user()?->role }}</span>
                    </div>
                    @if(auth()->user()?->role === 'penghuni')
                        <flux:menu.item icon="cog-6-tooth" href="/pengaturan" wire:navigate>Pengaturan</flux:menu.item>
                    @endif
                    <flux:menu.separator />
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <flux:menu.item icon="arrow-right-start-on-rectangle" type="submit" class="text-red-600 hover:text-red-700 w-full text-left">
                            Keluar Akun
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </div>
    </aside>
    @endauth

    <main class="flex-1 p-4 md:p-6 lg:p-8 min-w-0 overflow-x-hidden">
        {{ $slot }}
    </main>

    @fluxScripts

</body>
</html>