<?php $__env->startSection('title', 'Request received'); ?>

<?php $__env->startSection('content'); ?>
<section class="section">
    <div class="container" style="max-width:640px">
        <div class="card card-shadow center" style="padding:48px 32px">
            <div style="width:72px;height:72px;border-radius:50%;background:#dcfce7;color:#15803d;font-size:2.2rem;display:flex;align-items:center;justify-content:center;margin:0 auto 18px">✓</div>
            <h1 style="font-size:1.6rem">Thank you!</h1>
            <?php if(session('course_title')): ?><p class="muted">Course: <b><?php echo e(session('course_title')); ?></b></p><?php endif; ?>
            <p>Your enrollment request has been successfully submitted. Our Learn Bridge team will contact you shortly to provide further information.</p>
            <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-top:20px">
                <a href="<?php echo e(route('courses.index')); ?>" class="btn btn-outline">Browse more courses</a>
                <a href="<?php echo e(route('handwriting.index')); ?>" class="btn btn-primary">Try handwriting practice</a>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/courses/thanks.blade.php ENDPATH**/ ?>