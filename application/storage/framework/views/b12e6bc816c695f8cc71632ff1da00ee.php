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
                            <a class="nav-link" href="<?php echo e(route('admin.setting.notification.email')); ?>"><?php echo app('translator')->get('Email Config'); ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active"
                                href="<?php echo e(route('admin.setting.notification.sms')); ?>"><?php echo app('translator')->get('SMS Config'); ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>


            <div class="col-md-12">
                <div class="card p-16 br--solid radius--base bg--white">
                    <form action="" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="form-group">
                            <label><?php echo app('translator')->get('Sms Send Method'); ?></label>
                            <select name="sms_method" class="form-control form-select">
                                <option value="nexmo" <?php if(isset($general->sms_config?->name) && $general->sms_config?->name == 'nexmo'): ?> selected <?php endif; ?>>
                                    <?php echo app('translator')->get('Nexmo'); ?></option>
                                <option value="twilio" <?php if(isset($general->sms_config?->name) && $general->sms_config?->name == 'twilio'): ?> selected <?php endif; ?>>
                                    <?php echo app('translator')->get('Twilio'); ?></option>
                                <option value="custom" <?php if(isset($general->sms_config?->name) && $general->sms_config?->name == 'custom'): ?> selected <?php endif; ?>>
                                    <?php echo app('translator')->get('Custom API'); ?></option>
                            </select>
                        </div>

                        <div class="row mt-4 d-none configForm" id="clickatell">
                            <div class="col-md-12">
                                <h6 class="mb-2"><?php echo app('translator')->get('Clickatell Configuration'); ?></h6>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="fw--500"><?php echo app('translator')->get('API Key'); ?> </label>
                                    <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('API Key'); ?>"
                                        name="clickatell_api_key"
                                        value="<?php echo e($general->sms_config?->clickatell?->api_key ?? ''); ?>" />
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4 d-none configForm" id="nexmo">
                            <div class="col-md-12">
                                <h6 class="mb-4 fw--500"><?php echo app('translator')->get('Nexmo Configuration'); ?></h6>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class=""><?php echo app('translator')->get('API Key'); ?> </label>
                                    <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('API Key'); ?>" name="nexmo_api_key" value="<?php echo e($general->sms_config?->nexmo?->api_key ?? ''); ?>" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class=""><?php echo app('translator')->get('API Secret'); ?> </label>
                                    <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('API Secret'); ?>" name="nexmo_api_secret" value="<?php echo e($general->sms_config?->nexmo?->api_secret ?? ''); ?>" />
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4 d-none configForm" id="twilio">
                            <div class="col-md-12">
                                <h6 class="mb-4 fw--500"><?php echo app('translator')->get('Twilio Configuration'); ?></h6>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class=""><?php echo app('translator')->get('Account SID'); ?> </label>
                                    <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Account SID'); ?>" name="account_sid" value="<?php echo e($general->sms_config?->twilio?->account_sid ?? ''); ?>" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class=""><?php echo app('translator')->get('Auth Token'); ?> </label>
                                    <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('Auth Token'); ?>" name="auth_token" value="<?php echo e($general->sms_config?->twilio?->auth_token ?? ''); ?>" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class=""><?php echo app('translator')->get('From Number'); ?> </label>
                                    <input type="text" class="form-control" placeholder="<?php echo app('translator')->get('From Number'); ?>" name="from" value="<?php echo e($general->sms_config?->twilio?->from ?? ''); ?>" />
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4 d-none configForm" id="custom">
                            <div class="col-md-12">
                                <h6 class="mb-4 fw--500"><?php echo app('translator')->get('Custom API'); ?></h6>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class=""><?php echo app('translator')->get('API URL'); ?> </label>
                                    <div class="input-group">
                                        <span class="input-group-text api--methods">
                                            <select name="custom_api_method" class="method-select form-control form-select">
                                                <option value="get"><?php echo app('translator')->get('GET'); ?></option>
                                                <option value="post"><?php echo app('translator')->get('POST'); ?></option>
                                            </select>
                                        </span>
                                        <input type="text" class="form-control" name="custom_api_url" value="<?php echo e($general->sms_config?->custom->url ?? ''); ?>" placeholder="<?php echo app('translator')->get('API URL'); ?>" />
                                    </div>
                                </div>
                            </div>
                            <hr class="my-4">
                            <div class="col-lg-12">
                                <div class="row">
                                    <div class="col-md-12 d-flex flex-wrap gap-3 mb-4">
                                        <h6>Short Code:</h6>
                                        <ul class="d-flex flex-wrap gap-3">
                                            <li>
                                                <span class="short-codes">{{ message }}
                                                    <span class="copy-icon"><i class="fa-regular fa-copy"></i></span>
                                                </span>
                                            </li>

                                            <li>
                                                <span class="short-codes">{{ number }}
                                                    <span class="copy-icon"><i class="fa-regular fa-copy"></i></span>
                                                </span>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="card mb-3 dyna-card">
                                            <div class="card-header d-flex justify-content-between">
                                                <h5 class=""><?php echo app('translator')->get('Headers'); ?></h5>
                                                <button type="button"
                                                    class="btn btn--primary btn-sm float-right addHeader"><i class="fa-solid fa-plus"></i> <?php echo app('translator')->get('Add'); ?> </button>
                                            </div>
                                            <div class="card-body">
                                                <div class="headerFields">
                                                    <?php for($i = 0; $i < count($general->sms_config->custom->headers->name); $i++): ?>
                                                        <div class="row gy-4 mt-3">
                                                            <div class="col-md-5">
                                                                <input type="text" name="custom_header_name[]"
                                                                    class="form-control"
                                                                    value="<?php echo e($general->sms_config?->custom?->headers?->name[$i] ?? ''); ?>"
                                                                    placeholder="<?php echo app('translator')->get('Headers Name'); ?>">
                                                            </div>
                                                            <div class="col-md-5 col-10">
                                                                <input type="text" name="custom_header_value[]"
                                                                    class="form-control"
                                                                    value="<?php echo e($general->sms_config?->custom?->headers?->value[$i] ?? ''); ?>"
                                                                    placeholder="<?php echo app('translator')->get('Headers Value'); ?>">
                                                            </div>
                                                            <div class="col-md-2 col-2">
                                                                <button type="button"
                                                                    class="btn btn--danger removeHeader h-100"><i class="fa-solid fa-xmark"></i></button>
                                                            </div>
                                                        </div>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card mb-3 dyna-card">
                                            <div class="card-header d-flex justify-content-between">
                                                <h5 class=""><?php echo app('translator')->get('Body'); ?></h5>
                                                <button type="button" class="btn btn--primary btn-sm float-right addBody"><i class="fa-solid fa-plus"></i> <?php echo app('translator')->get('Add'); ?> </button>
                                            </div>
                                            <div class="card-body">
                                                <div class="bodyFields">
                                                    <?php for($i = 0; $i < count($general->sms_config->custom->body->name); $i++): ?>
                                                        <div class="row gy-4 mt-3">
                                                            <div class="col-md-5">
                                                                <input type="text" name="custom_body_name[]" class="form-control" value="<?php echo e($general->sms_config?->custom?->body?->name[$i] ?? ''); ?>" placeholder="<?php echo app('translator')->get('Body Name'); ?>">
                                                            </div>
                                                            <div class="col-md-5 col-10">
                                                                <input type="text" name="custom_body_value[]" value="<?php echo e($general->sms_config?->custom?->body?->value[$i] ?? ''); ?>" class="form-control" placeholder="<?php echo app('translator')->get('Body Value'); ?>">
                                                            </div>
                                                            <div class="col-md-2 col-2">
                                                                <button type="button" class="btn btn--danger btn-block removeBody h-100"><i class="fa-solid fa-xmark"></i></button>
                                                            </div>
                                                        </div>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn--primary"><?php echo app('translator')->get('Save Changes'); ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    
    <div id="testSMSModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo app('translator')->get('Test SMS Setup'); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <form action="<?php echo e(route('admin.setting.notification.sms.test')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label><?php echo app('translator')->get('Sent to'); ?> </label>
                                    <input type="text" name="mobile" class="form-control"
                                        placeholder="<?php echo app('translator')->get('Mobile'); ?>">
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
    <button type="button" data-bs-target="#testSMSModal" data-bs-toggle="modal" class="btn btn--primary btn-sm"><?php echo app('translator')->get('Test SMS'); ?></button>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('style'); ?>
    <style>
        .method-select {
            padding: 2px 7px;
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        (function($) {
            "use strict";

            var method = '<?php echo e($general->sms_config->name ?? ''); ?>';

            if (!method) {
                method = 'clickatell';
            }

            smsMethod(method);
            $('select[name=sms_method]').on('change', function() {
                var method = $(this).val();
                smsMethod(method);
            });

            function smsMethod(method) {
                $('.configForm').addClass('d-none');
                if (method != 'php') {
                    $(`#${method}`).removeClass('d-none');
                }
            }

            $('.addHeader').on('click', function() {
                var html = `
                    <div class="row mt-3">
                        <div class="col-md-5">
                            <input type="text" name="custom_header_name[]" class="form-control" placeholder="<?php echo app('translator')->get('Headers Name'); ?>">
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="custom_header_value[]" class="form-control" placeholder="<?php echo app('translator')->get('Headers Value'); ?>">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn--danger btn-block removeHeader h-100"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                    </div>
                `;
                $('.headerFields').append(html);

            })
            $(document).on('click', '.removeHeader', function() {
                $(this).closest('.row').remove();
            })

            $('.addBody').on('click', function() {
                var html = `
                    <div class="row mt-3">
                        <div class="col-md-5">
                            <input type="text" name="custom_body_name[]" class="form-control" placeholder="<?php echo app('translator')->get('Body Name'); ?>">
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="custom_body_value[]" class="form-control" placeholder="<?php echo app('translator')->get('Body Value'); ?>">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn--danger btn-block removeBody h-100"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                    </div>
                `;
                $('.bodyFields').append(html);

            })
            $(document).on('click', '.removeBody', function() {
                $(this).closest('.row').remove();
            })

            $('select[name=custom_api_method]').val('<?php echo e($general->sms_config?->custom?->method ?? ''); ?>');

        })(jQuery);
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/admin/notification/sms_setting.blade.php ENDPATH**/ ?>