@php
    $unreadCount = 0;
    $notifications = collect();

    if (auth()->check()) {
        $notifications = \App\Models\UserNotification::query()
            ->where('user_id', auth()->id())
            ->where('target_role', 'pelanggan')
            ->latest()
            ->take(6)
            ->get();

        $unreadCount = \App\Models\UserNotification::query()
            ->where('user_id', auth()->id())
            ->where('target_role', 'pelanggan')
            ->where('is_read', false)
            ->count();
    }
@endphp

<header x-data="{ mobileOpen: false, notifOpen: false }" class="bg-header-bg text-on-header border-b border-light-primary/20 no-print">
    <div class="max-w-7xl mx-auto px-page-margin h-16 flex items-center justify-between gap-gutter-md">
        <a href="{{ route('katalog.index') }}" class="flex items-center gap-3 shrink-0">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded bg-brand-amber text-on-brand-amber">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">carpenter</span>
            </span>
            <span class="font-headline text-title-md text-on-header">Toko Kusen Nur Jaya</span>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-gutter-sm">
            <a href="{{ route('katalog.index') }}"
               class="rounded px-3.5 py-1.5 transition-colors duration-state-change ease-state-change {{ request()->routeIs('home', 'katalog.*') ? 'bg-header-pill text-on-header' : 'text-on-header/90 hover:bg-header-pill/60 hover:text-on-header' }}">
                <span class="font-label text-label-lg">Katalog</span>
            </a>
            <a href="{{ route('orders.create') }}"
               class="rounded px-3.5 py-1.5 transition-colors duration-state-change ease-state-change {{ request()->routeIs('orders.create') ? 'bg-header-pill text-on-header' : 'text-on-header/90 hover:bg-header-pill/60 hover:text-on-header' }}">
                <span class="font-label text-label-lg">Pesan Kusen</span>
            </a>
            <a href="{{ route('orders.my') }}"
               class="rounded px-3.5 py-1.5 transition-colors duration-state-change ease-state-change {{ request()->routeIs('orders.my') ? 'bg-header-pill text-on-header' : 'text-on-header/90 hover:bg-header-pill/60 hover:text-on-header' }}">
                <span class="font-label text-label-lg">Pesanan Saya</span>
            </a>
            <a href="{{ route('orders.track') }}"
               class="rounded px-3.5 py-1.5 transition-colors duration-state-change ease-state-change {{ request()->routeIs('orders.track') ? 'bg-header-pill text-on-header' : 'text-on-header/90 hover:bg-header-pill/60 hover:text-on-header' }}">
                <span class="font-label text-label-lg">Cek Status</span>
            </a>
            <a href="{{ route('guide.index') }}"
               class="rounded px-3.5 py-1.5 transition-colors duration-state-change ease-state-change {{ request()->routeIs('guide.*') ? 'bg-header-pill text-on-header' : 'text-on-header/90 hover:bg-header-pill/60 hover:text-on-header' }}">
                <span class="font-label text-label-lg">Panduan</span>
            </a>
        </nav>

        <div class="hidden md:flex items-center gap-gutter-md shrink-0">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="rounded bg-brand-amber/20 border border-brand-amber/40 px-3 py-1 text-brand-amber font-label text-label-md hover:bg-brand-amber/30 transition-colors">
                        Panel Admin
                    </a>
                @endif

                <div class="relative" @click.away="notifOpen = false">
                    <button type="button"
                            @click="notifOpen = !notifOpen"
                            class="inline-flex items-center gap-1.5 text-on-header/90 transition-colors duration-state-change ease-state-change hover:text-on-header">
                        <span class="font-label text-label-lg">Notifikasi</span>
                        @if($unreadCount > 0)
                            <span role="status" class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-light-error px-1.5 text-light-on-error tabular-nums">
                                <span class="font-label text-label-md">{{ $unreadCount }}</span>
                            </span>
                        @endif
                    </button>

                    <div x-show="notifOpen"
                         x-cloak
                         x-transition
                         class="absolute right-0 mt-3 w-80 rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-lg z-50 text-light-on-surface overflow-hidden">
                        <div class="px-4 py-3 border-b border-light-outline-variant flex items-center justify-between bg-light-surface-container-low">
                            <span class="font-label text-label-lg">Notifikasi Terbaru</span>
                            @if($unreadCount > 0)
                                <form method="POST" action="{{ route('notifications.readAll') }}">
                                    @csrf
                                    <button type="submit" class="font-label text-label-md text-light-primary hover:underline">
                                        Tandai dibaca
                                    </button>
                                </form>
                            @endif
                        </div>
                        <div class="max-h-72 overflow-y-auto divide-y divide-light-outline-variant">
                            @forelse($notifications as $notif)
                                <div class="px-4 py-3 {{ $notif->is_read ? 'bg-light-surface-container-lowest' : 'bg-light-surface-container-low' }}">
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="font-label text-label-md text-light-on-surface">{{ $notif->title }}</p>
                                        @if(! $notif->is_read)
                                            <form method="POST" action="{{ route('notifications.read', $notif) }}">
                                                @csrf
                                                <button type="submit" title="Tandai sudah dibaca" class="text-light-primary text-label-sm hover:underline shrink-0">Baca</button>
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

                <span class="font-label text-label-lg text-brand-amber">{{ auth()->user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-on-header/90 transition-colors duration-state-change ease-state-change hover:text-on-header font-label text-label-lg">
                        Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-on-header/90 transition-colors duration-state-change ease-state-change hover:text-on-header">
                    <span class="font-label text-label-lg">Masuk</span>
                </a>
                <a href="{{ route('register') }}" class="rounded bg-header-pill px-4 py-1.5 text-on-header transition-colors duration-state-change ease-state-change hover:bg-light-primary-container">
                    <span class="font-label text-label-lg">Daftar</span>
                </a>
            @endauth
        </div>

        <button type="button"
                @click="mobileOpen = !mobileOpen"
                aria-label="Buka menu navigasi"
                class="md:hidden inline-flex items-center justify-center rounded p-2 text-on-header hover:bg-header-pill">
            <span class="material-symbols-outlined text-headline-md" x-text="mobileOpen ? 'close' : 'menu'">menu</span>
        </button>
    </div>

    <div x-show="mobileOpen" x-cloak class="md:hidden border-t border-light-primary/30 bg-header-bg px-page-margin py-4 space-y-2">
        <a href="{{ route('katalog.index') }}" class="block rounded px-3 py-2 font-label text-label-lg {{ request()->routeIs('home', 'katalog.*') ? 'bg-header-pill text-on-header' : 'text-on-header/90' }}">Katalog</a>
        <a href="{{ route('orders.create') }}" class="block rounded px-3 py-2 font-label text-label-lg {{ request()->routeIs('orders.create') ? 'bg-header-pill text-on-header' : 'text-on-header/90' }}">Pesan Kusen</a>
        <a href="{{ route('orders.my') }}" class="block rounded px-3 py-2 font-label text-label-lg {{ request()->routeIs('orders.my') ? 'bg-header-pill text-on-header' : 'text-on-header/90' }}">Pesanan Saya</a>
        <a href="{{ route('orders.track') }}" class="block rounded px-3 py-2 font-label text-label-lg {{ request()->routeIs('orders.track') ? 'bg-header-pill text-on-header' : 'text-on-header/90' }}">Cek Status</a>
        <a href="{{ route('guide.index') }}" class="block rounded px-3 py-2 font-label text-label-lg {{ request()->routeIs('guide.*') ? 'bg-header-pill text-on-header' : 'text-on-header/90' }}">Panduan</a>
        <div class="pt-3 border-t border-light-primary/30 flex items-center justify-between">
            @auth
                <span class="font-label text-label-lg text-brand-amber">{{ auth()->user()->name }}</span>
                <div class="flex items-center gap-3">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="font-label text-label-md text-brand-amber underline">Panel Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded bg-header-pill px-3 py-1.5 font-label text-label-md text-on-header">Keluar</button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="font-label text-label-lg text-on-header/90">Masuk</a>
                <a href="{{ route('register') }}" class="rounded bg-header-pill px-4 py-1.5 font-label text-label-lg text-on-header">Daftar</a>
            @endauth
        </div>
    </div>
</header>
