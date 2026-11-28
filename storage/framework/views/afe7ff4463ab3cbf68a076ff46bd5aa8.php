<article class="course-card">
    <a href="<?php echo e(route('courses.show', $course)); ?>" class="course-thumb">
        <img src="<?php echo e($course->thumbnailUrl()); ?>" alt="<?php echo e($course->title); ?>" loading="lazy">
        <?php if($course->category): ?><span class="tag"><?php echo e($course->category->name); ?></span><?php endif; ?>
        <span class="mode"><?php echo e(\App\Models\Course::MODES[$course->mode] ?? 'Live'); ?></span>
    </a>
    <div class="course-body">
        <h3><a href="<?php echo e(route('courses.show', $course)); ?>"><?php echo e($course->title); ?></a></h3>
        <div class="course-meta">
            <span>👤 <b><?php echo e($course->instructor_name); ?></b></span>
            <?php if($course->duration): ?><span>⏱ <?php echo e($course->duration); ?></span><?php endif; ?>
            <?php if($course->classes_count): ?><span>📚 <?php echo e($course->classes_count); ?> classes</span><?php endif; ?>
        </div>
        <p><?php echo e(\Illuminate\Support\Str::limit($course->short_description, 110)); ?></p>
        <div class="course-foot">
            <span class="price"><?php echo e($course->feeLabel()); ?></span>
            <div class="course-actions">
                <a href="<?php echo e(route('courses.show', $course)); ?>" class="btn btn-outline btn-sm">View Details</a>
                <a href="<?php echo e(route('courses.show', $course)); ?>#enroll" class="btn btn-primary btn-sm">Enroll Now</a>
            </div>
        </div>
    </div>
</article>
<?php /**PATH /home/claude/sub/20502004602_LearnBridge/Source_Code/LearnBridge/resources/views/partials/course-card.blade.php ENDPATH**/ ?>