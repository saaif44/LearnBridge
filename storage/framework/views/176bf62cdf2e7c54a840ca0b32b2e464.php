<?php $__env->startSection('title', 'Course Submissions'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-title"><div><h1>Course Submission &amp; Approval</h1><p>Courses sent by teachers. Nothing is published until you approve it.</p></div></div>
<div class="tabs">
    <a href="<?php echo e(route('admin.submissions.index')); ?>" class="<?php echo e(request('status') ? '' : 'on'); ?>">All<span><?php echo e($counts->sum()); ?></span></a>
    <?php $__currentLoopData = \App\Models\CourseSubmission::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('admin.submissions.index', ['status' => $k])); ?>" class="<?php echo e(request('status') === $k ? 'on' : ''); ?>"><?php echo e($v); ?><span><?php echo e($counts[$k] ?? 0); ?></span></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Course</th><th>Teacher</th><th>Category</th><th>Duration</th><th>Fee</th><th>Submitted</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $submissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><b><?php echo e($s->title); ?></b></td>
                <td><?php echo e($s->teacher->name); ?><br><small class="muted"><?php echo e($s->teacher->phone); ?></small></td>
                <td><?php echo e($s->category?->name ?? '—'); ?></td>
                <td><?php echo e($s->duration); ?> · <?php echo e($s->classes_count); ?> cls</td>
                <td><?php echo e($s->fee ? '৳' . number_format($s->fee) : '—'); ?></td>
                <td class="muted"><?php echo e($s->created_at->format('d M Y')); ?></td>
                <td><span class="badge <?php echo e(status_class($s->status)); ?>"><?php echo e($s->statusLabel()); ?></span></td>
                <td class="actions"><a href="<?php echo e(route('admin.submissions.show', $s)); ?>" class="btn btn-outline btn-sm">Review</a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="8" class="empty">No submissions.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php echo e($submissions->links('partials.pagination')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/submissions/index.blade.php ENDPATH**/ ?>