<?php $__env->startSection('content'); ?>
    <div class="login_area">
        <div class="login">
            <div class="login--logo">
                <img src="<?php echo e(siteFavicon( $general->active_template == 'default' ? true : false)); ?>" alt="<?php echo app('translator')->get('image'); ?>">
            </div>
            <div class="login__header">
                <h2><?php echo e(__($pageTitle)); ?></h2>
                <p><?php echo e(__($general->site_name)); ?> <?php echo app('translator')->get('Dashboard'); ?></p>
            </div>
            <div class="login__body w-100">
                <form action="<?php echo e(route('admin.login')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="field mb-3">
                        <label><?php echo app('translator')->get('Username'); ?></label>
                        <div class="position-relative">
                            <input type="text" name="username" placeholder="<?php echo app('translator')->get('Username'); ?>">
                        </div>
                    </div>
                    <div class="field">
                        <label><?php echo app('translator')->get('Password'); ?></label>
                        <div class="position-relative">
                            <input type="password" name="password" placeholder="<?php echo app('translator')->get('Password'); ?>">
                        </div>
                    </div>
                    <div class="login__footer">
                        <div class="field_remember">
                            <div class="remember_wrapper form--check flex-nowrap">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label" class="remember" for="remember"><?php echo app('translator')->get('Remember'); ?></label>
                            </div>
                        </div>
                        <div class="field_foget">
                            <a href="<?php echo e(route('admin.password.reset')); ?>"><?php echo app('translator')->get('Forgot password?'); ?></a>
                        </div>
                    </div>
                    <?php if (isset($component)) { $__componentOriginalff0a9fdc5428085522b49c68070c11d6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalff0a9fdc5428085522b49c68070c11d6 = $attributes; } ?>
<?php $component = App\View\Components\Captcha::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('captcha'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Captcha::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalff0a9fdc5428085522b49c68070c11d6)): ?>
<?php $attributes = $__attributesOriginalff0a9fdc5428085522b49c68070c11d6; ?>
<?php unset($__attributesOriginalff0a9fdc5428085522b49c68070c11d6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalff0a9fdc5428085522b49c68070c11d6)): ?>
<?php $component = $__componentOriginalff0a9fdc5428085522b49c68070c11d6; ?>
<?php unset($__componentOriginalff0a9fdc5428085522b49c68070c11d6); ?>
<?php endif; ?>
                    <div class="field">
                        <button type="submit" class="sign-in"><?php echo app('translator')->get('Sign in'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('style'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/admin/css/auth.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        (function($) {
            'use strict';


        })(jQuery)
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/admin/auth/login.blade.php ENDPATH**/ ?>