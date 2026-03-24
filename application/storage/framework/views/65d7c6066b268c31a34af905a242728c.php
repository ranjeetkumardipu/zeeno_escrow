

<?php $__env->startSection('content'); ?>
<div class="body-overlay"></div>

<!-- page-wrapper start -->
<div class="page-wrapper default-version">
    <?php echo $__env->make('admin.components.sidenav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="">
        <?php echo $__env->make('admin.components.topnav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="breadcrumb-wrapper">
            <?php echo $__env->make('admin.components.breadcrumb', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>

    <div class="body-wrapper">
        <div class="bodywrapper__inner">


            <?php echo $__env->yieldContent('panel'); ?>


        </div><!-- bodywrapper__inner end -->
    </div><!-- body-wrapper end -->
</div>



<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/admin/layouts/app.blade.php ENDPATH**/ ?>