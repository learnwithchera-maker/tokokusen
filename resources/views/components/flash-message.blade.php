@if(session('success') || session('error') || session('warning') || $errors->any())
    <div x-data="{ show: true }" x-show="show" x-cloak class="mt-4 space-y-2 no-print">
        @if(session('success'))
            <div role="alert" class="rounded-md border border-success/30 bg-success-container px-4 py-3 text-on-success-container flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-title-md mt-0.5 shrink-0">check_circle</span>
                    <div>
                        <p class="font-label text-label-lg">{{ session('success') }}</p>
                        @if(session('whatsapp_url'))
                            <a href="{{ session('whatsapp_url') }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="mt-2 inline-flex items-center gap-1.5 rounded bg-success px-3 py-1.5 text-on-success font-label text-label-md hover:opacity-90">
                                <span class="material-symbols-outlined text-body-md">chat</span>
                                <span>{{ session('whatsapp_label', 'Kirim Notifikasi via WhatsApp') }}</span>
                            </a>
                        @endif
                    </div>
                </div>
                <button type="button" @click="show = false" class="text-on-success-container/70 hover:text-on-success-container">
                    <span class="material-symbols-outlined text-title-md">close</span>
                </button>
            </div>
        @endif

        @if(session('warning'))
            <div role="alert" class="rounded-md border border-warning/30 bg-warning-container px-4 py-3 text-on-warning-container flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-title-md shrink-0">warning</span>
                    <p class="font-label text-label-lg">{{ session('warning') }}</p>
                </div>
                <button type="button" @click="show = false" class="text-on-warning-container/70 hover:text-on-warning-container">
                    <span class="material-symbols-outlined text-title-md">close</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div role="alert" class="rounded-md border border-light-error/30 bg-light-error-container px-4 py-3 text-light-on-error-container flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-title-md shrink-0">error</span>
                    <p class="font-label text-label-lg">{{ session('error') }}</p>
                </div>
                <button type="button" @click="show = false" class="text-light-on-error-container/70 hover:text-light-on-error-container">
                    <span class="material-symbols-outlined text-title-md">close</span>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="rounded-md border border-light-error/30 bg-light-error-container px-4 py-3 text-light-on-error-container">
                <div class="flex items-center justify-between gap-3 mb-1">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-title-md shrink-0">error</span>
                        <p class="font-label text-label-lg">Mohon periksa kembali isian formulir:</p>
                    </div>
                    <button type="button" @click="show = false" class="text-light-on-error-container/70 hover:text-light-on-error-container">
                        <span class="material-symbols-outlined text-title-md">close</span>
                    </button>
                </div>
                <ul class="list-disc pl-7 font-body text-body-sm space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif
