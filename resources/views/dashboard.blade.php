<x-app-layout>
    <div class="max-w-7xl mx-auto space-y-6">

        {{-- TOP ENTERPRISE HEADER --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pt-2 pb-2 border-b border-gray-200">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/logobskp2.png') }}" alt="Company Logo" class="h-11 w-auto">
                <div>
                    <h1 class="text-lg font-bold text-gray-900 leading-tight tracking-tight">
                        PT. Bridgestone Kalimantan Plantation
                    </h1>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Performance Management System &bull; Executive Dashboard
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if ($selectedPeriod)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-50 border border-indigo-200 text-indigo-700 text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                        Periode: {{ $selectedPeriod->name }} ({{ $selectedPeriod->year }})
                    </span>
                @endif

                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white border border-gray-200 shadow-sm text-xs text-gray-700">
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-gray-900 text-white font-semibold text-xs">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </span>
                    <div class="leading-tight">
                        <div class="font-semibold text-gray-900">{{ auth()->user()->name }}</div>
                        <div class="text-gray-500" style="font-size: 11px;">
                            {{ auth()->user()->dept ?? '-' }} &bull; {{ auth()->user()->status ?? 'Staff' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TITLE & QUICK NAVIGATION --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 tracking-tight">
                    Ringkasan Kinerja &amp; Penilaian Karyawan
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Pantau progres penilaian karyawan, capaian skor kriteria, dan distribusi departemen secara real-time.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('performance.periods') }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Assessments
                </a>

                <a href="{{ route('assessment.monitoring') }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white border border-gray-300 text-gray-700 text-xs font-semibold hover:bg-gray-50 shadow-sm transition">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    Monitoring
                </a>

                <a href="{{ route('criteria.index') }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white border border-gray-300 text-gray-700 text-xs font-semibold hover:bg-gray-50 shadow-sm transition">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    Master Criteria
                </a>
            </div>
        </div>

        {{-- ENTERPRISE FILTER BAR --}}
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4">
            <form method="GET" action="{{ route('dashboard') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Periode</label>
                    <select name="period_id" onchange="this.form.submit()"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        @forelse ($periods as $p)
                            <option value="{{ $p->id }}" {{ ($selectedPeriod?->id == $p->id) ? 'selected' : '' }}>
                                {{ $p->year }} - {{ $p->name }}
                            </option>
                        @empty
                            <option value="">Belum ada periode</option>
                        @endforelse
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Status</label>
                    <select name="status" onchange="this.form.submit()"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Semua Status</option>
                        @foreach ($allStatus as $s)
                            <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>
                                {{ ucfirst($s) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Departemen</label>
                    <select name="dept" onchange="this.form.submit()"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Semua Dept</option>
                        @foreach ($allDept as $d)
                            <option value="{{ $d }}" {{ request('dept') == $d ? 'selected' : '' }}>
                                {{ $d }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Jabatan</label>
                    <select name="jabatan" onchange="this.form.submit()"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Semua Jabatan</option>
                        @foreach ($allJabatan as $j)
                            <option value="{{ $j }}" {{ request('jabatan') == $j ? 'selected' : '' }}>
                                {{ $j }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Cari Karyawan</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau NIK..."
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="flex-1 px-3 py-2 rounded-lg bg-gray-900 text-white text-xs font-semibold hover:bg-gray-800 shadow-sm transition">
                        Terapkan
                    </button>
                    <a href="{{ route('dashboard') }}"
                        class="px-3 py-2 rounded-lg bg-gray-100 border border-gray-300 text-gray-700 text-xs font-semibold hover:bg-gray-200 transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- EXECUTIVE KPI SUMMARY CARDS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            {{-- Card 1: Total Karyawan --}}
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 border-l-4 border-indigo-600">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Karyawan Aktif</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($totalEmployees) }}</p>
                    </div>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </span>
                </div>
                <div class="mt-4 flex items-center justify-between text-xs text-gray-500">
                    <span>Tersebar di <strong class="text-gray-800">{{ $totalDepartments }}</strong> departemen</span>
                    <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 font-semibold">
                        Evaluator {{ $evaluatorRate }}%
                    </span>
                </div>
            </div>

            {{-- Card 2: Tingkat Penyelesaian Penilaian --}}
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 border-l-4 border-green-600">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Penilaian Selesai</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $completionRate }}%</p>
                    </div>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-green-50 text-green-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>
                <div class="mt-3 w-full bg-gray-100 rounded-full h-2 overflow-hidden">
                    <div class="bg-green-600 h-2 rounded-full" style="width: {{ min($completionRate, 100) }}%"></div>
                </div>
                <div class="mt-2 flex items-center justify-between text-xs text-gray-500">
                    <span><strong class="text-gray-800">{{ $completedCount }}</strong> selesai penuh</span>
                    <span><strong class="text-gray-800">{{ $assessedCount }}</strong>/{{ $totalEmployees }} diproses</span>
                </div>
            </div>

            {{-- Card 3: Progres Evaluator Tahap 1 & 2 --}}
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 border-l-4 border-blue-600">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Progres Penilai</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $eval1DoneCount }} <span class="text-base font-medium text-gray-400">/ {{ $eval2DoneCount }}</span></p>
                    </div>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-blue-50 text-blue-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </span>
                </div>
                <div class="mt-4 flex items-center justify-between text-xs text-gray-500">
                    <span>Tahap 1: <strong class="text-blue-700">{{ $eval1DoneCount }}</strong> &bull; Tahap 2: <strong class="text-green-700">{{ $eval2DoneCount }}</strong></span>
                    <span class="px-2 py-0.5 rounded bg-yellow-100 text-yellow-800 font-semibold">
                        {{ $notStartedCount }} pending
                    </span>
                </div>
            </div>

            {{-- Card 4: Rata-rata Skor & Master Criteria --}}
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 border-l-4 border-red-600">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Rata-rata Skor PA</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">
                            {{ number_format($averageScore, 2) }}
                            <span class="text-sm font-medium text-gray-400">/ 5.00</span>
                        </p>
                    </div>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-red-50 text-red-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                    </span>
                </div>
                <div class="mt-4 flex items-center justify-between text-xs text-gray-500">
                    <span>Skala kualitatif (I &ndash; V)</span>
                    <span class="px-2 py-0.5 rounded bg-gray-100 text-gray-700 font-semibold">
                        {{ $totalCriteria }} Kriteria
                    </span>
                </div>
            </div>
        </div>

        {{-- ANALYTICS CHARTS ROW 1 --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Chart 1: Progress Penilaian per Departemen --}}
            <div class="lg:col-span-2 bg-white border border-gray-200 rounded-xl shadow-sm p-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-gray-900">Progres Penilaian per Departemen</h3>
                        <p class="text-xs text-gray-500">Perbandingan status penyelesaian penilaian antar departemen</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-gray-100 text-gray-700 text-xs font-medium">
                        {{ count($deptChartData['labels']) }} Departemen
                    </span>
                </div>

                @if (count($deptChartData['labels']) > 0)
                    <div class="relative" style="height: 290px;">
                        <canvas id="deptProgressChart"></canvas>
                    </div>
                @else
                    <div class="flex items-center justify-center h-64 text-sm text-gray-400 bg-gray-50 rounded-lg border border-dashed border-gray-200">
                        Belum ada data departemen untuk ditampilkan.
                    </div>
                @endif
            </div>

            {{-- Chart 2: Donut Status Penyelesaian --}}
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex flex-col justify-between">
                <div>
                    <h3 class="text-base font-bold text-gray-900">Komposisi Status Penilaian</h3>
                    <p class="text-xs text-gray-500">Proporsi penyelesaian seluruh karyawan</p>
                </div>

                @if ($totalEmployees > 0)
                    <div class="relative my-4 flex items-center justify-center" style="height: 200px;">
                        <canvas id="completionDonutChart"></canvas>
                    </div>
                    <div class="space-y-2 border-t border-gray-100 pt-3 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="flex items-center gap-2 text-gray-700">
                                <span class="w-2.5 h-2.5 rounded-full bg-green-500"></span>
                                Selesai (Tahap 1 &amp; 2)
                            </span>
                            <span class="font-bold text-gray-900">{{ $completedCount }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="flex items-center gap-2 text-gray-700">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                                Proses (Tahap 1)
                            </span>
                            <span class="font-bold text-gray-900">{{ $stage1Count }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="flex items-center gap-2 text-gray-700">
                                <span class="w-2.5 h-2.5 rounded-full bg-gray-300"></span>
                                Belum Dinilai
                            </span>
                            <span class="font-bold text-gray-900">{{ $notStartedCount }}</span>
                        </div>
                    </div>
                @else
                    <div class="flex items-center justify-center h-64 text-sm text-gray-400 bg-gray-50 rounded-lg border border-dashed border-gray-200">
                        Belum ada data penilaian.
                    </div>
                @endif
            </div>
        </div>

        {{-- ANALYTICS CHARTS ROW 2 --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Chart 3: Rata-rata Skor per Kriteria --}}
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold text-gray-900">Rata-rata Skor per Kriteria Penilaian</h3>
                        <p class="text-xs text-gray-500">Evaluasi kekuatan dan area peningkatan pada setiap aspek (skala 1&ndash;5)</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 text-xs font-semibold">
                        {{ $totalCriteria }} Aspek
                    </span>
                </div>

                @if (count($criteriaChartData['labels']) > 0)
                    <div class="relative" style="height: 290px;">
                        <canvas id="criteriaAvgChart"></canvas>
                    </div>
                @else
                    <div class="flex items-center justify-center h-64 text-sm text-gray-400 bg-gray-50 rounded-lg border border-dashed border-gray-200">
                        Master criteria penilaian belum tersedia.
                    </div>
                @endif
            </div>

            {{-- Chart 4: Distribusi Grade KPI Kualitatif / Status Kepegawaian --}}
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold text-gray-900">{{ $secondaryChartData['title'] }}</h3>
                        <p class="text-xs text-gray-500">{{ $secondaryChartData['subtitle'] }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-md bg-indigo-50 text-indigo-700 text-xs font-semibold uppercase">
                        {{ $secondaryChartData['mode'] === 'grade' ? 'KPI Grade' : 'Headcount' }}
                    </span>
                </div>

                @if (count($secondaryChartData['labels']) > 0)
                    <div class="relative" style="height: 290px;">
                        <canvas id="secondaryBarChart"></canvas>
                    </div>
                @else
                    <div class="flex items-center justify-center h-64 text-sm text-gray-400 bg-gray-50 rounded-lg border border-dashed border-gray-200">
                        Belum ada data untuk grafik ini.
                    </div>
                @endif
            </div>
        </div>

        {{-- EMPLOYEE DIRECTORY & ASSESSMENT STATUS TABLE --}}
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-base font-bold text-gray-900">Direktori Karyawan &amp; Status Penilaian</h3>
                    <p class="text-xs text-gray-500">
                        Menampilkan {{ $employees->count() }} dari {{ number_format($totalEmployees) }} karyawan aktif
                        @if ($selectedPeriod)
                            &bull; Periode {{ $selectedPeriod->year }}
                        @endif
                    </p>
                </div>

                <div class="flex items-center gap-2 text-xs">
                    <span class="px-2.5 py-1 rounded-full bg-green-100 text-green-800 font-semibold">
                        Selesai: {{ $completedCount }}
                    </span>
                    <span class="px-2.5 py-1 rounded-full bg-blue-100 text-blue-800 font-semibold">
                        Tahap 1: {{ $stage1Count }}
                    </span>
                    <span class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-700 font-semibold">
                        Pending: {{ $notStartedCount }}
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead class="bg-gray-50 text-gray-600 uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3 text-center font-semibold w-12">No</th>
                            <th class="px-4 py-3 text-left font-semibold">NIK</th>
                            <th class="px-4 py-3 text-left font-semibold">Nama Karyawan</th>
                            <th class="px-4 py-3 text-left font-semibold">Departemen</th>
                            <th class="px-4 py-3 text-left font-semibold">Jabatan</th>
                            <th class="px-4 py-3 text-center font-semibold">Status Kerja</th>
                            <th class="px-4 py-3 text-center font-semibold">Status Penilaian</th>
                            <th class="px-4 py-3 text-center font-semibold">Rata-rata Skor</th>
                            @if ($selectedPeriod && auth()->user()->hasRole(['HRD', 'administrator', 'inputer']))
                                <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse ($employees as $index => $emp)
                            @php
                                $meta = $employeeAssessmentMeta[$emp->nik] ?? ['stage' => 'Belum Dinilai', 'avg_score' => null];
                                $stageBadge = match ($meta['stage']) {
                                    'Selesai' => 'bg-green-100 text-green-800 border-green-200',
                                    'Tahap 1' => 'bg-blue-100 text-blue-800 border-blue-200',
                                    default   => 'bg-gray-100 text-gray-600 border-gray-200',
                                };
                            @endphp
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-2.5 text-center text-gray-500">
                                    {{ $employees->firstItem() + $index }}
                                </td>
                                <td class="px-4 py-2.5 font-mono text-gray-700 whitespace-nowrap">
                                    {{ $emp->nik }}
                                </td>
                                <td class="px-4 py-2.5 font-semibold text-gray-900 whitespace-nowrap">
                                    {{ $emp->name }}
                                </td>
                                <td class="px-4 py-2.5 text-gray-700 whitespace-nowrap">
                                    {{ $emp->dept ?? '-' }}
                                </td>
                                <td class="px-4 py-2.5 text-gray-600 whitespace-nowrap">
                                    {{ $emp->jabatan ?? '-' }}
                                </td>
                                <td class="px-4 py-2.5 text-center whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded bg-gray-100 text-gray-700 font-medium">
                                        {{ $emp->status ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-4 py-2.5 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border font-semibold {{ $stageBadge }}">
                                        {{ $meta['stage'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-2.5 text-center font-semibold text-gray-800 whitespace-nowrap">
                                    @if ($meta['avg_score'] !== null)
                                        {{ number_format($meta['avg_score'], 2) }} <span class="text-gray-400 font-normal">/ 5</span>
                                    @else
                                        <span class="text-gray-400 font-normal">-</span>
                                    @endif
                                </td>
                                @if ($selectedPeriod && auth()->user()->hasRole(['HRD', 'administrator', 'inputer']))
                                    <td class="px-4 py-2.5 text-center whitespace-nowrap">
                                        <a href="{{ route('performance.input', ['periodId' => $selectedPeriod->id, 'nik' => $emp->nik]) }}"
                                            class="inline-flex items-center px-2.5 py-1 rounded bg-indigo-50 text-indigo-700 hover:bg-indigo-100 font-semibold transition">
                                            Penilaian
                                        </a>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-8 text-center text-gray-500 text-sm">
                                    Data karyawan tidak ditemukan untuk filter yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($employees->hasPages())
                <div class="px-6 py-3 border-t border-gray-100 bg-gray-50">
                    {{ $employees->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- CHART.JS SCRIPTS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') return;

            Chart.defaults.font.family = "'Figtree', system-ui, -apple-system, sans-serif";
            Chart.defaults.color = '#6b7280';

            const deptChartEl = document.getElementById('deptProgressChart');
            if (deptChartEl) {
                const deptData = @json($deptChartData);
                new Chart(deptChartEl, {
                    type: 'bar',
                    data: {
                        labels: deptData.labels,
                        datasets: [
                            {
                                label: 'Selesai (Tahap 1 & 2)',
                                data: deptData.done,
                                backgroundColor: '#10b981',
                                borderRadius: 4,
                            },
                            {
                                label: 'Proses (Tahap 1)',
                                data: deptData.stage1,
                                backgroundColor: '#3b82f6',
                                borderRadius: 4,
                            },
                            {
                                label: 'Belum Dinilai',
                                data: deptData.pending,
                                backgroundColor: '#d1d5db',
                                borderRadius: 4,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'top', align: 'end' },
                            tooltip: { mode: 'index', intersect: false }
                        },
                        scales: {
                            x: { stacked: true, grid: { display: false } },
                            y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } }
                        }
                    }
                });
            }

            const donutEl = document.getElementById('completionDonutChart');
            if (donutEl) {
                const completionData = @json($completionChartData);
                new Chart(donutEl, {
                    type: 'doughnut',
                    data: {
                        labels: completionData.labels,
                        datasets: [{
                            data: completionData.data,
                            backgroundColor: ['#10b981', '#3b82f6', '#e5e7eb'],
                            borderWidth: 2,
                            borderColor: '#ffffff',
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: { display: false }
                        }
                    }
                });
            }

            const criteriaEl = document.getElementById('criteriaAvgChart');
            if (criteriaEl) {
                const criteriaData = @json($criteriaChartData);
                new Chart(criteriaEl, {
                    type: 'bar',
                    data: {
                        labels: criteriaData.labels,
                        datasets: [{
                            label: 'Rata-rata Skor',
                            data: criteriaData.data,
                            backgroundColor: criteriaData.data.map(function (v) {
                                if (v >= 4) return '#10b981';
                                if (v >= 3) return '#4f46e5';
                                if (v > 0) return '#f59e0b';
                                return '#e5e7eb';
                            }),
                            borderRadius: 4,
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            x: { min: 0, max: 5, ticks: { stepSize: 1 } },
                            y: { grid: { display: false } }
                        }
                    }
                });
            }

            const secondaryEl = document.getElementById('secondaryBarChart');
            if (secondaryEl) {
                const secondaryData = @json($secondaryChartData);
                new Chart(secondaryEl, {
                    type: 'bar',
                    data: {
                        labels: secondaryData.labels,
                        datasets: [{
                            label: secondaryData.mode === 'grade' ? 'Jumlah Karyawan' : 'Total Karyawan',
                            data: secondaryData.data,
                            backgroundColor: ['#4f46e5', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'],
                            borderRadius: 6,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            x: { grid: { display: false } },
                            y: { beginAtZero: true, ticks: { precision: 0 } }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
