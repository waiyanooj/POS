

<?php $__env->startSection('content'); ?>
     <!-- Content -->
    <div class="main-content">
        <div class="admin-create">
            <div class="admin-create-box">
                <div class="admin-title">New Admin Create Account</div>

                <form action="<?php echo e(route('admin#createAdmin')); ?>" method="post">
                    <?php echo csrf_field(); ?>
                <div class="admin-create-data">
                
                    <div class="admin-name">
                        <input type="text" placeholder="Enter New Admin Name" name="name" value="<?php echo e(old('name')); ?>">
                        <span style="font-size: 16px; color: red;">
                            <?php $__errorArgs = ['name'];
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
                    <div class="admin-email">
                        <input type="email" placeholder="Enter New Admin Email" name="email" value="<?php echo e(old('email')); ?>">
                        <span style="font-size: 16px; color: red;">
                            <?php $__errorArgs = ['email'];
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
                    <div class="admin-password">
                        <input type="password" name="password" id="" placeholder="Enter New Admin Password">
                        <span style="font-size: 16px; color: red;">
                            <?php $__errorArgs = ['password'];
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
                    <div class="admin-confirm-password">
                        <input type="password" name="confirmPassword" id="" placeholder="Enter Confirm Password">
                        <span style="font-size: 16px; color: red;">
                            <?php $__errorArgs = ['confirmPassword'];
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

                    <div class="admin-create-btn">
                        <button type="submit">Create Admin</button>
                    </div>
                
                </div>
                </form>

                <div class="admin-list">
                    <a href="<?php echo e(route('admin#accountList',['accountType'=>'admin'])); ?>">Admin List</a>
                </div>

            </div>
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

    </script>
<?php $__env->stopSection(); ?>
<?php endif; ?>
<?php echo $__env->make('admin_view/layout/master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\POS_FDC25\resources\views/admin_view/profile/addAdmin.blade.php ENDPATH**/ ?>