<?php $__env->startSection('content'); ?>
    <!-- login section -->
    <section class="login-section position-relative">
        <div class="row mx-0 justify-content-center">
            <div class="col-xxl-6 col-xl-7 col-lg-6 col-md-8 px-0">
                <div class="login-left--section d-flex justify-content-center align-items-center">
                    <div class="row justify-content-center w--100">
                        <div class="col-xxl-8 col-xl-8">
                            <div class="login-box w--100">
                            
                                <div class="content mb-5">
                                    <h4 class="title mb-2"><?php echo app('translator')->get('Login Your Account'); ?></h4>
                                    <p class="text-center"><?php echo app('translator')->get('Welcome back to Escrow, sign in.'); ?></p>
                                </div>
                                <div class="form--wrap">
                                    <form action="<?php echo e(route('user.login')); ?>" method="POST" class="verify-gcaptcha">
                                        <?php echo csrf_field(); ?>
                                        <div class="mb-4 form-group">
                                            <label class="mb-2 form--label text--white"><?php echo app('translator')->get('User name'); ?></label>
                                            <input
                                                class="form--control" name="username"
                                                placeholder="<?php echo app('translator')->get('Username Or Email'); ?>">
                                        </div>
                                        <div class="mb-4">
                                            <div class="form-group">
                                                <label class="mb-2 form--label text--white"><?php echo app('translator')->get('Password'); ?></label>
                                                <div class="input--group position-relative">
                                                    <input
                                                        class="form--control"
                                                        id="password" placeholder="<?php echo app('translator')->get('Password'); ?>" type="password" name="password">
                                                    <div class="password-show-hide fas fa-eye-slash toggle-password-change text--white7"
                                                        data-target="password"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="login-meta d-flex flex-wrap justify-content-between align-items-center mb-4"
                                            data-wow-delay="0.5s">
                                            <div class="d-flex flex-nowrap align-items-center">
                                                <div class="form--check">
                                                    <input class="form-check-input" type="checkbox" name="remember"
                                                        id="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>

                                                         value="">
                                                </div>
                                                <div class="condition-text">
                                                    <label for="remember" class="text--white7"><?php echo app('translator')->get('Remember Me'); ?>
                                                    </label>
                                                </div>
                                            </div>
                                            <a href="<?php echo e(route('user.password.request')); ?>"
                                                class="text--underline text--base"><?php echo app('translator')->get('Forgot Password?'); ?></a>
                                        </div>

                                        <div class="col-sm-12">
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
                                        </div>

                                        <button type="submit"
                                            class="btn btn--base btn--lg w-100" id="recaptcha"><?php echo app('translator')->get('Login'); ?></button>
                                    </form>
                                    <div class="col-12">
                                        <div class="text-center mt-3">
                                            <p class="text-content"><?php echo app('translator')->get('Don\'t have any account?'); ?>
                                                <a href="<?php echo e(route('user.register')); ?>" class="text--base"><?php echo app('translator')->get('Create Account'); ?></a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
          
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($activeTemplate . 'layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/presets/default/user/auth/login.blade.php ENDPATH**/ ?>