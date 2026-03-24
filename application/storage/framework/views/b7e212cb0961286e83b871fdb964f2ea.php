<?php $__env->startSection('content'); ?>
    <section class="login-section position-relative">
        <div class="row mx-0 justify-content-center">
            <div class="col-xxl-6 col-xl-7 col-lg-6 col-md-8 px-0">
                <div class="login-left--section d-flex justify-content-center align-items-center">
                    <div class="row justify-content-center w--100">
                        <div class="col-xxl-8 col-xl-8">
                            <div class="form--wrap base--card">
                                <form action="<?php echo e(route('user.password.email')); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <div class="row gy-3">
                                        <div class="col-sm-12 mb-3">
                                            <div class="form-group">
                                                <label for="email" class="form--label text--white"><?php echo app('translator')->get('Email or Username'); ?></label>
                                                <input type="text" class="form--control" id="email"
                                                    placeholder="<?php echo app('translator')->get('Email Address'); ?>" name="value"
                                                    value="<?php echo e(old('value')); ?>" required autofocus="off">
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <button type="submit"
                                                class="btn btn--base btn--lg w-100"><?php echo app('translator')->get('Forgot Password'); ?></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($activeTemplate . 'layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/presets/default/user/auth/passwords/email.blade.php ENDPATH**/ ?>