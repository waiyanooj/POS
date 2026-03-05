

<?php $__env->startSection('content'); ?>
    <!-- Start Cart Box -->
    <section class="cart-page">
        <div class="cart-section">
            <div class="cart-box">
                <div class="cart-container">
                    <div class="product-title-text">
                        Product-Image
                    </div>

                    <div class="cart-name">Name</div>
                    <div class="cart-price">Price</div>
                    <div class="cart-quantity">Quantity</div>
                    <div class="cart-total">Total</div>
                    <div class="cart-handle">Handle</div>

                </div>


                <?php if(count($cartItem) != 0): ?>
                 <?php $__currentLoopData = $cartItem; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="cart-container-2" style="border-bottom: 2px solid darkslategray">
                        <input type="hidden" class="user_ID" value="<?php echo e(auth()->user()->id); ?>">
                        <input type="hidden" class="product_Id" value="<?php echo e($item->product_id); ?>">
                        <div class="product-title-text">
                            <img src="<?php echo e(asset('productImg/' . $item->image)); ?>" alt="">
                        </div>

                        <div class="cart-name"><?php echo e($item->name); ?></div>
                        <div class="cart-price"><?php echo e($item->price); ?><span>$</span></div>
                        <div class="cart-quantity">
                            <div class="quantity-btn">
                                <button class="minusBtn" data-id="<?php echo e($item->id); ?>">
                                    <i class='bx bx-minus-circle' style='color:#ffffff; font-size: 25px;'></i>
                                </button>

                                <input type="text" class="qty" data-id="<?php echo e($item->id); ?>"
                                    value="<?php echo e($item->quantity); ?>"
                                    style="width: 20px; color:#fff; margin: 0 10px; font-size:18px; background:transparent; border:none;">

                                <button class="plusBtn" data-id="<?php echo e($item->id); ?>">
                                    <i class='bx bx-plus-circle' style='color:#ffffff; font-size: 25px;'></i>
                                </button>
                            </div>
                        </div>



                        <div class="cart-total" id="singleTotal"><?php echo e($item->quantity * $item->price); ?><span>$</span></div>
                        <div class="cart-handle">
                            <div class="handel-btn">
                                <input type="hidden" name="cartId" class="cartId" value="<?php echo e($item->id); ?>">
                                
                                <button class="removeBtn"><i class='bx bx-x-circle'
                                        style='color:#ff0000; font-size: 25px;'></i></button>
                            </div>
                        </div>


                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
   
                <?php else: ?>

                <div class="cart-container-2" style="display: flex; align-items: center; justify-content: center;"><h3 style="text-align:center; color:gray;">Your Cart is Empty!</h3></div>
                <?php endif; ?>
            </div>


            <?php if(count($cartItem) != 0): ?>
                <div class="deli-box">
                <div class="deli">
                    <div class="deli-container">
                        <h3 class="cart-title">Cart Title</h3>
                        <h3>Subtotal: <div class="money" id="subTotal">$</div>
                        </h3>
                        <h3>Delivery: <div class="money">20$</div>
                        </h3>
                        <hr>
                        <h3>Total: <div class="money" style="width: 250px;" id="total">$</div>
                        </h3>
                        <hr>
                        <div class="process-btn">
                            <button id="btn-checkout" type="submit" style="cursor: pointer;">Proceed Checkout</button>
                        </div>
                    </div>
                </div>
            </div>

            <?php endif; ?>
        </div>
    </section>

    <!-- End Cart Box -->
<?php $__env->stopSection(); ?>


<?php if(Session::has('error')): ?>

    <?php $__env->startSection('script'); ?>
        <script>
            Swal.fire({
                icon: "error",
                title: "SORRY!",
                text: "<?php echo e(session('error')); ?>",
            });

            setTimeout(() => {
                window.location.href = '/user/cart/list';
            }, 3100);
        </script>
    <?php $__env->stopSection(); ?>

<?php endif; ?>



<?php $__env->startSection('script'); ?>
    <script>
        $(document).ready(function() {

            function subTotal() {
                total = 0;
                $('.cart-container-2').each(function(index, item) {
                    total += Number($(item).find('.cart-total').text().replace('$', ''));
                })
                $('#subTotal').text(total + '$');
                $('#total').text(total + 20 + '$');
            }

            subTotal();

            $('.plusBtn').click(function() { // if user click to plus button 
                parentNode = $(this).parents(
                '.cart-container-2'); // this = current plus location container || parents for main container
                price = parentNode.find('.cart-price').text().replace('$', '') *
                1; // * 1 for convert string to number || find price and remove $ sign
                qty = parentNode.find('.qty').val() * 1;

                $('.cart-total', parentNode).text((price * qty) + '$'); // total price = price * quantity
                subTotal();

            })


            $('.minusBtn').click(function() {
                parentNode = $(this).parents(
                '.cart-container-2'); // this = current plus location container || parents for main container
                price = parentNode.find('.cart-price').text().replace('$', '') *
                1; // * 1 for convert string to number || find price and remove $ sign
                qty = parentNode.find('.qty').val() * 1;

                $('.cart-total', parentNode).text((price * qty) + '$'); // total price = price * quantity

                subTotal();
            })

            // Delete cart item Api call
            $('.removeBtn').click(function() {
                deleteItem = $(this).parents('.cart-container-2').find('.cartId').val();
                dataDelete = {
                    'cartId': deleteItem
                }
                $.ajax({
                    type: 'GET',
                    url: '/user/cart/deleteCart',
                    data: dataDelete,
                    dataType: 'json',
                    success: function(returnData) {
                        if (returnData.status == 200) {
                            location.reload();

                        }

                    }
                })


            })


            // Checkout Api call
            $('#btn-checkout').click(function() {
                // Order Code
                orderCode = 'W-P-' + Math.floor(Math.random() * 1000000000);
                orderList = [];

                $('.cart-container-2').each(function(index, item) {
                    user_Id = $('.user_ID', item).val();
                    product_Id = $('.product_Id', item).val();
                    qty = $('.qty', item).val();
                    totalCart = $('.cart-total', item).text().replace('$', '') * 1;
                    subTotal = $('#subTotal').text().replace('$', '') * 1;

                    orderList.push({
                        'user_id': user_Id,
                        'product_id': product_Id,
                        'count': qty,
                        'total_amt': totalCart,
                        'status': 'pending',
                        'order_code': orderCode
                    });
                    

                });

                $.ajax({
                        type: 'GET',
                        url: '/user/cartTemp',
                        data: Object.assign({}, orderList),
                        dataType: 'json',
                        success: function(returnData){
                            returnData.status == 200 ? location.href = '/user/payment' : location.reload();
                        }
                    });

            })
        })
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('user_view/layout/master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\POS_FDC25\resources\views/user_view/cart/list.blade.php ENDPATH**/ ?>