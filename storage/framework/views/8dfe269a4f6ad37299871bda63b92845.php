

<?php $__env->startSection('content'); ?>
    <!-- Content -->
    <div class="main-content">
        <div class="admin-list-page">

            <div class="user-list">
                <a href="<?php echo e(route('admin#accountList',['accountType'=>'user'])); ?>">User List</a>

                <form action="<?php echo e(route('admin#accountList', ['accountType'=>'admin'])); ?>" method="get">
                    <?php echo csrf_field(); ?>
                <div class="search">
                    <input type="text" name="searchKey" value="<?php echo e(request('searchKey')); ?>" placeholder="Enter Search Key...">
                    <button type="submit"><i class='bx bx-search-alt-2' style='color:#ffffff; font-size: 20px;' ></i></button>
                </div>
                </form>
            </div>

            
            <div class="admin-list-title">
                <div class="admin-id"><span>ID</span></div>
                <div class="admin-name-list">Name</div>
                <div class="admin-email-list">Email</div>
                <div class="admin-addr-list">Address</div>
                <div class="admin-phone-list">Phone</div>
                <div class="admin-role-list">Role</div>
                <div class="admin-create-list">Create Date</div>
                <div class="admin-platform-list">Platform</div>
            </div>

            <?php if($account_count != null): ?>
                <?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="admin-data">
                <div class="admin-id-data"><span><?php echo e($item->id); ?></span></div>
                <div class="admin-name-data"><?php echo e($item->name); ?></div>
                <div class="admin-email-data"><?php echo e($item->email); ?></div>
                <div class="admin-addr-data"><?php echo e($item->address == null ? '-' : $item->address); ?></div>
                <div class="admin-phone-data"><?php echo e($item->phone == null ? '-' : $item->phone); ?></div>
                <div class="admin-role-data">
                    <?php if($item->role == 'SuperAdmin'): ?>
                        <span style="color: gold">Super Admin</span>
                    <?php elseif($item->role == 'admin'): ?>
                        <span style="color: rgb(164, 124, 20)">Admin</span>
                    <?php endif; ?>
                </div>
                <div class="admin-create-date"><?php echo e($item->created_at->format('d-F-Y')); ?></div>
                <div class="admin-platform-data" >
                    <?php echo e($item->provider); ?>

                </div>
                <div class="btn-btn">
                     <button type="button" <?php if($item->role == 'SuperAdmin'): ?> disabled <?php endif; ?> onclick="deleteAccount(<?php echo e($item->id); ?>)"><i class='bx bxs-trash-alt' style='color:#ff0000; font-size: 23px;'  ></i></button>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php else: ?> 
            <div class="admin-data" style="display: flex; align-items: center; justify-content: center; font-size: 20px; color: gray;">There is No Data!</div>
            <?php endif; ?>
            
            

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    var accountList = '<?php echo e($accountType); ?>'
    function deleteAccount(id){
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
                  window.location.href = '/admin/profile/'+ accountList +'/delete/' + id; // delete process (absolute path)
                }, 2100);
            }
            });
        
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin_view/layout/master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\POS_FDC25\resources\views/admin_view/profile/adminList.blade.php ENDPATH**/ ?>