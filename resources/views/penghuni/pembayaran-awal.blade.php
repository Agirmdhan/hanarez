<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Pembayaran Awal Calon Penghuni</h1>
        <p class="mt-2 text-sm text-gray-600">
            Silakan upload bukti transfer pembayaran awal untuk mengaktifkan kamar Anda.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    @if (session('status'))
        <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700">
            {{ session('status') }}
        </div>
    @endif

    <div class="mb-6 rounded-lg border border-gray-200 bg-gray-50 p-4 text-sm text-gray-700">
        <p><span class="font-semibold">Nama:</span> {{ auth()->user()->name }}</p>
        <p><span class="font-semibold">Kamar:</span> {{ auth()->user()->kamar?->nomor_kamar ?? '-' }}</p>
        <p><span class="font-semibold">Status Pendaftaran:</span> {{ strtoupper(auth()->user()->status_pendaftaran) }}</p>
        <p><span class="font-semibold">Biaya Pembayaran Awal:</span> Rp{{ number_format(auth()->user()->kamar?->harga ?? 1900000, 0, ',', '.') }}</p>
    </div>

    <form method="POST" action="{{ route('penghuni.pembayaran.store') }}" enctype="multipart/form-data">
        @csrf

        <div>
            <x-input-label for="bukti_transfer" value="Upload Bukti Transfer (Foto/Screenshot)" />
            <input
                id="bukti_transfer"
                type="file"
                name="bukti_transfer"
                accept="image/jpeg,image/png,image/jpg,image/gif"
                required
                class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
            <p class="mt-1 text-xs text-gray-500">Format JPG, PNG, atau GIF. Maksimal 5 MB.</p>
            <x-input-error :messages="$errors->get('bukti_transfer')" class="mt-2" />
        </div>

        <div class="mt-6 flex items-center justify-end">
            <x-primary-button>
                Upload Bukti Transfer
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
