<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        [x-cloak] { display: none !important; }
        .backdrop-blur-fix {
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
    </style>
</head>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (document.getElementById('auto-collapse-sidebar')) {
            const sidebar = document.getElementById('sidebar');
            if (!sidebar) return;
            sidebar.classList.remove('w-60');
            sidebar.classList.add('w-40');
        }
    });
</script>

<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>


<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900">

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white dark:bg-gray-800 shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <div class="flex min-h-screen bg-gray-100">
            @include('layouts.sidebar')

            <!-- MAIN -->
            <!--  SATU-SATUNYA PERUBAHAN ADA DI SINI -->
            <main class="flex-1 p-8 overflow-hidden transition-all duration-300">
                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Swal === 'undefined') return;

            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: @json(session('success')),
                    confirmButtonColor: '#2563eb',
                    timer: 3500,
                    timerProgressBar: true
                });
            @elseif (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: @json(session('error')),
                    confirmButtonColor: '#dc2626'
                });
            @elseif (session('warning'))
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: @json(session('warning')),
                    confirmButtonColor: '#d97706'
                });
            @elseif (session('info'))
                Swal.fire({
                    icon: 'info',
                    title: 'Informasi',
                    text: @json(session('info')),
                    confirmButtonColor: '#2563eb'
                });
            @elseif (session('status'))
                @php
                    $statusMessages = [
                        'profile-updated' => 'Profil berhasil diperbarui.',
                        'password-updated' => 'Password berhasil diperbarui.',
                        'verification-link-sent' => 'Link verifikasi baru telah dikirim ke email Anda.',
                    ];
                    $statusText = $statusMessages[session('status')] ?? session('status');
                @endphp
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: @json($statusText),
                    confirmButtonColor: '#2563eb',
                    timer: 3500,
                    timerProgressBar: true
                });
            @elseif (isset($errors) && $errors->any())
                const validationErrors = @json($errors->all());
                const errorList = document.createElement('ul');
                errorList.className = 'text-left text-sm list-disc pl-5 space-y-1';
                validationErrors.forEach(function (msg) {
                    const li = document.createElement('li');
                    li.textContent = msg;
                    errorList.appendChild(li);
                });
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal!',
                    html: errorList,
                    confirmButtonColor: '#dc2626'
                });
            @endif

            document.addEventListener('submit', function (e) {
                const form = e.target;
                if (!(form instanceof HTMLFormElement)) return;
                if (form.hasAttribute('data-no-swal') || form.dataset.confirmed === 'true') return;

                const isDeleteMethod = !!form.querySelector('input[name="_method"][value="DELETE" i]');
                if (!form.classList.contains('swal-delete-form') && !isDeleteMethod) return;

                e.preventDefault();

                Swal.fire({
                    icon: 'warning',
                    title: form.dataset.confirmTitle || 'Konfirmasi Hapus',
                    text: form.dataset.confirmText || 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: form.dataset.confirmButton || 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then(function (result) {
                    if (result.isConfirmed) {
                        form.dataset.confirmed = 'true';
                        form.submit();
                    }
                });
            });
        });
    </script>
</body>
<style>
    [x-cloak] {
        display: none !important;
    }
</style>

</html>
