<?php $__env->startSection('title', $course->title); ?>
<?php $__env->startSection('description', $course->short_description); ?>

<?php $__env->startSection('content'); ?>
<section class="page-head">
    <div class="container">
        <div class="crumbs"><a href="<?php echo e(route('home')); ?>">Home</a> / <a href="<?php echo e(route('courses.index')); ?>">Courses</a> / <?php echo e($course->category?->name ?? 'Course'); ?></div>
        <h1><?php echo e($course->title); ?></h1>
        <p>By <?php echo e($course->instructor_name); ?> · <?php echo e(\App\Models\Course::MODES[$course->mode] ?? ''); ?> course</p>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <?php echo $__env->make('partials.flash', ['hideErrorSummary' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="detail-layout">
            <div>
                <div class="detail-cover"><img src="<?php echo e($course->thumbnailUrl()); ?>" alt="<?php echo e($course->title); ?>"></div>

                <div class="facts">
                    <div class="fact"><small>Duration</small><b><?php echo e($course->duration ?: '—'); ?></b></div>
                    <div class="fact"><small>Classes</small><b><?php echo e($course->classes_count ?: '—'); ?></b></div>
                    <div class="fact"><small>Learning mode</small><b><?php echo e(\App\Models\Course::MODES[$course->mode] ?? '—'); ?></b></div>
                    <div class="fact"><small>Course fee</small><b><?php echo e($course->feeLabel()); ?></b></div>
                    <?php if($course->schedule): ?><div class="fact"><small>Schedule</small><b><?php echo e($course->schedule); ?></b></div><?php endif; ?>
                </div>

                <div class="card">
                    <h3>About this course</h3>
                    <p class="muted"><b><?php echo e($course->short_description); ?></b></p>
                    <div class="rich"><?php echo e($course->description); ?></div>
                </div>

                <div class="card" style="margin-top:20px;display:flex;gap:16px;align-items:center">
                    <div class="avatar" style="width:56px;height:56px;font-size:1.3rem"><?php echo e(mb_substr($course->instructor_name, 0, 1)); ?></div>
                    <div>
                        <small class="muted">Instructor</small>
                        <h4 style="margin:0"><?php echo e($course->instructor_name); ?></h4>
                        <?php if($course->teacher?->background): ?><p class="muted" style="margin:4px 0 0;font-size:.9rem"><?php echo e(\Illuminate\Support\Str::limit($course->teacher->background, 200)); ?></p><?php endif; ?>
                    </div>
                </div>

                <?php if($course->canBePromoted()): ?>
                    <div class="card" style="margin-top:20px;background:var(--orange-soft);border-color:#fde3c2">
                        <h4 style="margin-bottom:4px">Are you the teacher of this course?</h4>
                        <p class="muted" style="margin-bottom:12px">Ask the LearnBridge team to run a marketing campaign and reach more students.</p>
                        <a href="<?php echo e(route('promote.create', $course)); ?>" class="btn btn-navy btn-sm">📣 Promote This Course</a>
                    </div>
                <?php endif; ?>
            </div>

            <aside class="sticky-box" id="enroll">
                <div class="card card-shadow enroll-box">
                    <h3>Enroll in this course</h3>
                    <p class="muted" style="font-size:.9rem">Fill in the form. No payment now — our team will call you with full details.</p>

                    <form method="post" action="<?php echo e(route('courses.enroll', $course)); ?>" data-guard novalidate>
                        <?php echo csrf_field(); ?>
                        <?php echo $__env->make('partials.honeypot', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <div class="field">
                            <label>Student name <span class="req">*</span></label>
                            <input class="input" name="student_name" value="<?php echo e(old('student_name')); ?>" required maxlength="120">
                            <?php echo $__env->make('partials.field-error', ['name' => 'student_name'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </div>
                        <div class="field">
                            <label>Guardian name <span class="opt">(optional)</span></label>
                            <input class="input" name="guardian_name" value="<?php echo e(old('guardian_name')); ?>">
                        </div>
                        <div class="field">
                            <label>Mobile number <span class="req">*</span></label>
                            <input class="input" name="phone" type="tel" inputmode="numeric" placeholder="01XXXXXXXXX" value="<?php echo e(old('phone')); ?>" required>
                            <?php echo $__env->make('partials.field-error', ['name' => 'phone'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </div>
                        <div class="field">
                            <label>Student age or class <span class="opt">(optional)</span></label>
                            <input class="input" name="age_or_class" placeholder="e.g. Class 4 / 9 years" value="<?php echo e(old('age_or_class')); ?>">
                        </div>
                        <div class="field">
                            <label>Course</label>
                            <input class="input" value="<?php echo e($course->title); ?>" disabled>
                        </div>
                        <div class="field">
                            <label>Message <span class="opt">(optional)</span></label>
                            <textarea class="input" name="message" rows="3" style="min-height:80px"><?php echo e(old('message')); ?></textarea>
                        </div>
                        <button class="btn btn-primary btn-block">Submit Enrollment Request</button>
                    </form>
                </div>
            </aside>
        </div>

        <?php if($related->count()): ?>
            <h3 style="margin:48px 0 20px">Similar courses</h3>
            <div class="grid grid-3">
                <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('partials.course-card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/courses/show.blade.php ENDPATH**/ ?>