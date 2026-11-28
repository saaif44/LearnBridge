
<div class="card">
    <h3>Internal notes &amp; follow-up</h3>
    <form method="post" action="<?php echo e(route('admin.notes.store')); ?>" style="margin-bottom:16px">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="type" value="<?php echo e($type); ?>">
        <input type="hidden" name="id" value="<?php echo e($model->id); ?>">
        <div class="field"><textarea class="input" name="body" placeholder="e.g. Called the guardian, will confirm after Friday" required></textarea></div>
        <div style="display:flex;gap:8px;align-items:end;flex-wrap:wrap">
            <div class="field" style="margin:0"><label>Follow up on <span class="muted">(optional)</span></label><input class="input" type="date" name="follow_up_on"></div>
            <button class="btn btn-navy">Add note</button>
        </div>
    </form>
    <?php $__empty_1 = true; $__currentLoopData = $model->notes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $note): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="note">
            <div class="meta">
                <span><b><?php echo e($note->user?->name ?? 'Team'); ?></b> · <?php echo e($note->created_at->format('d M Y, h:i A')); ?>

                    <?php if($note->follow_up_on): ?> · <span class="badge b-orange">Follow up <?php echo e($note->follow_up_on->format('d M')); ?></span><?php endif; ?>
                </span>
                <form method="post" action="<?php echo e(route('admin.notes.destroy', $note)); ?>" onsubmit="return confirm('Delete this note?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm" style="background:none;color:#b91c1c;padding:0">remove</button></form>
            </div>
            <p><?php echo e($note->body); ?></p>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="muted">No notes yet.</p>
    <?php endif; ?>
</div>
<?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/_notes.blade.php ENDPATH**/ ?>