<?php $__env->startSection('title', 'Quản lý thanh toán'); ?>
<?php $__env->startSection('page_title', 'Quản lý thanh toán'); ?>
<?php $__env->startSection('content'); ?>
<div class="bh-card p-6">
    <div class="flex flex-col md:flex-row md:justify-between md:items-end gap-4 mb-6">
        <div><p class="bh-eyebrow">Payments</p><h1 class="text-3xl font-black tracking-tight mt-2">Danh sách thanh toán</h1><p class="text-slate-500 mt-1">Xác nhận thanh toán lịch hẹn.</p></div>
    </div>
    <form method="GET" class="grid md:grid-cols-4 gap-3 mb-6"><input name="q" value="<?php echo e(request('q')); ?>" class="bh-input md:col-span-2" placeholder="Mã thanh toán, mã lịch, khách hàng..."><select name="trang_thai" class="bh-input"><option value="">Tất cả trạng thái</option><option value="chua_thanh_toan" <?php if(request('trang_thai') === 'chua_thanh_toan'): echo 'selected'; endif; ?>>Chưa thanh toán</option><option value="da_thanh_toan" <?php if(request('trang_thai') === 'da_thanh_toan'): echo 'selected'; endif; ?>>Đã thanh toán</option><option value="that_bai" <?php if(request('trang_thai') === 'that_bai'): echo 'selected'; endif; ?>>Thất bại</option><option value="hoan_tien" <?php if(request('trang_thai') === 'hoan_tien'): echo 'selected'; endif; ?>>Hoàn tiền</option></select><button class="bh-btn-dark">Lọc</button></form>
    <div class="bh-table-wrap"><table class="bh-table"><thead><tr><th>Mã TT</th><th>Lịch hẹn</th><th>Khách hàng</th><th>Số tiền</th><th>Phương thức</th><th>Trạng thái</th><th>Ngày TT</th><th class="text-right">Thao tác</th></tr></thead><tbody>
    <?php $__empty_1 = true; $__currentLoopData = $thanhToan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr><td class="font-black"><?php echo e($item->ma_thanh_toan); ?></td><td><?php echo e($item->lichHen->ma_lich_hen ?? '-'); ?></td><td><div class="font-black"><?php echo e($item->lichHen->khachHang->ho_ten ?? '-'); ?></div><div class="text-xs text-slate-500 mt-1"><?php echo e($item->lichHen->khachHang->so_dien_thoai ?? ''); ?></div></td><td class="font-black text-orange-500 text-right"><?php echo e(number_format($item->so_tien)); ?>đ</td><td><?php echo e(['tien_mat'=>'Tiền mặt','chuyen_khoan'=>'Chuyển khoản','vi_dien_tu'=>'Ví điện tử','momo'=>'MoMo QR','vnpay'=>'VNPAY'][$item->phuong_thuc] ?? $item->phuong_thuc); ?></td><td><?php if (isset($component)) { $__componentOriginal435aefee4aa6dd7f20df034696ae03b9 = $component; } ?>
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
<?php endif; ?></td><td><?php echo e($item->ngay_thanh_toan?->format('d/m/Y H:i') ?? '-'); ?></td><td><div class="flex justify-end gap-2 flex-wrap"><?php if($item->lichHen): ?><a href="<?php echo e(route('admin.thanh-toan.invoice', $item->lichHen)); ?>" class="bh-btn-light !px-3 !py-2">Hóa đơn</a><?php endif; ?><a href="<?php echo e(route('admin.thanh-toan.edit', $item)); ?>" class="rounded-2xl bg-blue-50 px-4 py-2 text-sm font-black text-blue-700">Sửa</a><?php if($item->trang_thai !== 'da_thanh_toan'): ?><form method="POST" action="<?php echo e(route('admin.thanh-toan.mark-paid', $item)); ?>"><?php echo csrf_field(); ?><input type="hidden" name="phuong_thuc" value="<?php echo e($item->phuong_thuc); ?>"><button class="rounded-2xl bg-emerald-50 px-4 py-2 text-sm font-black text-emerald-700" onclick="return confirm('Xác nhận đã thanh toán?')">Xác nhận</button></form><?php endif; ?></div></td></tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="8" class="text-center text-slate-500 py-10">Chưa có thanh toán.</td></tr>
    <?php endif; ?>
    </tbody></table></div><div class="mt-6"><?php echo e($thanhToan->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\STUDY\Laravel\BARBER\CATTOC\resources\views/admin/thanh_toan/index.blade.php ENDPATH**/ ?>