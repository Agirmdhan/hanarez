<?php if (isset($component)) { $__componentOriginal91fdd17964e43374ae18c674f95cdaa3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3 = $attributes; } ?>
<?php $component = App\View\Components\AdminLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AdminLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        Dashboard Admin Kost
     <?php $__env->endSlot(); ?>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <?php if(session('success')): ?>
                <div class="mb-6 rounded-md bg-green-100 px-4 py-3 text-sm text-green-800">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="mb-6 rounded-md bg-red-100 px-4 py-3 text-sm text-red-800">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-5">
                <div class="bg-white p-5 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Total Kamar</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900"><?php echo e($totalKamar); ?></p>
                </div>
                <div class="bg-white p-5 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Penghuni Aktif</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900"><?php echo e($totalPenghuni); ?>/<?php echo e($totalKamar); ?></p>
                </div>
                <div class="bg-white p-5 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Akun Belum Membayar</p>
                    <p class="mt-1 text-2xl font-bold text-amber-600"><?php echo e($pendingUsers->count()); ?></p>
                </div>
                <div class="bg-white p-5 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Tagihan Belum Dibayar</p>
                    <p class="mt-1 text-2xl font-bold text-yellow-600"><?php echo e($pembayaranMenunggu); ?></p>
                </div>
                <div class="bg-white p-5 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Keluhan Aktif</p>
                    <p class="mt-1 text-2xl font-bold text-red-600"><?php echo e($keluhanAktif); ?></p>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-2">
                <div class="lg:col-span-2 rounded-lg bg-white shadow">
                    <div class="border-b border-gray-200 p-5">
                        <h3 class="text-lg font-semibold text-gray-900">Akun Belum Membayar</h3>
                        <p class="mt-1 text-sm text-gray-500">Pengguna yang sudah mendaftar dan login tetapi belum membayar. Jika lewat 1x24 jam, akun otomatis keluar dan berstatus expired. Admin hanya dapat menghapus akun.</p>
                    </div>
                    <div class="p-5">
                        <?php $__empty_1 = true; $__currentLoopData = $pendingUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pendingUser): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php $expired = $pendingUser->status_pendaftaran === 'expired'; ?>
                            <div class="mb-3 flex flex-col gap-3 rounded-md border p-4 md:flex-row md:items-center md:justify-between <?php echo e($expired ? 'border-gray-200 bg-gray-50' : 'border-amber-200 bg-amber-50'); ?>">
                                <div>
                                    <p class="font-semibold text-gray-900"><?php echo e($pendingUser->name); ?></p>
                                    <p class="text-sm text-gray-600"><?php echo e($pendingUser->email); ?></p>
                                    <p class="text-sm text-gray-600">Kamar: <?php echo e($pendingUser->kamar?->nama_lengkap ?? '-'); ?></p>
                                    <p class="text-sm text-gray-600">Batas bayar: <?php echo e(optional($pendingUser->payment_deadline)->format('d M Y H:i') ?? '-'); ?></p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold <?php echo e($expired ? 'bg-gray-200 text-gray-700' : 'bg-amber-100 text-amber-800'); ?>">
                                        <?php echo e($expired ? 'Expired' : 'Belum bayar'); ?>

                                    </span>
                                    <form method="POST" action="<?php echo e(route('admin.penghuni.destroy', $pendingUser)); ?>" onsubmit="return confirm('Hapus akun ini?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button class="rounded bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700" type="submit">Hapus akun</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-sm text-gray-500">Tidak ada akun yang belum membayar.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <?php $__currentLoopData = $kamars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kamar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $penghuni = $kamar->penghuni;
                        // Prioritaskan tagihan aktif (status=menunggu, untuk verifikasi/tolak)
                        // Fallback ke pembayaran bulan ini
                        // Fallback ke pembayaran terakhir (agar status "sudah dibayar" tetap tampil setelah verifikasi)
                        $pembayaranTerakhir = $penghuni ? $penghuni->pembayarans()->latest('bulan')->first() : null;
                        $pembayaran = $penghuni?->pembayaranTagihanAktif
                            ?? $penghuni?->pembayaranBulanIni
                            ?? $pembayaranTerakhir;
                        // Hanya tampilkan laporan yang masih aktif/diproses (riwayat selesai/dibatalkan tidak ditampilkan)
                        $laporans = $penghuni
                            ? $penghuni->laporans()->whereIn('status', ['aktif', 'proses'])->latest()->get()
                            : collect();
                    ?>

                    <div class="bg-white rounded-lg shadow">
                        <div class="border-b border-gray-200 p-5">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-sm text-gray-500"><?php echo e($kamar->nama_lengkap); ?></p>
                                    <h3 class="mt-1 text-lg font-semibold text-gray-900">
                                        <?php echo e($penghuni?->name ?? 'Kosong'); ?>

                                    </h3>
                                </div>
                                <span class="rounded-full px-3 py-1 text-xs font-semibold <?php echo e($penghuni ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-700'); ?>">
                                    <?php echo e($penghuni ? 'Terisi' : 'Kosong'); ?>

                                </span>
                            </div>
                        </div>

                        <div class="space-y-5 p-5">
                            <?php if($penghuni): ?>
                                <div>
                                    <p class="mb-2 text-sm font-semibold text-gray-800">Status Pembayaran Bulan Ini</p>
                                    <?php if($pembayaran): ?>
                                        <div class="flex flex-wrap items-center gap-3">
                                            <?php if($pembayaran->status === 'lunas'): ?>
                                                <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                                    Sudah dibayar
                                                </span>
                                                <?php if($pembayaran->bukti_pembayaran): ?>
                                                    <a href="<?php echo e(asset('storage/'.$pembayaran->bukti_pembayaran)); ?>" target="_blank" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                                                        Lihat bukti pembayaran
                                                    </a>
                                                <?php endif; ?>
                                            <?php elseif($pembayaran->status === 'menunggu'): ?>
                                                <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">
                                                    Belum bayar
                                                </span>
                                                <?php if($pembayaran->bukti_pembayaran): ?>
                                                    <a href="<?php echo e(asset('storage/'.$pembayaran->bukti_pembayaran)); ?>" target="_blank" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                                                        Lihat bukti pembayaran
                                                    </a>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>

                                    <?php else: ?>
                                        <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                            Belum bayar
                                        </span>
                                    <?php endif; ?>

                                </div>

                                <div>
                                    <p class="mb-2 text-sm font-semibold text-gray-800">Keluhan / Laporan</p>
                                    <?php $__empty_1 = true; $__currentLoopData = $laporans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $laporan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <div class="mb-3 rounded-md border border-red-200 bg-red-50 p-3">
                                            <p class="font-medium text-gray-900"><?php echo e($laporan->judul); ?></p>
                                            <p class="mt-1 text-sm text-gray-600"><?php echo e($laporan->deskripsi); ?></p>
                                            <?php if($laporan->foto && count($laporan->foto) > 0): ?>
                                                <div class="mt-2 flex flex-wrap gap-2">
                                                    <?php $__currentLoopData = $laporan->foto; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $fotoPath): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <a href="<?php echo e(asset('storage/'.$fotoPath)); ?>" target="_blank" class="inline-flex items-center rounded border border-indigo-200 bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700 hover:bg-indigo-100">
                                                            Lihat Foto <?php echo e($index + 1); ?>

                                                        </a>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </div>
                                            <?php endif; ?>
                                            <p class="mt-2 text-xs text-gray-500">
                                                Status: 
                                                <?php if($laporan->status === 'aktif'): ?>
                                                    <span class="font-semibold text-red-600">Aktif</span>
                                                <?php elseif($laporan->status === 'proses'): ?>
                                                    <span class="font-semibold text-yellow-600">Diproses</span>
                                                <?php elseif($laporan->status === 'selesai'): ?>
                                                    <span class="font-semibold text-green-600">Selesai</span>
                                                <?php elseif($laporan->status === 'dibatalkan'): ?>
                                                    <span class="font-semibold text-gray-600">Dibatalkan</span>
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <p class="text-sm text-gray-500">Tidak ada laporan.</p>
                                    <?php endif; ?>
                                </div>

                                <div class="border-t border-gray-200 pt-4">
                                    <form method="POST" action="<?php echo e(route('admin.penghuni.destroy', $penghuni)); ?>" onsubmit="return confirm('Hapus akun ini dan kosongkan kamar?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button class="rounded bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700" type="submit">
                                            Hapus akun
                                        </button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <p class="text-sm text-gray-500">Kamar ini belum ditempati penghuni.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $attributes = $__attributesOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__attributesOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3)): ?>
<?php $component = $__componentOriginal91fdd17964e43374ae18c674f95cdaa3; ?>
<?php unset($__componentOriginal91fdd17964e43374ae18c674f95cdaa3); ?>
<?php endif; ?>
<?php /**PATH C:\Users\Faiz\Downloads\hanarez_riwayat\hanarez\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>