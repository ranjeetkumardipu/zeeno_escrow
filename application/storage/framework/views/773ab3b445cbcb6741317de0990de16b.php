<?php $__env->startSection('content'); ?>
    <?php
        $policyPages = getContent('policy_pages.element', false, null, true);
    ?>

    <section class="login-section position-relative">
        <div class="row mx-0 justify-content-center">
            <div class="col-xxl-6 col-xl-7 col-lg-6 col-md-8 px-0">
                <div class="login-left--section d-flex justify-content-center align-items-center">
                    <div class="row justify-content-center w--100">
                        <div class="col-xxl-12 col-xl-12">
                            <div class="login-box w--100">
                                
                                <div class="content mb-5">
                                    <h4 class="title mb-2"><?php echo app('translator')->get('Register Your Account'); ?></h4>
                                    <p class="text-center"><?php echo app('translator')->get('Welcome back to Escrow, sign up.'); ?></p>
                                </div>

                                <div class="form--wrap">
                                    <form action="<?php echo e(route('user.register')); ?>" method="POST" class="verify-gcaptcha">
                                        <?php echo csrf_field(); ?>
                                        <div class="row">
                                            <?php if(session()->get('reference') != null): ?>
                                                <div class="col-md-6">
                                                    <div class="mb-4 form-group">
                                                        <label for="referenceBy"
                                                            class="form-label"><?php echo app('translator')->get('Reference by'); ?></label>
                                                        <input type="text" name="referBy" id="referenceBy"
                                                            class="form-control form--control"
                                                            value="<?php echo e(session()->get('reference')); ?>" readonly>
                                                    </div>
                                                </div>
                                            <?php endif; ?>

                                            <div class="col-md-6">
                                                <div class="mb-4 form-group">
                                                    <label class="mb-2 form--label text--white"><?php echo app('translator')->get('User name'); ?></label>
                                                    <input class="form--control checkUser" name="username"
                                                        placeholder="<?php echo app('translator')->get('User name'); ?>">
                                                    <small class="text-danger usernameExist"></small>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="mb-4 form-group">
                                                    <label class="mb-2 form--label text--white"><?php echo app('translator')->get('E-Mail Address'); ?></label>
                                                    <div class="input--group position-relative">
                                                        <input class="form--control checkUser" id="email"
                                                            placeholder="<?php echo app('translator')->get('Email'); ?>" name="email" type="email"
                                                            value="<?php echo e(old('email') ?? request()->mail); ?>">
                                                        <small class="text-danger emailExist"></small>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="mb-2 form-group">
                                                    <label class="form--label text--white"><?php echo app('translator')->get('Country'); ?></label>
                                                    <select name="country" class="form--control form-select">
                                                        <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option data-mobile_code="<?php echo e($country->dial_code); ?>"
                                                                value="<?php echo e($country->country); ?>"
                                                                data-code="<?php echo e($key); ?>">
                                                                <?php echo e(__($country->country)); ?></option>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </select>
                                                </div>
                                            </div>


                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label"><?php echo app('translator')->get('Mobile'); ?></label>
                                                    <div class="input-group mb-3">
                                                        <span
                                                            class="input-group-text mobile-code text--white bg--base border border-0">

                                                        </span>
                                                        <input type="hidden" name="mobile_code">
                                                        <input type="hidden" name="country_code">
                                                        <input type="number" name="mobile" value="<?php echo e(old('mobile')); ?>"
                                                            class="form-control form--control checkUser" required>
                                                    </div>
                                                    <small class="text-danger mobileExist"></small>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="mb-4 form-group">
                                                    <label class="mb-2 form--label text--white"><?php echo app('translator')->get('Password'); ?></label>
                                                    <div class="input--group position-relative">
                                                        <input class="form--control" id="password"
                                                            placeholder="<?php echo app('translator')->get('Password'); ?>" name="password"
                                                            type="password">

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="mb-4 form-group">
                                                    <label class="mb-2 form--label text--white"><?php echo app('translator')->get('Confirm Password'); ?></label>
                                                    <input type="password" class="form--control"
                                                        name="password_confirmation" required>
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

                                            <?php if($general->agree): ?>
                                                <div class="col-sm-12 mb-4">
                                                    <div class="form--check">
                                                        <input class="form-check-input" type="checkbox" id="remember"
                                                            <?php if(old('agree')): echo 'checked'; endif; ?> name="agree" required>
                                                        <div class="form-check-label">
                                                            <label for="remember" class="text--white7">
                                                                <?php echo app('translator')->get('I agree with'); ?></label>
                                                            <?php $__currentLoopData = $policyPages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $policy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <a href="<?php echo e(route('policy.pages', [slug($policy->data_values->title), $policy->id])); ?>"
                                                                    class="text--base"><?php echo e(__($policy->data_values->title)); ?></a>
                                                                <label class="text--white7" for="remember">
                                                                    <?php if(!$loop->last): ?>
                                                                        ,
                                                                    <?php endif; ?>
                                                                </label>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                            <button type="submit" id="recaptcha" class="btn btn--base btn--lg w-100">
                                                <?php echo app('translator')->get('Register'); ?></button>
                                        </div>
                                    </form>

                                    <div class="col-sm-12 pt-2">
                                        <div class="have-account text-center">
                                            <p class="text-content"><?php echo app('translator')->get('Already have an account?'); ?> <a
                                                    href="<?php echo e(route('user.login')); ?>"
                                                    class="text--underline text--base"><?php echo app('translator')->get('Sign In'); ?></a></p>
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

    <div class="modal fade modal--base" id="existModalCenter" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header justify-content-between">
                    <h5 class="modal-title" id="existModalLongTitle"><?php echo app('translator')->get('You are with us'); ?></h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <h6 class="text-center"><?php echo app('translator')->get('You already have an account please Login '); ?></h6>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark btn-sm"
                        data-bs-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                    <a href="<?php echo e(route('user.login')); ?>" class="btn btn--base btn-sm"><?php echo app('translator')->get('Login'); ?></a>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('style'); ?>
    <style>
        .country-code .input-group-text {
            background: #fff !important;
        }

        .country-code select {
            border: none;
        }

        .country-code select:focus {
            border: none;
            outline: none;
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        "use strict";
        (function($) {
            // Function to update country code values
            function updateCountryCode() {
                let selected = $('select[name=country] :selected');
                let mobileCode = selected.data('mobile_code');
                let countryCode = selected.data('code');

                $('input[name=mobile_code]').val(mobileCode);
                $('input[name=country_code]').val(countryCode);
                $('.mobile-code').text('+' + mobileCode);
            }

            // Initialize country code on page load
            updateCountryCode();

            // Handle country selection change
            $('select[name=country]').on('change',updateCountryCode);

            // Check if user data exists on focus out
            $('.checkUser').on('focusout', function() {
                let url = '<?php echo e(route('user.checkUser')); ?>';
                let value = $(this).val().trim();
                let token = '<?php echo e(csrf_token()); ?>';
                let fieldName = $(this).attr('name');
                let data = {
                    _token: token
                };

                if (!value) return;

                if (fieldName === 'mobile') {
                    data.mobile = `${$('.mobile-code').text().substr(1)}${value}`;
                } else {
                    data[fieldName] = value;
                }

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: data,
                    success: function(response) {
                        let type = response.type;
                        if (response.data !== false) {
                            if (type === 'email') {
                                $('#existModalCenter').modal('show');
                            } else {
                                $(`.${type}Exist`).text(`${type} already exists`);
                            }
                        } else {
                            $(`.${type}Exist`).text('');
                        }
                    },
                    error: function() {
                        console.error('An error occurred while checking user data.');
                    }
                });
            });
        })(jQuery);
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make($activeTemplate . 'layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/presets/default/user/auth/register.blade.php ENDPATH**/ ?>