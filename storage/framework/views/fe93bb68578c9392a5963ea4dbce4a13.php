<?php $__env->startSection('title', 'Quản lý lịch hẹn'); ?>
<?php $__env->startSection('page_title', 'Quản lý lịch hẹn'); ?>
<?php $__env->startSection('content'); ?>
<div class="bh-card p-6">
    
    <div class="flex flex-col md:flex-row md:justify-between md:items-end gap-4 mb-6">
        <div>
            <p class="bh-eyebrow">Appointments</p>
            <h1 class="text-3xl font-black tracking-tight mt-2">Danh sách lịch hẹn</h1>
            <p class="text-slate-500 mt-1">Quản lý đặt lịch, thanh toán và hóa đơn.</p>
        </div>
        <a href="<?php echo e(route('admin.lich-hen.create')); ?>" class="bh-btn-primary">Thêm lịch hẹn</a>
    </div>

    <div class="bh-table-wrap">
        <table class="bh-table">
            <thead><tr><th>Mã</th><th>Khách hàng</th><th>Thợ</th><th>Ngày giờ</th><th>Tổng tiền</th><th>Trạng thái</th><th class="text-right">Thao tác</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $lichHen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="font-black"><?php echo e($item->ma_lich_hen); ?></td>
                    <td><?php echo e($item->khachHang->ho_ten ?? '-'); ?></td>
                    <td><?php echo e($item->thoCatToc->ho_ten ?? '-'); ?></td>
                    <td><div class="font-bold"><?php echo e($item->ngay_hen?->format('d/m/Y')); ?></div><div class="text-xs text-slate-500 mt-1"><?php echo e($item->gio_bat_dau); ?> - <?php echo e($item->gio_ket_thuc); ?></div></td>
                    <td class="font-black text-orange-500"><?php echo e(number_format($item->tong_tien)); ?>đ</td>
                    <td><?php if (isset($component)) { $__componentOriginal435aefee4aa6dd7f20df034696ae03b9 = $component; } ?>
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
                    <td>
                        <div class="flex justify-end gap-2 flex-wrap">
                            <a href="<?php echo e(route('admin.lich-hen.edit', $item->id)); ?>" class="bh-btn-light !px-3 !py-2">Sửa</a>
                            <a href="<?php echo e(route('admin.thanh-toan.invoice', $item->id)); ?>" class="rounded-2xl bg-emerald-50 px-4 py-2 text-sm font-black text-emerald-700 hover:bg-emerald-100">Hóa đơn</a>
                            <form method="POST" action="<?php echo e(route('admin.thanh-toan.create-for-appointment', $item->id)); ?>"><?php echo csrf_field(); ?> <button class="rounded-2xl bg-orange-50 px-4 py-2 text-sm font-black text-orange-700 hover:bg-orange-100">Thanh toán</button></form>
                            <form action="<?php echo e(route('admin.lich-hen.destroy', $item->id)); ?>" method="POST" onsubmit="return confirm('Xóa lịch hẹn này?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="rounded-2xl bg-red-50 px-4 py-2 text-sm font-black text-red-600 hover:bg-red-100">Xóa</button></form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center text-slate-500 py-10">Chưa có lịch hẹn.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-6"><?php echo e($lichHen->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\STUDY\Laravel\BARBER\CATTOC\resources\views/admin/lich_hen/index.blade.php ENDPATH**/ ?>