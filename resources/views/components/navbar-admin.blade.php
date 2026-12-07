@php
    $adminNotifications = \App\Models\UserNotification::query()
        ->where('target_role', 'admin')
        ->latest()
        ->take(6)
        ->get();

    $unreadAdminCount = \App\Models\UserNotification::query()
        ->where('target_role', 'admin')
        ->where('is_read', false)
        ->count();
@endphp

<header x-data="{ mobileOpen: false, notifOpen: false }" class="bg-header-bg text-on-header border-b border-light-primary/20 no-print">
    <div class="max-w-7xl mx-auto px-page-margin h-16 flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded bg-brand-amber text-on-brand-amber">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">carpenter</span>
                </span>
                <span class="font-headline text-title-md text-on-header">Toko Kusen Nur Jaya</span>
            </a>
            <span class="rounded bg-header-pill px-2.5 py-0.5 text-on-header">
                <span class="font-label text-label-md">Admin</span>
            </span>
        </div>

        <nav aria-label="Navigasi Admin" class="hidden xl:flex items-center gap-0.5">
            <a href="{{ route('admin.dashboard') }}"
               class="rounded px-2.5 py-1.5 transition-colors duration-state-change ease-state-change {{ request()->routeIs('admin.dashboard') ? 'bg-header-pill text-on-header' : 'text-on-header/90 hover:bg-header-pill/60 hover:text-on-header' }}">
                <span class="font-label text-label-lg">Dashboard</span>
            </a>
            <a href="{{ route('admin.orders.index') }}"
               class="rounded px-2.5 py-1.5 transition-colors duration-state-change ease-state-change {{ request()->routeIs('admin.orders.*') ? 'bg-header-pill text-on-header' : 'text-on-header/90 hover:bg-header-pill/60 hover:text-on-header' }}">
                <span class="font-label text-label-lg">Pesanan</span>
            </a>
            <a href="{{ route('admin.catalog.index') }}"
               class="rounded px-2.5 py-1.5 transition-colors duration-state-change ease-state-change {{ request()->routeIs('admin.catalog.*') ? 'bg-header-pill text-on-header' : 'text-on-header/90 hover:bg-header-pill/60 hover:text-on-header' }}">
                <span class="font-label text-label-lg">Katalog &amp; Stok</span>
            </a>
            <a href="{{ route('admin.woods.index') }}"
               class="rounded px-2.5 py-1.5 transition-colors duration-state-change ease-state-change {{ request()->routeIs('admin.woods.*') ? 'bg-header-pill text-on-header' : 'text-on-header/90 hover:bg-header-pill/60 hover:text-on-header' }}">
                <span class="font-label text-label-lg">Kayu &amp; Harga</span>
            </a>
            <a href="{{ route('admin.finance.index') }}"
               class="rounded px-2.5 py-1.5 transition-colors duration-state-change ease-state-change {{ request()->routeIs('admin.finance.*') ? 'bg-header-pill text-on-header' : 'text-on-header/90 hover:bg-header-pill/60 hover:text-on-header' }}">
                <span class="font-label text-label-lg">Keuangan</span>
            </a>
            <a href="{{ route('admin.sizes.index') }}"
               class="rounded px-2.5 py-1.5 transition-colors duration-state-change ease-state-change {{ request()->routeIs('admin.sizes.*') ? 'bg-header-pill text-on-header' : 'text-on-header/90 hover:bg-header-pill/60 hover:text-on-header' }}">
                <span class="font-label text-label-lg">Ukuran Standar</span>
            </a>
            <a href="{{ route('admin.customers.index') }}"
               class="rounded px-2.5 py-1.5 transition-colors duration-state-change ease-state-change {{ request()->routeIs('admin.customers.*') ? 'bg-header-pill text-on-header' : 'text-on-header/90 hover:bg-header-pill/60 hover:text-on-header' }}">
                <span class="font-label text-label-lg">Pelanggan</span>
            </a>
            <a href="{{ route('admin.settings.index') }}"
               class="rounded px-2.5 py-1.5 transition-colors duration-state-change ease-state-change {{ request()->routeIs('admin.settings.*') ? 'bg-header-pill text-on-header' : 'text-on-header/90 hover:bg-header-pill/60 hover:text-on-header' }}">
                <span class="font-label text-label-lg">Pengaturan</span>
            </a>
        </nav>

        <div class="hidden xl:flex items-center gap-gutter-md shrink-0">
            <div class="relative" @click.away="notifOpen = false">
                <button type="button"
                        @click="notifOpen = !notifOpen"
                        class="inline-flex items-center gap-1.5 text-on-header/90 transition-colors duration-state-change ease-state-change hover:text-on-header">
                    <span class="font-label text-label-lg">Notifikasi</span>
                    @if($unreadAdminCount > 0)
                        <span role="status" class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-light-error px-1.5 text-light-on-error tabular-nums">
                            <span class="font-label text-label-md">{{ $unreadAdminCount }}</span>
                        </span>
                    @endif
                </button>

                <div x-show="notifOpen"
                     x-cloak
                     x-transition
                     class="absolute right-0 mt-3 w-80 rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-lg z-50 text-light-on-surface overflow-hidden">
                    <div class="px-4 py-3 border-b border-light-outline-variant flex items-center justify-between bg-light-surface-container-low">
                        <span class="font-label text-label-lg">Notifikasi Bengkel</span>
                        @if($unreadAdminCount > 0)
                            <form method="POST" action="{{ route('notifications.readAll') }}">
                                @csrf
                                <button type="submit" class="font-label text-label-md text-light-primary hover:underline">Tandai dibaca</button>
                            </form>
                        @endif
                    </div>
                    <div class="max-h-72 overflow-y-auto divide-y divide-light-outline-variant">
                        @forelse($adminNotifications as $notif)
                            <div class="px-4 py-3 {{ $notif->is_read ? 'bg-light-surface-container-lowest' : 'bg-light-surface-container-low' }}">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="font-label text-label-md text-light-on-surface">{{ $notif->title }}</p>
                                    @if(! $notif->is_read)
                                        <form method="POST" action="{{ route('notifications.read', $notif) }}">
                                            @csrf
                                            <button type="submit" class="text-light-primary text-label-sm hover:underline shrink-0">Baca</button>
                                        </form>
                                    @endif
                                </div>
                                <p class="font-body text-body-sm text-light-on-surface-variant mt-0.5">{{ $notif->message }}</p>
                                <p class="font-body text-label-sm text-light-outline mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                            </div>
                        @empty
                            <p class="px-4 py-6 text-center font-body text-body-sm text-light-on-surface-variant">Belum ada notifikasi.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <a href="{{ route('katalog.index') }}" class="text-brand-amber hover:underline font-label text-label-md">Toko</a>

            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-on-header/90 transition-colors duration-state-change ease-state-change hover:text-on-header font-label text-label-lg">
                    Keluar
                </button>
            </form>
        </div>

        <button type="button"
                @click="mobileOpen = !mobileOpen"
                aria-label="Buka menu admin"
                class="xl:hidden inline-flex items-center justify-center rounded p-2 text-on-header hover:bg-header-pill">
            <span class="material-symbols-outlined text-headline-md" x-text="mobileOpen ? 'close' : 'menu'">menu</span>
        </button>
    </div>

    <div x-show="mobileOpen" x-cloak class="xl:hidden border-t border-light-primary/30 bg-header-bg px-page-margin py-4 grid grid-cols-2 sm:grid-cols-4 gap-2">
        <a href="{{ route('admin.dashboard') }}" class="rounded px-3 py-2 font-label text-label-lg {{ request()->routeIs('admin.dashboard') ? 'bg-header-pill text-on-header' : 'text-on-header/90' }}">Dashboard</a>
        <a href="{{ route('admin.orders.index') }}" class="rounded px-3 py-2 font-label text-label-lg {{ request()->routeIs('admin.orders.*') ? 'bg-header-pill text-on-header' : 'text-on-header/90' }}">Pesanan</a>
        <a href="{{ route('admin.catalog.index') }}" class="rounded px-3 py-2 font-label text-label-lg {{ request()->routeIs('admin.catalog.*') ? 'bg-header-pill text-on-header' : 'text-on-header/90' }}">Katalog &amp; Stok</a>
        <a href="{{ route('admin.woods.index') }}" class="rounded px-3 py-2 font-label text-label-lg {{ request()->routeIs('admin.woods.*') ? 'bg-header-pill text-on-header' : 'text-on-header/90' }}">Kayu &amp; Harga</a>
        <a href="{{ route('admin.finance.index') }}" class="rounded px-3 py-2 font-label text-label-lg {{ request()->routeIs('admin.finance.*') ? 'bg-header-pill text-on-header' : 'text-on-header/90' }}">Keuangan</a>
        <a href="{{ route('admin.sizes.index') }}" class="rounded px-3 py-2 font-label text-label-lg {{ request()->routeIs('admin.sizes.*') ? 'bg-header-pill text-on-header' : 'text-on-header/90' }}">Ukuran Standar</a>
        <a href="{{ route('admin.customers.index') }}" class="rounded px-3 py-2 font-label text-label-lg {{ request()->routeIs('admin.customers.*') ? 'bg-header-pill text-on-header' : 'text-on-header/90' }}">Pelanggan</a>
        <a href="{{ route('admin.settings.index') }}" class="rounded px-3 py-2 font-label text-label-lg {{ request()->routeIs('admin.settings.*') ? 'bg-header-pill text-on-header' : 'text-on-header/90' }}">Pengaturan</a>
        <div class="col-span-2 sm:col-span-4 pt-3 border-t border-light-primary/30 flex items-center justify-between">
            <a href="{{ route('katalog.index') }}" class="font-label text-label-lg text-brand-amber">Lihat Katalog Toko</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded bg-header-pill px-4 py-1.5 font-label text-label-lg text-on-header">Keluar</button>
            </form>
        </div>
    </div>
</header>
