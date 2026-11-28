<?php $__env->startSection('title', 'About Us'); ?>

<?php $__env->startSection('content'); ?>
<section class="page-head">
    <div class="container">
        <div class="crumbs"><a href="<?php echo e(route('home')); ?>">Home</a> / About</div>
        <h1>About LearnBridge</h1>
        <p>Bridging knowledge to success.</p>
    </div>
</section>
<section class="section">
    <div class="container split">
        <div>
            <span class="eyebrow">Our mission</span>
            <h2>A bridge between learners and teachers</h2>
            <p><?php echo e(setting('about_text', 'LearnBridge started with a simple idea: good teachers and eager students should be able to find each other easily.')); ?></p>
            <p class="muted">Many families in Bangladesh find good teachers only through word of mouth, and many skilled teachers have no simple way to reach students outside their own area. LearnBridge brings both sides to one place. Teachers publish their courses after a quick review, families send an enrollment request in a minute, and our team takes care of the follow-up by phone.</p>
            <p class="muted">We also believe that neat handwriting still matters. That is why every child can practise Bangla and English handwriting on our website for free, using whatever device the family already has.</p>
        </div>
        <div><img src="<?php echo e(asset('images/logo-full.png')); ?>" alt="LearnBridge logo" style="border-radius:20px;background:#fff;padding:20px;box-shadow:var(--shadow)"></div>
    </div>
</section>
<section class="section" style="background:#fff">
    <div class="container grid grid-3">
        <div class="card"><h3>For students</h3><p class="muted">Browse courses, read honest details, and enroll without creating an account.</p></div>
        <div class="card"><h3>For teachers</h3><p class="muted">Publish your course, get reviewed by our team, and ask us to promote it when you are ready.</p></div>
        <div class="card"><h3>For young learners</h3><p class="muted">Trace, copy and free-write letters, words and sentences with instant feedback.</p></div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/pages/about.blade.php ENDPATH**/ ?>