<?php $__env->startSection('title', 'Home'); ?>

<?php $__env->startSection('content'); ?>

<section class="hero">
    <div class="container">
        <div>
            <span class="eyebrow" style="color:#fbbf6b">Online courses · Handwriting practice · Teacher publishing</span>
            <h1><?php echo nl2br(e(setting('hero_title', 'Bridging the Gap Between Learning and Success'))); ?></h1>
            <p class="lead"><?php echo e(setting('hero_text', 'Discover online learning opportunities, develop new skills, and learn from dedicated instructors—all through Learn Bridge.')); ?></p>
            <div class="hero-actions">
                <a href="<?php echo e(route('courses.index')); ?>" class="btn btn-primary">Explore Courses</a>
                <a href="<?php echo e(route('teach')); ?>" class="btn btn-light">Become a Teacher</a>
                <a href="<?php echo e(route('handwriting.index')); ?>" class="btn btn-outline" style="border-color:#fff;color:#fff">✍ Handwriting Practice</a>
            </div>
            <div class="hero-stats">
                <div><strong><?php echo e($courseCount); ?>+</strong><span>Courses available</span></div>
                <div><strong>3</strong><span>Practice modes</span></div>
                <div><strong>বাংলা + English</strong><span>Handwriting sheets</span></div>
            </div>
        </div>
        <div class="hero-card" aria-hidden="true">
            <strong style="color:var(--navy)">Today’s practice: ক</strong>
            <div class="mini-grid"><span>ক</span><span>ক</span><span>ক</span><span>ক</span></div>
            <div class="pen-line"></div>
            <p class="muted" style="font-size:.85rem;margin:28px 0 0">Trace with your finger, stylus or mouse — and get an instant accuracy score.</p>
        </div>
    </div>
</section>


<section class="section">
    <div class="container">
        <div class="section-title">
            <span class="eyebrow">Featured Courses</span>
            <h2>Start learning with our popular courses</h2>
            <p>Hand-picked courses taught by teachers who care. Send an enrollment request and our team will call you.</p>
        </div>
        <?php if($featured->count()): ?>
            <div class="grid grid-3">
                <?php $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('partials.course-card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="center" style="margin-top:32px"><a href="<?php echo e(route('courses.index')); ?>" class="btn btn-navy">See all courses</a></div>
        <?php else: ?>
            <div class="empty">New courses are coming soon.</div>
        <?php endif; ?>
    </div>
</section>


<section class="section" style="background:#fff">
    <div class="container split">
        <div>
            <span class="eyebrow">About LearnBridge</span>
            <h2>Learning should be simple, close and affordable</h2>
            <p class="muted"><?php echo e(setting('about_text', 'LearnBridge started with a simple idea: good teachers and eager students should be able to find each other easily. We list courses from qualified teachers, help families choose the right one, and offer a free handwriting practice tool for young learners.')); ?></p>
            <a href="<?php echo e(route('about')); ?>" class="btn btn-outline">Read our story</a>
        </div>
        <div class="grid grid-2">
            <div class="feature"><div class="ico">🎓</div><div><h4>Qualified Teachers</h4><p>Every course is reviewed before it goes live.</p></div></div>
            <div class="feature"><div class="ico">💻</div><div><h4>Learn Online</h4><p>Live, recorded and hybrid classes.</p></div></div>
            <div class="feature"><div class="ico">🧭</div><div><h4>Guided Learning</h4><p>We call you and help pick the right course.</p></div></div>
            <div class="feature"><div class="ico">🤝</div><div><h4>Student Support</h4><p>Real people answer your questions.</p></div></div>
            <div class="feature"><div class="ico">🏠</div><div><h4>Flexible, From Home</h4><p>Study on your phone, tablet or laptop.</p></div></div>
            <div class="feature"><div class="ico">✍</div><div><h4>Free Practice Tool</h4><p>Bangla &amp; English handwriting, no sign-up.</p></div></div>
        </div>
    </div>
</section>


<section class="section hw-band">
    <div class="container split">
        <div class="hw-preview">
            <strong style="color:var(--navy)">English · Four-line practice</strong>
            <div class="lines">Aa Bb Cc</div>
            <strong style="color:var(--navy)">বাংলা · মাত্রা রেখা</strong>
            <div class="lines bn">অ আ ই ঈ</div>
        </div>
        <div>
            <span class="eyebrow">Our unique feature</span>
            <h2>Digital Handwriting Practice</h2>
            <p class="muted"><?php echo e(setting('handwriting_text', 'Children can practise writing right on the screen — with a finger on a phone, a stylus on a tablet, or a mouse on a computer. No account needed.')); ?></p>
            <ul class="check-list">
                <li><b>Trace, Copy and Free</b> writing modes</li>
                <li>Instant <b>trace accuracy score</b> with stars</li>
                <li>Bangla matra lines &amp; English four-line notebook</li>
                <li>Practice by age or class, plus <b>printable worksheets</b></li>
            </ul>
            <a href="<?php echo e(route('handwriting.index')); ?>" class="btn btn-primary">Start practising — it’s free</a>
        </div>
    </div>
    <?php if($practiceCategories->count()): ?>
    <div class="container" style="margin-top:40px">
        <div class="grid grid-4">
            <?php $__currentLoopData = $practiceCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('handwriting.category', $pc)); ?>" class="hw-cat">
                    <div class="hw-badge"><?php echo e($pc->badge); ?></div>
                    <div><h3><?php echo e($pc->name); ?></h3><span class="count"><?php echo e($pc->sheets_count); ?> sheets</span></div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>
</section>


<section class="section">
    <div class="container">
        <div class="teach-band">
            <div>
                <span class="eyebrow" style="color:#fbbf6b">Teach With LearnBridge</span>
                <h2>Have knowledge to share? Publish your course here.</h2>
                <p><?php echo e(setting('teach_text', 'Teachers, tutors and skilled professionals can submit their courses. Our team reviews every submission, publishes it, and can even help you promote it to the right students.')); ?></p>
            </div>
            <div style="display:flex;gap:12px;flex-wrap:wrap;justify-content:flex-end">
                <a href="<?php echo e(route('teach.create')); ?>" class="btn btn-primary">Publish Your Course</a>
                <a href="<?php echo e(route('teach.promote')); ?>" class="btn btn-light">Promote Your Course</a>
            </div>
        </div>
    </div>
</section>


<?php if($testimonials->count()): ?>
<section class="section" style="padding-top:0">
    <div class="container">
        <div class="section-title">
            <span class="eyebrow">Testimonials</span>
            <h2>What students and guardians say</h2>
        </div>
        <div class="grid grid-3">
            <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="quote">
                    <p><?php echo e($t->body); ?></p>
                    <div class="who">
                        <div class="avatar"><?php echo e(mb_substr($t->name, 0, 1)); ?></div>
                        <div><strong><?php echo e($t->name); ?></strong><small><?php echo e($t->role); ?></small></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/claude/sub/20502004602_LearnBridge/Source_Code/LearnBridge/resources/views/home.blade.php ENDPATH**/ ?>