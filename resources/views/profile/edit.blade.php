@if(auth()->user()->role === 'admin')
<x-admin-layout>
@else
<x-penghuni-layout>
@endif
    <x-slot name="header">
        Profil
    </x-slot>

    <div class="py-10">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status') === 'profile-updated')
                <div class="flex items-start justify-between gap-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 shadow-sm" role="status">
                    <p><span class="font-semibold">Berhasil.</span> Data profil dan data penghuni telah disimpan.</p>
                    <button type="button" class="font-semibold text-green-700 hover:text-green-900" aria-label="Tutup notifikasi">&times;</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-800 shadow-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Profil Header -->
            <div class="bg-white rounded-xl shadow p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center gap-6 mb-6">
                    <div class="flex-shrink-0">
                        <div class="h-20 w-20 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-2xl overflow-hidden">
                            {{ strtoupper(substr($user->name ?? $user->nama ?? 'U', 0, 1)) }}
                        </div>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h2>
                        <p class="text-sm text-gray-500">{{ $user->email }}</p>
                        <span class="inline-flex items-center gap-1.5 mt-2 px-3 py-1 rounded-full text-xs font-semibold bg-{{ $user->role === 'admin' ? 'indigo' : 'blue' }}-100 text-{{ $user->role === 'admin' ? 'indigo' : 'blue' }}-800 capitalize">{{ $user->role }}</span>
                    </div>
                </div>
                <p class="text-sm text-gray-600 mb-6">Perbarui informasi akun dan data diri Anda.</p>

                @include('profile.partials.update-profile-information-form')
            </div>

            @if ($user->role !== 'admin')
                <div class="bg-white rounded-xl shadow p-6 sm:p-8">
                    @include('profile.partials.update-password-form')
                </div>
            @endif

        </div>
    </div>
@if(auth()->user()->role === 'admin')
</x-admin-layout>
@else
</x-penghuni-layout>
@endif
