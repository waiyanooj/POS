

<?php $__env->startSection('content'); ?>
    <section class="payment-section">
        <div class="payment-container">
            <div class="payment-box">
                <div class="header-section" style="display: flex">
                    <div class="header-content">
                        <h2>Payment Page</h2>
                        <div class="payment-acc">
                            <div class="user" id="acc_name">Account Name : <span style="font-weight: 700"></span></div>
                            <div class="acc-name" id="acc_number">Account Number : <span style="font-weight: 700"></span>
                            </div>
                        </div>
                    </div>


                </div>
                <hr>
                <div class="pay-info">
                    <h3>Payment Information</h3>
                    <form action="<?php echo e(route('user#payment')); ?>" method="post" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="data">
                            <div class="user-info">
                                <div class="username">
                                    <input type="text" name="username" value="<?php echo e(auth()->user()->name); ?>"
                                        placeholder="Username" style="display: flex; flex-direction: column; color: #fff;"
                                        disabled>
                                    <span>
                                        <?php $__errorArgs = ['username'];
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
                                <div class="phone_number">
                                    <input type="number" name="phone_number" value="<?php echo e(auth()->user()->phone); ?>"
                                        placeholder="09xxxxxxxx">
                                    <span>
                                        <?php $__errorArgs = ['phone_number'];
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

                                <div class="addressed">
                                    <input type="text" name="address" placeholder="Address">
                                    <span>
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
                            </div>
                            <div class="payment-method">
                                <div class="payment_select">
                                    <select name="payment_Type" id="payment_Type">
                                        <option value="">Choose Payment Method</option>
                                        <?php $__currentLoopData = $paymentMethod; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($item->id); ?>"><?php echo e($item->acc_type); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <span>
                                        <?php $__errorArgs = ['payment_Type'];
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

                                <div class="payslip">
                                    <input type="file" name="payslipImage" id="" placeholder="Payslip Image"
                                        onchange="previewImg(event)">
                                    <span>
                                        <?php $__errorArgs = ['payslipImage'];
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
                            </div>

                            <div class="order-info">
                                <div class="order-code">Order Code : <span
                                        style="color: rgb(86, 255, 86)"><?php echo e($order_Code); ?></span></div>
                                <div class="total-amount">Total Amount : <span>$ <?php echo e($total_amount); ?></span></div>
                            </div>

                            <div class="buy-btn">
                                <button type="submit"><i class='bx bx-cart-alt'
                                        style='color:#ffffff; font-size: 26px;'></i> Confirm</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="pre-img" id="payslip_preview" style=" padding: 10px; border-radius: 10px;">
                <img src="" alt="" style="width: 350px" id="preview" accept="image/*">
            </div>

        </div>

    </section>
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
                window.location.href = '/user/cart/orderList';
            }, 2100);
        </script>
    <?php $__env->stopSection(); ?>
<?php endif; ?>

<?php $__env->startSection('script'); ?>
    <script>
        let payments = <?php echo json_encode($paymentMethod, 15, 512) ?>;
        console.log(payments);
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('user_view/layout/master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\POS_FDC25\resources\views/user_view/cart/payment.blade.php ENDPATH**/ ?>