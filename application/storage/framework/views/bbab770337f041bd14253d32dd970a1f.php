<?php $__env->startSection('content'); ?>

<section class="account py-60">
    <div class="account-inner">
        <div class="container">
            <div class="d-flex justify-content-center">
                <div class="verification-code-wrapper">
                    <div class="verification-area">
                        <h5 class="pb-3 text-center border-bottom"><?php echo app('translator')->get('2FA Verification'); ?></h5>
                        <form action="<?php echo e(route('user.go2fa.verify')); ?>" method="POST" class="submit-form">
                            <?php echo csrf_field(); ?>

                            <?php echo $__env->make($activeTemplate.'partials.verification_code', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                            <div class="form--group">
                                <button type="submit" class="btn btn--base w-100"><?php echo app('translator')->get('Save'); ?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('style'); ?>
    <style>
        .verification-code-wrapper {
            border-radius: 26px;
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid hsl(var(--base) / 0.2);
        }

        .verification-code span {
            background: hsl(var(--dark)/0.7) !important;
            border: none;
        }

        .verification-code input{
            color: hsl(var(--black)) !important;
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>
<script>
    (function ($) {
        "use strict";
        $('#code').on('input change', function () {
            var xx = document.getElementById('code').value;

            $(this).val(function (index, value) {
                value = value.substr(0, 7);
                return value.replace(/\W/gi, '').replace(/(.{3})/g, '$1 ');
            });

        });
    })(jQuery)
</script>
<?php $__env->stopPush(); ?>





<?php echo $__env->make($activeTemplate .'layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/presets/default/user/auth/authorization/2fa.blade.php ENDPATH**/ ?>