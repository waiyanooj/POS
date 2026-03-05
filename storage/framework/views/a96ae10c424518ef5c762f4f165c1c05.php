<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?php echo e(asset('admin_template/img/logo.png')); ?>">
    <title>Watch Premium</title>
    <link rel="stylesheet" href="<?php echo e(asset('admin_template/css/master.css')); ?>">
    <!-- boxicon -->
     <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

     
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

</head>
<body>
        <!-- Start Header -->
        <div class="nav">
        <div class="head">
        <nav class="navbar">

            <div class="user">
                <h2>Welcome Our Mumber, <?php echo e(auth()->user()->name); ?></h2>
            </div>
            <div class="logout">
            <?php if(auth()->user()->role == 'SuperAdmin'): ?>
                
                <div class="dropdown">
                <button style="border: none"><i class='bx bx-list-plus' style='color:#ffffff; font-size: 40px;'  ></i></button>
                <div class="dropdown-content">
                 <a href="<?php echo e(route('admin#addAdmin')); ?>">Add Admin</a>
                 <a href="<?php echo e(route('admin#accountList',['accountType'=>'admin'])); ?>">Admin List</a>
                 <a href="<?php echo e(route('admin#accountList',['accountType'=>'user'])); ?>">User List</a>
                 </div>
            </div>
            <?php endif; ?>
            
            
            <form  method="post" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <div class="log" >
                <button type="submit">Logout</button>
              </div>
            </form>
            
            </div>
        </nav>
        </div>
    </div>
    <!-- End Header -->

    <!-- Start Sidebar -->
    <div class="sidebar">

        <div class="logo">
            <img src="<?php echo e(asset('admin_template/img/logo.png')); ?>" alt="">
            <h4>Watch Premium</h4>
        </div>
        

        <div class="list">
            <a href="<?php echo e(route('admin#saleInfo')); ?>" style="border-top: 2px solid #112240;"><box-icon name='dashboard' type='solid' color='#ffffff' ></box-icon>Dashboard</a>
            <a href="<?php echo e(route('admin#categoryList')); ?>"><box-icon name='plus-circle' color='#ffffff' ></box-icon>Category</a>
            <a href="<?php echo e(route('admin#productList#addProduct')); ?>"><box-icon name='plus-circle' color='#ffffff' ></box-icon>Add Products</a>
            <a href="<?php echo e(route('admin#productList', ['stockList'=>'allProduct'])); ?>"><box-icon name='list-ul' color='#ffffff' ></box-icon>Products List</a>

            <?php if(auth()->user()->role == 'SuperAdmin'): ?>
            <a href="<?php echo e(route('admin#payList')); ?>"><box-icon name='credit-card-alt' type='solid' color='#ffffff' ></box-icon>Payment Method</a>                
            <?php endif; ?>
            <a href="<?php echo e(route('admin#orderList', ['orderStatus' => 'all'])); ?>"><box-icon name='cart-add' type='solid' color='#ffffff' ></box-icon>Order Board</a>

            <a href="<?php echo e(route('admin#userConnect')); ?>"><box-icon name='message-square-dots' color="#fff" ></box-icon>Contact User</a>
            <a href="<?php echo e(route('admin#profile#changePasswordPage')); ?>"><box-icon name='lock-alt' type='solid' color='#ffffff' ></box-icon>Change Password</a>
        </div>

        <div class="profile">
            <a href="<?php echo e(route('admin#profile')); ?>"><img src="<?php echo e(asset(auth()->user()->profile == null ? 'defult-img/profile.avif' : 'profile_img/' . auth()->user()->profile)); ?>" alt=""><h3><?php echo e(auth()->user()->name); ?><span><?php echo e(auth()->user()->role); ?></span></h3><box-icon name='chevron-right' color='#ffffff' ></box-icon></a>
        </div>
        
    </div>
    <!-- End Sidebar -->

    
    <?php echo $__env->yieldContent('content'); ?>

</body>
<!-- Boxicon -->
<script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>


<script 
  src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
  integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
  crossorigin="anonymous"
  referrerpolicy="no-referrer">
</script>


<script src="<?php echo e(asset('admin_template/js/master.js')); ?>"></script>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php echo $__env->yieldContent('script'); ?>

</html><?php /**PATH C:\Users\USER\POS_FDC25\resources\views/admin_view/layout/master.blade.php ENDPATH**/ ?>