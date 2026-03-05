

<?php $__env->startSection('content'); ?>
    <!-- Start Content -->
    <div class="main-content">
        <div class="create_category_search">
        <h2>Payment Create & List Page</h2>
        <div class="search-box">
            <form action="<?php echo e(route('admin#payList')); ?>" method="get">
                <input type="text" name="search" placeholder="Search..." value="<?php echo e(request('search')); ?>">
                <button type="submit"><i class='bx bx-search' style="color: white; font-size: 20px;"></i></button>
            </form>
        </div>
        </div>

        
        <div class="coc">
        <form action="<?php echo e(route('admin#payList#create')); ?>" method="post">
            <?php echo csrf_field(); ?>
            <div class="acc-container">
                <div class="acc-box">
                    <div class="acc-name">
                        <input type="text" name="accName" placeholder="Enter Your Account Name" value="<?php echo e(old('accName')); ?>">
                        <span style="color: red">
                            <?php $__errorArgs = ['accName'];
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

                    <div class="acc-number">
                        <input type="text" name="accNumber" placeholder="Enter Your Account number" value="<?php echo e(old('accNumber')); ?>">
                        <span style="color: red">
                            <?php $__errorArgs = ['accNumber'];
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

                    <div class="acc-type">
                        <input type="text" name="accType" placeholder="Enter Your Account type" value="<?php echo e(old('accType')); ?>">
                        <span style="color: red">
                            <?php $__errorArgs = ['accType'];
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

                    <div class="acc-create-btn">
                        <button type="submit">Create</button>
                    </div>
                </div>
            </div>
        </form>


        
         <div class="payment-list-box">

                        <div class="payment-title">

                            <div class="payment-title-name">Acc Name</div>
                            <div class="payment-title-number">Acc Number</div>
                            <div class="payment-title-type">Acc Type</div>
                        </div>
                        <?php if($payment_count != null): ?>
                            <?php $__currentLoopData = $payment_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="payment-data">
                                    <div class="payment-data-name"><?php echo e($item->acc_name); ?></div>
                                    <div class="payment-data-number"><?php echo e($item->acc_number); ?></div>
                                    <div class="payment-data-type"><?php echo e($item->acc_type); ?></div>

                                    <div class="payment-icons">
                                    <a href="<?php echo e(route('admin#payList#edit', $item->id )); ?>"><i class='bx bx-message-square-edit' style='color:#ffffff; font-size: 20px;'  ></i></a>
                                    <button type="button" onclick="deletePayment(<?php echo e($item->id); ?>)"><i class='bx bxs-trash-alt' style='color:#ff0000; font-size: 20px;'  ></i></button>
                            </div>
                        </div> 
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>

                             <div class="product">
                            <h3 style="width: 100%; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 400; color: gray;">There is no Category Here!</h3>
                            </div>
                       
                        <?php endif; ?>
                        
                        </div>
                <!-- End List -->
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

            setTimeout(() =>{
                window.location.href = '/admin/payment/list'; // absolute path
            },1300)
    </script>
<?php $__env->stopSection(); ?>
<?php endif; ?>



<?php $__env->startSection('script'); ?>
<script>
    function deletePayment(id){
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
            }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                title: "Deleted!",
                text: "Your file has been deleted.",
                icon: "success",
                });

                // delete function loading process
                setTimeout(() => {
                  window.location.href = '/admin/payment/delete/' + id; // delete process (absolute path)
                }, 2100);
            }
            });
        
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin_view/layout/master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\POS_FDC25\resources\views/admin_view/payment/list.blade.php ENDPATH**/ ?>