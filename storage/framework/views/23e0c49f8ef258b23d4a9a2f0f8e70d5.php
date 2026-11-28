<?php $__env->startSection('title', 'Review: ' . $submission->title); ?>

<?php $__env->startSection('content'); ?>
<div class="page-title">
    <div><h1>Review submission</h1><p>Submitted <?php echo e($submission->created_at->format('d M Y, h:i A')); ?> · <span class="badge <?php echo e(status_class($submission->status)); ?>"><?php echo e($submission->statusLabel()); ?></span></p></div>
    <a href="<?php echo e(route('admin.submissions.index')); ?>" class="btn btn-outline">← All submissions</a>
</div>
<div class="cols-2">
    <div>
        <form method="post" action="<?php echo e(route('admin.submissions.update', $submission)); ?>" class="card">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <h3>Course information <span class="muted" style="font-weight:400">(you can edit before publishing)</span></h3>
            <div class="field"><label>Title</label><input class="input" name="title" value="<?php echo e(old('title', $submission->title)); ?>"></div>
            <div class="row-2">
                <div class="field"><label>Category</label><select class="input" name="category_id"><option value="">—</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>" <?php if($submission->category_id == $c->id): echo 'selected'; endif; ?>><?php echo e($c->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div class="field"><label>Teaching method</label><select class="input" name="teaching_method">
                    <?php $__currentLoopData = \App\Models\Course::MODES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($submission->teaching_method === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            </div>
            <div class="field"><label>Description</label><textarea class="input" name="description" rows="7"><?php echo e(old('description', $submission->description)); ?></textarea></div>
            <div class="row-3">
                <div class="field"><label>Duration</label><input class="input" name="duration" value="<?php echo e($submission->duration); ?>"></div>
                <div class="field"><label>Classes</label><input class="input" type="number" name="classes_count" value="<?php echo e($submission->classes_count); ?>"></div>
                <div class="field"><label>Fee (BDT)</label><input class="input" type="number" name="fee" value="<?php echo e($submission->fee); ?>"></div>
            </div>
            <?php if($submission->additional_info): ?><div class="field"><label>Additional information from teacher</label><div class="note"><p><?php echo e($submission->additional_info); ?></p></div></div><?php endif; ?>
            <?php if($submission->thumbnail): ?><div class="field"><label>Thumbnail</label><img src="<?php echo e(asset($submission->thumbnail)); ?>" style="max-height:140px;border-radius:8px"></div><?php endif; ?>
            <div class="field"><label>Review status</label><select class="input" name="status">
                <?php $__currentLoopData = \App\Models\CourseSubmission::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($k === 'published' && !$submission->course_id) continue; ?>
                    <option value="<?php echo e($k); ?>" <?php if($submission->status === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <button class="btn btn-navy">Save changes</button>
        </form>
        <?php echo $__env->make('admin._notes', ['model' => $submission, 'type' => 'submission'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
    <div>
        <div class="card">
            <h3>Publish</h3>
            <?php if($submission->course): ?>
                <p>✅ Published as <a href="<?php echo e(route('admin.courses.edit', $submission->course)); ?>"><?php echo e($submission->course->title); ?></a></p>
                <a href="<?php echo e(route('courses.show', $submission->course)); ?>" target="_blank" class="btn btn-outline">View on website ↗</a>
            <?php else: ?>
                <p class="muted">Publishing creates the course on the website using the details on the left, linked to this teacher.</p>
                <form method="post" action="<?php echo e(route('admin.submissions.publish', $submission)); ?>" onsubmit="return confirm('Approve and publish this course on the website?')">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-success" <?php if($submission->status === 'rejected'): echo 'disabled'; endif; ?>>✔ Approve &amp; Publish</button>
                </form>
                <?php if($submission->status === 'rejected'): ?><p class="help">Rejected submissions cannot be published.</p><?php endif; ?>
            <?php endif; ?>
        </div>
        <div class="card">
            <h3>Teacher</h3>
            <dl class="kv">
                <dt>Name</dt><dd><a href="<?php echo e(route('admin.teachers.show', $submission->teacher)); ?>"><?php echo e($submission->teacher->name); ?></a></dd>
                <dt>Mobile</dt><dd><a href="tel:<?php echo e($submission->teacher->phone); ?>"><?php echo e($submission->teacher->phone); ?></a></dd>
                <dt>Email</dt><dd><?php echo e($submission->teacher->email ?: '—'); ?></dd>
                <dt>Background</dt><dd><?php echo e($submission->teacher->background ?: '—'); ?></dd>
            </dl>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/submissions/show.blade.php ENDPATH**/ ?>