<?php
    $pages = App\Models\Menu::with(['items', 'menuItems'])->where('slug','header-menu')->first();
?>

<div class="header-main-area">
    <div class="header" id="header">
        <div class="container position-relative">
            <div class="header-wrapper">
                <i class="fa-sharp fa-solid fa-bars-staggered ham__menu" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasExample" aria-controls="offcanvasExample"></i>

                <div class="header-menu-wrapper align-items-center d-flex">
                    <div class="logo-wrapper">
                        <a href="<?php echo e(route('home')); ?>" class="normal-logo" id="normal-logo">
                            <img src="<?php echo e(siteLogo( null, $general->active_template == 'default' ? true : false)); ?>" alt="logo">
                        </a>
                    </div>
                </div>


                <div class="menu--wrap d-flex align-items-center gap--72">
                    <div class="menu-list-wrapper">
                        <ul class="main-menu">
                            <?php if($pages): ?>
                                <?php $__currentLoopData = $pages->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($data->link_type == 2): ?>
                                        <li class="nav-item">
                                            <a href="<?php echo e($data->url ?? ''); ?>" target="_blank" class="nav-link"><?php echo e(__($data->title)); ?></a>
                                        </li>
                                    <?php else: ?>
                                        <li class="nav-item <?php echo e(route('pages',[$data->url]) == url()->current() ? 'active' : null); ?>">
                                            <a href="<?php echo e(route('pages',[$data->url])); ?>" class="nav-link"><?php echo e(__($data->title)); ?></a>
                                        </li>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <ul class="login-lng d-flex align-items-center gap-3">
                        <li class="language">
                            <div class="language-box">
                                <i class="fa-solid fa-globe"></i>
                                <select class="select language-select form--control p-0 border-0 text--white">
                                    <?php $__currentLoopData = $languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($lang->code); ?>"
                                            <?php if(Session::get('lang') == $lang->code): ?> selected <?php endif; ?>> <?php echo e(__($lang->name)); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </li>
                        <?php if(auth()->guard()->check()): ?>
                            <li class="loin-btn--wrap">
                                <a class="btn btn--base text--black" href="<?php echo e(route('user.home')); ?>"><?php echo app('translator')->get('Dashboard'); ?></a>
                            </li>
                        <?php else: ?>
                            <li class="loin-btn--wrap">
                                <a class="btn btn--base text--black" href="<?php echo e(route('user.login')); ?>">
                                    <i class="fa-solid fa-arrow-right-to-bracket"></i> <?php echo app('translator')->get('Sign in'); ?></a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/presets/default/partials/header.blade.php ENDPATH**/ ?>