<?php $__env->startSection('title', 'Notifications'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-title">
    <div><h1>Notifications</h1><p>New enrollments, course submissions, promotion requests and messages.</p></div>
    <form method="post" action="<?php echo e(route('admin.notifications.read-all')); ?>"><?php echo csrf_field(); ?><button class="btn btn-outline">Mark all as read</button></form>
</div>
<?php $icons = ['enrollment' => '🧑‍🎓', 'submission' => '📥', 'promotion' => '📣', 'message' => '💬']; ?>
<div class="table-wrap">
    <table class="table">
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="<?php echo e($n->read_at ? '' : 'unread'); ?>">
                <td style="width:40px;font-size:1.3rem"><?php echo e($icons[$n->data['type'] ?? ''] ?? '🔔'); ?></td>
                <td><b><?php echo e($n->data['title'] ?? 'Notification'); ?></b><br><span class="muted"><?php echo e($n->data['summary'] ?? ''); ?></span></td>
                <td class="muted" style="white-space:nowrap"><?php echo e($n->created_at->diffForHumans()); ?></td>
                <td class="actions"><a href="<?php echo e(route('admin.notifications.open', $n->id)); ?>" class="btn btn-outline btn-sm">Open</a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td class="empty">You're all caught up.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php echo e($notifications->links('partials.pagination')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/notifications.blade.php ENDPATH**/ ?>