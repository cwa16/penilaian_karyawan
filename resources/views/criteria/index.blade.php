<x-app-layout>
    <div x-data="{ openImport: {{ isset($errors) && $errors->has('file') ? 'true' : 'false' }} }">
    <div class="max-w-7xl mx-auto py-4 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <img src="{{ asset('images/logobskp2.png') }}"
                alt="Company Logo"
                class="h-10 w-auto">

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
<div class="max-w-7xl mx-auto">
    <div class="bg-white shadow rounded-lg p-6">

        {{-- HEADER --}}
      <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-semibold text-gray-800">
                Master Criteria Penilaian
            </h2>

            <div class="flex items-center gap-2">
                <button type="button"
                    @click="openImport = true"
                    class="inline-flex items-center gap-2 px-3 py-1.5 bg-green-600 text-white rounded-md text-sm hover:bg-green-700 shadow">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5-5m0 0l5 5m-5-5v12" />
                    </svg>
                    Import Excel
                </button>

                <a href="{{ route('criteria.export') }}"
                    target="_blank"
                    class="inline-flex items-center gap-2 px-3 py-1.5 bg-red-500 text-white rounded-md text-sm hover:bg-red-600 shadow">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 16v-8m0 8l-3-3m3 3l3-3M4 20h16" />
                    </svg>
                    Export PDF
                </a>

                <a href="{{ route('criteria.create') }}"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm shadow-md hidden">
                    + Tambah Criteria
                </a>
            </div>
        </div>
        {{-- FLASH MESSAGE --}}
        @if (session('success'))
            <div id="success-msg" class="mb-4 px-4 py-3 rounded-md bg-green-100 text-green-800">
                {{ session('success') }}
            </div>

            <script>
                setTimeout(function() {
                    const msg = document.getElementById('success-msg');
                    if(msg) msg.style.display = 'none';
                }, 5000);
            </script>
        @endif

        @if (session('error'))
            <div class="mb-4 px-4 py-3 rounded-md bg-red-100 text-red-800">
                {{ session('error') }}
            </div>
        @endif
        <div class="overflow-x-auto">
            <table class="w-full border text-sm">

                {{-- HEADER TABEL --}}
                <thead class="bg-gray-100 text-center align-middle">
                {{-- BARIS 1 --}}
                <tr>
                    <th rowspan="3" class="p-1 border w-6 text-center">No</th>
                    <th rowspan="3" class="p-1 border w-28 text-center">Aspek Penilaian PA</th>
                    <th rowspan="3" class="p-1 border w-28 text-center">Definisi</th>
                    <th colspan="5" class="p-1 border">Kategori Penilaian</th>
                    <th rowspan="3" class="p-1 border w-10 hidden">Bobot</th>
                    <th rowspan="3" class="p-1 border w-10">Aksi</th>
                </tr>

                {{-- BARIS 2 --}}
                <tr>
                    <th class="p-1 border font-medium w-25">Kurang</th>
                    <th class="p-1 border font-medium w-25">Cukup</th>
                    <th class="p-1 border font-medium w-25">Baik</th>
                    <th class="p-1 border font-medium w-25">Baik Sekali</th>
                    <th class="p-1 border font-medium w-25">Istimewa</th>
                </tr>

                {{-- BARIS 3 --}}
                <tr>
                    <th class="p-1 border font-medium">1</th>
                    <th class="p-1 border font-medium">2</th>
                    <th class="p-1 border font-medium">3</th>
                    <th class="p-1 border font-medium">4</th>
                    <th class="p-1 border font-medium">5</th>
                </tr>
            </thead>


                <tbody>
                @php $currentSection = null; @endphp

                @foreach($criteria as $c)

                    {{-- HEADER SECTION --}}
                    @if($currentSection !== $c->section)

                        @php
                            $sectionColor = match(strtolower(trim((string) $c->section))) {
                                'hasil kerja' => 'bg-blue-200',
                                'sikap kerja' => 'bg-yellow-200',
                                'disiplin', 'kepatuhan' => 'bg-green-200',
                                'kerjasama' => 'bg-red-200',
                                'kematangan / kedewasaan', 'kematangan/ kedewasaan', 'kematangan/kedewasaan' => 'bg-purple-200',
                                'inisiatif' => 'bg-green-200',
                                'kreativitas' => 'bg-blue-200',
                                'pengembangan wawasan pengetahuan' => 'bg-yellow-200',
                                'kemampuan manajerial' => 'bg-purple-200',
                                default => 'bg-gray-200',
                            };
                        @endphp

                        <tr class="{{ $sectionColor }}">
                            <td colspan="10" class="p-1 font-bold text-gray-800 text-sm">
                                {{ $c->section }}
                            </td>
                        </tr>

                        @php $currentSection = $c->section; @endphp
                    @endif

                    {{-- ROW CRITERIA --}}
                    <tr class="hover:bg-gray-50 align-top text-xs">
                        <td class="p-2 border text-center font-semibold">
                            {{ $c->code }}
                        </td>

                        <td class="p-2 border font-medium">
                            {{ $c->name }}
                        </td>

                        <td class="p-2 border text-gray-700 whitespace-normal">
                            {{ $c->description }}
                        </td>

                        {{-- SCALE DESCRIPTIONS --}}
                        <td class="p-2 border text-xs border text-gray-700">
                            {{ optional($c->scales->where('score', 1)->first())->description ?? '-' }}
                        </td>
                        <td class="p-2 border text-xs border text-gray-700">
                            {{ optional($c->scales->where('score', 2)->first())->description ?? '-' }}
                        </td>
                        <td class="p-2 border text-xs border text-gray-700">
                            {{ optional($c->scales->where('score', 3)->first())->description ?? '-' }}
                        </td>
                        <td class="p-2 border text-xs border text-gray-700">
                            {{ optional($c->scales->where('score', 4)->first())->description ?? '-' }}
                        </td>
                        <td class="p-2 border text-xs border text-gray-700">
                            {{ optional($c->scales->where('score', 5)->first())->description ?? '-' }}
                        </td>

                        <td class="p-2 border text-center font-semibold text-gray-700 hidden">
                            {{ number_format($c->weight, 0) }}%
                        </td>

                        <td class="p-2 border text-center">
                            <div class="flex justify-center gap-1">
                                <a href="{{ route('criteria.edit', $c->id) }}"
                                    class="px-2 py-1 text-xs bg-blue-50 text-blue-600 rounded hover:bg-blue-100 shadow">
                                    Edit
                                </a>

                                <form action="{{ route('criteria.destroy', $c->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin mau hapus kriteria ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-2 py-1 text-xs bg-red-50 text-red-600 rounded hover:bg-red-100 shadow">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

{{-- MODAL IMPORT EXCEL --}}
<div x-show="openImport"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
    <div @click.away="openImport = false"
        class="bg-white rounded-lg shadow-xl max-w-lg w-full p-6">
        <div class="flex items-center justify-between border-b pb-3 mb-4">
            <h3 class="text-lg font-semibold text-gray-800">
                Import Master Criteria dari Excel
            </h3>
            <button type="button" @click="openImport = false" class="text-gray-400 hover:text-gray-600 text-xl leading-none">
                &times;
            </button>
        </div>

        <form action="{{ route('criteria.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Pilih File Excel (.xlsx / .xls)
                </label>
                <input type="file" name="file" accept=".xlsx,.xls" required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                @error('file')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded-md p-3 text-xs text-blue-800 space-y-1">
                <p class="font-semibold">Panduan Format Excel:</p>
                <ul class="list-disc pl-4 space-y-0.5">
                    <li>Baris Section: Kolom A = Nomor section, Kolom B = Nama Section (mis. <em>Hasil Kerja</em>).</li>
                    <li>Baris Kriteria: Kolom B = Kode (<em>K1</em>..<em>K10</em>), Kolom C = Aspek Penilaian PA, Kolom D = Definisi.</li>
                    <li>Kolom E–I = Kategori Penilaian I (Kurang) sampai V (Istimewa).</li>
                    <li>Kriteria dengan Kode yang sudah ada akan diperbarui tanpa menghapus riwayat nilai.</li>
                </ul>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t">
                <button type="button" @click="openImport = false"
                    class="px-4 py-2 text-sm border rounded-md bg-gray-100 text-gray-700 hover:bg-gray-200">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2 text-sm rounded-md bg-green-600 text-white hover:bg-green-700 shadow">
                    Import Data
                </button>
            </div>
        </form>
    </div>
</div>
</div>
</x-app-layout>
