<x-penghuni-layout>
    <x-slot name="header">Riwayat Keluhan</x-slot>

    @php
        $badge = [
            'aktif' => 'bg-amber-100 text-amber-800',
            'proses' => 'bg-blue-100 text-blue-800',
            'selesai' => 'bg-green-100 text-green-800',
            'dibatalkan' => 'bg-red-100 text-red-800',
        ];
    @endphp

    <div class="mx-auto max-w-6xl space-y-5">
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-md bg-white p-5 shadow"><p class="text-sm text-gray-500">Total Keluhan</p><p class="mt-1 text-2xl font-semibold text-gray-900">{{ $laporans->count() }}</p></div>
            <div class="rounded-md bg-white p-5 shadow"><p class="text-sm text-gray-500">Sedang Ditangani</p><p class="mt-1 text-2xl font-semibold text-blue-700">{{ $laporans->whereIn('status', ['aktif', 'proses'])->count() }}</p></div>
            <div class="rounded-md bg-white p-5 shadow"><p class="text-sm text-gray-500">Selesai</p><p class="mt-1 text-2xl font-semibold text-green-700">{{ $laporans->where('status', 'selesai')->count() }}</p></div>
        </div>

        <div class="overflow-hidden rounded-md bg-white shadow">
            <div class="border-b border-gray-200 px-5 py-4"><h2 class="font-semibold text-gray-900">Semua Keluhan Saya</h2></div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr><th class="px-5 py-3">Tanggal</th><th class="px-5 py-3">Kamar</th><th class="px-5 py-3">Keluhan</th><th class="px-5 py-3">Foto</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Diperbarui</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($laporans as $laporan)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-4">{{ $laporan->created_at?->format('d M Y H:i') }}</td>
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
                                <td class="whitespace-nowrap px-5 py-4">{{ $laporan->updated_at?->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-10 text-center text-gray-500">Belum ada riwayat keluhan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-penghuni-layout>
