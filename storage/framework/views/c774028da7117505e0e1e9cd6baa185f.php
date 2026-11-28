<?php $__env->startSection('title', $title); ?>

<?php $__env->startSection('content'); ?>
<section class="page-head"><div class="container"><h1><?php echo e($title); ?></h1><p>Last updated: <?php echo e(now()->format('F Y')); ?></p></div></section>
<section class="section-sm">
    <div class="container card" style="max-width:860px">
        <?php if($type === 'privacy'): ?>
            <h3>What we collect</h3>
            <p>When you send an enrollment request, submit a course or contact us, we store the details you type in the form (name, mobile number, optional email and message). The handwriting practice tool does not ask for any personal information.</p>
            <h3>How we use it</h3>
            <p>Only to contact you about the course or request you sent. Your phone number and details are visible to the LearnBridge team inside a password-protected dashboard and are never shown on the public website.</p>
            <h3>Handwriting practice</h3>
            <p>Your practice streak and best score are stored in your own browser (local storage). We only count how many times a sheet was practised, without knowing who practised it.</p>
            <h3>Contact</h3>
            <p>To remove your information, contact us at <?php echo e(setting('contact_email', 'hello@learnbridge.com.bd')); ?>.</p>
        <?php else: ?>
            <h3>Enrollment requests</h3>
            <p>Submitting the enrollment form does not confirm admission. Admission is completed only after our team contacts you and the course requirements are fulfilled.</p>
            <h3>Teacher submissions</h3>
            <p>Courses submitted by teachers are reviewed before publishing. LearnBridge may edit titles or descriptions for clarity, and may decline a submission.</p>
            <h3>Promotion services</h3>
            <p>A promotion request is not a contract. Budget, pricing and campaign details are agreed separately with the teacher.</p>
            <h3>Fair use</h3>
            <p>Please do not misuse the forms or try to access areas of the site you are not authorised to use.</p>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/pages/legal.blade.php ENDPATH**/ ?>