
<div class="card">
    <h3>Status</h3>
    <form method="post" action="<?php echo e($action); ?>" style="display:flex;gap:8px">
        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
        <select name="status" class="input">
            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($k); ?>" <?php if($current === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
<?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/_status.blade.php ENDPATH**/ ?>