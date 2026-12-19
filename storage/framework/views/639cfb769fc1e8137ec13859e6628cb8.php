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
        Kelola Pengumuman
     <?php $__env->endSlot(); ?>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <?php if(session('success')): ?>
                <div class="mb-6 rounded-md bg-green-100 px-4 py-3 text-sm text-green-800">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow">
                        <div class="border-b border-gray-200 p-5">
                            <h3 class="text-lg font-semibold text-gray-900">Buat Pengumuman Baru</h3>
                        </div>
                        <div class="p-5">
                            <form method="POST" action="<?php echo e(route('admin.pengumuman.store')); ?>">
                                <?php echo csrf_field(); ?>
                                <div class="mb-4">
                                    <label for="judul" class="block text-sm font-medium text-gray-700">Judul</label>
                                    <input id="judul" name="judul" type="text" value="<?php echo e(old('judul')); ?>"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                        required>
                                    <?php $__errorArgs = ['judul'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="mb-4">
                                    <label for="konten" class="block text-sm font-medium text-gray-700">Konten</label>
                                    <textarea id="konten" name="konten" rows="4"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                        required><?php echo e(old('konten')); ?></textarea>
                                    <?php $__errorArgs = ['konten'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="mb-4">
                                    <label for="tanggal_expired" class="block text-sm font-medium text-gray-700">
                                        Tanggal Kadaluarsa <span class="text-gray-400 font-normal">(opsional)</span>
                                    </label>
                                    <input id="tanggal_expired" name="tanggal_expired" type="date" value="<?php echo e(old('tanggal_expired')); ?>"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    <p class="mt-1 text-xs text-gray-500">Pengumuman akan otomatis hilang setelah tanggal ini.</p>
                                    <?php $__errorArgs = ['tanggal_expired'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <button type="submit"
                                    class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                                    Simpan Pengumuman
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow">
                        <div class="border-b border-gray-200 p-5">
                            <h3 class="text-lg font-semibold text-gray-900">Daftar Pengumuman Aktif</h3>
                            <p class="mt-1 text-sm text-gray-500">Pengumuman yang masih berlaku dan akan tampil di dashboard penghuni.</p>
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
                                        <form method="POST" action="<?php echo e(route('admin.pengumuman.destroy', $pengumuman)); ?>"
                                            onsubmit="return confirm('Hapus pengumuman ini?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit"
                                                class="rounded bg-red-600 px-3 py-1 text-xs font-semibold text-white hover:bg-red-700">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p class="text-sm text-gray-500">Belum ada pengumuman.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="mt-6">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                    &larr; Kembali ke Dashboard
                </a>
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
<?php /**PATH C:\Users\Faiz\Downloads\hanarez_riwayat\hanarez\resources\views/admin/pengumuman/index.blade.php ENDPATH**/ ?>