@props([
    'title' => 'Toko Kusen Nur Jaya',
    'maxWidth' => 'max-w-7xl',
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Text:wght@500;600;700&family=Source+Code+Pro:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col">
        <x-navbar-customer />

        <div class="{{ $maxWidth }} w-full mx-auto px-page-margin">
            <x-flash-message />
        </div>

        <main class="flex-1 {{ $maxWidth }} w-full mx-auto px-page-margin py-gutter-xl">
            {{ $slot }}
        </main>

        <footer class="border-t border-light-outline-variant bg-light-surface-container-low/70 py-5 mt-auto no-print">
            <div class="max-w-7xl mx-auto px-page-margin flex flex-col sm:flex-row items-center justify-between gap-2 text-body-sm text-light-on-surface-variant">
                <p>&copy; {{ date('Y') }} Toko Kusen PD. Nur Jaya · Spesialis Kusen &amp; Daun Jendela Kayu.</p>
                <div class="flex items-center gap-4">
                    <a href="{{ route('guide.index') }}" class="hover:text-light-primary transition-colors">Panduan Pemesanan</a>
                    <a href="{{ route('orders.track') }}" class="hover:text-light-primary transition-colors">Cek Status Pesanan</a>
                </div>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
