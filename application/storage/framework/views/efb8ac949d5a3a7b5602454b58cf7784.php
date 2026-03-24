<?php $__env->startSection('content'); ?>
    <?php
        $contactUsOne = getContent('contact_us_one.content', true);
    ?>

    <section class="contact-section pb-100">
        <div class="container">
            <div class="row gy-4 justify-content-center mb-100">
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div
                        class="contact--box radius--8 d-flex flex-column justify-content-start align-items-center position-relative">
                        <div class="icon-wrap d-flex justify-content-center align-items-center position-absolute">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="content-wrap d-flex flex-column justify-content-start align-items-start w--100">
                            <p class="text-start fw--600"><?php echo app('translator')->get('Phone Number'); ?></p>
                            <a class="text-start fs--20  fw--500 d-block text--white"
                                href="tel:<?php echo e(str_replace(' ', '', $contactUsOne->data_values->contact_number)); ?>">
                                <?php echo e($contactUsOne->data_values->contact_number); ?></a>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div
                        class="contact--box radius--8 d-flex flex-column justify-content-start align-items-center position-relative">
                        <div class="icon-wrap d-flex justify-content-center align-items-center position-absolute">
                            <i class="far fa-envelope"></i>
                        </div>
                        <div class="content-wrap d-flex flex-column justify-content-start align-items-start w--100">
                            <p class="text-start fw--600"><?php echo app('translator')->get('Email Address'); ?></p>
                            <a class="text-start fs--20  fw--500 d-block text--white"
                                href="mailto:<?php echo e($contactUsOne->data_values->email_address); ?>"><?php echo e($contactUsOne->data_values->email_address); ?></a>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div
                        class="contact--box radius--8 d-flex flex-column justify-content-start align-items-center position-relative">
                        <div class="icon-wrap d-flex justify-content-center align-items-center position-absolute">
                            <i class="fas fa-address-book"></i>
                        </div>
                        <div class="content-wrap d-flex flex-column justify-content-start align-items-start w--100">
                            <p class="text-start fw--600"><?php echo app('translator')->get('Address'); ?></p>
                            <p class="text-start fs--20  fw--500 d-block text--white">
                                <?php echo e($contactUsOne->data_values->address); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div
                        class="contact--box radius--8 d-flex flex-column justify-content-start align-items-center position-relative">
                        <div class="icon-wrap d-flex justify-content-center align-items-center position-absolute">
                            <i class="fas fa-headphones-alt"></i>
                        </div>
                        <div class="content-wrap d-flex flex-column justify-content-start align-items-start w--100">
                            <p class="text-start fw--600"><?php echo app('translator')->get('Support Team'); ?></p>
                            <a class="text-start fs--20  fw--500 d-block text--white"
                                href="tel:<?php echo e(str_replace(' ', '', $contactUsOne->data_values->support_team)); ?>"><?php echo e($contactUsOne->data_values->support_team); ?></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-xxl-6 col-xl-6 col-lg-12 mb-5 mb-xl-0">
                    <div class="contact-card radius--12">
                        <div class="content--wrap mb-4">
                            <h6 class="fs--32 mb-1 fw--600"><?php echo e(__($contactUsOne->data_values->text)); ?></h6>
                        </div>
                        <form method="POST" autocomplete="off">
                            <?php echo csrf_field(); ?>
                            <div class="row gy-3 mb-4">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form--label text--white"><?php echo app('translator')->get('Full Name'); ?></label>
                                        <input class="form--control" name="name"
                                            value="<?php if(auth()->user()): ?><?php echo e(auth()->user()->fullname); ?><?php else: ?><?php echo e(old('name')); ?><?php endif; ?>"<?php if(auth()->user()): ?>readonly <?php endif; ?> required
                                            placeholder="<?php echo app('translator')->get('Enter Full Name'); ?>">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form--label text--white"><?php echo app('translator')->get('Email Address'); ?></label>
                                        <input class="form--control" name="email"
                                            value="<?php if(auth()->user()): ?><?php echo e(auth()->user()->email); ?><?php else: ?><?php echo e(old('email')); ?><?php endif; ?>"<?php if(auth()->user()): ?>readonly <?php endif; ?> required
                                            placeholder="<?php echo app('translator')->get('Enter Email Address'); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row gy-3 mb-4">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="form--label text--white"><?php echo app('translator')->get('Subject'); ?></label>
                                        <input name="subject" type="text" class="form--control" value="<?php echo e(old('subject')); ?>" placeholder="<?php echo app('translator')->get('Subject*'); ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4 form-group">
                                <label class="form--label text--white"><?php echo app('translator')->get('Message'); ?></label>
                                <textarea class="form--control" name="message" placeholder="<?php echo app('translator')->get('Write Your Message'); ?>" required><?php echo e(old('message')); ?></textarea>
                            </div>
                            <button class="btn btn--base btn--lg w-100"><?php echo e(__($contactUsOne->data_values->button_name)); ?></button>
                        </form>
                    </div>
                </div>

                <div class="col-xxl-6 col-xl-6 d-none d-xl-block">
                    <div class="map--wrap">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-xl-12 p-0">
                                    <div class="map-section">
                                        <div class="map-box">
                                            <iframe
                                            src="https://maps.google.com/maps?q=<?php echo e($contactUsOne->data_values->latitude); ?>,<?php echo e($contactUsOne->data_values->longitude); ?>&hl=es;z=14&amp;output=embed"></iframe>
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

<?php echo $__env->make($activeTemplate . 'layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/presets/default/contact.blade.php ENDPATH**/ ?>