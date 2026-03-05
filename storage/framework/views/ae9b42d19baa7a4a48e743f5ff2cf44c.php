

<?php $__env->startSection('content'); ?>
    <div class="main-content">
        <div class="product-list-container">
        <div class="product-list-menu">
            <div class="product-count">
                <button>Product Count ( <span style="color: gold"><?php echo e(count($product_data)); ?></span> )</button>
                <a href="<?php echo e(route('admin#productList',['stockList'=>'allProduct'])); ?>">All Product</a>
                <a href="<?php echo e(route('admin#productList',['stockList'=>'lowAmount'])); ?>">Low Amount Product List</a>
            </div>

            <div class="search-key">
                <form action="<?php echo e(route('admin#productList',['stockList'=>'allProduct'])); ?>" method="get">
                    <input type="text" name="searchKey" value="<?php echo e(request('searchKey')); ?>" placeholder="Enter Search Key..." style="color: #ffffff">
                    <button type="submit"><i class='bx bx-search-alt-2' style='color:#ffffff; font-size: 20px;' ></i></button>
                </form>
            </div>
        </div>


        <div class="product-list-box">
            <div class="product-title-list">
                <div class="title-img"><span>Img</span></div>
                <div class="title-name">Name</div>
                <div class="title-price">Price</div>
                <div class="title-stock">Stock</div>
                <div class="title-category">Category</div>
            </div>


            <?php if($product != null): ?>
                <?php $__currentLoopData = $product_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="product-data-list">
                <div class="data-img">
                    <img src="<?php echo e(asset($item->image == null ? 'defult-img/defaultimg.png' : 'productImg/' . $item->image)); ?>" alt="">
                </div>
                <div class="data-name"><?php echo e($item->name); ?></div>
                <div class="data-price" style="display: flex; gap: 10px;"><?php echo e($item->price); ?> <span style="color: #000;">$</span></div>
                <div class="data-stock">
                    <button type="button" >
                        <?php echo e($item->stock); ?>


                        <?php if($item->stock == 0): ?>
                        <div class="low-amt-mess">
                        <span style="background: red; color: #000;">Out of Stock</span>
                        </div>
                        <?php elseif($item->stock <= 5): ?>
                        <div class="low-amt-mess">
                        <span>Low Amount Product</span>
                        </div>
                    <?php endif; ?>
                    </button>
                    
                    
                    
                </div>
                <div class="data-category"><?php echo e($item->category_name); ?></div>

                <div class="edit-btns">
                    <a href="<?php echo e(route('admin#productDetail', $item->id)); ?>"><i class='bx bxs-message-square-detail' style='color:#ffffff'  ></i></a>
                    <a href="<?php echo e(route('admin#productEdit', $item->id)); ?>"><i class='bx bx-message-square-edit' style='color:gray; font-size: 20px;'  ></i></a>
                    <button type="button" onclick="deleteProduct(<?php echo e($item->id); ?>)"><i class='bx  bx-trash' style='color:red; font-size: 20px;'></i> </button>
                </div>
            </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                
                <?php else: ?>
                   <div class="product-data-list" style="display: flex; align-items: center; justify-content: center; font-size: 25px; color: gray;">
                There is No Data
                </div>
            <?php endif; ?>
            

            
        </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('script'); ?>
<script>
    var stockList = '<?php echo e($stockList); ?>';
    function deleteProduct(id){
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
                  window.location.href = "<?php echo e(route('admin#productList',['stockList'=>'allProduct'])); ?>"; // delete process (absolute path)
                }, 2100);
            }
            });
        
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin_view/layout/master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\POS_FDC25\resources\views/admin_view/product/list.blade.php ENDPATH**/ ?>