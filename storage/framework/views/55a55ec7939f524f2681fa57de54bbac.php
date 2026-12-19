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
        Kelola Kamar
     <?php $__env->endSlot(); ?>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <?php if(session('success')): ?>
                <div class="rounded-md bg-green-100 px-4 py-3 text-sm text-green-800"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="rounded-md bg-red-100 px-4 py-3 text-sm text-red-800">
                    <ul>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="mb-4 text-lg font-semibold text-gray-900">Tambah Kamar Baru</h3>
                <form action="<?php echo e(route('admin.kamar.store')); ?>" method="POST" class="grid grid-cols-1 gap-4 md:grid-cols-5">
                    <?php echo csrf_field(); ?>
                    <select name="lokasi" class="rounded border px-3 py-2" required>
                        <?php $__currentLoopData = array_keys(\App\Models\Kamar::LOKASI); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lokasi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($lokasi); ?>" <?php if(old('lokasi') === $lokasi): echo 'selected'; endif; ?>><?php echo e(\App\Models\Kamar::labelLokasi($lokasi)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <input type="text" name="nomor_kamar" value="<?php echo e(old('nomor_kamar')); ?>" placeholder="Nomor kamar" class="rounded border px-3 py-2" required>
                    <input type="text" name="tipe" value="<?php echo e(old('tipe', 'Standar')); ?>" placeholder="Tipe" class="rounded border px-3 py-2" required>
                    <input type="number" name="harga" value="<?php echo e(old('harga')); ?>" min="0" placeholder="Harga (Rumah Besar: per tahun)" class="rounded border px-3 py-2" required>
                    <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Simpan</button>
                </form>
                <p class="mt-3 text-xs text-gray-500">Harga standar: Pancoran Rp1.900.000, Tebet Rp2.000.000, Cikarang Rp1.500.000 per bulan; Rumah Besar Cikarang Rp15.000.000 per tahun (tidak bisa bulanan). Harga 0 memakai harga standar. Status kamar berubah otomatis saat pengguna mendaftar dan membayar.</p>
            </div>

            <?php $__currentLoopData = $kamarPerLokasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lokasi => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="overflow-hidden rounded-lg bg-white shadow">
                    <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900"><?php echo e(\App\Models\Kamar::labelLokasi($lokasi)); ?></h3>
                        <span class="text-sm text-gray-500"><?php echo e($items->where('status', 'Tersedia')->count()); ?> dari <?php echo e($items->count()); ?> tersedia</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50 text-left text-gray-600">
                                <tr>
                                    <th class="px-6 py-3">Kamar</th>
                                    <th class="px-6 py-3">Tipe</th>
                                    <th class="px-6 py-3">Penghuni</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3">Harga (<?php echo e($lokasi === \App\Models\Kamar::RUMAH_BESAR ? 'per tahun' : 'per bulan'); ?>)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $badge = match ($k->status) {
                                            'Tersedia' => 'bg-green-100 text-green-800',
                                            'Dipesan' => 'bg-amber-100 text-amber-800',
                                            default => 'bg-red-100 text-red-800',
                                        };
                                    ?>
                                    <tr>
                                        <td class="px-6 py-4 font-medium"><?php echo e($k->nama_lengkap); ?></td>
                                        <td class="px-6 py-4"><?php echo e($k->tipe); ?></td>
                                        <td class="px-6 py-4"><?php echo e($k->penghuni?->name ?? '-'); ?></td>
                                        <td class="px-6 py-4"><span class="rounded px-2 py-1 <?php echo e($badge); ?>"><?php echo e($k->status); ?></span></td>
                                        <td class="px-6 py-4">
                                            <form action="<?php echo e(route('admin.kamar.update', $k)); ?>" method="POST" class="flex items-center gap-2">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PUT'); ?>
                                                <input type="number" name="harga" min="0" value="<?php echo e((int) $k->harga); ?>" class="w-36 rounded border px-2 py-1">
                                                <button type="submit" class="rounded bg-gray-800 px-3 py-1 text-xs font-semibold text-white hover:bg-gray-900">Simpan</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php /**PATH C:\Users\Faiz\Downloads\hanarez_riwayat\hanarez\resources\views/admin/kamar/index.blade.php ENDPATH**/ ?>