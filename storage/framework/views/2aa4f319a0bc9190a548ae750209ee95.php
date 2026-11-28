<?php $__env->startSection('title', 'Promotion Requests'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-title"><div><h1>Marketing &amp; Promotion Requests</h1><p>Teachers asking LearnBridge to promote their published course.</p></div></div>
<div class="tabs">
    <a href="<?php echo e(route('admin.promotions.index')); ?>" class="<?php echo e(request('status') ? '' : 'on'); ?>">All<span><?php echo e($counts->sum()); ?></span></a>
    <?php $__currentLoopData = \App\Models\PromotionRequest::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('admin.promotions.index', ['status' => $k])); ?>" class="<?php echo e(request('status') === $k ? 'on' : ''); ?>"><?php echo e($v); ?><span><?php echo e($counts[$k] ?? 0); ?></span></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Teacher</th><th>Mobile</th><th>Course</th><th>Objective</th><th>Budget</th><th>Date</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $promotions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><b><?php echo e($p->teacher_name); ?></b></td><td><?php echo e($p->phone); ?></td>
                <td><?php echo e(\Illuminate\Support\Str::limit($p->course?->title, 28)); ?></td>
                <td><?php echo e($p->objective ?: '—'); ?></td><td><?php echo e($p->budget ?: '—'); ?></td>
                <td class="muted"><?php echo e($p->created_at->format('d M Y')); ?></td>
                <td><span class="badge <?php echo e(status_class($p->status)); ?>"><?php echo e($p->statusLabel()); ?></span></td>
                <td class="actions"><a href="<?php echo e(route('admin.promotions.show', $p)); ?>" class="btn btn-outline btn-sm">Open</a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="8" class="empty">No promotion requests.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php echo e($promotions->links('partials.pagination')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/promotions/index.blade.php ENDPATH**/ ?>