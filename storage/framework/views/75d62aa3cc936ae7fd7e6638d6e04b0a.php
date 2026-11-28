<a href="<?php echo e(route('handwriting.practice', $sheet)); ?>" class="sheet-item">
    <div style="min-width:0">
        <b style="color:var(--navy)"><?php echo e($sheet->title); ?></b><br>
        <span class="pill <?php echo e($sheet->difficulty); ?>"><?php echo e(\App\Models\PracticeSheet::DIFFICULTIES[$sheet->difficulty] ?? ''); ?></span>
        <?php if($sheet->class_level): ?><span class="pill"><?php echo e($sheet->class_level); ?></span><?php endif; ?>
        <?php if($sheet->age_group): ?><span class="pill"><?php echo e($sheet->age_group); ?></span><?php endif; ?>
    </div>
    <span class="preview"><?php echo e(implode(' ', array_slice($sheet->items(), 0, 4))); ?></span>
</a>
<?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/handwriting/_sheet.blade.php ENDPATH**/ ?>