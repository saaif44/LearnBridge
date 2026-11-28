<?php $__env->startSection('title', 'Contact Messages'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-title"><div><h1>Contact Messages</h1><p>Sent from the Contact Us page.</p></div></div>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>From</th><th>Mobile</th><th>Message</th><th>Date</th><th></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="<?php echo e($m->is_read ? '' : 'unread'); ?>">
                <td><b><?php echo e($m->name); ?></b><?php if($m->email): ?><br><small class="muted"><?php echo e($m->email); ?></small><?php endif; ?></td>
                <td><a href="tel:<?php echo e($m->phone); ?>"><?php echo e($m->phone); ?></a></td>
                <td style="max-width:420px"><?php echo e($m->message); ?></td>
                <td class="muted"><?php echo e($m->created_at->format('d M Y, h:i A')); ?></td>
                <td class="actions"><?php if (! ($m->is_read)): ?><form method="post" action="<?php echo e(route('admin.messages.read', $m)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn btn-outline btn-sm">Mark read</button></form><?php endif; ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="empty">No messages.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php echo e($messages->links('partials.pagination')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/messages.blade.php ENDPATH**/ ?>