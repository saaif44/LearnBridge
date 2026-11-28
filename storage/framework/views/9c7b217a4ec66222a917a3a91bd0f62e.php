<?php $__env->startSection('title', 'Enrollments'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-title">
    <div><h1>Student Enrollment Requests</h1><p>Call the student or guardian, then update the status and add notes.</p></div>
    <a href="<?php echo e(route('admin.enrollments.export', request()->query())); ?>" class="btn btn-outline">⬇ Export CSV</a>
</div>

<div class="tabs">
    <a href="<?php echo e(route('admin.enrollments.index', request()->except('status', 'page'))); ?>" class="<?php echo e(request('status') ? '' : 'on'); ?>">All<span><?php echo e($counts->sum()); ?></span></a>
    <?php $__currentLoopData = \App\Models\Enrollment::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('admin.enrollments.index', array_merge(request()->except('page'), ['status' => $k]))); ?>" class="<?php echo e(request('status') === $k ? 'on' : ''); ?>"><?php echo e($v); ?><span><?php echo e($counts[$k] ?? 0); ?></span></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<form class="filters" method="get">
    <?php if(request('status')): ?><input type="hidden" name="status" value="<?php echo e(request('status')); ?>"><?php endif; ?>
    <input class="input" name="q" placeholder="Name or mobile" value="<?php echo e(request('q')); ?>">
    <select class="input" name="course_id"><option value="">All courses</option>
        <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>" <?php if(request('course_id') == $c->id): echo 'selected'; endif; ?>><?php echo e($c->title); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <button class="btn btn-navy">Filter</button>
</form>

<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Student</th><th>Guardian</th><th>Mobile</th><th>Course</th><th>Submitted</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $enrollments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><b><?php echo e($e->student_name); ?></b><?php if($e->age_or_class): ?><br><small class="muted"><?php echo e($e->age_or_class); ?></small><?php endif; ?></td>
                <td><?php echo e($e->guardian_name ?: '—'); ?></td>
                <td><a href="tel:<?php echo e($e->phone); ?>"><?php echo e($e->phone); ?></a></td>
                <td><?php echo e(\Illuminate\Support\Str::limit($e->course?->title, 30)); ?></td>
                <td class="muted"><?php echo e($e->created_at->format('d M Y, h:i A')); ?></td>
                <td><span class="badge <?php echo e(status_class($e->status)); ?>"><?php echo e($e->statusLabel()); ?></span></td>
                <td class="actions"><a href="<?php echo e(route('admin.enrollments.show', $e)); ?>" class="btn btn-outline btn-sm">Open</a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="empty">No enrollment requests found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php echo e($enrollments->links('partials.pagination')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/enrollments/index.blade.php ENDPATH**/ ?>