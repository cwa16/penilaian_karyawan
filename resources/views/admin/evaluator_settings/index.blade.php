<x-app-layout>
    <!-- Tambahkan CSS Tom Select -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.default.min.css" rel="stylesheet">
    <style>
        /* Penyesuaian kecil agar menyatu dengan text-xs Tailwind */
        .ts-control {
            font-size: 0.75rem !important;
            padding: 0.5rem !important;
            border-radius: 0.375rem !important;
        }

        .ts-dropdown {
            font-size: 0.75rem !important;
        }
    </style>
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">

                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Setup Evaluator Karyawan</h2>
                </div>

                {{-- Filter & Search --}}
                <form method="GET" action="{{ route('evaluator-settings.index') }}" class="mb-4 flex gap-4">
                    <select name="dept" class="border-gray-300 rounded-md shadow-sm text-sm"
                        onchange="this.form.submit()">
                        <option value="">-- Semua Department --</option>
                        @foreach ($departments as $d)
                            <option value="{{ $d }}" {{ request('dept') == $d ? 'selected' : '' }}>
                                {{ $d }}</option>
                        @endforeach
                    </select>

                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari NIK / Nama..."
                        class="border-gray-300 rounded-md shadow-sm text-sm w-64">

                    <button type="submit"
                        class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700">Filter</button>
                </form>

                @if (session('success'))
                    <div class="mb-4 bg-green-50 text-green-700 p-3 rounded-md text-sm border border-green-200">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Tabel Mapping --}}
                <form method="POST" action="{{ route('evaluator-settings.store') }}">
                    @csrf
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-xs">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 py-3 text-left font-medium text-gray-500 uppercase">No</th>
                                    <th class="px-3 py-3 text-left font-medium text-gray-500 uppercase">NIK</th>
                                    <th class="px-3 py-3 text-left font-medium text-gray-500 uppercase">Nama</th>
                                    <th class="px-3 py-3 text-left font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-3 py-3 text-left font-medium text-gray-500 uppercase">Jabatan</th>
                                    <th class="px-3 py-3 text-left font-medium text-gray-500 uppercase w-48">Evaluator 1
                                    </th>
                                    <th class="px-3 py-3 text-left font-medium text-gray-500 uppercase w-48">Evaluator 2
                                    </th>
                                    <th class="px-3 py-3 text-left font-medium text-gray-500 uppercase w-48">Evaluator 3
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($employees as $index => $emp)
                                    @php
                                        $setting = $emp->evaluatorSetting;
                                    @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-3 py-2 text-gray-500">{{ $employees->firstItem() + $index }}</td>
                                        <td class="px-3 py-2 font-medium text-gray-900">{{ $emp->nik }}</td>
                                        <td class="px-3 py-2 text-gray-700 whitespace-nowrap">{{ $emp->name }}</td>
                                        <td class="px-3 py-2 text-gray-500">{{ $emp->status }}</td>
                                        <td class="px-3 py-2 text-gray-500">{{ $emp->jabatan }}</td>

                                        {{-- Kolom Evaluator 1 --}}
                                        <td class="px-2 py-3 align-top">
                                            <div
                                                class="mb-1.5 text-[10px] font-semibold {{ $setting?->evaluator_1_nik ? 'text-blue-700 bg-blue-50' : 'text-gray-400 bg-gray-50' }} inline-block px-2 py-0.5 rounded border">
                                                Saat ini: {{ $setting?->eval1?->name ?? 'Belum diset' }}
                                            </div>
                                            <select name="mappings[{{ $emp->nik }}][eval_1]"
                                                class="select-evaluator w-full">
                                                <option value="">- Kosong -</option>
                                                @foreach ($evaluators as $ev)
                                                    <option value="{{ $ev->nik }}"
                                                        {{ $setting?->evaluator_1_nik == $ev->nik ? 'selected' : '' }}>
                                                        {{ $ev->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>

                                        {{-- Kolom Evaluator 2 --}}
                                        <td class="px-2 py-3 align-top">
                                            <div
                                                class="mb-1.5 text-[10px] font-semibold {{ $setting?->evaluator_2_nik ? 'text-green-700 bg-green-50' : 'text-gray-400 bg-gray-50' }} inline-block px-2 py-0.5 rounded border">
                                                Saat ini: {{ $setting?->eval2?->name ?? 'Belum diset' }}
                                            </div>
                                            <select name="mappings[{{ $emp->nik }}][eval_2]"
                                                class="select-evaluator w-full">
                                                <option value="">- Kosong -</option>
                                                @foreach ($evaluators as $ev)
                                                    <option value="{{ $ev->nik }}"
                                                        {{ $setting?->evaluator_2_nik == $ev->nik ? 'selected' : '' }}>
                                                        {{ $ev->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>

                                        {{-- Kolom Evaluator 3 --}}
                                        <td class="px-2 py-3 align-top">
                                            <div
                                                class="mb-1.5 text-[10px] font-semibold {{ $setting?->evaluator_3_nik ? 'text-purple-700 bg-purple-50' : 'text-gray-400 bg-gray-50' }} inline-block px-2 py-0.5 rounded border">
                                                Saat ini: {{ $setting?->eval3?->name ?? 'Belum diset' }}
                                            </div>
                                            <select name="mappings[{{ $emp->nik }}][eval_3]"
                                                class="select-evaluator w-full">
                                                <option value="">- Kosong -</option>
                                                @foreach ($evaluators as $ev)
                                                    <option value="{{ $ev->nik }}"
                                                        {{ $setting?->evaluator_3_nik == $ev->nik ? 'selected' : '' }}>
                                                        {{ $ev->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 flex justify-between items-center">
                        <div>
                            {{ $employees->links() }}
                        </div>
                        <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700 shadow-md">
                            Simpan Setting Evaluator
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Tambahkan JS Tom Select -->
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Cari semua elemen dengan class 'select-evaluator' dan inisialisasi Tom Select
            document.querySelectorAll('.select-evaluator').forEach(function(el) {
                new TomSelect(el, {
                    create: false,
                    sortField: {
                        field: "text",
                        direction: "asc"
                    },
                    // Membuat pencarian lebih akurat
                    searchField: ['text', 'value'],
                    placeholder: "- Ketik nama untuk mencari -"
                });
            });
        });
    </script>
</x-app-layout>
