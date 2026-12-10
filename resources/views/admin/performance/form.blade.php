<x-app-layout>
    @php
        $labels = [
            1 => 'Kurang',
            2 => 'Cukup',
            3 => 'Baik',
            4 => 'Sangat Baik',
            5 => 'Istimewa',
        ];

        $evalMeta = [
            1 => ['name' => 'Evaluator 1', 'theme' => 'blue', 'badge' => 'bg-blue-50 text-blue-700 border-blue-200'],
            2 => ['name' => 'Evaluator 2', 'theme' => 'green', 'badge' => 'bg-green-50 text-green-700 border-green-200'],
            3 => ['name' => 'Evaluator 3', 'theme' => 'purple', 'badge' => 'bg-purple-50 text-purple-700 border-purple-200'],
        ];

        $currentEvalMeta = $evalMeta[$evaluatorOrder] ?? ['name' => "Evaluator {$evaluatorOrder}", 'theme' => 'blue', 'badge' => 'bg-blue-50 text-blue-700 border-blue-200'];

        $totalCriteriaCount = $criteria->count();
        $myFilledCount = 0;
        foreach ($criteria as $item) {
            if ((int) ($scores[$item->id][$evaluatorOrder] ?? 0) > 0) {
                $myFilledCount++;
            }
        }
        $myProgressPct = $totalCriteriaCount > 0 ? round(($myFilledCount / $totalCriteriaCount) * 100) : 0;

        $statusBadge = match (strtolower((string) $assessment->status)) {
            'approved' => 'bg-green-100 text-green-800 border-green-200',
            'rejected' => 'bg-red-100 text-red-800 border-red-200',
            'submitted' => 'bg-blue-100 text-blue-800 border-blue-200',
            default => 'bg-yellow-100 text-yellow-800 border-yellow-200',
        };
    @endphp

    <div class="max-w-7xl mx-auto space-y-5">

        {{-- TOP ENTERPRISE HEADER --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pt-2 pb-3 border-b border-gray-200">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/logobskp2.png') }}" alt="Company Logo" class="h-11 w-auto">
                <div>
                    <h1 class="text-lg font-bold text-gray-900 leading-tight tracking-tight">
                        PT. Bridgestone Kalimantan Plantation
                    </h1>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Performance Management System &bull; Evaluasi Kinerja Karyawan
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center px-3 py-1 rounded-lg border text-xs font-semibold {{ $currentEvalMeta['badge'] }}">
                    Anda: {{ $currentEvalMeta['name'] }}
                </span>

                <span class="inline-flex items-center px-3 py-1 rounded-lg border text-xs font-semibold {{ $statusBadge }}">
                    Status: {{ strtoupper($assessment->status) }}
                </span>

                <a href="{{ route('performance.employees', $assessment->period_id) }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-white border border-gray-300 rounded-lg text-xs font-semibold text-gray-700 hover:bg-gray-50 shadow-sm transition">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Kembali ke Daftar
                </a>
            </div>
        </div>

        {{-- EMPLOYEE PROFILE & ASSESSMENT OVERVIEW CARD --}}
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="px-6 py-5 bg-gray-900 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-indigo-600 flex items-center justify-center text-lg font-bold text-white shadow">
                        {{ strtoupper(substr($user->name ?? 'K', 0, 1)) }}
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-xl font-bold tracking-tight">{{ $user->name }}</h2>
                            <span class="px-2 py-0.5 rounded bg-gray-800 border border-gray-700 text-gray-200 font-mono text-xs">
                                {{ $user->nik ?? '-' }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-300 mt-0.5">
                            {{ $user->jabatan ?? '-' }} &bull; Departemen {{ $user->dept ?? '-' }}
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4 border-t md:border-t-0 md:border-l border-gray-700 pt-3 md:pt-0 md:pl-6 text-center">
                    <div>
                        <p class="text-gray-400 uppercase tracking-wider" style="font-size: 10px;">Kriteria</p>
                        <p class="text-lg font-bold text-white">{{ $totalCriteriaCount }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 uppercase tracking-wider" style="font-size: 10px;">Terisi</p>
                        <p class="text-lg font-bold text-blue-400">
                            <span id="filledCountDisplay">{{ $myFilledCount }}</span>/{{ $totalCriteriaCount }}
                        </p>
                    </div>
                    <div>
                        <p class="text-gray-400 uppercase tracking-wider" style="font-size: 10px;">Evaluator</p>
                        <p class="text-lg font-bold text-green-400">{{ $evaluatorOrder }} / {{ $maxEvaluator }}</p>
                    </div>
                </div>
            </div>

            {{-- PROGRESS & RATING SCALE LEGEND --}}
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="flex-1 max-w-md">
                    <div class="flex items-center justify-between text-xs mb-1.5">
                        <span class="font-semibold text-gray-700">Kelengkapan Penilaian ({{ $currentEvalMeta['name'] }})</span>
                        <span id="progressPercentDisplay" class="font-bold text-indigo-700">{{ $myProgressPct }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                        <div id="progressBarFill" class="bg-indigo-600 h-2 rounded-full transition-all duration-300"
                            style="width: {{ $myProgressPct }}%"></div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="font-semibold text-gray-500 uppercase tracking-wider mr-1" style="font-size: 11px;">Skala:</span>
                    <span class="px-2.5 py-1 rounded-md bg-red-50 border border-red-200 text-red-700 font-medium"><strong>1</strong> Kurang</span>
                    <span class="px-2.5 py-1 rounded-md bg-yellow-50 border border-yellow-200 text-yellow-800 font-medium"><strong>2</strong> Cukup</span>
                    <span class="px-2.5 py-1 rounded-md bg-blue-50 border border-blue-200 text-blue-700 font-medium"><strong>3</strong> Baik</span>
                    <span class="px-2.5 py-1 rounded-md bg-indigo-50 border border-indigo-200 text-indigo-700 font-medium"><strong>4</strong> Sangat Baik</span>
                    <span class="px-2.5 py-1 rounded-md bg-green-50 border border-green-200 text-green-700 font-medium"><strong>5</strong> Istimewa</span>
                </div>
            </div>

            {{-- LOCKED WARNING BANNER --}}
            @if ($isLocked)
                <div class="mx-6 mt-5 p-4 rounded-xl bg-red-50 border border-red-200 flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <div>
                        <h3 class="text-sm font-bold text-red-800">Formulir Penilaian Terkunci</h3>
                        <p class="text-xs text-red-700 mt-0.5">
                            {{ $lockMessage ?: 'Penilaian berjenjang belum dibuka karena evaluator sebelumnya belum menyelesaikan seluruh kriteria.' }}
                        </p>
                    </div>
                </div>
            @endif

            {{-- MAIN FORM --}}
            <form method="POST" action="{{ route('performance.input.save') }}" class="p-6">
                @csrf
                <input type="hidden" name="assessment_id" value="{{ $assessment->id }}">

                <style>
                    .freeze-table-wrapper {
                        max-height: 68vh;
                        overflow: auto;
                        position: relative;
                    }
                    .freeze-table {
                        border-collapse: separate;
                        border-spacing: 0;
                        width: 100%;
                    }
                    .freeze-table th,
                    .freeze-table td {
                        border-bottom: 1px solid #e5e7eb;
                    }
                    .freeze-table thead th {
                        position: sticky;
                        top: 0;
                        z-index: 20;
                        background-color: #f3f4f6;
                        border-bottom: 2px solid #d1d5db;
                    }
                    .freeze-table tfoot td {
                        position: sticky;
                        bottom: 0;
                        z-index: 20;
                        background-color: #f9fafb;
                        border-top: 2px solid #d1d5db;
                        border-bottom: 0;
                    }
                    .freeze-col-1 {
                        position: sticky;
                        left: 0;
                        z-index: 15;
                        width: 72px;
                        min-width: 72px;
                        max-width: 72px;
                        background-color: #ffffff;
                    }
                    .freeze-col-2 {
                        position: sticky;
                        left: 72px;
                        z-index: 15;
                        width: 320px;
                        min-width: 260px;
                        background-color: #ffffff;
                        border-right: 1px solid #e5e7eb;
                        box-shadow: 4px 0 8px -4px rgba(0, 0, 0, 0.08);
                    }
                    .freeze-table thead th.freeze-col-1,
                    .freeze-table thead th.freeze-col-2 {
                        z-index: 30;
                        background-color: #f3f4f6;
                    }
                    .freeze-table tbody tr:hover td.freeze-col-1,
                    .freeze-table tbody tr:hover td.freeze-col-2 {
                        background-color: #f9fafb;
                    }
                    .freeze-table tfoot td.freeze-footer-label {
                        position: sticky;
                        left: 0;
                        z-index: 25;
                        background-color: #f9fafb;
                    }
                    @media (max-width: 767px) {
                        .freeze-col-1,
                        .freeze-col-2 {
                            position: static;
                            box-shadow: none;
                        }
                        .freeze-table thead th.freeze-col-1,
                        .freeze-table thead th.freeze-col-2 {
                            position: sticky;
                            top: 0;
                            left: auto;
                            z-index: 20;
                        }
                    }
                </style>

                <div class="freeze-table-wrapper border border-gray-200 rounded-xl bg-white shadow-inner">
                    <table class="freeze-table text-xs">
                        <thead class="text-gray-700 uppercase tracking-wider">
                            <tr>
                                <th class="freeze-col-1 px-3 py-3.5 text-center font-semibold">Kode</th>
                                <th class="freeze-col-2 px-4 py-3.5 text-left font-semibold">Aspek &amp; Definisi Penilaian</th>

                                @for ($e = 1; $e <= $maxEvaluator; $e++)
                                    <th class="px-3 py-3.5 text-center font-semibold" style="min-width: 230px;">
                                        <div class="flex flex-col items-center">
                                            <span>Nilai {{ $e }}</span>
                                            @if ($evaluatorOrder == $e)
                                                <span class="mt-0.5 px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-700 font-bold" style="font-size: 10px;">
                                                    Slot Anda
                                                </span>
                                            @endif
                                        </div>
                                    </th>
                                @endfor

                                <th class="px-3 py-3.5 text-center font-semibold" style="min-width: 100px;">Skor</th>
                            </tr>
                        </thead>

                        <tbody class="bg-white">
                            @php
                                $total = 0;
                                $currentSection = null;
                            @endphp

                            @foreach ($criteria as $i => $c)
                                @php
                                    $filledScores = [];
                                    for ($e = 1; $e <= $maxEvaluator; $e++) {
                                        $n = (int) ($scores[$c->id][$e] ?? 0);
                                        if ($n > 0) {
                                            $filledScores[] = $n;
                                        }
                                    }

                                    $avg = count($filledScores) > 0
                                        ? array_sum($filledScores) / count($filledScores)
                                        : 0;
                                    $score = ($avg * $c->weight) / 100;
                                    $total += $score;

                                    $scaleDescs = $c->scales->pluck('description', 'score')->toArray();
                                    $openUpward = $loop->remaining < 2 && $totalCriteriaCount > 3;
                                @endphp

                                @if (!empty($c->section) && $currentSection !== $c->section)
                                    @php $currentSection = $c->section; @endphp
                                    <tr class="bg-gray-50">
                                        <td colspan="{{ 3 + $maxEvaluator }}" class="px-4 py-2 text-xs font-bold text-gray-800 uppercase tracking-wider bg-gray-50">
                                            <span style="position: sticky; left: 16px;">{{ $c->section }}</span>
                                        </td>
                                    </tr>
                                @endif

                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="freeze-col-1 px-3 py-4 text-center align-top">
                                        <span class="inline-flex items-center justify-center px-2 py-1 rounded-md bg-gray-100 border border-gray-200 font-mono font-bold text-gray-700">
                                            {{ $c->code ?? ($i + 1) }}
                                        </span>
                                    </td>

                                    <td class="freeze-col-2 px-4 py-4 align-top">
                                        <div class="font-bold text-gray-900 text-sm leading-snug">
                                            {{ $c->name }}
                                        </div>
                                        @if ($c->description)
                                            <p class="mt-1.5 text-gray-500 text-xs font-normal leading-relaxed">
                                                {{ $c->description }}
                                            </p>
                                        @endif
                                    </td>

                                    @for ($eval = 1; $eval <= $maxEvaluator; $eval++)
                                        @php
                                            $currentNilai = (int) ($scores[$c->id][$eval] ?? 0);
                                            $theme = $eval == 1 ? 'blue' : ($eval == 2 ? 'green' : 'purple');
                                            $guideActiveClass = match ($theme) {
                                                'green'  => 'bg-green-50 border-green-200 text-green-800',
                                                'purple' => 'bg-purple-50 border-purple-200 text-purple-800',
                                                default  => 'bg-blue-50 border-blue-200 text-blue-800',
                                            };
                                        @endphp

                                        <td class="px-3 py-4 align-top" style="min-width: 230px;">
                                            @if ($evaluatorOrder == $eval && !$isLocked)
                                                <input type="hidden"
                                                    name="scores[{{ $c->id }}][{{ $eval }}]"
                                                    id="input_{{ $eval }}_{{ $c->id }}"
                                                    class="my-score-input"
                                                    value="{{ $currentNilai }}">

                                                <div class="relative custom-select-container">
                                                    <button type="button"
                                                        onclick="toggleCustomDropdown('menu_{{ $eval }}_{{ $c->id }}')"
                                                        class="w-full flex items-center justify-between text-xs font-semibold text-gray-800 border border-gray-300 rounded-lg py-2 px-3 bg-white hover:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition shadow-sm">
                                                        <span id="label_{{ $eval }}_{{ $c->id }}" class="truncate">
                                                            {{ $currentNilai ? $currentNilai . ' - ' . ($labels[$currentNilai] ?? '') : '-- Pilih Nilai --' }}
                                                        </span>
                                                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                        </svg>
                                                    </button>

                                                    <div id="menu_{{ $eval }}_{{ $c->id }}"
                                                        style="z-index: 70;"
                                                        class="hidden absolute left-0 {{ $openUpward ? 'bottom-full mb-1.5' : 'top-full mt-1.5' }} w-72 bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden">
                                                        <div class="max-h-72 overflow-y-auto divide-y divide-gray-100">
                                                            @for ($s = 1; $s <= 5; $s++)
                                                                @php $desc = $scaleDescs[$s] ?? '-'; @endphp
                                                                <div onclick="selectCustomOption({{ $eval }}, {{ $c->id }}, this)"
                                                                    data-score="{{ $s }}"
                                                                    data-label="{{ $labels[$s] }}"
                                                                    data-desc="{{ $desc }}"
                                                                    data-theme="{{ $theme }}"
                                                                    class="p-2.5 cursor-pointer hover:bg-{{ $theme }}-50 transition-colors {{ $currentNilai == $s ? 'bg-' . $theme . '-50' : '' }}">
                                                                    <div class="font-bold text-{{ $theme }}-700 text-xs mb-0.5">
                                                                        {{ $s }} &ndash; {{ $labels[$s] }}
                                                                    </div>
                                                                    <div class="text-gray-600 leading-snug whitespace-normal" style="font-size: 11px;">
                                                                        {{ $desc }}
                                                                    </div>
                                                                </div>
                                                            @endfor
                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="guide_{{ $eval }}_{{ $c->id }}"
                                                    class="mt-2 p-2.5 rounded-lg border leading-relaxed transition-all {{ $currentNilai ? $guideActiveClass : 'bg-gray-50 border-gray-200 text-gray-500' }}"
                                                    style="font-size: 11px;">
                                                    @if ($currentNilai)
                                                        <span class="font-semibold block mb-0.5">Panduan Kriteria:</span>
                                                    @endif
                                                    <span class="desc-text">{{ $scaleDescs[$currentNilai] ?? 'Pilih nilai untuk melihat panduan kriteria.' }}</span>
                                                </div>
                                            @else
                                                <div class="flex flex-col items-center justify-center py-2 px-3 rounded-lg border text-center {{ $currentNilai ? 'bg-gray-50 border-gray-200 text-gray-800' : 'bg-gray-50 border-dashed border-gray-200 text-gray-400' }} {{ $evaluatorOrder == $eval ? 'opacity-60 cursor-not-allowed' : '' }}">
                                                    <span class="font-bold text-sm">
                                                        {{ $currentNilai ?: '-' }}
                                                    </span>
                                                    @if ($currentNilai && isset($labels[$currentNilai]))
                                                        <span class="text-gray-500" style="font-size: 10px;">
                                                            {{ $labels[$currentNilai] }}
                                                        </span>
                                                    @endif
                                                </div>

                                                @if ($evaluatorOrder == $eval && $isLocked)
                                                    <div class="text-center text-red-600 mt-1.5 font-medium" style="font-size: 10px;">
                                                        Menunggu Evaluator sebelumnya
                                                    </div>
                                                @endif
                                            @endif
                                        </td>
                                    @endfor

                                    <td class="px-3 py-4 text-center align-top" style="min-width: 100px;">
                                        <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg bg-gray-100 font-bold text-gray-900 text-sm">
                                            {{ number_format($score, 2) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot>
                            <tr>
                                <td colspan="{{ 2 + $maxEvaluator }}" class="px-4 py-3.5 text-right font-bold text-gray-700 uppercase tracking-wider">
                                    Total Skor Terbobot
                                </td>
                                <td class="px-3 py-3.5 text-center text-lg font-extrabold text-indigo-700">
                                    {{ number_format($total, 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- FOOTER ACTION BAR --}}
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <p class="text-xs text-gray-500">
                        Pastikan seluruh kriteria untuk <strong class="text-gray-700">{{ $currentEvalMeta['name'] }}</strong> telah diisi sebelum menyimpan.
                    </p>

                    <div class="flex items-center justify-end gap-2.5">
                        <a href="{{ route('performance.employees', $assessment->period_id) }}"
                            class="px-4 py-2 rounded-lg border border-gray-300 bg-white text-gray-700 text-xs font-semibold hover:bg-gray-50 transition">
                            Batal
                        </a>

                        <button type="submit"
                            @if ($isLocked) disabled @endif
                            class="inline-flex items-center gap-2 px-5 py-2 rounded-lg text-xs font-semibold text-white shadow-sm transition {{ $isLocked ? 'bg-gray-400 cursor-not-allowed' : 'bg-indigo-600 hover:bg-indigo-700' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Penilaian
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleCustomDropdown(menuId) {
            const menu = document.getElementById(menuId);
            if (!menu) return;

            const isCurrentlyHidden = menu.classList.contains('hidden');

            document.querySelectorAll('[id^="menu_"]').forEach(function (el) {
                el.classList.add('hidden');
            });

            document.querySelectorAll('.dropdown-active-cell').forEach(function (el) {
                el.style.zIndex = 'auto';
                el.classList.remove('dropdown-active-cell');
            });

            if (isCurrentlyHidden) {
                menu.classList.remove('hidden');

                const activeTd = menu.closest('td');
                const wrapper = menu.closest('.freeze-table-wrapper');
                if (activeTd) {
                    activeTd.classList.add('dropdown-active-cell');
                    activeTd.style.position = 'relative';
                    activeTd.style.zIndex = '40';

                    if (wrapper) {
                        const btnRect = activeTd.getBoundingClientRect();
                        const wrapRect = wrapper.getBoundingClientRect();
                        const spaceBelow = wrapRect.bottom - btnRect.top;
                        if (spaceBelow < 280) {
                            menu.classList.remove('top-full', 'mt-1.5');
                            menu.classList.add('bottom-full', 'mb-1.5');
                        } else {
                            menu.classList.remove('bottom-full', 'mb-1.5');
                            menu.classList.add('top-full', 'mt-1.5');
                        }
                    }
                }
            }
        }

        function updateLiveProgress() {
            const inputs = document.querySelectorAll('.my-score-input');
            if (!inputs.length) return;

            let filled = 0;
            inputs.forEach(function (input) {
                if (parseInt(input.value || '0', 10) > 0) {
                    filled++;
                }
            });

            const total = inputs.length;
            const pct = total > 0 ? Math.round((filled / total) * 100) : 0;

            const filledEl = document.getElementById('filledCountDisplay');
            const pctEl = document.getElementById('progressPercentDisplay');
            const barEl = document.getElementById('progressBarFill');

            if (filledEl) filledEl.textContent = filled;
            if (pctEl) pctEl.textContent = pct + '%';
            if (barEl) barEl.style.width = pct + '%';
        }

        function selectCustomOption(evaluatorOrder, criteriaId, element) {
            const score = element.dataset.score;
            const label = element.dataset.label;
            const desc = element.dataset.desc;

            const hiddenInput = document.getElementById(`input_${evaluatorOrder}_${criteriaId}`);
            if (hiddenInput) hiddenInput.value = score;

            const labelEl = document.getElementById(`label_${evaluatorOrder}_${criteriaId}`);
            if (labelEl) labelEl.textContent = `${score} - ${label}`;

            const menu = document.getElementById(`menu_${evaluatorOrder}_${criteriaId}`);
            if (menu) {
                menu.classList.add('hidden');
                const activeTd = menu.closest('td');
                if (activeTd) {
                    activeTd.style.zIndex = 'auto';
                    activeTd.classList.remove('dropdown-active-cell');
                }
            }

            const guideBox = document.getElementById(`guide_${evaluatorOrder}_${criteriaId}`);
            if (guideBox) {
                const themeClasses = evaluatorOrder === 2
                    ? 'bg-green-50 border-green-200 text-green-800'
                    : (evaluatorOrder === 3
                        ? 'bg-purple-50 border-purple-200 text-purple-800'
                        : 'bg-blue-50 border-blue-200 text-blue-800');

                guideBox.className = `mt-2 p-2.5 rounded-lg border leading-relaxed transition-all ${themeClasses}`;
                guideBox.style.fontSize = '11px';
                guideBox.replaceChildren();

                const titleSpan = document.createElement('span');
                titleSpan.className = 'font-semibold block mb-0.5';
                titleSpan.textContent = 'Panduan Kriteria:';

                const descSpan = document.createElement('span');
                descSpan.className = 'desc-text';
                descSpan.textContent = desc;

                guideBox.appendChild(titleSpan);
                guideBox.appendChild(descSpan);
            }

            updateLiveProgress();
        }

        document.addEventListener('click', function (event) {
            const isDropdownClick = event.target.closest('.custom-select-container');
            if (!isDropdownClick) {
                document.querySelectorAll('[id^="menu_"]').forEach(function (el) {
                    el.classList.add('hidden');
                });
                document.querySelectorAll('.dropdown-active-cell').forEach(function (el) {
                    el.style.zIndex = 'auto';
                    el.classList.remove('dropdown-active-cell');
                });
            }
        });
    </script>
</x-app-layout>
