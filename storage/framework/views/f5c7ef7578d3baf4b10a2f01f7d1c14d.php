<?php $__env->startSection('title', 'Publish Your Course'); ?>

<?php $__env->startSection('content'); ?>
<section class="page-head">
    <div class="container">
        <div class="crumbs"><a href="<?php echo e(route('home')); ?>">Home</a> / <a href="<?php echo e(route('teach')); ?>">Teach With Us</a> / Publish</div>
        <h1>Submit your course for review</h1>
        <p>Your course will not go live automatically. Our team checks every submission first.</p>
    </div>
</section>

<section class="section-sm">
    <div class="container" style="max-width:860px">
        <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <form method="post" action="<?php echo e(route('teach.store')); ?>" enctype="multipart/form-data" class="card card-shadow" data-guard novalidate>
            <?php echo csrf_field(); ?>
            <?php echo $__env->make('partials.honeypot', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <h3 class="form-section-title">Teacher information</h3>
            <div class="form-row">
                <div class="field">
                    <label>Teacher name <span class="req">*</span></label>
                    <input class="input" name="name" value="<?php echo e(old('name')); ?>" required>
                    <?php echo $__env->make('partials.field-error', ['name' => 'name'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
                <div class="field">
                    <label>Mobile number <span class="req">*</span></label>
                    <input class="input" name="phone" type="tel" placeholder="01XXXXXXXXX" value="<?php echo e(old('phone')); ?>" required>
                    <?php echo $__env->make('partials.field-error', ['name' => 'phone'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>
            <div class="field">
                <label>Email address <span class="opt">(optional)</span></label>
                <input class="input" name="email" type="email" value="<?php echo e(old('email')); ?>">
                <?php echo $__env->make('partials.field-error', ['name' => 'email'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <div class="field">
                <label>Professional background <span class="opt">(optional)</span></label>
                <textarea class="input" name="background" placeholder="Your education, teaching experience, achievements…"><?php echo e(old('background')); ?></textarea>
            </div>

            <h3 class="form-section-title">Course information</h3>
            <div class="form-row">
                <div class="field">
                    <label>Course title <span class="req">*</span></label>
                    <input class="input" name="title" value="<?php echo e(old('title')); ?>" required>
                    <?php echo $__env->make('partials.field-error', ['name' => 'title'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
                <div class="field">
                    <label>Course category <span class="req">*</span></label>
                    <select class="input" name="category_id" required>
                        <option value="">Select a category</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($c->id); ?>" <?php if(old('category_id') == $c->id): echo 'selected'; endif; ?>><?php echo e($c->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php echo $__env->make('partials.field-error', ['name' => 'category_id'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>
            <div class="field">
                <label>Course description <span class="req">*</span></label>
                <textarea class="input" name="description" rows="6" placeholder="What will students learn? Who is it for? How are classes run?"><?php echo e(old('description')); ?></textarea>
                <?php echo $__env->make('partials.field-error', ['name' => 'description'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <div class="form-row">
                <div class="field">
                    <label>Course duration <span class="req">*</span></label>
                    <input class="input" name="duration" placeholder="e.g. 2 Months" value="<?php echo e(old('duration')); ?>">
                    <?php echo $__env->make('partials.field-error', ['name' => 'duration'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
                <div class="field">
                    <label>Number of classes <span class="req">*</span></label>
                    <input class="input" name="classes_count" type="number" min="1" value="<?php echo e(old('classes_count')); ?>">
                    <?php echo $__env->make('partials.field-error', ['name' => 'classes_count'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>
            <div class="form-row">
                <div class="field">
                    <label>Course fee in BDT <span class="opt">(optional)</span></label>
                    <input class="input" name="fee" type="number" min="0" value="<?php echo e(old('fee')); ?>">
                    <?php echo $__env->make('partials.field-error', ['name' => 'fee'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
                <div class="field">
                    <label>Teaching method <span class="req">*</span></label>
                    <select class="input" name="teaching_method">
                        <?php $__currentLoopData = \App\Models\Course::MODES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($k); ?>" <?php if(old('teaching_method') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>
            <div class="field">
                <label>Course thumbnail or promotional image <span class="opt">(optional · JPG/PNG/WebP · max 2 MB)</span></label>
                <input class="input" name="thumbnail" type="file" accept="image/png,image/jpeg,image/webp">
                <?php echo $__env->make('partials.field-error', ['name' => 'thumbnail'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <div class="field">
                <label>Additional information <span class="opt">(optional)</span></label>
                <textarea class="input" name="additional_info" rows="3"><?php echo e(old('additional_info')); ?></textarea>
            </div>
            <button class="btn btn-primary">Submit Course for Review</button>
        </form>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/teach/create.blade.php ENDPATH**/ ?>