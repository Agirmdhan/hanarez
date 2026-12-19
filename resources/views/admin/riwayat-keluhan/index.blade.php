<x-admin-layout>
    <x-slot name="header">Riwayat Keluhan</x-slot>

    @php
        $badge = [
            'aktif' => 'bg-amber-100 text-amber-800',
            'proses' => 'bg-blue-100 text-blue-800',
            'selesai' => 'bg-green-100 text-green-800',
            'dibatalkan' => 'bg-red-100 text-red-800',
        ];
    @endphp

    <div class="mx-auto max-w-7xl space-y-5">
        <form method="GET" class="flex flex-wrap items-end gap-3 bg-white p-4 shadow rounded-md">
            <div>
                <label for="status" class="mb-1 block text-sm font-medium text-gray-700">Status</label>
                <select id="status" name="status" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <option value="">Semua</option>
                    <option value="aktif" @selected($status === 'aktif')>Menunggu</option>
                    <option value="proses" @selected($status === 'proses')>Diproses</option>
                    <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                    <option value="dibatalkan" @selected($status === 'dibatalkan')>Dibatalkan</option>
                </select>
            </div>
            <div>
                <label for="q" class="mb-1 block text-sm font-medium text-gray-700">Cari</label>
                <input id="q" name="q" type="text" value="{{ $q }}" placeholder="Nama, email, atau judul" class="rounded-md border-gray-300 text-sm shadow-sm">
            </div>
            <button class="rounded bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">Tampilkan</button>
            <button type="submit" formaction="{{ route('admin.riwayat-keluhan.export') }}" class="rounded bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Ekspor Excel</button>
            @if ($status || $q)<a href="{{ route('admin.riwayat-keluhan.index') }}" class="px-3 py-2 text-sm font-medium text-gray-600 hover:text-gray-900">Reset</a>@endif
        </form>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-md bg-white p-5 shadow"><p class="text-sm text-gray-500">Menunggu</p><p class="mt-1 text-2xl font-semibold text-amber-700">{{ $jumlah['aktif'] }}</p></div>
            <div class="rounded-md bg-white p-5 shadow"><p class="text-sm text-gray-500">Diproses</p><p class="mt-1 text-2xl font-semibold text-blue-700">{{ $jumlah['proses'] }}</p></div>
            <div class="rounded-md bg-white p-5 shadow"><p class="text-sm text-gray-500">Selesai</p><p class="mt-1 text-2xl font-semibold text-green-700">{{ $jumlah['selesai'] }}</p></div>
            <div class="rounded-md bg-white p-5 shadow"><p class="text-sm text-gray-500">Dibatalkan</p><p class="mt-1 text-2xl font-semibold text-red-700">{{ $jumlah['dibatalkan'] }}</p></div>
        </div>

        <div class="overflow-hidden rounded-md bg-white shadow">
            <div class="border-b border-gray-200 px-5 py-4"><h2 class="font-semibold text-gray-900">Semua Keluhan Penghuni</h2></div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr><th class="px-5 py-3">Tanggal</th><th class="px-5 py-3">Penghuni</th><th class="px-5 py-3">Kamar</th><th class="px-5 py-3">Keluhan</th><th class="px-5 py-3">Foto</th><th class="px-5 py-3">Status</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($laporans as $laporan)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-4">{{ $laporan->created_at?->format('d M Y H:i') }}</td>
                                <td class="px-5 py-4 font-medium">{{ $laporan->nama_tampil }}<span class="block text-xs font-normal text-gray-500">{{ $laporan->email_tampil }}</span>@if ($laporan->akun_dihapus)<span class="mt-1 inline-block rounded bg-gray-100 px-2 py-0.5 text-xs font-normal text-gray-600">Akun dihapus</span>@endif</td>
                                <td class="px-5 py-4">{{ $laporan->kamar_tampil }}</td>
                                <td class="px-5 py-4"><p class="font-medium text-gray-900">{{ $laporan->judul }}</p><p class="mt-1 max-w-md text-gray-600">{{ $laporan->deskripsi }}</p></td>
                                <td class="px-5 py-4">
                                    @forelse (($laporan->foto ?? []) as $i => $path)
                                        <a target="_blank" href="{{ asset('storage/'.$path) }}" class="mr-2 font-medium text-indigo-600 hover:text-indigo-800">Foto {{ $i + 1 }}</a>
                                    @empty
                                        -
                                    @endforelse
                                </td>
                                <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge[$laporan->status] ?? 'bg-gray-100 text-gray-800' }}">{{ $laporan->status_label }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-10 text-center text-gray-500">Belum ada riwayat keluhan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-layout>
