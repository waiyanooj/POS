

<?php $__env->startSection('content'); ?>
    <!-- Start Content -->
    <div class="main-content">
        <div class="profile-edit">
            <form action="<?php echo e(route('user#profileUpdate', auth()->user()->id)); ?>" method="post" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="profile-edit-box">
                    <div class="file-box">
                        <div class="profile-img-preview">
                           
                            <img src="<?php echo e(auth()->user()->profile == null
                                ? asset('defult-img/profile.avif')
                                : (in_array(auth()->user()->provider, ['github', 'google'])
                                    ? auth()->user()->profile
                                    : asset('user_profileImg/' . auth()->user()->profile))); ?>"
                                alt=""  id="preview" style="height: 150px; width: 150px; border-radius: 50%;" />
                        </div>
                        <input type="file" name="img" id="" onchange="previewImg(event)">
                    </div>

                    <div class="input">
                        <div class="name-of-edit">
                            <input type="text" name="name" value="<?php echo e(old('name', auth()->user()->name)); ?>"
                                placeholder="Enter your name...">
                            <span style="color: red">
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

                        <div class="email-of-edit">
                            <input type="email" name="email" value="<?php echo e(old('email', auth()->user()->email)); ?>"
                                placeholder="Enter your Email...@">
                            <span style="color: red">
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

                        <div class="phone-of-edit">
                            <input type="number" name="phone" value="<?php echo e(old('phone', auth()->user()->phone)); ?>"
                                placeholder="Enter your Phone Number...">
                            <span style="color: red">
                                <?php $__errorArgs = ['phone'];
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

                        <div class="address-of-edit">
                            <input type="text" name="address" value="<?php echo e(old('address', auth()->user()->address)); ?>"
                                placeholder="Enter your Address...">
                            <span style="color: red">
                                <?php $__errorArgs = ['address'];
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

                        <div class="password-of-edit">
                            <a href="<?php echo e(route('user#changePassword')); ?>">Change Password</a>
                        </div>
                    </div>

                    <div class="profile-edit-btn">
                        <button type="submit">Confirm</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
    <!-- End Content -->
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

            setTimeout(() => {
                window.location.href = '/user/profile/profile'; // absolute path
            }, 1300)
        </script>
    <?php $__env->stopSection(); ?>
<?php endif; ?>

<?php echo $__env->make('user_view/layout/master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\POS_FDC25\resources\views/user_view/profile/edit.blade.php ENDPATH**/ ?>