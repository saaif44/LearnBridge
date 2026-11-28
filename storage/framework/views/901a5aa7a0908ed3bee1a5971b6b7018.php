<?php $__env->startSection('title', 'Edit category'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-title"><h1>Edit practice category</h1><a href="<?php echo e(route('admin.practice-categories.index')); ?>" class="btn btn-outline">← Back</a></div>
<form method="post" action="<?php echo e(route('admin.practice-categories.update', $category)); ?>" class="card" style="max-width:640px">
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
    <?php echo $__env->make('admin.practice._category-fields', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <button class="btn btn-primary">Save</button>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/practice/category-edit.blade.php ENDPATH**/ ?>