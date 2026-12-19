<x-admin-layout>
    <x-slot name="header">
        Kelola Kamar
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="rounded-md bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="rounded-md bg-red-100 px-4 py-3 text-sm text-red-800">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="mb-4 text-lg font-semibold text-gray-900">Tambah Kamar Baru</h3>
                <form action="{{ route('admin.kamar.store') }}" method="POST" class="grid grid-cols-1 gap-4 md:grid-cols-5">
                    @csrf
                    <select name="lokasi" class="rounded border px-3 py-2" required>
                        @foreach (array_keys(\App\Models\Kamar::LOKASI) as $lokasi)
                            <option value="{{ $lokasi }}" @selected(old('lokasi') === $lokasi)>{{ \App\Models\Kamar::labelLokasi($lokasi) }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="nomor_kamar" value="{{ old('nomor_kamar') }}" placeholder="Nomor kamar" class="rounded border px-3 py-2" required>
                    <input type="text" name="tipe" value="{{ old('tipe', 'Standar') }}" placeholder="Tipe" class="rounded border px-3 py-2" required>
                    <input type="number" name="harga" value="{{ old('harga') }}" min="0" placeholder="Harga (Rumah Besar: per tahun)" class="rounded border px-3 py-2" required>
                    <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Simpan</button>
                </form>
                <p class="mt-3 text-xs text-gray-500">Harga standar: Pancoran Rp1.900.000, Tebet Rp2.000.000, Cikarang Rp1.500.000 per bulan; Rumah Besar Cikarang Rp15.000.000 per tahun (tidak bisa bulanan). Harga 0 memakai harga standar. Status kamar berubah otomatis saat pengguna mendaftar dan membayar.</p>
            </div>

            @foreach ($kamarPerLokasi as $lokasi => $items)
                <div class="overflow-hidden rounded-lg bg-white shadow">
                    <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ \App\Models\Kamar::labelLokasi($lokasi) }}</h3>
                        <span class="text-sm text-gray-500">{{ $items->where('status', 'Tersedia')->count() }} dari {{ $items->count() }} tersedia</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50 text-left text-gray-600">
                                <tr>
                                    <th class="px-6 py-3">Kamar</th>
                                    <th class="px-6 py-3">Tipe</th>
                                    <th class="px-6 py-3">Penghuni</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3">Harga ({{ $lokasi === \App\Models\Kamar::RUMAH_BESAR ? 'per tahun' : 'per bulan' }})</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($items as $k)
                                    @php
                                        $badge = match ($k->status) {
                                            'Tersedia' => 'bg-green-100 text-green-800',
                                            'Dipesan' => 'bg-amber-100 text-amber-800',
                                            default => 'bg-red-100 text-red-800',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="px-6 py-4 font-medium">{{ $k->nama_lengkap }}</td>
                                        <td class="px-6 py-4">{{ $k->tipe }}</td>
                                        <td class="px-6 py-4">{{ $k->penghuni?->name ?? '-' }}</td>
                                        <td class="px-6 py-4"><span class="rounded px-2 py-1 {{ $badge }}">{{ $k->status }}</span></td>
                                        <td class="px-6 py-4">
                                            <form action="{{ route('admin.kamar.update', $k) }}" method="POST" class="flex items-center gap-2">
                                                @csrf
                                                @method('PUT')
                                                <input type="number" name="harga" min="0" value="{{ (int) $k->harga }}" class="w-36 rounded border px-2 py-1">
                                                <button type="submit" class="rounded bg-gray-800 px-3 py-1 text-xs font-semibold text-white hover:bg-gray-900">Simpan</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-admin-layout>
