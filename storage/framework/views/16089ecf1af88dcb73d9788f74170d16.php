<?php $__env->startSection('title', 'System Settings'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-title"><div><h1>System Settings</h1><p>Your password and dashboard team members.</p></div></div>
<div class="cols-equal">
    <form method="post" action="<?php echo e(route('admin.settings.password')); ?>" class="card">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <h3>Change password</h3>
        <div class="field"><label>Current password</label><input class="input" type="password" name="current_password" required></div>
        <div class="field"><label>New password <span class="muted">(min 8, letters + numbers)</span></label><input class="input" type="password" name="password" required></div>
        <div class="field"><label>Confirm new password</label><input class="input" type="password" name="password_confirmation" required></div>
        <button class="btn btn-primary">Update password</button>
    </form>
    <div class="card">
        <h3>Team members</h3>
        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="list-item">
                <div><b><?php echo e($u->name); ?></b> <span class="badge b-muted"><?php echo e($u->role); ?></span><br><small class="muted"><?php echo e($u->email); ?></small></div>
                <?php if($u->id !== auth()->id()): ?>
                    <form method="post" action="<?php echo e(route('admin.settings.users.toggle', $u)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <button class="btn btn-sm <?php echo e($u->is_active ? 'btn-danger' : 'btn-success'); ?>"><?php echo e($u->is_active ? 'Deactivate' : 'Activate'); ?></button></form>
                <?php else: ?>
                    <span class="badge b-done">You</span>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <form method="post" action="<?php echo e(route('admin.settings.users.store')); ?>" style="margin-top:16px">
            <?php echo csrf_field(); ?>
            <h4>Add a team member</h4>
            <div class="row-2"><div class="field"><input class="input" name="name" placeholder="Name" required></div><div class="field"><input class="input" name="email" type="email" placeholder="Email" required></div></div>
            <div class="field"><input class="input" name="password" type="password" placeholder="Temporary password" required></div>
            <button class="btn btn-navy">Add member</button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/settings.blade.php ENDPATH**/ ?>