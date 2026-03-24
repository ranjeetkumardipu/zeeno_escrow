<?php
    $pages = App\Models\Page::where('tempname', $activeTemplate)->get();
    $contact = getContent('contact_us_one.content', true);
    $socialIcons = getContent('social_icon.element', false,null, true);
    $cookie = getContent('cookie.data', true);

    $quickLinks = App\Models\Menu::with(['items', 'menuItems'])->where('slug','quick-link')->first();
    $importantLinks = App\Models\Menu::with(['items', 'menuItems'])->where('slug','important-link')->first();
    $companyLinks = App\Models\Menu::with(['items', 'menuItems'])->where('slug','company-link')->first();


?>


<!-- Footer Start Here -->
<footer class="footer-area bg--dark overflow--hidden ">
    <div class="footer-top py-100">
        <div class="container">
            <div class="row gy-4 justify-content-start">
                <div class="col-xl-3 col-sm-6">
                    <div class="footer-item">
                        <div class="footer-item--logo">
                            <a href="<?php echo e(route('home')); ?>" class="footer-logo-normal" id="footer-logo-normal">
                                <img src="<?php echo e(siteLogo( null, $general->active_template == 'default' ? true : false)); ?>" alt="logo">
                            </a>
                        </div>
                        <p class="footer-item--desc"><?php echo e(__($contact->data_values->description)); ?></p>
                        <ul class="social-list z--9 position-relative">
                            <?php $__currentLoopData = $socialIcons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="social-list--item">
                                    <a href="<?php echo e($item->data_values->url); ?>" class="social-list__link icon-wrapper <?php echo e($loop->iteration == 2 ? 'active' : ''); ?>">
                                        <div class="icon">
                                            <?php echo $item->data_values->social_icon; ?>
                                        </div>
                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>

                <div class="col-xl-2 col-sm-6">
                    <div class="footer-item">
                        <h5 class="footer-item--title"><?php echo app('translator')->get('Useful link'); ?></h5>
                        <ul class="footer-menu">
                            <?php if($importantLinks): ?>
                                <?php $__currentLoopData = $importantLinks->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($data->link_type == 2): ?>
                                        <li class="menu--item">
                                            <a href="<?php echo e($data->url ?? ''); ?>" target="_blank" class="menu--link"><?php echo e(__($data->title)); ?></a>
                                        </li>
                                    <?php else: ?>
                                        <li class="menu--item <?php echo e(route('pages',[$data->url]) == url()->current() ? 'active' : null); ?>">
                                            <a href="<?php echo e(route('pages',[$data->url])); ?>" class="menu--link"><?php echo e(__($data->title)); ?></a>
                                        </li>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-2 col-sm-6">
                    <div class="footer-item">
                        <h5 class="footer-item--title"><?php echo app('translator')->get('Quick Link'); ?></h5>
                        <ul class="footer-menu">
                            <?php if($quickLinks): ?>
                                <?php $__currentLoopData = $quickLinks->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($data->link_type == 2): ?>
                                        <li class="menu--item">
                                            <a href="<?php echo e($data->url ?? ''); ?>" target="_blank" class="menu--link"><?php echo e(__($data->title)); ?></a>
                                        </li>
                                    <?php else: ?>
                                        <li class="menu--item <?php echo e(route('pages',[$data->url]) == url()->current() ? 'active' : null); ?>">
                                            <a href="<?php echo e(route('pages',[$data->url])); ?>" class="menu--link"><?php echo e(__($data->title)); ?></a>
                                        </li>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-2 col-sm-6">
                    <div class="footer-item">
                        <h5 class="footer-item--title"><?php echo app('translator')->get('Policy Page'); ?></h5>
                        <ul class="footer-menu">
                            <?php if($companyLinks): ?>
                                <?php $__currentLoopData = $companyLinks->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($data->link_type == 2): ?>
                                        <li class="menu--item">
                                            <a href="<?php echo e($data->url ?? ''); ?>" target="_blank" class="menu--link"><?php echo e(__($data->title)); ?></a>
                                        </li>
                                    <?php else: ?>
                                        <li class="menu--item <?php echo e(route('pages',[$data->url]) == url()->current() ? 'active' : null); ?>">
                                            <a href="<?php echo e(route('pages',[$data->url])); ?>" class="menu--link"><?php echo e(__($data->title)); ?></a>
                                        </li>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6">
                    <div class="footer-item">
                        <h5 class="footer-item--title"><?php echo app('translator')->get('Contact Us'); ?></h5>
                        <div class="footer-contact-info mb-3 d-flex justify-content-start gap-3">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div class="d-flex justify-content-start flex-column align-items-center">
                                <p class="fw--400 text--white"><?php echo e(__($contact?->data_values?->address)); ?></p>
                                <p class="text--white"><?php echo e(__($contact?->data_values?->email_address)); ?></p>
                            </div>
                        </div>
                        <div class="footer-contact-info mb-3 d-flex justify-content-start gap-3">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <i class="fa-solid fa-phone-volume"></i>
                            </div>
                            <div class="d-flex justify-content-start flex-column align-items-center">
                                <p class="fw--400 text--white"><?php echo app('translator')->get('Call Us'); ?></p>
                                <p>
                                    <a class="text--white" href="tel:<?php echo e(str_replace(' ', '', $contact?->data_values?->contact_number)); ?>"><?php echo e($contact?->data_values?->contact_number ?? ''); ?></a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer Top End-->

    <!-- bottom Footer -->
    <div class="bottom-footer pt-4 pb-3">
        <div class="container">
            <div class="row text-center gy-2">
                <div class="col-lg-12">
                    <div class="bottom-footer-text"> <?php echo $contact?->data_values?->copyright_text ?? '';  ?></div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- ==================== Footer End Here ==================== -->
<?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/presets/default/partials/footer.blade.php ENDPATH**/ ?>