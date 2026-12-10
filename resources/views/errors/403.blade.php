<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak | PT. Bridgestone Kalimantan Plantation</title>

    <!-- Tailwind CSS (Vite / CDN fallback) -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }
    </style>
</head>

<body
    class="bg-[#f8fafc] text-slate-800 antialiased min-h-screen flex flex-col justify-between selection:bg-rose-500 selection:text-white">

    <!-- Top Corporate Bar -->
    <header class="w-full bg-white border-b border-slate-200/80 shadow-xs">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logobskp2.png') }}" alt="BSKP Logo" class="h-9 w-auto object-contain"
                    onerror="this.style.display='none'">
                <div class="border-l border-slate-200 pl-3">
                    <span class="text-xs font-semibold text-slate-900 tracking-tight block">PT. Bridgestone Kalimantan
                        Plantation</span>
                    <span class="text-[11px] text-slate-400 font-medium block">Performance Management System </span>
                </div>
            </div>

            @auth
                <div
                    class="hidden sm:flex items-center gap-2 text-xs text-slate-500 bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-full">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Logged in as: <strong class="text-slate-700 font-semibold">{{ auth()->user()->name }}</strong>
                        ({{ auth()->user()->nik }})
                    </span>
                </div>
            @endauth
        </div>
    </header>

    <!-- Main Content Stage -->
    <main class="flex-1 flex items-center justify-center p-6">
        <div class="w-full max-w-2xl">

            <div class="bg-white border border-slate-200 rounded-2xl shadow-xl shadow-slate-200/50 overflow-hidden">

                <!-- Status Top Ribbon -->
                <div class="h-1.5 bg-gradient-to-r from-rose-500 via-amber-500 to-rose-600"></div>

                <div class="p-8 sm:p-10">
                    <div class="flex flex-col sm:flex-row items-start gap-6">

                        <!-- Lock Icon Container -->
                        <div
                            class="w-14 h-14 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center shrink-0 shadow-inner">
                            <svg class="w-7 h-7 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>

                        <!-- Error Message Context -->
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1.5">
                                <span
                                    class="font-mono text-xs font-semibold uppercase tracking-wider text-rose-600 bg-rose-50 px-2 py-0.5 rounded border border-rose-200">
                                    HTTP 403 Forbidden
                                </span>
                                <span class="text-xs text-slate-400">• Role Restriction</span>
                            </div>

                            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                                Hak Akses Terbatas
                            </h1>

                            <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                                {{ $exception->getMessage() ?: 'Akun Anda tidak memiliki izin atau peran (role) yang memadai untuk mengakses modul halaman ini.' }}
                            </p>

                            <!-- Operational Context Card -->
                            <div
                                class="mt-6 bg-slate-50/80 border border-slate-200 rounded-xl p-4 font-mono text-[11px] text-slate-600 space-y-1.5">
                                <div
                                    class="flex justify-between items-center pb-2 border-b border-slate-200/60 font-sans text-xs font-semibold text-slate-700">
                                    <span>Rincian Diagnostik Sesi</span>
                                    <span
                                        class="text-slate-400 font-mono text-[10px]">{{ now()->format('Y-m-d H:i:s') }}
                                        WITA</span>
                                </div>
                                <div class="grid grid-cols-3 gap-2 pt-1">
                                    <span class="text-slate-400">Endpoint:</span>
                                    <span
                                        class="col-span-2 text-slate-800 break-all font-medium">{{ request()->path() }}</span>
                                </div>
                                @auth
                                    <div class="grid grid-cols-3 gap-2">
                                        <span class="text-slate-400">Departemen:</span>
                                        <span
                                            class="col-span-2 text-slate-800 font-medium">{{ auth()->user()->dept ?? '-' }}</span>
                                    </div>
                                    <div class="grid grid-cols-3 gap-2">
                                        <span class="text-slate-400">Roles Aktif:</span>
                                        <span class="col-span-2 text-slate-800 font-medium">
                                            @if (auth()->user()->roles->count() > 0)
                                                {{ auth()->user()->roles->pluck('name')->join(', ') }}
                                            @else
                                                <span class="text-amber-600 italic">None (Standar User)</span>
                                            @endif
                                        </span>
                                    </div>
                                @endauth
                            </div>

                            <!-- Resolution Notice -->
                            <p class="mt-4 text-xs text-slate-500 leading-normal">
                                Apabila Anda memerlukan otorisasi ke halaman ini untuk kebutuhan operasional perusahaan,
                                silakan ajukan eskalasi hak akses ke departemen <span
                                    class="font-semibold text-slate-700">HRGA / IT Administrator</span>.
                            </p>

                            <!-- Action Buttons -->
                            <div class="mt-8 flex flex-wrap items-center gap-3">
                                <button type="button" onclick="window.history.back()"
                                    class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-50 hover:border-slate-400 transition-all shadow-xs">
                                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                    </svg>
                                    Kembali ke Halaman Sebelumnya
                                </button>

                                <a href="{{ route('dashboard') }}"
                                    class="inline-flex items-center gap-2 px-5 py-2 bg-slate-900 text-white rounded-lg text-xs font-semibold hover:bg-slate-800 transition-all shadow-xs">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    Dashboard Utama
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Footer Card Meta -->
                <div
                    class="bg-slate-50/70 border-t border-slate-100 px-8 py-3 text-[11px] text-slate-400 flex flex-col sm:flex-row justify-between items-center gap-2">
                    <span>BSKP Enterprise Security Subsystem</span>
                    <span class="font-mono">POL-RBAC-SEC</span>
                </div>

            </div>

        </div>
    </main>

    <!-- Page Footer -->
    <footer class="w-full py-4 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} PT. Bridgestone Kalimantan Plantation. All rights reserved.
    </footer>

</body>

</html>
