<x-guest-layout>
    <div class="px-6 py-8 sm:px-8">
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="flex justify-center mb-3">
                <img src="{{ asset('images/logo.png') }}" alt="Kost-Faiz" class="w-16 h-16 object-contain">
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Kost-Faiz</h1>
            <p class="text-sm text-gray-500 mt-1">Daftar akun penghuni baru</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Nama Lengkap -->
            <div class="mb-5">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Nama Lengkap</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4.5 h-4.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                        class="w-full pl-10 pr-3.5 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none transition"
                        placeholder="Masukkan nama lengkap">
                </div>
                <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
            </div>

            <!-- Email -->
            <div class="mb-5">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4.5 h-4.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username"
                        class="w-full pl-10 pr-3.5 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none transition"
                        placeholder="Masukkan email">
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
            </div>

            <!-- Pilih Lokasi & Kamar -->
            @php
                $selectedId = old('kamar_id', $selectedKamarId ?? request('kamar'));
                $selectedLokasi = $kamars->firstWhere('id_kamar', $selectedId)?->lokasi ?? '';
                $roomsJson = $kamars->map(fn ($k) => [
                    'id' => $k->id_kamar,
                    'lokasi' => $k->lokasi,
                    'nama' => $k->nama_lengkap,
                    'tipe' => $k->tipe,
                    'harga' => $k->harga_label,
                    'catatan' => $k->catatan,
                ])->values();
                $tersediaPerLokasi = $kamars->groupBy('lokasi')->map->count();
            @endphp
            <div class="mb-5" x-data="{ lokasi: @js($selectedLokasi), kamar: @js((string) $selectedId), rooms: @js($roomsJson), get selected() { return this.rooms.find(r => String(r.id) === String(this.kamar)); } }">
                <label for="lokasi" class="block text-sm font-medium text-gray-700 mb-1.5">Pilih Lokasi</label>
                <select id="lokasi" x-model="lokasi" @change="kamar = ''"
                    class="w-full px-3.5 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none transition bg-white">
                    <option value="">-- Pilih lokasi --</option>
                    @foreach (\App\Models\Kamar::LOKASI as $namaLokasi => $jumlah)
                        @php $sisa = $tersediaPerLokasi[$namaLokasi] ?? 0; @endphp
                        <option value="{{ $namaLokasi }}" @disabled($sisa === 0)>
                            {{ \App\Models\Kamar::labelLokasi($namaLokasi) }} ({{ $sisa > 0 ? $sisa.' tersedia' : 'penuh' }})
                        </option>
                    @endforeach
                </select>

                <label for="kamar_id" class="block text-sm font-medium text-gray-700 mb-1.5 mt-4">Pilih Kamar</label>
                <select id="kamar_id" name="kamar_id" required :disabled="!lokasi" @change="kamar = $event.target.value"
                    class="w-full px-3.5 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none transition bg-white disabled:bg-gray-100">
                    <option value="">-- Pilih kamar kosong --</option>
                    <template x-for="r in rooms.filter(r => r.lokasi === lokasi)" :key="r.id">
                        <option :value="r.id" :selected="String(r.id) === kamar"
                            x-text="r.nama + (r.tipe && r.tipe !== r.nama ? ' - ' + r.tipe : '') + ' (' + r.harga + ')'"></option>
                    </template>
                </select>
                <p x-show="selected && selected.catatan" x-text="selected && selected.catatan" class="mt-2 rounded-md bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-800"></p>
                <x-input-error :messages="$errors->get('kamar_id')" class="mt-1.5" />
            </div>

            <!-- Password -->
            <div class="mb-5">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                <div class="relative" x-data="{ showPassword: false }">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4.5 h-4.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="new-password"
                        class="w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none transition"
                        placeholder="Masukkan password">
                    <x-password-toggle />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            <!-- Confirm Password -->
            <div class="mb-5">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">Konfirmasi Password</label>
                <div class="relative" x-data="{ showPassword: false }">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4.5 h-4.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <input id="password_confirmation" :type="showPassword ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password"
                        class="w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none transition"
                        placeholder="Konfirmasi password">
                    <x-password-toggle />
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
            </div>

            <!-- Link Download Syarat & Ketentuan -->
            <div class="mb-5 text-center">
                <a href="{{ asset('dokumen/Syarat_dan_Ketentuan_Kos_Hanarez_Putri.docx') }}" target="_blank" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-blue-600 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Download Syarat & Ketentuan (DOCX)
                </a>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition duration-150">
                Daftar
            </button>

            <!-- Login Link -->
            <p class="text-center text-sm text-gray-500 mt-5">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-medium">Masuk di sini</a>
            </p>
        </form>
    </div>
</x-guest-layout>
