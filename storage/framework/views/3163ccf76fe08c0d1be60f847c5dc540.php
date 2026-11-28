<?php $__env->startSection('title', 'Follow-ups'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-title"><div><h1>Follow-up &amp; Notes</h1><p>Every note that has a follow-up date, oldest first.</p></div></div>
<?php
    $link = function ($n) {
        return match (true) {
            $n->notable instanceof \App\Models\Enrollment => [route('admin.enrollments.show', $n->notable), 'Enrollment · ' . $n->notable->student_name],
            $n->notable instanceof \App\Models\CourseSubmission => [route('admin.submissions.show', $n->notable), 'Submission · ' . $n->notable->title],
            $n->notable instanceof \App\Models\PromotionRequest => [route('admin.promotions.show', $n->notable), 'Promotion · ' . $n->notable->teacher_name],
            $n->notable instanceof \App\Models\Teacher => [route('admin.teachers.show', $n->notable), 'Teacher · ' . $n->notable->name],
            default => ['#', 'Deleted record'],
        };
    };
?>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Follow up</th><th>About</th><th>Note</th><th>By</th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $notes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php [$url, $label] = $link($n); ?>
            <tr>
                <td><span class="badge <?php echo e($n->follow_up_on->isPast() && !$n->follow_up_on->isToday() ? 'b-bad' : ($n->follow_up_on->isToday() ? 'b-orange' : 'b-muted')); ?>"><?php echo e($n->follow_up_on->format('d M Y')); ?></span></td>
                <td><a href="<?php echo e($url); ?>"><?php echo e($label); ?></a></td>
                <td><?php echo e(\Illuminate\Support\Str::limit($n->body, 90)); ?></td>
                <td class="muted"><?php echo e($n->user?->name); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="4" class="empty">No follow-ups scheduled.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php echo e($notes->links('partials.pagination')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/followups.blade.php ENDPATH**/ ?>