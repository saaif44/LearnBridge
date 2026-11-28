<?php $__env->startSection('title', 'Courses'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-title">
    <div><h1>Course Management</h1><p>Create, edit, publish and feature courses.</p></div>
    <a href="<?php echo e(route('admin.courses.create')); ?>" class="btn btn-primary">+ Add course</a>
</div>

<form class="filters" method="get">
    <input class="input" name="q" placeholder="Search title" value="<?php echo e(request('q')); ?>">
    <select class="input" name="status">
        <option value="">All statuses</option>
        <?php $__currentLoopData = \App\Models\Course::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(request('status') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <button class="btn btn-navy">Filter</button>
</form>

<div class="table-wrap">
    <table class="table">
        <thead><tr><th></th><th>Title</th><th>Category</th><th>Instructor</th><th>Fee</th><th>Enrollments</th><th>Status</th><th>Featured</th><th></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><img class="thumb" src="<?php echo e($c->thumbnailUrl()); ?>" alt=""></td>
                <td><b><?php echo e($c->title); ?></b><?php if($c->teacher_id): ?><br><small class="badge b-orange">Teacher submitted</small><?php endif; ?></td>
                <td><?php echo e($c->category?->name ?? '—'); ?></td>
                <td><?php echo e($c->instructor_name); ?></td>
                <td><?php echo e($c->feeLabel()); ?></td>
                <td><a href="<?php echo e(route('admin.enrollments.index', ['course_id' => $c->id])); ?>"><?php echo e($c->enrollments_count); ?></a></td>
                <td>
                    <form method="post" action="<?php echo e(route('admin.courses.toggle-status', $c)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <button class="badge <?php echo e(status_class($c->status)); ?>" style="border:0;cursor:pointer" title="Click to publish / unpublish"><?php echo e(\App\Models\Course::STATUSES[$c->status]); ?></button>
                    </form>
                </td>
                <td>
                    <form method="post" action="<?php echo e(route('admin.courses.toggle-featured', $c)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <button style="border:0;background:none;cursor:pointer;font-size:1.1rem" title="Toggle featured"><?php echo e($c->is_featured ? '⭐' : '☆'); ?></button>
                    </form>
                </td>
                <td class="actions">
                    <?php if($c->status === 'published'): ?><a href="<?php echo e(route('courses.show', $c)); ?>" target="_blank" class="btn btn-outline btn-sm">View</a><?php endif; ?>
                    <a href="<?php echo e(route('admin.courses.edit', $c)); ?>" class="btn btn-outline btn-sm">Edit</a>
                    <form method="post" action="<?php echo e(route('admin.courses.destroy', $c)); ?>" onsubmit="return confirm('Delete this course and its enrollment requests?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-danger btn-sm">Delete</button></form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="9" class="empty">No courses found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php echo e($courses->links('partials.pagination')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/courses/index.blade.php ENDPATH**/ ?>