

<?php $__env->startSection('content'); ?>
<div class="main-content">
    <h2 style="display: flex; gap: 10px;">Contact From User <span style="color: aquamarine">(<?php echo e(count($contact_user)); ?>) Message</span></h2>
    <div class="contact-page">
        <div class="contact-table">
            <div class="contact-header">
                <div class="contact-user-name">Name</div>
                <div class="contact-user-email">Email</div>
                <div class="contact-user-title">Title</div>
                <div class="contact-user-text">Message</div>
                <div class="contact-user-date">Date</div>
            </div>

           <?php $__currentLoopData = $contact_user; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="contact-data">
                <div class="contact-user-name"><?php echo e($item->user_name); ?></div>
                <div class="contact-user-email"><?php echo e($item->user_email); ?></div>
                <div class="contact-user-title"><?php echo e($item->title); ?></div>
                <div class="contact-user-text"><?php echo e(Str::words($item->message, 3, '...')); ?></div>
                <div class="contact-user-date"><?php echo e($item->created_at->format('d-F-Y')); ?></div>

                <div class="dele-read-icon">
                    <a href="<?php echo e(route('admin#userMessage', $item->id)); ?>"><i class='bx bxs-message-square-detail' style="font-size: 17px"></i></a>
                    <button type="button" onclick="deleteContact(<?php echo e($item->id); ?>)"><i class='bx bxs-trash-alt' style="font-size: 17px; color:red" ></i></button>
                </div>
            </div>
           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
        </div>
    </div>
    </div>
    
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script>
        function deleteContact(id) {
            Swal.fire({
                title: "Are you sure?",
                text: "Delete to Contact From User",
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
                        window.location.href = '/admin/deleteMessage/' + id; // delete process (absolute path)
                    }, 2100);
                }
            });

        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin_view/layout/master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\POS_FDC25\resources\views/admin_view/contactUser/contact.blade.php ENDPATH**/ ?>