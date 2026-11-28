<?php $__env->startSection('title', $sheet->title . ' - Handwriting Practice'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/practice.css')); ?>?v=1.2">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $config = [
        'items' => $items,
        'language' => $sheet->language,
        'contentType' => $sheet->content_type,
        'sheetKey' => $sheet->slug ?: 'custom',
        'doneUrl' => $sheet->exists ? route('handwriting.done', $sheet) : null,
        'nextUrl' => $next ? route('handwriting.practice', $next) : null,
        'csrf' => csrf_token(),
    ];
?>
<div class="practice-wrap">
    <div class="container" id="practice-app" data-config='<?php echo json_encode($config, 15, 512) ?>'>
        <div class="crumbs-line muted" style="font-size:.85rem;margin-bottom:10px">
            <a href="<?php echo e(route('handwriting.index')); ?>">Handwriting Practice</a>
            <?php if($sheet->category): ?> / <a href="<?php echo e(route('handwriting.category', $sheet->category)); ?>"><?php echo e($sheet->category->name); ?></a><?php endif; ?>
            / <?php echo e($sheet->title); ?>

        </div>

        <div class="practice-top">
            <div>
                <h1><?php echo e($sheet->title); ?></h1>
                <div class="meta">
                    <span class="pill <?php echo e($sheet->difficulty); ?>"><?php echo e(\App\Models\PracticeSheet::DIFFICULTIES[$sheet->difficulty] ?? 'Easy'); ?></span>
                    <?php if($sheet->class_level): ?><span class="pill"><?php echo e($sheet->class_level); ?></span><?php endif; ?>
                    <?php if($sheet->age_group): ?><span class="pill"><?php echo e($sheet->age_group); ?></span><?php endif; ?>
                    Item <b data-counter>1 / <?php echo e(count($items)); ?></b>
                </div>
            </div>
            <div class="streak-box" title="Saved on this device">
                <div><strong data-streak>0</strong><span>day streak 🔥</span></div>
                <div><strong data-best>0%</strong><span>best score</span></div>
                <div><strong data-sessions>0</strong><span>practices</span></div>
            </div>
        </div>

        <?php if(!empty($isCustom)): ?>
            <form class="custom-form" method="get" action="<?php echo e(route('handwriting.custom')); ?>">
                <input class="input" name="text" maxlength="200" placeholder="Type letters or words separated by commas, e.g. ক, খ, গ  or  apple, ball" value="<?php echo e($customText); ?>">
                <button class="btn btn-navy">Make my sheet</button>
            </form>
        <?php endif; ?>

        <?php if($sheet->instructions): ?>
            <div class="instructions">📝 <?php echo e($sheet->instructions); ?></div>
        <?php endif; ?>

        <div class="modes" role="tablist">
            <button type="button" data-mode="trace" class="on">✏️ Trace</button>
            <button type="button" data-mode="copy">📋 Copy</button>
            <button type="button" data-mode="free">✍ Free Writing</button>
        </div>
        <p class="mode-hint"></p>

        <?php if(count($items) > 1): ?><div class="items-bar"></div><?php endif; ?>

        <div class="board-wrap">
            <div class="toolbar">
                <div class="tool-group">
                    <button type="button" class="swatch on" data-color="#1d4ed8" style="background:#1d4ed8" title="Blue"></button>
                    <button type="button" class="swatch" data-color="#111827" style="background:#111827" title="Black"></button>
                    <button type="button" class="swatch" data-color="#dc2626" style="background:#dc2626" title="Red"></button>
                    <button type="button" class="swatch" data-color="#16a34a" style="background:#16a34a" title="Green"></button>
                </div>
                <div class="tool-group">
                    <label class="muted" style="font-size:.8rem">Pen</label>
                    <input type="range" class="size-range" min="2" max="16" value="6" aria-label="Pen size">
                </div>
                <div class="tool-group">
                    <button type="button" class="tool-btn" data-action="eraser" title="Eraser">🧽 <span class="lbl">Eraser</span></button>
                    <button type="button" class="tool-btn" data-action="undo" title="Undo (Ctrl+Z)">↶ <span class="lbl">Undo</span></button>
                    <button type="button" class="tool-btn" data-action="redo" title="Redo (Ctrl+Y)">↷</button>
                    <button type="button" class="tool-btn" data-action="clear" title="Clear writing">🗑 <span class="lbl">Clear</span></button>
                    <button type="button" class="tool-btn" data-action="reset" title="Reset whole sheet">⟲ <span class="lbl">Reset</span></button>
                </div>
                <span class="spacer"></span>
                <div class="tool-group">
                    <button type="button" class="tool-btn" data-action="focus" title="Hide menus">⛶ <span class="lbl">Focus</span></button>
                </div>
            </div>
            <div class="reference"><small>Copy this text below</small><span class="ref-text"></span></div>
            <div class="board">
                <canvas class="guide"></canvas>
                <canvas class="ink"></canvas>
            </div>
        </div>

        <div class="result">
            <div class="score-ring"><span>0%</span></div>
            <div>
                <h4>Trace accuracy</h4>
                <div class="stars">☆☆☆☆☆</div>
                <div class="msg"></div>
                <div class="detail"></div>
            </div>
        </div>

        <div class="bottom-actions">
            <div class="left">
                <button type="button" class="btn btn-outline btn-sm" data-action="prev">‹ Previous</button>
                <button type="button" class="btn btn-primary btn-sm" data-action="check">✔ Check my writing</button>
                <button type="button" class="btn btn-outline btn-sm" data-action="done">I’m done</button>
            </div>
            <div class="right">
                <button type="button" class="btn btn-outline btn-sm" data-action="download">⬇ Save as image</button>
                <?php if($sheet->exists): ?>
                    <a href="<?php echo e(route('handwriting.print', $sheet)); ?>" target="_blank" class="btn btn-outline btn-sm">🖨 Printable worksheet</a>
                <?php endif; ?>
                <button type="button" class="btn btn-navy btn-sm" data-action="next">Next Practice ›</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script src="<?php echo e(asset('js/handwriting.js')); ?>?v=1.2"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/sub/20502004602_LearnBridge/Source_Code/LearnBridge/resources/views/handwriting/practice.blade.php ENDPATH**/ ?>