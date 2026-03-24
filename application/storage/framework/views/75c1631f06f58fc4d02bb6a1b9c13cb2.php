<?php $__env->startSection('panel'); ?>
    <div class="row gy-4">

        <div class="col-xxl-3 col-xl-3 col-lg-12">
            <?php echo $__env->make('admin.components.navigate_sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

        <div class="col-xxl-9 col-xl-9 col-lg-12 mb-30">
            <div class="row">
                <div class="col">
                    <ul class="nav nav-tabs">
                        <li class="nav-item">
                            <a class="nav-link"
                                href="<?php echo e(route('admin.setting.notification.templates')); ?>"><?php echo app('translator')->get('All Templates'); ?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link"
                                href="<?php echo e(route('admin.setting.notification.global')); ?>"><?php echo app('translator')->get('Global Template'); ?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active"
                                href="<?php echo e(route('admin.setting.notification.email')); ?>"><?php echo app('translator')->get('Email Config'); ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('admin.setting.notification.sms')); ?>"><?php echo app('translator')->get('SMS Config'); ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>


            <div class="row">
                <div class="col-md-12">
                    <div class="card p-16 br--solid radius--base bg--white">
                        <form action="" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="mb-4"><?php echo app('translator')->get('Email Send Method'); ?></label>
                                        <select name="email_method" class="form-control form-select">
                                            <option value="php" <?php if($general->mail_config->name == 'php'): ?> selected <?php endif; ?>>
                                                <?php echo app('translator')->get('PHP Mail'); ?></option>
                                            <option value="smtp" <?php if($general->mail_config->name == 'smtp'): ?> selected <?php endif; ?>>
                                                <?php echo app('translator')->get('SMTP'); ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="mb-4"><?php echo app('translator')->get('Send Email As'); ?></label>
                                        <input class="form-control" placeholder="notify@example.com">
                                    </div>
                                </div>
                            </div>



                            <div class="row mt-4 d-none configForm" id="smtp">
                                <div class="col-md-12">
                                    <h6 class="mb-4"><?php echo app('translator')->get('SMTP Configuration'); ?></h6>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="fw--500"><?php echo app('translator')->get('Host'); ?> </label>
                                        <input type="text" class="form-control" placeholder="e.g. <?php echo app('translator')->get('smtp.googlemail.com'); ?>"
                                            name="host" value="<?php echo e($general->mail_config->host ?? ''); ?>" />
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="fw--500"><?php echo app('translator')->get('Port'); ?> </label>
                                        <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Available port'); ?>"
                                            name="port" value="<?php echo e($general->mail_config->port ?? ''); ?>" />
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="fw--500"><?php echo app('translator')->get('Encryption'); ?></label>
                                        <select class="form-control form-select" name="enc">
                                            <option value="ssl" <?php echo e(isset($general->mail_config->enc) && $general?->mail_config?->enc == 'ssl' ? 'selected' : ''); ?>><?php echo app('translator')->get('SSL'); ?></option>
                                            <option value="tls" <?php echo e(isset($general->mail_config->enc) && $general?->mail_config?->enc == 'tls' ? 'selected' : ''); ?>><?php echo app('translator')->get('TLS'); ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="fw--500"><?php echo app('translator')->get('Username'); ?> </label>
                                        <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Normally your email'); ?> address"
                                            name="username" value="<?php echo e($general->mail_config->username ?? ''); ?>" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="fw--500"><?php echo app('translator')->get('Password'); ?> </label>
                                        <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Normally your email password'); ?>"
                                            name="password" value="<?php echo e($general->mail_config->password ?? ''); ?>" />
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn--primary"><?php echo app('translator')->get('Save'); ?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    
    <div id="testMailModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo app('translator')->get('Send Test Email'); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <form action="<?php echo e(route('admin.setting.notification.email.test')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label><?php echo app('translator')->get('Sent to'); ?> </label>
                                    <input type="text" name="email" class="form-control"
                                        placeholder="<?php echo app('translator')->get('Email Address'); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary"><?php echo app('translator')->get('Send'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('breadcrumb-plugins'); ?>
    <button type="button" data-bs-target="#testMailModal" data-bs-toggle="modal" class="btn btn-sm btn--primary"><?php echo app('translator')->get('Test Mail'); ?></button>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        (function($) {
            "use strict";

            var method = '<?php echo e($general->mail_config->name); ?>';
            emailMethod(method);
            $('select[name=email_method]').on('change', function() {
                var method = $(this).val();
                emailMethod(method);
            });

            function emailMethod(method) {
                $('.configForm').addClass('d-none');
                if (method != 'php') {
                    $(`#${method}`).removeClass('d-none');
                }
            }

        })(jQuery);
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/admin/notification/email_setting.blade.php ENDPATH**/ ?>