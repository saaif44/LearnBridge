<div class="field"><label>Name</label><input class="input" name="name" value="<?php echo e(old('name', $category->name)); ?>" required></div>
<div class="row-2">
    <div class="field"><label>Language</label><select class="input" name="language">
        <?php $__currentLoopData = ['bn' => 'Bangla', 'en' => 'English', 'mixed' => 'Mixed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(old('language', $category->language) === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select></div>
    <div class="field"><label>Badge <span class="muted">(1–3 chars)</span></label><input class="input" name="badge" maxlength="10" value="<?php echo e(old('badge', $category->badge)); ?>" placeholder="অ"></div>
</div>
<div class="field"><label>Short description</label><input class="input" name="description" value="<?php echo e(old('description', $category->description)); ?>"></div>
<div class="field"><label>Display order</label><input class="input" type="number" name="sort_order" value="<?php echo e(old('sort_order', $category->sort_order ?? 0)); ?>"></div>
<?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/practice/_category-fields.blade.php ENDPATH**/ ?>