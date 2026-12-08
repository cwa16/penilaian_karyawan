<x-app-layout>
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">

                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Manajemen Hak Akses (RBAC)</h2>
                        <p class="text-sm text-gray-500 mt-1">Kelola role/jabatan sistem untuk masing-masing karyawan.
                        </p>
                    </div>
                </div>

                {{-- Filter & Search --}}
                <form method="GET" action="{{ route('user-roles.index') }}" class="mb-4 flex gap-4">
                    <input type="text" name="q" value="{{ request('q') }}"
                        placeholder="Cari NIK / Nama karyawan..."
                        class="border-gray-300 rounded-md shadow-sm text-sm w-72 focus:ring-blue-500 focus:border-blue-500">

                    <button type="submit"
                        class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-700 transition">
                        Cari Data
                    </button>

                    @if (request('q'))
                        <a href="{{ route('user-roles.index') }}"
                            class="px-4 py-2 text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-md text-sm transition">Reset</a>
                    @endif
                </form>

                @if (session('success'))
                    <div
                        class="mb-4 bg-green-50 text-green-700 p-3 rounded-md text-sm border border-green-200 flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Tabel Manajemen Role --}}
                <form method="POST" action="{{ route('user-roles.sync') }}">
                    @csrf
                    <div class="overflow-x-auto border border-gray-100 rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200 text-xs">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 w-12">No</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 w-24">NIK</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 w-64">Nama Karyawan</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600 w-32">Dept</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Tetapkan Role Akses</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @forelse($users as $index => $user)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-4 text-gray-500 align-top">{{ $users->firstItem() + $index }}
                                        </td>
                                        <td class="px-4 py-4 font-medium text-gray-900 align-top">{{ $user->nik }}
                                        </td>
                                        <td class="px-4 py-4 text-gray-800 font-semibold align-top">{{ $user->name }}
                                        </td>
                                        <td class="px-4 py-4 text-gray-500 align-top">{{ $user->dept ?? '-' }}</td>

                                        <td class="px-4 py-3 align-top">
                                            {{-- Hidden input agar controller tahu user mana saja yang ada di halaman ini --}}
                                            <input type="hidden" name="displayed_users[]" value="{{ $user->nik }}">

                                            {{-- Checkbox Multiple Role --}}
                                            <div class="flex flex-wrap gap-x-5 gap-y-3">
                                                @foreach ($roles as $role)
                                                    <label class="inline-flex items-center cursor-pointer group">
                                                        <input type="checkbox" name="mappings[{{ $user->nik }}][]"
                                                            value="{{ $role->id }}"
                                                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 w-4 h-4 cursor-pointer transition-colors"
                                                            {{ $user->roles->contains('id', $role->id) ? 'checked' : '' }}>
                                                        <span
                                                            class="ml-2 text-[11px] text-gray-700 font-medium group-hover:text-blue-700 transition-colors">
                                                            {{ $role->name }}
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">Tidak ada data
                                            ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 flex flex-col sm:flex-row justify-between items-center gap-4">
                        <div class="w-full sm:w-auto">
                            {{ $users->links() }}
                        </div>
                        <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2.5 rounded-lg text-sm font-semibold hover:bg-blue-700 shadow flex items-center gap-2 transition w-full sm:w-auto justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4">
                                </path>
                            </svg>
                            Simpan Perubahan Role
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
