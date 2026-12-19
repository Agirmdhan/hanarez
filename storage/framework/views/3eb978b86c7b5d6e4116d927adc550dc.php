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
     <?php $__env->slot('header', null, []); ?> 
        Pengumuman
     <?php $__env->endSlot(); ?>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow">
                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-lg font-semibold text-gray-900">Pengumuman Terbaru</h3>
                    <p class="mt-1 text-sm text-gray-500">Pengumuman dari admin.</p>
                </div>
                <div class="p-5 space-y-4">
                    <?php $__empty_1 = true; $__currentLoopData = $pengumumen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pengumuman): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="rounded-md border border-gray-200 bg-gray-50 p-4">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900"><?php echo e($pengumuman->judul); ?></h4>
                                    <p class="mt-1 text-sm text-gray-600 whitespace-pre-line"><?php echo e($pengumuman->konten); ?></p>
                                    <div class="mt-2 flex flex-wrap gap-3 text-xs text-gray-500">
                                        <span>Dibuat oleh: <?php echo e($pengumuman->user?->name ?? 'Admin'); ?></span>
                                        <span><?php echo e($pengumuman->created_at->format('d M Y H:i')); ?></span>
                                        <?php if($pengumuman->tanggal_expired): ?>
                                            <span class="text-amber-600">Kadaluarsa: <?php echo e($pengumuman->tanggal_expired->format('d M Y')); ?></span>
                                        <?php else: ?>
                                            <span class="text-green-600">Tanpa batas waktu</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-sm text-gray-500">Belum ada pengumuman.</p>
                    <?php endif; ?>
                </div>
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
<?php endif; ?><?php /**PATH C:\Users\Faiz\Downloads\hanarez_riwayat\hanarez\resources\views/penghuni/pengumuman/index.blade.php ENDPATH**/ ?>