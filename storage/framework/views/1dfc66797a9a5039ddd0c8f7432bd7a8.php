<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-title">
    <div><h1>Welcome back, <?php echo e(explode(' ', auth()->user()->name)[0]); ?> 👋</h1><p>Here is what is happening on LearnBridge today.</p></div>
    <a href="<?php echo e(route('admin.courses.create')); ?>" class="btn btn-primary">+ New course</a>
</div>

<div class="stats">
    <div class="stat"><small>Total Courses</small><strong><?php echo e($stats['courses']); ?></strong><span class="sub"><?php echo e($stats['published']); ?> published</span></div>
    <div class="stat"><small>Enrollment Requests</small><strong><?php echo e($stats['enrollments']); ?></strong><span class="sub"><?php echo e($stats['new_leads']); ?> new leads</span></div>
    <div class="stat"><small>Teacher Submissions</small><strong><?php echo e($stats['submissions']); ?></strong><span class="sub"><?php echo e($stats['pending']); ?> pending approval</span></div>
    <div class="stat"><small>Promotion Requests</small><strong><?php echo e($stats['promotions']); ?></strong><span class="sub"><?php echo e($stats['new_promotions']); ?> new</span></div>
</div>

<div class="cols-2">
    <div>
        <div class="card">
            <div class="card-head"><h3>Enrollment requests · last 14 days</h3></div>
            <?php $max = max(1, $chart->max('count')); ?>
            <div class="chart">
                <?php $__currentLoopData = $chart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bar" title="<?php echo e($d['label']); ?>: <?php echo e($d['count']); ?>">
                        <b><?php echo e($d['count'] ?: ''); ?></b>
                        <i style="height: <?php echo e(round($d['count'] / $max * 100)); ?>%"></i>
                        <span><?php echo e($d['label']); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><h3>Latest enrollment requests</h3><a href="<?php echo e(route('admin.enrollments.index')); ?>">View all →</a></div>
            <div class="table-wrap" style="border:0">
                <table class="table">
                    <thead><tr><th>Student</th><th>Mobile</th><th>Course</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $latestEnrollments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><a href="<?php echo e(route('admin.enrollments.show', $e)); ?>"><b><?php echo e($e->student_name); ?></b></a></td>
                            <td><?php echo e($e->phone); ?></td>
                            <td><?php echo e(\Illuminate\Support\Str::limit($e->course?->title, 26)); ?></td>
                            <td><span class="badge <?php echo e(status_class($e->status)); ?>"><?php echo e($e->statusLabel()); ?></span></td>
                            <td class="muted"><?php echo e($e->created_at->diffForHumans()); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="empty">No enrollment requests yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div>
        <div class="card">
            <div class="card-head"><h3>Pending course approvals</h3><a href="<?php echo e(route('admin.submissions.index', ['status' => 'pending_review'])); ?>">All →</a></div>
            <?php $__empty_1 = true; $__currentLoopData = $pendingSubmissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="list-item">
                    <div><a href="<?php echo e(route('admin.submissions.show', $s)); ?>"><b><?php echo e($s->title); ?></b></a><br><small class="muted"><?php echo e($s->teacher->name); ?> · <?php echo e($s->created_at->diffForHumans()); ?></small></div>
                    <a href="<?php echo e(route('admin.submissions.show', $s)); ?>" class="btn btn-outline btn-sm">Review</a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="muted">Nothing waiting for review 🎉</p>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card-head"><h3>Follow-ups due</h3><a href="<?php echo e(route('admin.followups')); ?>">All →</a></div>
            <?php $__empty_1 = true; $__currentLoopData = $dueFollowUps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="list-item">
                    <div><small class="badge <?php echo e($n->follow_up_on->isPast() && !$n->follow_up_on->isToday() ? 'b-bad' : 'b-orange'); ?>"><?php echo e($n->follow_up_on->format('d M')); ?></small>
                        <span><?php echo e(\Illuminate\Support\Str::limit($n->body, 60)); ?></span></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="muted">No follow-ups in the next two days.</p>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card-head"><h3>Most practised handwriting sheets</h3></div>
            <?php $__currentLoopData = $topSheets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="list-item"><span><?php echo e($s->title); ?></span><span class="badge b-muted"><?php echo e($s->practice_count); ?> times</span></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>