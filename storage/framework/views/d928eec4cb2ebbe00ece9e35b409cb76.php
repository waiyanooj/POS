

<?php $__env->startSection('content'); ?>

    <div class="main-content" style="display: flex; flex-direction: column; gap: 20px;">
        <div class="back-arrow"><a href="<?php echo e(route('admin#userConnect')); ?>"><i class='bx bx-arrow-back'
                    style='color:#ffffff; font-size: 25px;'></i>Back</a></div>
        <div class="user-message-box">
            <div class="profile-image-user">
                <img src="<?php echo e(asset($contact_detail->profile == null ? 'defult-img/default-image-profile.jpg': (in_array($contact_detail->provider, ['github', 'google'])
                                ? $contact_detail->profile
                                : asset('user_profileImg/' . $contact_detail->profile))  )); ?>" alt="">
            </div>

            <div class="auth-name">Register Name <span><?php echo e($contact_detail->name); ?></span></div>
            <div class="request-name">Contact Name <span><?php echo e($contact_detail->user_name); ?></span></div>
            <hr>
            <div class="auth-email">Register Email <span><?php echo e($contact_detail->email); ?></span></div>
            <div class="request-email">Contact Email  <span><?php echo e($contact_detail->user_email); ?></span></div>
            <hr>
            <div class="request-title">Title <span><?php echo e($contact_detail->title); ?></span></div>
            <div class="request-message">Message <span><?php echo e($contact_detail->message); ?></span></div>

        </div>
    </div>

<?php $__env->stopSection(); ?>



<?php echo $__env->make('admin_view/layout/master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\POS_FDC25\resources\views/admin_view/contactUser/message.blade.php ENDPATH**/ ?>