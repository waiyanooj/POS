

<?php $__env->startSection('content'); ?>
    <!-- Start Cart Box -->
    <section class="cart-page">
        <div class="cart-section">
            <div class="cart-box">
                <div class="cart-container" style="width: 90%">
                    <div class="product-title-text">Image</div>
                    <div class="cart-name">Name</div>
                    <div class="cart-price">Quantity</div>
                    <div class="cart-quantity">Order Code</div>
                    <div class="cart-total">Status</div>
                    <div class="cart-handle">Date</div>

                </div>


              
                  <?php if(count($orderItem) != 0): ?>
                       <?php $__currentLoopData = $orderItem; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="cart-container-2" style="border-bottom: 2px solid darkslategray; width: 90%;">
                        <div class="product-title-text">
                            <img src="<?php echo e(asset(path: 'productImg/'.$item->image)); ?>" alt="">
                        </div>

                        <div class="cart-name"><?php echo e($item->name); ?></div>
                        <div class="cart-price"><?php echo e($item->count); ?></div>
                        <div class="cart-quantity"><?php echo e($item->order_code); ?></div>
                        <?php if($item->status == 'accept'): ?>
                            <div class="cart-total" id="singleTotal" style="color: #00ff51">Accepted <i class='bx bx-check-double' style='color:#00ff51; font-size: 25px;'  ></i></div>
                        <?php elseif($item->status == 'reject'): ?>
                            <div class="cart-total" id="singleTotal" style="color: red">Rejected <i class='bx bx-message-x' style="color: red; font-size: 25px;"></i></div>
                        <?php elseif($item->status == 'pending'): ?>
                            <div class="cart-total" id="singleTotal" style="color: yellow">Pending <i class='bx bxs-hourglass-top' style='color:yellow; font-size: 25px;' ></i></div>
                        <?php endif; ?>
                        <div class="cart-handle">
                            <div class="handel-btn">
                               <?php echo e($item->created_at->format('d-F-Y')); ?>

                            </div>
                        </div>


                    </div>
   
                   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                   <?php else: ?>
                    <div class="cart-container-2" style="border-bottom: 2px solid darkslategray; height: 40px; width: 90%; display: flex; align-items: center; justify-content: center;">
                        <div class="cart-name" style="font-size: 20px; font-weight: 500;" >No Order Found</div>
                    </div>
                  <?php endif; ?>
             
            </div>



        </div>
    </section>

    <!-- End Cart Box -->
<?php $__env->stopSection(); ?>



<?php echo $__env->make('user_view/layout/master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\POS_FDC25\resources\views/user_view/cart/orderList.blade.php ENDPATH**/ ?>