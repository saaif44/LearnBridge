<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login · LearnBridge</title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('favicon.png')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/fonts.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/admin.css')); ?>">
</head>
<body>
<div class="login-page">
    <form class="login-box" method="post" action="<?php echo e(route('admin.login')); ?>">
        <?php echo csrf_field(); ?>
        <img src="<?php echo e(asset('images/logo.png')); ?>" alt="LearnBridge">
        <h2 style="text-align:center;margin-bottom:4px">Admin Dashboard</h2>
        <p class="muted" style="text-align:center;margin-top:0">Authorised team members only</p>
        <?php if(session('error')): ?><div class="alert alert-error"><?php echo e(session('error')); ?></div><?php endif; ?>
        <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="alert alert-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <div class="field"><label>Email</label><input class="input" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus></div>
        <div class="field"><label>Password</label><input class="input" type="password" name="password" required></div>
        <label class="check" style="margin-bottom:16px"><input type="checkbox" name="remember"> Keep me signed in</label>
        <button class="btn btn-navy" style="width:100%;justify-content:center;padding:11px">Sign in</button>
        <p style="text-align:center;margin:16px 0 0"><a href="<?php echo e(route('home')); ?>">← Back to website</a></p>
    </form>
</div>
</body>
</html>
<?php /**PATH /Users/saaifshuvo/Desktop/LearnBridge/resources/views/admin/auth/login.blade.php ENDPATH**/ ?>