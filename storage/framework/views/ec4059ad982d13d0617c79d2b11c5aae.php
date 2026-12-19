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
     <?php $__env->slot('header', null, []); ?> Riwayat Transaksi <?php $__env->endSlot(); ?>

    <div class="mx-auto max-w-7xl space-y-5">
        <form method="GET" class="flex flex-wrap items-end gap-3 bg-white p-4 shadow rounded-md">
            <div>
                <label for="bulan" class="mb-1 block text-sm font-medium text-gray-700">Bulan</label>
                <input id="bulan" name="bulan" type="month" value="<?php echo e($bulan); ?>" class="rounded-md border-gray-300 text-sm shadow-sm">
            </div>
            <div>
                <label for="status" class="mb-1 block text-sm font-medium text-gray-700">Status</label>
                <select id="status" name="status" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <option value="">Semua</option>
                    <option value="lunas" <?php if($status === 'lunas'): echo 'selected'; endif; ?>>Lunas</option>
                    <option value="menunggu" <?php if($status === 'menunggu'): echo 'selected'; endif; ?>>Belum dibayar</option>
                </select>
            </div>
            <div>
                <label for="q" class="mb-1 block text-sm font-medium text-gray-700">Cari penghuni</label>
                <input id="q" name="q" type="text" value="<?php echo e($q); ?>" placeholder="Nama atau email" class="rounded-md border-gray-300 text-sm shadow-sm">
            </div>
            <button class="rounded bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">Tampilkan</button>
            <button type="submit" formaction="<?php echo e(route('admin.laporan-keuangan.export')); ?>" class="rounded bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Ekspor Excel</button>
            <button type="submit" formaction="<?php echo e(route('admin.laporan-keuangan.cetak')); ?>" formtarget="_blank" class="rounded bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-600">Cetak PDF</button>
            <?php if($bulan || $status || $q): ?><a href="<?php echo e(route('admin.laporan-keuangan.index')); ?>" class="px-3 py-2 text-sm font-medium text-gray-600 hover:text-gray-900">Reset</a><?php endif; ?>
        </form>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-md bg-white p-5 shadow"><p class="text-sm text-gray-500">Pemasukan (Lunas)</p><p class="mt-1 text-2xl font-semibold text-green-700">Rp <?php echo e(number_format($totalLunas, 0, ',', '.')); ?></p></div>
            <div class="rounded-md bg-white p-5 shadow"><p class="text-sm text-gray-500">Pembayaran Lunas</p><p class="mt-1 text-2xl font-semibold text-gray-900"><?php echo e($jumlahLunas); ?> transaksi</p></div>
            <div class="rounded-md bg-white p-5 shadow"><p class="text-sm text-gray-500">Belum Dibayar</p><p class="mt-1 text-2xl font-semibold text-amber-700">Rp <?php echo e(number_format($totalMenunggu, 0, ',', '.')); ?></p></div>
        </div>

        <div class="overflow-hidden rounded-md bg-white shadow">
            <div class="border-b border-gray-200 px-5 py-4"><h2 class="font-semibold text-gray-900">Semua Transaksi Penghuni</h2></div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600"><tr><th class="px-5 py-3">Penghuni</th><th class="px-5 py-3">Kamar</th><th class="px-5 py-3">Bulan</th><th class="px-5 py-3">Nominal</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Tanggal Pembayaran</th><th class="px-5 py-3">Bukti</th></tr></thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php $__empty_1 = true; $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="px-5 py-4 font-medium"><?php echo e($record->nama_tampil); ?><span class="block text-xs font-normal text-gray-500"><?php echo e($record->email_tampil); ?></span><?php if($record->akun_dihapus): ?><span class="mt-1 inline-block rounded bg-gray-100 px-2 py-0.5 text-xs font-normal text-gray-600">Akun dihapus</span><?php endif; ?></td>
                                <td class="px-5 py-4"><?php echo e($record->kamar_tampil); ?></td>
                                <td class="px-5 py-4"><?php echo e($record->bulan); ?></td>
                                <td class="px-5 py-4">Rp <?php echo e(number_format($record->nominal, 0, ',', '.')); ?></td>
                                <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold <?php echo e($record->status === 'lunas' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800'); ?>"><?php echo e($record->status === 'lunas' ? 'Lunas' : 'Belum dibayar'); ?></span></td>
                                <td class="px-5 py-4"><?php echo e($record->verified_at?->format('d M Y H:i') ?? '-'); ?></td>
                                <td class="px-5 py-4"><?php if($record->bukti_pembayaran): ?><a target="_blank" href="<?php echo e(asset('storage/'.$record->bukti_pembayaran)); ?>" class="font-medium text-indigo-600 hover:text-indigo-800">Lihat bukti</a><?php else: ?> - <?php endif; ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="7" class="px-5 py-10 text-center text-gray-500">Belum ada data pembayaran.</td></tr>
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

<?php /**PATH C:\Users\Faiz\Downloads\hanarez_riwayat\hanarez\resources\views/admin/laporan-keuangan/index.blade.php ENDPATH**/ ?>