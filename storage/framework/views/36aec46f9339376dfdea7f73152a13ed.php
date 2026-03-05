

<?php $__env->startSection('content'); ?>

    <form action="<?php echo e(url('login')); ?>" method="post">
        <?php echo csrf_field(); ?>
        <div class="container">
            <div class="container-2">
            <h2 style='font-family: "Rubik", sans-serif; color: rgba(1, 1, 1, 0.6);'>Welcome Back!</h2>
            <div class="input-box">
                <div class="email-veli">
                <input type="email" name="email" placeholder="Enter your Email Address" value="<?php echo e(old('email')); ?>">
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span style="color: red; text-align: start;"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="pass-veli">
                <input type="password" name="password" placeholder="Enter your Password">
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span style="color: red; text-align: start;"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <button type="submit">Login</button>
                <a href="<?php echo e(url('register')); ?>">Create New Account?</a>
                <hr style="width: 90%;">
                <div class="social-login">
                        <div class="google"><a href="<?php echo e(url('/auth/google/redirect')); ?>"><box-icon name='google' type='logo' color='#4285f4'></box-icon>Login with Google</a></div>
                    <div class="github">
                        <a href="<?php echo e(url('/auth/github/redirect')); ?>"><box-icon type='logo' name='github'></box-icon>Login with Github</a>
                    </div>
                </div>
        </div>
        </div>
        </div>
    </form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('authentication/layout/master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\POS_FDC25\resources\views/authentication/login.blade.php ENDPATH**/ ?>