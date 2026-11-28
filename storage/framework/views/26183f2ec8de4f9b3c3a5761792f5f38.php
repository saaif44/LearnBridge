<?php $__env->startSection('title', 'Categories'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-title"><div><h1>Course Categories</h1><p>Used for filtering on the courses page and in the teacher submission form.</p></div></div>
<div class="cols-2">
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Name</th><th>Courses</th><th></th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>
                        <form method="post" action="<?php echo e(route('admin.categories.update', $c)); ?>" style="display:flex;gap:6px"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                            <input class="input" name="name" value="<?php echo e($c->name); ?>"><button class="btn btn-outline btn-sm">Save</button>
                        </form>
                    </td>
                    <td><?php echo e($c->courses_count); ?></td>
                    <td class="actions"><form method="post" action="<?php echo e(route('admin.categories.destroy', $c)); ?>" onsubmit="return confirm('Remove category? Courses will stay but lose this category.')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-danger btn-sm">Delete</button></form></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <form method="post" action="<?php echo e(route('admin.categories.store')); ?>" class="card">
        <?php echo csrf_field(); ?>
        <h3>Add category</h3>
        <div class="field"><input class="input" name="name" placeholder="e.g. Spoken English" required></div>
        <button class="btn btn-primary">Add</button>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/categories/index.blade.php ENDPATH**/ ?>