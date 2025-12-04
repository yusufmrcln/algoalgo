<x-guest-layout>
    <div class="text-center">
        <div class="mb-6">
            <h2 class="text-2xl font-semibold">Permintaan Terkirim</h2>
            <p class="text-gray-600">Jika email Anda terdaftar, kami telah mengirimkan link untuk mereset password. Periksa kotak masuk atau folder spam.</p>
        </div>

        @if(session('status'))
            <div class="alert alert-success mb-4">{{ session('status') }}</div>
        @endif

        <p class="text-sm text-gray-500">Jika Anda tidak menerima email dalam beberapa menit, Anda bisa mencoba lagi atau periksa konfigurasi email development. Panduan singkat tersedia di <code>DEVELOPMENT_MAIL_SETUP.md</code>.</p>

        <div class="mt-4">
            <a href="{{ route('login') }}" class="btn-submit">Kembali ke Login</a>
        </div>
    </div>
</x-guest-layout>
