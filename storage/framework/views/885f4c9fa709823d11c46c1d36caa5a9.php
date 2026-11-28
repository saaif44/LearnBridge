<?php $__env->startSection('title', 'Practice Categories'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-title"><div><h1>Handwriting Practice Categories</h1><p>Groups shown on the handwriting practice page.</p></div></div>
<div class="cols-2">
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Badge</th><th>Name</th><th>Language</th><th>Sheets</th><th>Order</th><th></th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td style="font-size:1.3rem;font-weight:700;color:var(--navy)"><?php echo e($c->badge); ?></td>
                    <td><b><?php echo e($c->name); ?></b><br><small class="muted"><?php echo e($c->description); ?></small></td>
                    <td><?php echo e(strtoupper($c->language)); ?></td>
                    <td><a href="<?php echo e(route('admin.practice-sheets.index', ['category' => $c->id])); ?>"><?php echo e($c->sheets_count); ?></a></td>
                    <td><?php echo e($c->sort_order); ?></td>
                    <td class="actions">
                        <a href="<?php echo e(route('admin.practice-categories.edit', $c)); ?>" class="btn btn-outline btn-sm">Edit</a>
                        <form method="post" action="<?php echo e(route('admin.practice-categories.destroy', $c)); ?>" onsubmit="return confirm('Delete this category AND all its sheets?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-danger btn-sm">Delete</button></form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <form method="post" action="<?php echo e(route('admin.practice-categories.store')); ?>" class="card">
        <?php echo csrf_field(); ?>
        <h3>Add category</h3>
        <?php echo $__env->make('admin.practice._category-fields', ['category' => new \App\Models\PracticeCategory(['language' => 'bn'])], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <button class="btn btn-primary">Add category</button>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/practice/categories.blade.php ENDPATH**/ ?>