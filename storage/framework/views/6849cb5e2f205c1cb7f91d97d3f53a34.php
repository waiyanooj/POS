

<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="container-text">
            <h2>All Products</h2>
        </div>
        <div class="search-boxx" style="display: flex; gap: 30px;">
            <form action="<?php echo e(route('user#productList')); ?>" method="get">
                <input type="text" placeholder="Enter Watch..." name="searchKey" value="<?php echo e(request('searchKey')); ?>">
                <button type="submit"><i class='bx bx-search' style="color: #010817; font-size: 20px;"></i></button>
            </form>

            <form action="<?php echo e(route('user#productList')); ?>" method="get">
                <input type="number" placeholder="Enter Minimum Price" name="minPrice" value="<?php echo e(request('minPrice')); ?>">
                <input type="number" placeholder="Enter Maximum Price" name="maxPrice" value="<?php echo e(request('maxPrice')); ?>">
                <button type="submit" style="width: 100px; color: gray;">Search</button>
            </form>
        </div>
        <div class="container-2">

            <?php $__currentLoopData = $product_list_user; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="container-box">

                    <div class="rolex">

                        <div class="product-box">
                            <div class="cart-icon">
                                <form action="<?php echo e(route('user#addToCart')); ?>" method="post">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="userId" value="<?php echo e(auth()->user()->id); ?>">
                                    <input type="hidden" name="productId" value="<?php echo e($item->id); ?>">
                                    <input type="hidden" name="qty" id="qty" value="1"
                                        style=" width: 20px; color: #ffffff; font-size:18px; margin:0 10px; background: transparent; border: none;">

                                    <button type="submit"
                                        style="background: transparent; border: none; cursor: pointer;"><i
                                            class='bx bxs-shopping-bags'
                                            style='color:#ffffff; font-size: 25px;'></i></button>

                                </form>
                            </div>

                            <div class="product-img">
                                <img src="<?php echo e(asset('productImg/' . $item->image)); ?>" alt="">
                            </div>

                            <div class="product-text">
                                <div class="product-name">
                                    <h3><?php echo e($item->category_name); ?></h3>
                                </div>
                                <h4><?php echo e($item->name); ?></h4>
                                <h4 style="display: flex; gap: 10px;">Price - <span style="display: flex; gap: 5px;">$
                                        <span><?php echo e($item->price); ?></span> USD</span></h4>
                                <h4>We has <span><?php echo e($item->stock); ?> stocks</span></h4>
                            </div>

                            <div class="product-btn">
                                <form action="<?php echo e(route('user#addToCart')); ?>" method="post">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="userId" value="<?php echo e(auth()->user()->id); ?>">
                                    <input type="hidden" name="productId" value="<?php echo e($item->id); ?>">
                                    <input type="hidden" name="qty" id="qty" value="1"
                                        style=" width: 20px; color: #ffffff; font-size:18px; margin:0 10px; background: transparent; border: none;">

                                    <button type="submit" style=" cursor: pointer;">Buy Now</button>

                                </form>
                                <form action="<?php echo e(route('user#action')); ?>" method="post">
                                    <?php echo csrf_field(); ?>

                                    <input type="hidden" name="userId" value="<?php echo e(auth()->user()->id); ?>">
                                    <input type="hidden" name="productId" value="<?php echo e($item->id); ?>">
                                    <button style="background: #0A192F; cursor: pointer;" type="submit">Details</button>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php if(Session::has('successCart')): ?>
    <?php $__env->startSection('script'); ?>
        <script>
            Swal.fire({
                position: "center",
                icon: "success",
                title: "<?php echo e(session('successCart')); ?>",
                showConfirmButton: false,
                timer: 1300
            });

            setTimeout(() => {
                window.location.href = '/user/cart/list/'; 
            }, 2100);
        </script>
    <?php $__env->stopSection(); ?>
<?php endif; ?>

<?php echo $__env->make('user_view/layout/master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\POS_FDC25\resources\views/user_view/dashboard/list.blade.php ENDPATH**/ ?>