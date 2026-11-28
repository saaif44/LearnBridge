<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> · LearnBridge Admin</title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('favicon.png')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/fonts.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/admin.css')); ?>?v=1.2">
</head>
<body>
<?php
    $badge = [
        'enrollments' => \App\Models\Enrollment::where('status', 'new_lead')->count(),
        'submissions' => \App\Models\CourseSubmission::where('status', 'pending_review')->count(),
        'promotions' => \App\Models\PromotionRequest::where('status', 'new_request')->count(),
        'messages' => \App\Models\ContactMessage::where('is_read', false)->count(),
    ];
    $unread = auth()->user()->unreadNotifications()->count();
    $nav = fn ($pattern) => request()->routeIs($pattern) ? 'active' : '';
?>
<div class="layout">
    <aside class="sidebar" id="sidebar">
        <div class="logo">
            <img src="<?php echo e(asset('images/logo-mark.png')); ?>" alt="">
            <b>Learn<span>Bridge</span></b>
        </div>
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e($nav('admin.dashboard')); ?>">📊 Dashboard</a>

        <div class="group">Courses</div>
        <a href="<?php echo e(route('admin.courses.index')); ?>" class="<?php echo e($nav('admin.courses.*')); ?>">📚 Course Management</a>
        <a href="<?php echo e(route('admin.categories.index')); ?>" class="<?php echo e($nav('admin.categories.*')); ?>">🏷 Categories</a>

        <div class="group">Leads</div>
        <a href="<?php echo e(route('admin.enrollments.index')); ?>" class="<?php echo e($nav('admin.enrollments.*')); ?>">🧑‍🎓 Enrollments <?php if($badge['enrollments']): ?><span class="count"><?php echo e($badge['enrollments']); ?></span><?php endif; ?></a>
        <a href="<?php echo e(route('admin.followups')); ?>" class="<?php echo e($nav('admin.followups')); ?>">📅 Follow-ups &amp; Notes</a>
        <a href="<?php echo e(route('admin.messages.index')); ?>" class="<?php echo e($nav('admin.messages.*')); ?>">💬 Contact Messages <?php if($badge['messages']): ?><span class="count"><?php echo e($badge['messages']); ?></span><?php endif; ?></a>

        <div class="group">Teachers</div>
        <a href="<?php echo e(route('admin.teachers.index')); ?>" class="<?php echo e($nav('admin.teachers.*')); ?>">👩‍🏫 Teachers</a>
        <a href="<?php echo e(route('admin.submissions.index')); ?>" class="<?php echo e($nav('admin.submissions.*')); ?>">📥 Course Submissions <?php if($badge['submissions']): ?><span class="count"><?php echo e($badge['submissions']); ?></span><?php endif; ?></a>
        <a href="<?php echo e(route('admin.promotions.index')); ?>" class="<?php echo e($nav('admin.promotions.*')); ?>">📣 Promotion Requests <?php if($badge['promotions']): ?><span class="count"><?php echo e($badge['promotions']); ?></span><?php endif; ?></a>

        <div class="group">Handwriting</div>
        <a href="<?php echo e(route('admin.practice-sheets.index')); ?>" class="<?php echo e($nav('admin.practice-sheets.*')); ?>">✍ Practice Sheets</a>
        <a href="<?php echo e(route('admin.practice-categories.index')); ?>" class="<?php echo e($nav('admin.practice-categories.*')); ?>">🗂 Practice Categories</a>

        <div class="group">Website</div>
        <a href="<?php echo e(route('admin.content.edit')); ?>" class="<?php echo e($nav('admin.content.*')); ?>">🖊 Website Content</a>
        <a href="<?php echo e(route('admin.notifications.index')); ?>" class="<?php echo e($nav('admin.notifications.*')); ?>">🔔 Notifications <?php if($unread): ?><span class="count"><?php echo e($unread); ?></span><?php endif; ?></a>
        <a href="<?php echo e(route('admin.settings.edit')); ?>" class="<?php echo e($nav('admin.settings.*')); ?>">⚙ System Settings</a>
        <a href="<?php echo e(route('home')); ?>" target="_blank">🌐 View Website ↗</a>
    </aside>

    <div class="main">
        <div class="topnav">
            <button class="menu-btn" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
            <span class="muted hide-sm"><?php echo e(now()->format('l, d F Y')); ?></span>
            <div class="right">
                <a href="<?php echo e(route('admin.notifications.index')); ?>" class="bell" title="Notifications">🔔 <?php if($unread): ?><span class="dot"><?php echo e($unread); ?></span><?php endif; ?></a>
                <span class="hide-sm"><b><?php echo e(auth()->user()->name); ?></b> <span class="muted">· <?php echo e(ucfirst(auth()->user()->role)); ?></span></span>
                <form method="post" action="<?php echo e(route('admin.logout')); ?>"><?php echo csrf_field(); ?><button class="btn btn-outline btn-sm">Logout</button></form>
            </div>
        </div>
        <div class="content">
            <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
            <?php if(session('error')): ?><div class="alert alert-error"><?php echo e(session('error')); ?></div><?php endif; ?>
            <?php if($errors->any()): ?><div class="alert alert-error"><?php echo e($errors->first()); ?></div><?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>
</div>
</body>
</html>
<?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/layout.blade.php ENDPATH**/ ?>