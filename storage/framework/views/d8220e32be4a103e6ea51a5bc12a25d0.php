

<?php $__env->startSection('content'); ?>
        <div class="main-content">
        <h2>Products Create Page</h2>
        <div class="product-form">
            
            <form action="<?php echo e(route('admin#productList#create')); ?>" method="post" enctype="multipart/form-data"> 
                <?php echo csrf_field(); ?>
                <div class="product-box">
                    <div class="file">
                        <div class="preview-img">
                        <img src="<?php echo e(asset('defult-img/defaultimg.png')); ?>" alt="" id="preview" style="width: 150px; border: 1px solid #ccc;" accept="image/*">
                        </div>
                        <div class="file-input-error">
                        <input type="file" name="img"  onchange="previewImg(event)">
                        <?php $__errorArgs = ['img'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span style="color: red; text-align: start; background: transparent; width: 100%;"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <div class="select-box">
                    <div class="name">
                        <input type="text" name="model_name" placeholder="Enter Name Of Model" value="<?php echo e(old('model_name')); ?>">
                        <?php $__errorArgs = ['model_name'];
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
                        <div class="category">
                        <select name="categories_id">
                            <option value="">Choose Category</option>
                            <?php $__currentLoopData = $category_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($item->id); ?>"  <?php if($item->id == old('categories_id')): ?> selected <?php endif; ?>><?php echo e($item->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['categories_id'];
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
                    
                    </div>
                    <div class="price">
                        <div class="price-error">
                        <input type="text" name="price" placeholder="Enter Price of Product" value="<?php echo e(old('price')); ?>">
                        <?php $__errorArgs = ['price'];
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
                        <div class="stock-error">
                        <input type="number" name="stock" placeholder="Enter Stock of Product" value="<?php echo e(old('stock')); ?>">
                        <?php $__errorArgs = ['stock'];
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
                    </div>

                    <div class="description">
                        <textarea name="description" cols="30" rows="10" placeholder="Enter Description of Product" value="<?php echo e(old('description')); ?>"></textarea>
                        <?php $__errorArgs = ['description'];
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

                    <div class="create-product">
                        <button type="submit">Create</button>
                    </div>
                </div>
            </form>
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
                // Redirect to product list (use the route helper for correct URL)
                window.location.href = "<?php echo e(route('admin#productList', ['stockList' => 'allProduct'])); ?>"; // absolute path
            },1300)
    </script>
<?php $__env->stopSection(); ?>
<?php endif; ?>
<?php echo $__env->make('admin_view/layout/master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\POS_FDC25\resources\views/admin_view/product/create.blade.php ENDPATH**/ ?>