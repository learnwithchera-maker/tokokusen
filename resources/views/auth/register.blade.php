<x-layouts.app title="Daftar Akun — Toko Kusen Nur Jaya" maxWidth="max-w-lg">
    <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 sm:p-8 shadow-sm">
        <div class="mb-6 text-center">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Daftar Akun Pelanggan</h1>
            <p class="font-body text-body-md text-light-on-surface-variant mt-1">
                Buat akun agar lebih mudah memantau riwayat pesanan dan mengunggah bukti DP.
            </p>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-light-on-surface">Nama Lengkap</span>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       placeholder="Contoh: Nasyid Hasyim"
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                @error('name')
                    <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
                @enderror
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Alamat Email</span>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           placeholder="nama@email.com"
                           class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    @error('email')
                        <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Nomor WhatsApp</span>
                    <div class="relative flex items-center">
                        <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-title-md text-light-on-surface-variant">call</span>
                        <input type="tel"
                               name="phone"
                               value="{{ old('phone') }}"
                               required
                               inputmode="numeric"
                               placeholder="0812-3456-7890"
                               class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3.5 py-2.5 text-body-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </div>
                    @error('phone')
                        <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-light-on-surface">Alamat Pengiriman (Opsional)</span>
                <textarea name="address"
                          rows="2"
                          placeholder="Alamat rumah atau proyek Anda"
                          class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('address') }}</textarea>
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Kata Sandi</span>
                    <input type="password"
                           name="password"
                           required
                           placeholder="Minimal 6 karakter"
                           class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    @error('password')
                        <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Konfirmasi Kata Sandi</span>
                    <input type="password"
                           name="password_confirmation"
                           required
                           placeholder="Ulangi kata sandi"
                           class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                </label>
            </div>

            <button type="submit"
                    class="w-full inline-flex items-center justify-center rounded bg-light-primary px-5 py-2.5 text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                <span class="font-label text-label-lg">Daftar Akun</span>
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-light-outline-variant text-center">
            <p class="font-body text-body-md text-light-on-surface-variant">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="font-label text-label-lg text-light-primary hover:underline">Masuk di sini</a>
            </p>
        </div>
    </section>
</x-layouts.app>
