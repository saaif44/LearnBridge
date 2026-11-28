<?php $__env->startSection('title', 'Website Content'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-title"><div><h1>Website Content Management</h1><p>Edit the text that appears on the public website without touching code.</p></div></div>
<div class="cols-2">
    <form method="post" action="<?php echo e(route('admin.content.update')); ?>" class="card">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <h3>Home page</h3>
        <div class="field"><label>Hero heading</label><input class="input" name="hero_title" value="<?php echo e(old('hero_title', $values['hero_title'])); ?>"></div>
        <div class="field"><label>Hero description</label><textarea class="input" name="hero_text" style="min-height:70px"><?php echo e(old('hero_text', $values['hero_text'])); ?></textarea></div>
        <div class="field"><label>About LearnBridge</label><textarea class="input" name="about_text"><?php echo e(old('about_text', $values['about_text'])); ?></textarea></div>
        <div class="field"><label>Handwriting section text</label><textarea class="input" name="handwriting_text" style="min-height:70px"><?php echo e(old('handwriting_text', $values['handwriting_text'])); ?></textarea></div>
        <div class="field"><label>Teach with us text</label><textarea class="input" name="teach_text" style="min-height:70px"><?php echo e(old('teach_text', $values['teach_text'])); ?></textarea></div>
        <h3 style="margin-top:20px">Contact information (header &amp; footer)</h3>
        <div class="row-2">
            <div class="field"><label>Phone</label><input class="input" name="contact_phone" value="<?php echo e(old('contact_phone', $values['contact_phone'])); ?>"></div>
            <div class="field"><label>Email</label><input class="input" name="contact_email" value="<?php echo e(old('contact_email', $values['contact_email'])); ?>"></div>
        </div>
        <div class="field"><label>Address</label><input class="input" name="contact_address" value="<?php echo e(old('contact_address', $values['contact_address'])); ?>"></div>
        <div class="row-2">
            <div class="field"><label>Facebook page URL</label><input class="input" name="facebook_url" value="<?php echo e(old('facebook_url', $values['facebook_url'])); ?>"></div>
            <div class="field"><label>Office hours</label><input class="input" name="office_hours" value="<?php echo e(old('office_hours', $values['office_hours'])); ?>"></div>
        </div>
        <button class="btn btn-primary">Save content</button>
    </form>
    <div>
        <div class="card">
            <h3>Testimonials</h3>
            <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="note"><div class="meta"><b><?php echo e($t->name); ?> · <?php echo e($t->role); ?></b>
                    <form method="post" action="<?php echo e(route('admin.testimonials.destroy', $t)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm" style="background:none;color:#b91c1c;padding:0">remove</button></form></div>
                    <p><?php echo e($t->body); ?></p></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <form method="post" action="<?php echo e(route('admin.testimonials.store')); ?>" style="margin-top:14px">
                <?php echo csrf_field(); ?>
                <div class="row-2"><div class="field"><input class="input" name="name" placeholder="Name" required></div><div class="field"><input class="input" name="role" placeholder="e.g. Guardian"></div></div>
                <div class="field"><textarea class="input" name="body" placeholder="What did they say?" required style="min-height:70px"></textarea></div>
                <button class="btn btn-navy">Add testimonial</button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/content.blade.php ENDPATH**/ ?>