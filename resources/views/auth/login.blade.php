<x-layouts.app title="Masuk — Toko Kusen Nur Jaya" maxWidth="max-w-md">
    <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 sm:p-8 shadow-sm">
        <div class="mb-6 text-center">
            <span class="inline-flex h-12 w-12 items-center justify-center rounded bg-brand-amber text-on-brand-amber mb-3">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">carpenter</span>
            </span>
            <h1 class="font-headline text-headline-lg text-light-on-surface">Masuk ke Akun</h1>
            <p class="font-body text-body-md text-light-on-surface-variant mt-1">
                Pantau pesanan kusen Anda atau kelola bengkel PD. Nur Jaya.
            </p>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-light-on-surface">Alamat Email</span>
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       placeholder="nama@email.com"
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                @error('email')
                    <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-light-on-surface">Kata Sandi</span>
                <input type="password"
                       name="password"
                       required
                       placeholder="Masukkan kata sandi"
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                @error('password')
                    <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                <span class="font-body text-body-sm text-light-on-surface-variant">Ingat sesi saya</span>
            </label>

            <button type="submit"
                    class="w-full inline-flex items-center justify-center rounded bg-light-primary px-5 py-2.5 text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                <span class="font-label text-label-lg">Masuk</span>
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-light-outline-variant text-center">
            <p class="font-body text-body-md text-light-on-surface-variant">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-label text-label-lg text-light-primary hover:underline">Daftar sekarang</a>
            </p>
        </div>

        <div class="mt-5 rounded bg-light-surface-container-low border border-light-outline-variant p-3.5 text-body-sm text-light-on-surface-variant space-y-1">
            <p class="font-label text-label-md text-light-on-surface">Akun Demo Tersedia:</p>
            <p>Pelanggan: <span class="font-mono text-light-on-surface">nasyid@nurjaya.test</span> / <span class="font-mono">password</span></p>
            <p>Admin: <span class="font-mono text-light-on-surface">admin@nurjaya.test</span> / <span class="font-mono">password</span></p>
        </div>
    </section>
</x-layouts.app>
