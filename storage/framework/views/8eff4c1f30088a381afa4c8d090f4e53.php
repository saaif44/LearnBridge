<?php $__env->startSection('title', $category->name); ?>

<?php $__env->startSection('content'); ?>
<section class="page-head">
    <div class="container">
        <div class="crumbs"><a href="<?php echo e(route('home')); ?>">Home</a> / <a href="<?php echo e(route('handwriting.index')); ?>">Handwriting Practice</a> / <?php echo e($category->name); ?></div>
        <h1><?php echo e($category->name); ?></h1>
        <p><?php echo e($category->description); ?></p>
    </div>
</section>
<section class="section-sm">
    <div class="container">
        <div class="grid grid-2">
            <?php $__empty_1 = true; $__currentLoopData = $sheets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sheet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php echo $__env->make('handwriting._sheet', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty">Sheets for this category are being prepared.</div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/handwriting/category.blade.php ENDPATH**/ ?>