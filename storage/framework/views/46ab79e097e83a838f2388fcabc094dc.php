

<?php $__env->startSection('content'); ?>
        <div class="main-content">
        
        
        <div class="create_category_search">
        <h2>Categories Create & List Page</h2>
        <div class="search-box">
            <form action="<?php echo e(route('admin#categoryList')); ?>" method="get">
                <input type="text" name="search" placeholder="Search..." value="<?php echo e(request('search')); ?>">
                <button type="submit"><i class='bx bx-search' style="color: white; font-size: 20px;"></i></button>
            </form>
        </div>
        </div>

        
        <form action="<?php echo e(route('admin#categoryList#create')); ?>" method="post">
            <?php echo csrf_field(); ?>
            <div class="create_list">
                <div class="create-box">
                    <div class="create_categories">
                    <input type="text" name="category_name" placeholder="Enter your Product..." value="<?php echo e(old('category_name')); ?>">
                    <?php $__errorArgs = ['category_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span style="color: red; text-align: center; background: transparent; width: 100%;"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <button type="submit">Create</button>
                </div>
            </form>

                <!-- Start List  -->
                    <div class="list-box">

                        <div class="title">

                            <div class="title-id"><span>ID</span></div>
                            <div class="title-name-user">Name</div>
                            <div class="title-date">Date</div>
                        </div>

                        
                        <?php if($categories_count != null): ?>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           <div class="product">
                            <div class="product-data-id"><span><?php echo e($item->id); ?></span></div>
                            <div class="product-data-name"><?php echo e($item->name); ?></div>
                            <div class="product-data-date"><?php echo e($item->created_at->format('d-m-Y')); ?></div>

                            <div class="icons">
                            <a href="<?php echo e(route('admin#categoryList#edit', $item->id)); ?>"><i class='bx bx-message-square-edit' style='color:#ffffff; font-size: 26px;'  ></i></a>
                            <button type="button" onclick="deleteCategory(<?php echo e($item->id); ?>)"><i class='bx bxs-trash-alt' style='color:#ff0000; font-size: 26px;'  ></i></button>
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
    </div>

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
                window.location.href = '/admin/category/list'; // absolute path
            },1300)
    </script>
<?php $__env->stopSection(); ?>
<?php endif; ?>


<?php $__env->startSection('script'); ?>
<script>
    function deleteCategory(id){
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
                  window.location.href = '/admin/category/delete/' + id; // delete process (absolute path)
                }, 2100);
            }
            });
        
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin_view/layout/master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\POS_FDC25\resources\views/admin_view/category/list.blade.php ENDPATH**/ ?>