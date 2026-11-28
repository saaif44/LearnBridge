<?php $__env->startSection('title', 'Teachers'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-title"><div><h1>Teacher Management</h1><p>Teachers are added automatically when they submit a course.</p></div></div>
<form class="filters" method="get"><input class="input" name="q" placeholder="Name or mobile" value="<?php echo e(request('q')); ?>"><button class="btn btn-navy">Search</button></form>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Name</th><th>Mobile</th><th>Email</th><th>Submissions</th><th>Published courses</th><th>Joined</th><th></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><b><?php echo e($t->name); ?></b></td><td><?php echo e($t->phone); ?></td><td><?php echo e($t->email ?: '—'); ?></td>
                <td><?php echo e($t->submissions_count); ?></td><td><?php echo e($t->courses_count); ?></td>
                <td class="muted"><?php echo e($t->created_at->format('d M Y')); ?></td>
                <td class="actions"><a href="<?php echo e(route('admin.teachers.show', $t)); ?>" class="btn btn-outline btn-sm">Open</a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="empty">No teachers yet.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php echo e($teachers->links('partials.pagination')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/teachers/index.blade.php ENDPATH**/ ?>