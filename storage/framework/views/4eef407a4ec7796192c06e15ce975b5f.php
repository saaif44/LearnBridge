<?php $__env->startSection('title', 'Promote ' . $course->title); ?>

<?php $__env->startSection('content'); ?>
<section class="page-head">
    <div class="container">
        <div class="crumbs"><a href="<?php echo e(route('home')); ?>">Home</a> / <a href="<?php echo e(route('courses.show', $course)); ?>"><?php echo e($course->title); ?></a> / Promote</div>
        <h1>Promotion request</h1>
        <p>The marketing plan, budget and campaign details will be discussed with you by phone.</p>
    </div>
</section>

<section class="section-sm">
    <div class="container" style="max-width:760px">
        <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <form method="post" action="<?php echo e(route('promote.store', $course)); ?>" class="card card-shadow" data-guard novalidate>
            <?php echo csrf_field(); ?>
            <?php echo $__env->make('partials.honeypot', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div class="field">
                <label>Course name</label>
                <input class="input" value="<?php echo e($course->title); ?>" disabled>
            </div>
            <div class="form-row">
                <div class="field">
                    <label>Teacher name <span class="req">*</span></label>
                    <input class="input" name="teacher_name" value="<?php echo e(old('teacher_name', $course->teacher?->name)); ?>">
                    <?php echo $__env->make('partials.field-error', ['name' => 'teacher_name'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
                <div class="field">
                    <label>Mobile number <span class="req">*</span></label>
                    <input class="input" name="phone" type="tel" value="<?php echo e(old('phone')); ?>" placeholder="01XXXXXXXXX">
                    <?php echo $__env->make('partials.field-error', ['name' => 'phone'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>
            <div class="form-row">
                <div class="field">
                    <label>Promotion objective <span class="opt">(optional)</span></label>
                    <select class="input" name="objective">
                        <option value="">Select</option>
                        <?php $__currentLoopData = ['Get more enrollments', 'Brand awareness', 'Launch a new batch', 'Fill remaining seats']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option <?php if(old('objective') === $o): echo 'selected'; endif; ?>><?php echo e($o); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="field">
                    <label>Preferred marketing budget <span class="opt">(optional)</span></label>
                    <input class="input" name="budget" placeholder="e.g. 5,000 – 10,000 BDT" value="<?php echo e(old('budget')); ?>">
                </div>
            </div>
            <div class="field">
                <label>Target audience <span class="opt">(optional)</span></label>
                <input class="input" name="target_audience" placeholder="e.g. Class 6–8 students in Dhaka" value="<?php echo e(old('target_audience')); ?>">
            </div>
            <div class="field">
                <label>Additional message <span class="opt">(optional)</span></label>
                <textarea class="input" name="message"><?php echo e(old('message')); ?></textarea>
            </div>
            <button class="btn btn-primary">Submit Promotion Request</button>
        </form>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/sub/20502004602_LearnBridge/Source_Code/LearnBridge/resources/views/teach/promote.blade.php ENDPATH**/ ?>