<div class="row gy-3 align-items-center justify-content-between">
    <div class="col-xl-6 ">
        <div class="content--wrap">
            <h6 class="page-title parent"><?php echo app('translator')->get('Dashboard'); ?></h6>
            <?php if(!Route::is('admin.dashboard')): ?> <i class="fa-solid fa-chevron-right"></i> <h6 class="page-title"><?php echo e(__($pageTitle)); ?></h6> <?php endif; ?>
        </div>
    </div>

    <div class="col-xl-6  text-sm-end right-part">
        <?php echo $__env->yieldPushContent('breadcrumb-plugins'); ?>
    </div>
</div>
<?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/admin/components/breadcrumb.blade.php ENDPATH**/ ?>