

<?php $__env->startSection('content'); ?>
    <!-- Start Content -->
    <div class="main-content">
        <div class="container-profile-box">
            <div class="profile-box">
                <div class="con-color"></div>
                <div class="img"><img
                        src="<?php echo e(auth()->user()->profile == null
                            ? asset('defult-img/profile.avif')
                            : (in_array(auth()->user()->provider, ['github', 'google'])
                                ? auth()->user()->profile
                                : asset('user_profileImg/' . auth()->user()->profile))); ?>"
                        alt="" /></div>
                <div class="user-info">
                    <h2 style="color: #ffffff"><?php echo e(auth()->user()->name); ?></h2>
                    <div class="email">Email:<div class="user-email" style="color: #ffffff; width: 100%;">
                            <?php echo e(auth()->user()->email); ?></div>
                    </div>
                    <div class="phone">Phone:<div class="user-phone" style="color: #ffffff; width: 100%;">
                            <?php echo e(auth()->user()->phone == null ? 'There is no data' : auth()->user()->phone); ?></div>
                    </div>
                    <div class="address">Address:<div class="user-address" style="color: #ffffff; width: 100%;">
                            <?php echo e(auth()->user()->address == null ? 'There is no data' : auth()->user()->address); ?></div>
                    </div>
                    <div class="role">Role:<div class="user-role" style="color: #ffffff; width: 100%;">
                            <?php echo e(auth()->user()->role); ?></div>
                    </div>
                </div>
                <div class="icon-edit"><a href="<?php echo e(route('user#editPage')); ?>"><i class='bx bx-message-square-edit'
                            style='color:#ffffff; font-size: 26px;'></i></a></div>
            </div>
        </div>
    </div>
    <!-- End Content -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('user_view/layout/master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\POS_FDC25\resources\views/user_view/Profile/profile.blade.php ENDPATH**/ ?>