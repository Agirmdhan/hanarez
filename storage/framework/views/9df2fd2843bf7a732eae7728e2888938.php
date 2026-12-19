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
     <?php $__env->slot('header', null, []); ?> Riwayat Keluhan <?php $__env->endSlot(); ?>

    <?php
        $badge = [
            'aktif' => 'bg-amber-100 text-amber-800',
            'proses' => 'bg-blue-100 text-blue-800',
            'selesai' => 'bg-green-100 text-green-800',
            'dibatalkan' => 'bg-red-100 text-red-800',
        ];
    ?>

    <div class="mx-auto max-w-7xl space-y-5">
        <form method="GET" class="flex flex-wrap items-end gap-3 bg-white p-4 shadow rounded-md">
            <div>
                <label for="status" class="mb-1 block text-sm font-medium text-gray-700">Status</label>
                <select id="status" name="status" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <option value="">Semua</option>
                    <option value="aktif" <?php if($status === 'aktif'): echo 'selected'; endif; ?>>Menunggu</option>
                    <option value="proses" <?php if($status === 'proses'): echo 'selected'; endif; ?>>Diproses</option>
                    <option value="selesai" <?php if($status === 'selesai'): echo 'selected'; endif; ?>>Selesai</option>
                    <option value="dibatalkan" <?php if($status === 'dibatalkan'): echo 'selected'; endif; ?>>Dibatalkan</option>
                </select>
            </div>
            <div>
                <label for="q" class="mb-1 block text-sm font-medium text-gray-700">Cari</label>
                <input id="q" name="q" type="text" value="<?php echo e($q); ?>" placeholder="Nama, email, atau judul" class="rounded-md border-gray-300 text-sm shadow-sm">
            </div>
            <button class="rounded bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">Tampilkan</button>
            <button type="submit" formaction="<?php echo e(route('admin.riwayat-keluhan.export')); ?>" class="rounded bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Ekspor Excel</button>
            <?php if($status || $q): ?><a href="<?php echo e(route('admin.riwayat-keluhan.index')); ?>" class="px-3 py-2 text-sm font-medium text-gray-600 hover:text-gray-900">Reset</a><?php endif; ?>
        </form>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-md bg-white p-5 shadow"><p class="text-sm text-gray-500">Menunggu</p><p class="mt-1 text-2xl font-semibold text-amber-700"><?php echo e($jumlah['aktif']); ?></p></div>
            <div class="rounded-md bg-white p-5 shadow"><p class="text-sm text-gray-500">Diproses</p><p class="mt-1 text-2xl font-semibold text-blue-700"><?php echo e($jumlah['proses']); ?></p></div>
            <div class="rounded-md bg-white p-5 shadow"><p class="text-sm text-gray-500">Selesai</p><p class="mt-1 text-2xl font-semibold text-green-700"><?php echo e($jumlah['selesai']); ?></p></div>
            <div class="rounded-md bg-white p-5 shadow"><p class="text-sm text-gray-500">Dibatalkan</p><p class="mt-1 text-2xl font-semibold text-red-700"><?php echo e($jumlah['dibatalkan']); ?></p></div>
        </div>

        <div class="overflow-hidden rounded-md bg-white shadow">
            <div class="border-b border-gray-200 px-5 py-4"><h2 class="font-semibold text-gray-900">Semua Keluhan Penghuni</h2></div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr><th class="px-5 py-3">Tanggal</th><th class="px-5 py-3">Penghuni</th><th class="px-5 py-3">Kamar</th><th class="px-5 py-3">Keluhan</th><th class="px-5 py-3">Foto</th><th class="px-5 py-3">Status</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php $__empty_1 = true; $__currentLoopData = $laporans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $laporan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="whitespace-nowrap px-5 py-4"><?php echo e($laporan->created_at?->format('d M Y H:i')); ?></td>
                                <td class="px-5 py-4 font-medium"><?php echo e($laporan->nama_tampil); ?><span class="block text-xs font-normal text-gray-500"><?php echo e($laporan->email_tampil); ?></span><?php if($laporan->akun_dihapus): ?><span class="mt-1 inline-block rounded bg-gray-100 px-2 py-0.5 text-xs font-normal text-gray-600">Akun dihapus</span><?php endif; ?></td>
                                <td class="px-5 py-4"><?php echo e($laporan->kamar_tampil); ?></td>
                                <td class="px-5 py-4"><p class="font-medium text-gray-900"><?php echo e($laporan->judul); ?></p><p class="mt-1 max-w-md text-gray-600"><?php echo e($laporan->deskripsi); ?></p></td>
                                <td class="px-5 py-4">
                                    <?php $__empty_2 = true; $__currentLoopData = ($laporan->foto ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                        <a target="_blank" href="<?php echo e(asset('storage/'.$path)); ?>" class="mr-2 font-medium text-indigo-600 hover:text-indigo-800">Foto <?php echo e($i + 1); ?></a>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold <?php echo e($badge[$laporan->status] ?? 'bg-gray-100 text-gray-800'); ?>"><?php echo e($laporan->status_label); ?></span></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="6" class="px-5 py-10 text-center text-gray-500">Belum ada riwayat keluhan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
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
<?php /**PATH C:\Users\Faiz\Downloads\hanarez_riwayat\hanarez\resources\views/admin/riwayat-keluhan/index.blade.php ENDPATH**/ ?>