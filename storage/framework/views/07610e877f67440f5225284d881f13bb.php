

<?php $__env->startSection('content'); ?>

    <!-- Content -->
    <div class="main-content">
        <h2>Change Password</h2>
        <div class="pass-change">
            <form action="<?php echo e(route('admin#changePass')); ?>" method="post">
                <?php echo csrf_field(); ?>
            <div class="pass-change-box">
                <div class="oldpass" >
                <input type="password" name="oldPass" placeholder="Enter Old Password...">
                <span style="color: red; font-size: 16px;">
                    <?php $__errorArgs = ['oldPass'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <?php echo e($message); ?>

                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </span>
                </div>
                <div class="newpass">
                <input type="password" name="newPass" placeholder="Enter New Password...">
                <span style="color: red; font-size: 16px;">
                    <?php $__errorArgs = ['newPass'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <?php echo e($message); ?>

                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </span>
                </div>
                <div class="confirmpass">
                <input type="password" name="confirmPass" placeholder="Enter Confirm Password...">
                <span style="color: red; font-size: 16px;">
                    <?php $__errorArgs = ['confirmPass'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <?php echo e($message); ?>

                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </span>
                </div>
                <div class="pass-change-confirm">
                    <button type="submit" style="width: 200px; font-size: 16px; border: 2px solid gray; cursor: pointer;">Change Pass</button>
                </div>
            </div>
            </form>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php if(Session::has('success')): ?>
    <?php $__env->startSection('script'); ?>
    <script>
            Swal.fire({
            position: "center",
            icon: "success",
            title: "<?php echo e(session('success')); ?>",
            showConfirmButton: false,
            timer: 1300
            });

            setTimeout(() =>{
                window.location.href = '/admin/profile/profile'; // absolute path
            },1300)
    </script>
<?php $__env->stopSection(); ?>
<?php endif; ?>


<?php if(Session::has('fail')): ?>
    <?php $__env->startSection('script'); ?>
        <script>
            Swal.fire({
                icon: "error",
                title: "Something went wrong",
                text: "<?php echo e(session('fail')); ?>",
            });
        </script>
    <?php $__env->stopSection(); ?>
<?php endif; ?>
<?php echo $__env->make('admin_view/layout/master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\POS_FDC25\resources\views/admin_view/profile/changePass.blade.php ENDPATH**/ ?>