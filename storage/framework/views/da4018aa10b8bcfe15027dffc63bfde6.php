

<?php $__env->startSection('content'); ?>
    <div class="left-to-home"
        style="position: absolute; height: 150px; width: 200px; display: flex; align-items: end; justify-content: center;">
        <a href="<?php echo e(route('user#productList', $product_detail->id)); ?>"><i class='bx bx-left-arrow-alt'
                style='color:#ffffff; font-size: 50px;'></i></a>
    </div>


    <!-- content -->

    
    <div class="detail" style="display: flex; flex-direction: column; gap: 30px;">
        <div class="detail-box">
            <div class="cart-detail">
                <form action="<?php echo e(route('user#addToCart')); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="userId" value="<?php echo e(auth()->user()->id); ?>">
                    <input type="hidden" name="productId" value="<?php echo e($product_detail->id); ?>">
                    <input type="hidden" name="qty" id="qty" value="1"
                        style=" width: 20px; color: #ffffff; font-size:18px; margin:0 10px; background: transparent; border: none;">

                    <button type="submit" style="background: transparent; border: none; cursor: pointer;"><i
                            class='bx bxs-shopping-bags' style='color:#ffffff; font-size: 25px;'></i></button>

                </form>
            </div>
            <div class="detail-mini">
            </div>
            <div class="detail-img">
                <img src="<?php echo e(asset('productImg/' . $product_detail->image)); ?>" alt="">
            </div>

            <div class="detail-mini-2" style="width: 100%;">
                <h1><?php echo e($product_detail->category_name); ?> <span style="font-size: 16px"><?php echo e($avgRating); ?> <i
                            class='bx bxs-star' style="color: gold"></i></span> <span style="font-size: 16px;"><?php echo e($viewer); ?>  <span><svg
                            xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            viewBox="0 0 24 24">
                            <!--Boxicons v3.0.8 https://boxicons.com | License  https://docs.boxicons.com/free-->
                            <path
                                d="M12 5c-7.63 0-9.93 6.62-9.95 6.68-.07.21-.07.43 0 .63.02.07 2.32 6.68 9.95 6.68s9.93-6.62 9.95-6.68c.07-.21.07-.43 0-.63C21.93 11.61 19.63 5 12 5m0 12c-5.35 0-7.42-3.84-7.93-5 .5-1.16 2.58-5 7.93-5s7.42 3.85 7.93 5c-.5 1.16-2.58 5-7.93 5">
                            </path>
                            <path
                                d="M13.5 12c-.83 0-1.5-.67-1.5-1.5 0-.6.36-1.12.87-1.35-.28-.09-.56-.15-.87-.15-1.64 0-3 1.36-3 3s1.36 3 3 3 3-1.36 3-3c0-.3-.06-.59-.15-.87-.24.51-.75.87-1.35.87">
                            </path>
                        </svg></span></span></h1>
                <h3 style="color: gray; display: flex; gap: 20px;">Model: <span
                        style="color: #ffffff"><?php echo e($product_detail->name); ?></span></h3>
                <h3 style="color: gray; display: flex; gap: 20px;">Price: <span style="color: #ffffff"><i
                            class='bx bx-dollar' style='color:#ffffff'></i><?php echo e($product_detail->price); ?></span></h3>
                <h3 style="color: gray; display: flex; gap: 20px;">Detail: <span
                        style="color: #ffffff; font-size: 18px;"><?php echo e($product_detail->description); ?></span></h3>
                <h3 style="color: gray; display: flex; gap: 20px;">Stock: <span
                        style="color: #ffffff"><?php echo e($product_detail->stock); ?></span></h3>
                <div class="btn-btn">
                    <button type="button" onclick="openRating()"><i
                            class='bx bxs-star'style='color:gold'></i>Rating</a></button>
                </div>
            </div>




        </div>
    </div>


    
    <div class="user-product-comment" style="width: 70%;">
        <h2>Comments</h2>
        <div class="leave-comment">
            <form action="<?php echo e(route('user#product#comment')); ?>" method="post">
                <?php echo csrf_field(); ?>
                <div class="leave-comment-box">
                    <input type="hidden" name="userId" value="<?php echo e(auth()->user()->id); ?>">
                    <input type="hidden" name="productId" value="<?php echo e($product_detail->id); ?>">
                    <textarea name="comment" placeholder="Leave Comment"><?php echo e(old('comment')); ?></textarea>
                    <?php $__errorArgs = ['comment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span style="color: red"> <?php echo e($message); ?></span> <?php echo e($message); ?>

                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <button type="submit">Post</button>
                </div>
            </form>

        </div>

        <?php $__currentLoopData = $commentUser; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="user-comment-real-box" style="border-bottom: 2px solid gray">
                <div class="user-comment-img">
                    <img src="<?php echo e($item->profile == null
                        ? asset('defult-img/profile.avif')
                        : (in_array($item->provider, ['github', 'google'])
                            ? $item->profile
                            : asset('user_profileImg/' . $item->profile))); ?>"
                        alt="" />
                </div>

                <div class="user-comment-data">
                    <div class="user-comment-name"><?php echo e($item->name); ?></div>
                    <div class="user-comment" style="color: #ffffff;"><?php echo e($item->comment); ?></div>
                    <div class="user-created_at">
                        <?php echo e($item->created_at->format('d-m-Y')); ?>

                        <?php if(auth()->user()->id == $item->user_id): ?>
                            <button type="button" onclick="deleteComment(<?php echo e($item->id); ?>)" style="cursor: pointer;"><i
                                    class='bx bx-trash' style='color: gray; font-size: 20px;'></i> </button>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>

    

    <div class="overlay" id="ratingModal" style="display: none; z-index: 1000;">
        <div class="rating-box">
            <div class="close-rating-btn">
                <button class="later" onclick="closeRating()"><i class='bx bx-x'
                        style="color: gray; font-size: 35px;"></i></button>
            </div>

            <div class="logo-img-rating">
                <img src="<?php echo e(asset('user_template/img/logo.png')); ?>" alt="" style="width: 30px;">
                <span>Watch Premium</span>

            </div>
            <p style="color: #fff;">How satisfied are you with the watch?</p>

            <form method="post" action="<?php echo e(route('user#rating')); ?>">
                <?php echo csrf_field(); ?>

                <input type="hidden" name="userId" value="<?php echo e(auth()->user()->id); ?>">
                <input type="hidden" name="productId" value="<?php echo e($product_detail->id); ?>">
                <div class="rating">

                    <?php for($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" id="star<?php echo e($i); ?>" name="rating" value="<?php echo e($i); ?>"
                            <?php echo e($rating == $i ? 'checked' : ''); ?> />
                        <label for="star<?php echo e($i); ?>">★</label>
                    <?php endfor; ?>


                </div>

                <button type="submit" class="rating-btn-box">Submit Rating</button>
            </form>


        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php if(Session::has('ratingSuccess')): ?>
    <?php $__env->startSection('script'); ?>
        <script>
            Swal.fire({
                position: "center",
                icon: "success",
                title: "<?php echo e(session('ratingSuccess')); ?>",
                showConfirmButton: false,
                timer: 1300
            });
        </script>
    <?php $__env->stopSection(); ?>
<?php endif; ?>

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
                window.location.href = '/user/cart/list/'; // delete process (absolute path)
            }, 2100);
        </script>
    <?php $__env->stopSection(); ?>
<?php endif; ?>


<?php $__env->startSection('script'); ?>
    <script>
        function deleteComment(id) {
            Swal.fire({
                title: "Are you sure?",
                text: "You want to delete this comment!",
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
                        window.location.href = '/user/delete/' + id; // delete process (absolute path)
                    }, 2100);
                }
            });

        }
    </script>
<?php $__env->stopSection(); ?>






<?php echo $__env->make('user_view/layout/master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\POS_FDC25\resources\views/user_view/dashboard/detail.blade.php ENDPATH**/ ?>