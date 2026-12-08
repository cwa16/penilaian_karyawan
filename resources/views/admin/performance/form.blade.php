<x-app-layout>
    <div class="max-w-7xl mx-auto py-4 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <img src="{{ asset('images/logobskp2.png') }}" alt="Company Logo" class="h-10 w-auto">

            <div>
                <h1 class="text-lg font-semibold text-gray-800 leading-tight">
                    PT. Bridgestone Kalimantan Plantation
                </h1>
                <p class="text-sm text-gray-500">
                    Performance Management System
                </p>
            </div>
        </div>
    </div>
    <div class="max-w-6xl mx-auto">
        <div class="bg-white shadow-md rounded-lg overflow-hidden">

            {{-- Header --}}
            <div
                class="px-6 py-4 border-b border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-3">

                <div>
                    <h2 class="text-2xl font-semibold text-gray-800">Penilaian Karyawan</h2>

                    <div class="mt-2 grid grid-cols-2 md:grid-cols-4 gap-x-6 gap-y-1 text-xs">
                        <div>
                            <p class="text-gray-400 uppercase tracking-wide">NIK</p>
                            <p class="font-semibold text-gray-800">{{ $user->nik ?? '-' }}</p>
                        </div>

                        <div>
                            <p class="text-gray-400 uppercase tracking-wide">Nama</p>
                            <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                        </div>

                        <div>
                            <p class="text-gray-400 uppercase tracking-wide">Dept</p>
                            <p class="font-semibold text-gray-800">{{ $user->dept ?? '-' }}</p>
                        </div>

                        <div>
                            <p class="text-gray-400 uppercase tracking-wide">Jabatan</p>
                            <p class="font-semibold text-gray-800">{{ $user->jabatan ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col items-end gap-2">
                    <a href="{{ route('performance.employees', $assessment->period_id) }}"
                        class="inline-flex items-center gap-2 px-3 py-1.5 border border-gray-200 rounded-md text-xs text-gray-700 hover:bg-gray-50">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                        Kembali
                    </a>

                    <div class="flex items-center gap-2 text-xs">
                        <span class="text-gray-500">Status</span>
                        <span
                            class="inline-flex items-center px-2 py-0.5 rounded-full font-semibold
                            {{ $assessment->status == 'approved'
                                ? 'bg-green-50 text-green-700'
                                : ($assessment->status == 'rejected'
                                    ? 'bg-red-50 text-red-700'
                                    : 'bg-yellow-50 text-yellow-700') }}">
                            {{ strtoupper($assessment->status) }}
                        </span>

                        <span class="text-gray-300">|</span>

                        @if ($evaluatorOrder == 1)
                            <span class="text-xs text-blue-600 bg-blue-50 px-2 py-1 rounded">Anda: Evaluator 1</span>
                        @elseif ($evaluatorOrder == 2)
                            <span class="text-xs text-green-700 bg-green-50 px-2 py-1 rounded">Anda: Evaluator 2</span>
                        @elseif ($evaluatorOrder == 3)
                            <span class="text-xs text-purple-700 bg-purple-50 px-2 py-1 rounded">Anda: Evaluator
                                3</span>
                        @endif

                    </div>
                </div>
            </div>

            {{-- Body --}}
            <div class="px-6 py-4">

                <!-- @if (session('success'))
<div class="mb-3 p-2 bg-green-50 border border-green-200 text-green-800 rounded-md text-xs">
                        {{ session('success') }}
                    </div>
@endif -->

                <form method="POST" action="/performance/input/save">
                    @csrf
                    <input type="hidden" name="assessment_id" value="{{ $assessment->id }}">

                    {{-- Keterangan Nilai --}}
                    <div class="mb-3 px-4 py-2 bg-gray-50 border border-gray-200 rounded-md text-xs shadow">
                        <div class="flex flex-wrap gap-x-3 gap-y-1">
                            <span>Kurang <strong>1</strong></span>
                            <span> </span>
                            <span>Cukup <strong>2</strong></span>
                            <span> </span>
                            <span>Baik <strong>3</strong></span>
                            <span> </span>
                            <span>Sangat Baik <strong>4</strong></span>
                            <span> </span>
                            <span>Istimewa <strong>5</strong></span>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-xs">
                            <thead class="bg-gray-900 text-white">
                                <tr>
                                    <th class="px-3 py-2 w-12 text-left">No</th>
                                    <th class="px-3 py-2 text-left">Name</th>

                                    {{-- Header Kolom Nilai Dinamis --}}
                                    @for ($e = 1; $e <= $maxEvaluator; $e++)
                                        <th class="px-3 py-2 text-center w-48">Nilai {{ $e }}</th>
                                    @endfor

                                    <th class="px-3 py-2 text-center w-20">Skor</th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-100">
                                @php $total = 0; @endphp

                                @foreach ($criteria as $i => $c)
                                    @php
                                        // Menghitung rata-rata skor dinamis
                                        $filledScores = [];
                                        for ($e = 1; $e <= $maxEvaluator; $e++) {
                                            $n = (int) ($scores[$c->id][$e] ?? 0);
                                            if ($n > 0) {
                                                $filledScores[] = $n;
                                            }
                                        }

                                        $avg =
                                            count($filledScores) > 0
                                                ? array_sum($filledScores) / count($filledScores)
                                                : 0;
                                        $score = ($avg * $c->weight) / 100;
                                        $total += $score;

                                        $scaleDescs = $c->scales->pluck('description', 'score')->toArray();
                                        $labels = [
                                            1 => 'Kurang',
                                            2 => 'Cukup',
                                            3 => 'Baik',
                                            4 => 'Sangat Baik',
                                            5 => 'Istimewa',
                                        ];
                                    @endphp

                                    <tr class="hover:bg-gray-50">
                                        <td class="px-3 py-3 text-center text-gray-600 align-top">{{ $i + 1 }}
                                        </td>
                                        <td class="px-3 py-3 font-medium text-gray-800 align-top">
                                            {{ $c->name }}
                                            <p class="mt-1 text-gray-400 text-[10px] font-normal leading-relaxed">
                                                {{ $c->description }}</p>
                                        </td>

                                        {{-- LOOPING KOLOM NILAI (Berdasarkan $maxEvaluator) --}}
                                        @for ($eval = 1; $eval <= $maxEvaluator; $eval++)
                                            @php
                                                $currentNilai = (int) ($scores[$c->id][$eval] ?? 0);
                                                $theme = $eval == 1 ? 'blue' : ($eval == 2 ? 'green' : 'purple');
                                            @endphp

                                            <td class="px-3 py-3 w-48 align-top">
                                                @if ($evaluatorOrder == $eval && !$isLocked)
                                                    <input type="hidden"
                                                        name="scores[{{ $c->id }}][{{ $eval }}]"
                                                        id="input_{{ $eval }}_{{ $c->id }}"
                                                        value="{{ $currentNilai }}">

                                                    <div class="relative custom-select-container">
                                                        <button type="button"
                                                            onclick="toggleCustomDropdown('menu_{{ $eval }}_{{ $c->id }}')"
                                                            class="w-full flex items-center justify-between text-xs font-semibold text-gray-700 border border-gray-300 rounded-lg py-1.5 px-2 bg-gray-50 hover:bg-white focus:bg-white focus:border-{{ $theme }}-400 focus:ring-2 focus:ring-{{ $theme }}-200 transition-all shadow-sm">
                                                            <span id="label_{{ $eval }}_{{ $c->id }}">
                                                                {{ $currentNilai ? $currentNilai . ' - ' . $labels[$currentNilai] : '- Pilih -' }}
                                                            </span>
                                                            <svg class="w-4 h-4 text-gray-400" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                            </svg>
                                                        </button>

                                                        <div id="menu_{{ $eval }}_{{ $c->id }}"
                                                            class="hidden absolute z-[60] left-0 mt-1 w-64 bg-white rounded-lg shadow-xl border border-gray-200 overflow-hidden">
                                                            <div
                                                                class="max-h-64 overflow-y-auto divide-y divide-gray-100">
                                                                @for ($s = 1; $s <= 5; $s++)
                                                                    @php $desc = $scaleDescs[$s] ?? '-'; @endphp
                                                                    <div onclick="selectCustomOption({{ $eval }}, {{ $c->id }}, this)"
                                                                        data-score="{{ $s }}"
                                                                        data-label="{{ $labels[$s] }}"
                                                                        data-desc="{{ $desc }}"
                                                                        data-theme="{{ $theme }}"
                                                                        class="p-2 cursor-pointer hover:bg-{{ $theme }}-50 transition-colors {{ $currentNilai == $s ? 'bg-' . $theme . '-50' : '' }}">
                                                                        <div
                                                                            class="font-bold text-{{ $theme }}-700 text-[10px] mb-0.5">
                                                                            {{ $s }} - {{ $labels[$s] }}
                                                                        </div>
                                                                        <div
                                                                            class="text-[9px] text-gray-600 leading-tight whitespace-normal">
                                                                            {{ $desc }}</div>
                                                                    </div>
                                                                @endfor
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div id="guide_{{ $eval }}_{{ $c->id }}"
                                                        class="mt-1.5 text-[10px] leading-relaxed p-2 rounded border transition-all shadow-sm {{ $currentNilai ? 'bg-' . $theme . '-50 border-' . $theme . '-200 text-' . $theme . '-800' : 'bg-gray-50 border-gray-200 text-gray-500' }}">
                                                        <span
                                                            class="desc-text">{{ $scaleDescs[$currentNilai] ?? 'Pilih nilai.' }}</span>
                                                    </div>
                                                @else
                                                    <div
                                                        class="text-center py-1.5 font-semibold text-gray-500 bg-gray-50 rounded-lg border border-gray-100 text-[11px] shadow-sm {{ $evaluatorOrder == $eval ? 'opacity-50 cursor-not-allowed' : '' }}">
                                                        {{ $currentNilai ?: '-' }}
                                                    </div>

                                                    {{-- Info jika evaluator ini sedang terkunci berjenjang --}}
                                                    @if ($evaluatorOrder == $eval && $isLocked)
                                                        <div class="text-center text-[9px] text-red-500 mt-1 italic">
                                                            Menunggu Evaluator sebelumnya</div>
                                                    @endif
                                                @endif
                                            </td>
                                        @endfor

                                        <td class="px-3 py-3 text-center font-bold text-gray-800 align-top text-sm">
                                            {{ number_format($score, 2) }}
                                        </td>
                                    </tr>
                                @endforeach

                                <tr class="bg-gray-50">
                                    {{-- Colspan dinamis berdasarkan jumlah evaluator: 2 (No & Name) + maxEvaluator --}}
                                    <td colspan="{{ 2 + $maxEvaluator }}"
                                        class="px-3 py-3 text-right font-medium text-gray-600 uppercase">
                                        TOTAL SKOR
                                    </td>
                                    <td class="px-3 py-3 text-center text-lg font-bold text-gray-900">
                                        {{ number_format($total, 2) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 flex justify-end">
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md text-sm hover:bg-blue-700 shadow-md">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        // 1. Fungsi Buka/Tutup Menu Dropdown
        function toggleCustomDropdown(menuId) {
            const menu = document.getElementById(menuId);
            const isCurrentlyHidden = menu.classList.contains('hidden');

            // Reset semua: Tutup semua menu
            document.querySelectorAll('[id^="menu_"]').forEach(el => el.classList.add('hidden'));

            // Reset semua z-index sel tabel (TD) ke normal
            document.querySelectorAll('.dropdown-active-cell').forEach(el => {
                el.style.zIndex = 'auto';
                el.classList.remove('dropdown-active-cell');
            });

            // Jika menu yang diklik sebelumnya tertutup, maka buka
            if (isCurrentlyHidden) {
                menu.classList.remove('hidden');

                // Cari elemen TD (kolom tabel) pembungkusnya dan paksa z-index paling tinggi
                const activeTd = menu.closest('td');
                if (activeTd) {
                    activeTd.classList.add('dropdown-active-cell');
                    activeTd.style.position = 'relative';
                    activeTd.style.zIndex = '9999';
                }
            }
        }

        // 2. Fungsi Saat Pilihan Diklik
        function selectCustomOption(evaluatorOrder, criteriaId, element) {
            const score = element.dataset.score;
            const label = element.dataset.label;
            const desc = element.dataset.desc;

            // Update nilai pada Input Hidden untuk Form Submit
            document.getElementById(`input_${evaluatorOrder}_${criteriaId}`).value = score;

            // Update teks di tombol Dropdown
            document.getElementById(`label_${evaluatorOrder}_${criteriaId}`).textContent = `${score} - ${label}`;

            // Tutup Menu Dropdown
            const menu = document.getElementById(`menu_${evaluatorOrder}_${criteriaId}`);
            menu.classList.add('hidden');

            // Kembalikan z-index sel tabel ke normal
            const activeTd = menu.closest('td');
            if (activeTd) {
                activeTd.style.zIndex = 'auto';
                activeTd.classList.remove('dropdown-active-cell');
            }

            // Update Kotak Panduan (Guide Box)
            const guideBox = document.getElementById(`guide_${evaluatorOrder}_${criteriaId}`);
            const isEvaluator2 = (evaluatorOrder === 2);

            // Pewarnaan dinamis
            const activeBg = isEvaluator2 ? 'bg-green-50' : 'bg-blue-50';
            const activeBorder = isEvaluator2 ? 'border-green-200' : 'border-blue-200';
            const activeText = isEvaluator2 ? 'text-green-800' : 'text-blue-800';
            const baseClass =
                "mt-2 text-[11px] leading-relaxed p-2.5 rounded-lg border transition-all duration-300 shadow-sm ";

            guideBox.className = baseClass + activeBg + " " + activeBorder + " " + activeText;
            guideBox.innerHTML =
                `<span class="font-semibold block mb-0.5">Panduan Kriteria:</span> <span class="desc-text">${desc}</span>`;
        }

        // 3. Menutup dropdown jika klik area luar (sembarang tempat di layar)
        document.addEventListener('click', function(event) {
            const isDropdownClick = event.target.closest('.custom-select-container');
            if (!isDropdownClick) {
                document.querySelectorAll('[id^="menu_"]').forEach(el => el.classList.add('hidden'));
                document.querySelectorAll('.dropdown-active-cell').forEach(el => {
                    el.style.zIndex = 'auto';
                    el.classList.remove('dropdown-active-cell');
                });
            }
        });
    </script>
</x-app-layout>
