<?php $__env->startSection('title', 'Quản lý đánh giá'); ?>
<?php $__env->startSection('page_title', 'Quản lý đánh giá'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
    <div class="flex flex-col md:flex-row md:justify-between md:items-end gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-black">Đánh giá</h1>
            <p class="text-slate-500">Duyệt, ẩn hoặc xóa đánh giá của khách hàng.</p>
        </div>
    </div>

    <form method="GET" class="mb-5 grid md:grid-cols-4 gap-3">
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Tìm nội dung đánh giá..." class="md:col-span-2 rounded-xl border-slate-300 focus:border-orange-500 focus:ring-orange-500">
        <select name="trang_thai" class="rounded-xl border-slate-300 focus:border-orange-500 focus:ring-orange-500">
            <option value="">Tất cả trạng thái</option>
            <option value="cho_duyet" <?php if(request('trang_thai')==='cho_duyet'): echo 'selected'; endif; ?>>Chờ duyệt</option>
            <option value="da_duyet" <?php if(request('trang_thai')==='da_duyet'): echo 'selected'; endif; ?>>Đã duyệt</option>
            <option value="an" <?php if(request('trang_thai')==='an'): echo 'selected'; endif; ?>>Ẩn</option>
        </select>
        <button class="rounded-xl bg-slate-900 text-white font-bold hover:bg-orange-500 transition">Lọc</button>
    </form>

    <div class="overflow-x-auto rounded-2xl border border-slate-100">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-900 text-white text-left">
                    <th class="p-4">ID</th>
                    <th class="p-4">Khách hàng</th>
                    <th class="p-4">Thợ</th>
                    <th class="p-4">Số sao</th>
                    <th class="p-4">Nội dung</th>
                    <th class="p-4">Trạng thái</th>
                    <th class="p-4 text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $danhGia; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-t border-slate-100 hover:bg-orange-50/50 transition">
                        <td class="p-4 font-bold"><?php echo e($item->id); ?></td>
                        <td class="p-4"><?php echo e($item->khachHang->ho_ten ?? '-'); ?></td>
                        <td class="p-4"><?php echo e($item->tho->ho_ten ?? '-'); ?></td>
                        <td class="p-4 text-yellow-500"><?php echo e(str_repeat('★', (int) $item->so_sao)); ?></td>
                        <td class="p-4 max-w-xs text-slate-600"><?php echo e($item->noi_dung ?? '-'); ?></td>
                        <td class="p-4"><?php if (isset($component)) { $__componentOriginal435aefee4aa6dd7f20df034696ae03b9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal435aefee4aa6dd7f20df034696ae03b9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.badge-status','data' => ['status' => $item->trang_thai]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('badge-status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item->trang_thai)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal435aefee4aa6dd7f20df034696ae03b9)): ?>
<?php $attributes = $__attributesOriginal435aefee4aa6dd7f20df034696ae03b9; ?>
<?php unset($__attributesOriginal435aefee4aa6dd7f20df034696ae03b9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal435aefee4aa6dd7f20df034696ae03b9)): ?>
<?php $component = $__componentOriginal435aefee4aa6dd7f20df034696ae03b9; ?>
<?php unset($__componentOriginal435aefee4aa6dd7f20df034696ae03b9); ?>
<?php endif; ?></td>
                        <td class="p-4">
                            <div class="flex justify-end gap-2">
                                <a href="<?php echo e(route('admin.danh-gia.edit', $item)); ?>" class="px-3 py-2 rounded-xl bg-blue-50 text-blue-700 font-bold hover:bg-blue-100">Sửa</a>
                                <form method="POST" action="<?php echo e(route('admin.danh-gia.destroy', $item)); ?>" onsubmit="return confirm('Bạn có chắc muốn xóa đánh giá này?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="px-3 py-2 rounded-xl bg-red-50 text-red-700 font-bold hover:bg-red-100">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="p-8 text-center text-slate-500">Chưa có đánh giá nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-6"><?php echo e($danhGia->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\STUDY\Laravel\BARBER\CATTOC\resources\views/admin/danh_gia/index.blade.php ENDPATH**/ ?>