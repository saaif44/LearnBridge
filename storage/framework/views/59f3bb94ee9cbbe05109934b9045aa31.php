<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'LearnBridge'); ?> | Bridging Knowledge to Success</title>
    <meta name="description" content="<?php echo $__env->yieldContent('description', 'LearnBridge - online courses from dedicated teachers and free digital handwriting practice in Bangla and English.'); ?>">
    <link rel="icon" type="image/png" href="<?php echo e(asset('favicon.png')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/fonts.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/site.css')); ?>?v=1.2">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div class="topbar">
        <div class="container">
            <span class="hide-sm">📞 <?php echo e(setting('contact_phone', '+880 1700-000000')); ?> &nbsp;·&nbsp; ✉ <?php echo e(setting('contact_email', 'hello@learnbridge.com.bd')); ?></span>
            <span>Free handwriting practice for every child — <a href="<?php echo e(route('handwriting.index')); ?>">Try now →</a></span>
        </div>
    </div>

    <header class="site-header">
        <div class="container">
            <a href="<?php echo e(route('home')); ?>" class="brand" aria-label="LearnBridge home">
                <img src="<?php echo e(asset('images/logo-mark.png')); ?>" alt="">
                <span class="brand-text">Learn<span>Bridge</span><small>BRIDGING KNOWLEDGE TO SUCCESS</small></span>
            </a>
            <button class="nav-toggle" aria-label="Open menu" onclick="document.querySelector('.main-nav').classList.toggle('open')">☰</button>
            <nav class="main-nav">
                <a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Home</a>
                <a href="<?php echo e(route('courses.index')); ?>" class="<?php echo e(request()->routeIs('courses.*') ? 'active' : ''); ?>">Courses</a>
                <a href="<?php echo e(route('handwriting.index')); ?>" class="<?php echo e(request()->routeIs('handwriting.*') ? 'active' : ''); ?>">Handwriting Practice</a>
                <a href="<?php echo e(route('teach')); ?>" class="<?php echo e(request()->routeIs('teach*') || request()->routeIs('promote.*') ? 'active' : ''); ?>">Teach With Us</a>
                <a href="<?php echo e(route('about')); ?>" class="<?php echo e(request()->routeIs('about') ? 'active' : ''); ?>">About</a>
                <a href="<?php echo e(route('contact')); ?>" class="<?php echo e(request()->routeIs('contact') ? 'active' : ''); ?>">Contact</a>
                <a href="<?php echo e(route('courses.index')); ?>" class="btn btn-primary btn-sm">Enroll Now</a>
            </nav>
        </div>
    </header>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="cols">
                <div>
                    <div class="brand" style="margin-bottom:14px">
                        <img src="<?php echo e(asset('images/logo-mark.png')); ?>" alt="" style="height:38px;background:#fff;border-radius:8px;padding:3px">
                        <span class="brand-text">Learn<span>Bridge</span></span>
                    </div>
                    <p><?php echo e(\Illuminate\Support\Str::limit(setting('about_text', 'LearnBridge connects students with dedicated teachers and gives every child a free place to practise handwriting.'), 150)); ?></p>
                    <?php if(setting('facebook_url')): ?>
                        <a href="<?php echo e(setting('facebook_url')); ?>" target="_blank" rel="noopener">Facebook Page →</a>
                    <?php endif; ?>
                </div>
                <div>
                    <h4>Courses</h4>
                    <?php $__currentLoopData = \App\Models\Category::whereHas('courses', fn($q) => $q->published())->orderBy('name')->take(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('courses.index', ['category' => $cat->slug])); ?>"><?php echo e($cat->name); ?></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('courses.index')); ?>">All courses</a>
                </div>
                <div>
                    <h4>Explore</h4>
                    <a href="<?php echo e(route('handwriting.index')); ?>">Handwriting Practice</a>
                    <a href="<?php echo e(route('teach')); ?>">Teach With LearnBridge</a>
                    <a href="<?php echo e(route('teach.create')); ?>">Publish Your Course</a>
                    <a href="<?php echo e(route('teach.promote')); ?>">Promote Your Course</a>
                    <a href="<?php echo e(route('about')); ?>">About Us</a>
                </div>
                <div>
                    <h4>Contact</h4>
                    <p style="margin:0 0 6px">📍 <?php echo e(setting('contact_address', 'Shantinagar, Dhaka-1217')); ?></p>
                    <p style="margin:0 0 6px">📞 <?php echo e(setting('contact_phone', '+880 1700-000000')); ?></p>
                    <p style="margin:0 0 6px">✉ <?php echo e(setting('contact_email', 'hello@learnbridge.com.bd')); ?></p>
                    <p style="margin:0">🕘 <?php echo e(setting('office_hours', 'Sat – Thu, 10am – 8pm')); ?></p>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© <?php echo e(date('Y')); ?> LearnBridge. All rights reserved.</span>
                <span><a href="<?php echo e(route('privacy')); ?>">Privacy Policy</a><a href="<?php echo e(route('terms')); ?>">Terms &amp; Conditions</a></span>
            </div>
        </div>
    </footer>

    <script>
        // stamp every public form with the time it was opened (used by the spam filter)
        document.querySelectorAll('form[data-guard]').forEach(function (f) {
            var t = document.createElement('input');
            t.type = 'hidden'; t.name = '_ts'; t.value = Math.floor(Date.now() / 1000);
            f.appendChild(t);
        });
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /home/claude/sub/20502004602_LearnBridge/Source_Code/LearnBridge/resources/views/layouts/app.blade.php ENDPATH**/ ?>