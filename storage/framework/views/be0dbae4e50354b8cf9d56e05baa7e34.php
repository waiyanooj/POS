<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?php echo e(asset('user_template/img/logo.png')); ?>">
    <title>Watch Premium</title>
    <!-- boxicon -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <!-- css -->
    <link rel="stylesheet" href="<?php echo e(asset('user_template/css/main.css')); ?>">

    <!-- model-viewer CDN -->
    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>

    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">


</head>

<body>

    <!-- Start Header -->
    <div class="header">
        <nav>
            <div class="logo">
                <img src="<?php echo e(asset('user_template/img/logo.png')); ?>" alt="">
                <h3>Watch Premium</h3>
            </div>

            <div class="section">
                <div class="btn">
                    <a href="<?php echo e(route('user#home')); ?>#home">Home</a>
                    <a href="<?php echo e(route('user#home')); ?>#products">Products</a>
                    <a href="<?php echo e(route('user#home')); ?>#contact">Contact</a>
                </div>
                <div class="cart">
                    <a href="<?php echo e(route('user#cartList')); ?>"><i class='bx bxs-shopping-bag'
                            style='color:#ffffff; font-size: 25px;'></i></a>
                    <a href="<?php echo e(route('user#orderList')); ?>"><i class='bx bx-list-check'
                            style="color: #ffffff; font-size: 35px;"></i></a>
                </div>
            </div>



            <!-- sidebar for profile menu -->
            <div class="sidebar" id="profileSidebar">
                <span class="close-btn" id="closeBtn">✕</span>
                <h3>My Profile</h3>
                <div class="menu-icon">
                    <div class="menu-image">
                        <div class="profile-img">
                            <img src="<?php echo e(auth()->user()->profile == null
                                ? asset('defult-img/profile.avif')
                                : (in_array(auth()->user()->provider, ['github', 'google'])
                                    ? auth()->user()->profile
                                    : asset('user_profileImg/' . auth()->user()->profile))); ?>"
                                alt="" /><?php echo e(auth()->user()->name); ?>

                        </div>
                    </div>
                    <div class="menu-item" style="border-top: 2px solid var(--body-color);"><a
                            href="<?php echo e(route('user#profilePage')); ?>"><i class='bx bx-user'
                                style='color:#ffffff; font-size: 23px;'></i>Your Profile</a></div>
                    <div class="menu-item"><a href="<?php echo e(route('user#changePassword')); ?>"><i class='bx bxs-lock'
                                style="color: #ffffff; font-size: 23px;"></i>Change Password</a></div>
                    <div class="menu-item"><a href="<?php echo e(route('user#orderList')); ?>"><i class='bx bx-history'
                                style='color:#ffffff; font-size: 23px;'></i>Order History</a></div>
                    <form action="<?php echo e(url('logout')); ?>" method="post">
                        <?php echo csrf_field(); ?>
                        <div class="menu-item"><button type="submit"><i class='bx bx-log-out'
                                    style='color:#ff0000; font-size: 23px;'></i>Logout</button></div>
                    </form>
                </div>
            </div>

            <!-- End Sidebar for profile menu  -->

            <div class="profile" id="profileBtn" style="cursor: pointer">
                <img src="<?php echo e(auth()->user()->profile == null
                    ? asset('defult-img/profile.avif')
                    : (in_array(auth()->user()->provider, ['github', 'google'])
                        ? auth()->user()->profile
                        : asset('user_profileImg/' . auth()->user()->profile))); ?>"
                    alt="" />
            </div>
        </nav>
    </div>
    <!-- End Header -->

    <?php echo $__env->yieldContent('content'); ?>
</body>

<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.0/sweetalert2.all.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<?php echo $__env->yieldContent('script'); ?>
<script src="<?php echo e(asset('user_template/js/main.js')); ?>"></script>



</html>
<?php /**PATH C:\Users\USER\POS_FDC25\resources\views/user_view/layout/master.blade.php ENDPATH**/ ?>