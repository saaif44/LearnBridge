<?php $__env->startSection('title', 'Digital Handwriting Practice'); ?>

<?php $__env->startSection('content'); ?>
<section class="page-head">
    <div class="container">
        <div class="crumbs"><a href="<?php echo e(route('home')); ?>">Home</a> / Handwriting Practice</div>
        <h1>Digital Handwriting Practice</h1>
        <p>Pick a category, choose a sheet and start writing with your finger, stylus or mouse. Free, and no account needed.</p>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <form class="filter-bar" method="get">
            <strong style="align-self:center;color:var(--navy)">Find by age or class:</strong>
            <select class="input" name="class_level">
                <option value="">Any class</option>
                <?php $__currentLoopData = $classLevels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('class_level') === $c): echo 'selected'; endif; ?>><?php echo e($c); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <select class="input" name="age_group">
                <option value="">Any age</option>
                <?php $__currentLoopData = $ageGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('age_group') === $a): echo 'selected'; endif; ?>><?php echo e($a); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <select class="input" name="difficulty">
                <option value="">Any level</option>
                <?php $__currentLoopData = \App\Models\PracticeSheet::DIFFICULTIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(request('difficulty') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="btn btn-navy">Show sheets</button>
        </form>

        <?php if($filtering): ?>
            <h3>Matching practice sheets (<?php echo e($sheets->count()); ?>)</h3>
            <div class="grid grid-2" style="margin-bottom:40px">
                <?php $__empty_1 = true; $__currentLoopData = $sheets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php echo $__env->make('handwriting._sheet', ['sheet' => $s], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty">No sheet for this filter yet.</div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-3">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('handwriting.category', $cat)); ?>" class="hw-cat">
                    <div class="hw-badge"><?php echo e($cat->badge); ?></div>
                    <div>
                        <h3><?php echo e($cat->name); ?></h3>
                        <p><?php echo e($cat->description); ?></p>
                        <span class="count"><?php echo e($cat->sheets->count()); ?> practice sheets →</span>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('handwriting.custom')); ?>" class="hw-cat" style="border-style:dashed">
                <div class="hw-badge" style="background:#7c3aed">✎</div>
                <div>
                    <h3>Custom Practice</h3>
                    <p>Type any letter, word or sentence and practise it right away.</p>
                    <span class="count">Make your own →</span>
                </div>
            </a>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/sub/20502004602_LearnBridge/Source_Code/LearnBridge/resources/views/handwriting/index.blade.php ENDPATH**/ ?>