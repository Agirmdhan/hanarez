<?php if (isset($component)) { $__componentOriginalbf420c6822ef7e97792ffd85f4001f1e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbf420c6822ef7e97792ffd85f4001f1e = $attributes; } ?>
<?php $component = App\View\Components\PenghuniLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('penghuni-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\PenghuniLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> Riwayat Tagihan <?php $__env->endSlot(); ?>

    <div class="mx-auto max-w-6xl space-y-5">
        <?php if(session('success')): ?>
            <div class="rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-md bg-white p-5 shadow">
                <p class="text-sm text-gray-500">Total Pembayaran Lunas</p>
                <p class="mt-1 text-2xl font-semibold text-green-700">Rp <?php echo e(number_format($totalLunas, 0, ',', '.')); ?></p>
            </div>
            <div class="rounded-md bg-white p-5 shadow">
                <p class="text-sm text-gray-500">Tagihan Menunggu</p>
                <p class="mt-1 text-2xl font-semibold text-amber-700">Rp <?php echo e(number_format($totalMenunggu, 0, ',', '.')); ?></p>
            </div>
        </div>

        <div class="overflow-hidden rounded-md bg-white shadow">
            <div class="border-b border-gray-200 px-5 py-4">
                <h2 class="font-semibold text-gray-900">Rekap Tagihan Bulanan</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr><th class="px-5 py-3">Bulan</th><th class="px-5 py-3">Nominal</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Tanggal Pembayaran</th><th class="px-5 py-3">Bukti</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php $__empty_1 = true; $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="px-5 py-4 font-medium"><?php echo e(\Carbon\Carbon::createFromFormat('Y-m', $record->bulan)->translatedFormat('F Y')); ?></td>
                                <td class="px-5 py-4">Rp <?php echo e(number_format($record->nominal, 0, ',', '.')); ?></td>
                                <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold <?php echo e($record->status === 'lunas' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800'); ?>"><?php echo e($record->status === 'lunas' ? 'Lunas' : 'Belum Dibayar'); ?></span></td>
                                <td class="px-5 py-4"><?php echo e($record->verified_at?->format('d M Y H:i') ?? '-'); ?></td>
                                <td class="px-5 py-4"><?php if($record->bukti_pembayaran): ?><a class="font-medium text-indigo-600 hover:text-indigo-800" target="_blank" href="<?php echo e(asset('storage/'.$record->bukti_pembayaran)); ?>">Lihat bukti</a><?php else: ?> - <?php endif; ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="5" class="px-5 py-10 text-center text-gray-500">Belum ada riwayat tagihan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbf420c6822ef7e97792ffd85f4001f1e)): ?>
<?php $attributes = $__attributesOriginalbf420c6822ef7e97792ffd85f4001f1e; ?>
<?php unset($__attributesOriginalbf420c6822ef7e97792ffd85f4001f1e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbf420c6822ef7e97792ffd85f4001f1e)): ?>
<?php $component = $__componentOriginalbf420c6822ef7e97792ffd85f4001f1e; ?>
<?php unset($__componentOriginalbf420c6822ef7e97792ffd85f4001f1e); ?>
<?php endif; ?>
<?php /**PATH C:\Users\Faiz\Downloads\hanarez_riwayat\hanarez\resources\views/penghuni/riwayat-tagihan/index.blade.php ENDPATH**/ ?>