<?php $__env->startSection('title', 'Courses'); ?>

<?php $__env->startSection('content'); ?>
<section class="page-head">
    <div class="container">
        <div class="crumbs"><a href="<?php echo e(route('home')); ?>">Home</a> / Courses</div>
        <h1>All Courses</h1>
        <p>Choose a course, read the details, and send an enrollment request. We will call you to complete the admission.</p>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <form class="filter-bar" method="get">
            <input type="text" name="q" class="input" placeholder="Search by course or teacher name" value="<?php echo e(request('q')); ?>">
            <select name="mode" class="input" style="max-width:180px">
                <option value="">Any learning mode</option>
                <?php $__currentLoopData = \App\Models\Course::MODES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($k); ?>" <?php if(request('mode') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php if(request('category')): ?><input type="hidden" name="category" value="<?php echo e(request('category')); ?>"><?php endif; ?>
            <button class="btn btn-navy">Search</button>
        </form>

        <div class="chips">
            <a href="<?php echo e(route('courses.index', request()->except('category', 'page'))); ?>" class="chip <?php echo e(request('category') ? '' : 'active'); ?>">All</a>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('courses.index', array_merge(request()->except('page'), ['category' => $cat->slug]))); ?>"
                   class="chip <?php echo e(request('category') === $cat->slug ? 'active' : ''); ?>"><?php echo e($cat->name); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php if($courses->count()): ?>
            <div class="grid grid-3">
                <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('partials.course-card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php echo e($courses->links('partials.pagination')); ?>

        <?php else: ?>
            <div class="empty">No course matched your search. <a href="<?php echo e(route('courses.index')); ?>">Show all courses</a></div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/sub/20502004602_LearnBridge/Source_Code/LearnBridge/resources/views/courses/index.blade.php ENDPATH**/ ?>