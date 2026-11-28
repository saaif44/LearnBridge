<?php $__env->startSection('title', 'Practice Sheets'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-title">
    <div><h1>Handwriting Practice Sheets</h1><p>Each line of the practice text becomes one item the child practises.</p></div>
    <a href="<?php echo e(route('admin.practice-sheets.create')); ?>" class="btn btn-primary">+ New sheet</a>
</div>
<form class="filters" method="get">
    <select class="input" name="category" onchange="this.form.submit()"><option value="">All categories</option>
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>" <?php if(request('category') == $c->id): echo 'selected'; endif; ?>><?php echo e($c->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</form>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Title</th><th>Category</th><th>Type</th><th>Preview</th><th>Level</th><th>Practised</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $sheets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><b><?php echo e($s->title); ?></b></td>
                <td><?php echo e($s->category?->name); ?></td>
                <td><?php echo e(\App\Models\PracticeSheet::TYPES[$s->content_type] ?? $s->content_type); ?></td>
                <td style="font-family:'Hind Siliguri','Nirmala UI',sans-serif"><?php echo e(\Illuminate\Support\Str::limit(implode(' ', $s->items()), 34)); ?></td>
                <td><?php echo e(ucfirst($s->difficulty)); ?><?php if($s->class_level): ?><br><small class="muted"><?php echo e($s->class_level); ?></small><?php endif; ?></td>
                <td><?php echo e($s->practice_count); ?></td>
                <td><span class="badge <?php echo e($s->is_published ? 'b-done' : 'b-muted'); ?>"><?php echo e($s->is_published ? 'Published' : 'Hidden'); ?></span></td>
                <td class="actions">
                    <?php if($s->is_published): ?><a href="<?php echo e(route('handwriting.practice', $s)); ?>" target="_blank" class="btn btn-outline btn-sm">Try</a><?php endif; ?>
                    <a href="<?php echo e(route('admin.practice-sheets.edit', $s)); ?>" class="btn btn-outline btn-sm">Edit</a>
                    <form method="post" action="<?php echo e(route('admin.practice-sheets.destroy', $s)); ?>" onsubmit="return confirm('Delete this sheet?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-danger btn-sm">Delete</button></form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="8" class="empty">No sheets yet.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php echo e($sheets->links('partials.pagination')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/practice/sheets.blade.php ENDPATH**/ ?>