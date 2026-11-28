<?php if(session('success')): ?>
    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="alert alert-error"><?php echo e(session('error')); ?></div>
<?php endif; ?>
<?php if($errors->any() && !isset($hideErrorSummary)): ?>
    <div class="alert alert-error">Please check the highlighted fields and try again.</div>
<?php endif; ?>
<?php /**PATH /home/claude/sub/20502004602_LearnBridge/Source_Code/LearnBridge/resources/views/partials/flash.blade.php ENDPATH**/ ?>