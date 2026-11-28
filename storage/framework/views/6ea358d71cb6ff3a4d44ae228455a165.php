<?php $__env->startSection('title', $enrollment->student_name); ?>

<?php $__env->startSection('content'); ?>
<div class="page-title">
    <div><h1><?php echo e($enrollment->student_name); ?></h1><p>Enrollment request #<?php echo e($enrollment->id); ?> · <?php echo e($enrollment->created_at->format('d M Y, h:i A')); ?></p></div>
    <a href="<?php echo e(route('admin.enrollments.index')); ?>" class="btn btn-outline">← All requests</a>
</div>
<div class="cols-2">
    <div>
        <div class="card">
            <div class="card-head"><h3>Request details</h3><span class="badge <?php echo e(status_class($enrollment->status)); ?>"><?php echo e($enrollment->statusLabel()); ?></span></div>
            <dl class="kv">
                <dt>Student name</dt><dd><?php echo e($enrollment->student_name); ?></dd>
                <dt>Guardian name</dt><dd><?php echo e($enrollment->guardian_name ?: '—'); ?></dd>
                <dt>Mobile number</dt><dd><a href="tel:<?php echo e($enrollment->phone); ?>"><b><?php echo e($enrollment->phone); ?></b></a></dd>
                <dt>Age / class</dt><dd><?php echo e($enrollment->age_or_class ?: '—'); ?></dd>
                <dt>Course</dt><dd><?php if($enrollment->course): ?><a href="<?php echo e(route('admin.courses.edit', $enrollment->course)); ?>"><?php echo e($enrollment->course->title); ?></a><?php endif; ?></dd>
                <dt>Message</dt><dd><?php echo e($enrollment->message ?: '—'); ?></dd>
                <dt>Submitted</dt><dd><?php echo e($enrollment->created_at->format('d M Y, h:i A')); ?> (<?php echo e($enrollment->created_at->diffForHumans()); ?>)</dd>
            </dl>
        </div>
        <?php echo $__env->make('admin._notes', ['model' => $enrollment, 'type' => 'enrollment'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
    <div>
        <?php echo $__env->make('admin._status', ['action' => route('admin.enrollments.update', $enrollment), 'statuses' => \App\Models\Enrollment::STATUSES, 'current' => $enrollment->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="card">
            <h3>Quick actions</h3>
            <a href="tel:<?php echo e($enrollment->phone); ?>" class="btn btn-success" style="margin-bottom:8px">📞 Call <?php echo e($enrollment->phone); ?></a><br>
            <a href="https://wa.me/88<?php echo e(ltrim(preg_replace('/^\+?88/', '', $enrollment->phone), '')); ?>" target="_blank" class="btn btn-outline" style="margin-bottom:8px">WhatsApp</a>
            <form method="post" action="<?php echo e(route('admin.enrollments.destroy', $enrollment)); ?>" onsubmit="return confirm('Delete this request permanently?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-danger">Delete request</button></form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/enrollments/show.blade.php ENDPATH**/ ?>