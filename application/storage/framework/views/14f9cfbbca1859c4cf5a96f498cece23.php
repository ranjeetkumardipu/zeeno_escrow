<?php $__env->startSection('panel'); ?>
    <div class="row gy-4">
        <div class="col-xxl-3 col-xl-3 col-lg-12">
            <?php echo $__env->make('admin.components.navigate_sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

        <div class="col-xxl-9 col-xl-9 col-lg-12">

            <div class="row">
                <div class="col">
                    <ul class="nav nav-tabs">
                        <li class="nav-item">
                            <a class="nav-link active" href="<?php echo e(route('admin.setting.notification.templates')); ?>"><?php echo app('translator')->get('All Templates'); ?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link " href="<?php echo e(route('admin.setting.notification.global')); ?>"><?php echo app('translator')->get('Global Template'); ?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('admin.setting.notification.email')); ?>"><?php echo app('translator')->get('Email Config'); ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('admin.setting.notification.sms')); ?>"><?php echo app('translator')->get('SMS Config'); ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="table-responsive--sm table-responsive">
                <table class="table table--light style--two custom-data-table">
                    <thead>
                        <tr>
                            <th><?php echo app('translator')->get('Name'); ?></th>
                            <th><?php echo app('translator')->get('Subject'); ?></th>
                            <th><?php echo app('translator')->get('Action'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $templates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $template): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e(__($template->name)); ?></td>
                                <td><?php echo e(__($template->subj)); ?></td>
                                <td>
                                    <a title="<?php echo app('translator')->get('Edit'); ?>"
                                        href="<?php echo e(route('admin.setting.notification.template.edit', $template->id)); ?>"
                                        class="btn btn-sm editGatewayBtn">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td class="text-muted text-center" colspan="100%"><?php echo e(__($emptyMessage)); ?></td>
                            </tr>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/admin/notification/templates.blade.php ENDPATH**/ ?>