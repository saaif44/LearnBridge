<?php $__env->startSection('title', 'Contact Us'); ?>

<?php $__env->startSection('content'); ?>
<section class="page-head">
    <div class="container">
        <div class="crumbs"><a href="<?php echo e(route('home')); ?>">Home</a> / Contact</div>
        <h1>Contact Us</h1>
        <p>Questions about a course, teaching or the practice tool? We are happy to help.</p>
    </div>
</section>
<section class="section-sm">
    <div class="container grid grid-2">
        <div class="card card-shadow">
            <h3>Send us a message</h3>
            <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <form method="post" action="<?php echo e(route('contact.send')); ?>" data-guard novalidate>
                <?php echo csrf_field(); ?>
                <?php echo $__env->make('partials.honeypot', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div class="form-row">
                    <div class="field"><label>Your name <span class="req">*</span></label><input class="input" name="name" value="<?php echo e(old('name')); ?>"><?php echo $__env->make('partials.field-error', ['name' => 'name'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
                    <div class="field"><label>Mobile <span class="req">*</span></label><input class="input" name="phone" value="<?php echo e(old('phone')); ?>" placeholder="01XXXXXXXXX"><?php echo $__env->make('partials.field-error', ['name' => 'phone'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
                </div>
                <div class="field"><label>Email <span class="opt">(optional)</span></label><input class="input" name="email" type="email" value="<?php echo e(old('email')); ?>"><?php echo $__env->make('partials.field-error', ['name' => 'email'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
                <div class="field"><label>Message <span class="req">*</span></label><textarea class="input" name="message"><?php echo e(old('message')); ?></textarea><?php echo $__env->make('partials.field-error', ['name' => 'message'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
                <button class="btn btn-primary">Send Message</button>
            </form>
        </div>
        <div>
            <div class="card" style="margin-bottom:16px"><div class="feature"><div class="ico">📍</div><div><h4>Office</h4><p><?php echo e(setting('contact_address', 'Shantinagar, Dhaka')); ?></p></div></div></div>
            <div class="card" style="margin-bottom:16px"><div class="feature"><div class="ico">📞</div><div><h4>Phone</h4><p><?php echo e(setting('contact_phone', '+880 1700-000000')); ?></p></div></div></div>
            <div class="card" style="margin-bottom:16px"><div class="feature"><div class="ico">✉</div><div><h4>Email</h4><p><?php echo e(setting('contact_email', 'hello@learnbridge.com.bd')); ?></p></div></div></div>
            <div class="card"><div class="feature"><div class="ico">🕘</div><div><h4>Office hours</h4><p><?php echo e(setting('office_hours', 'Sat – Thu, 10am – 8pm')); ?></p></div></div></div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/pages/contact.blade.php ENDPATH**/ ?>