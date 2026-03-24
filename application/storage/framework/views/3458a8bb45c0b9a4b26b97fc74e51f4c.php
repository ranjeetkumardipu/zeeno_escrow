<?php
    $pages = App\Models\Menu::with(['items', 'menuItems'])->where('slug','footer-menu')->first();
    $languages = App\Models\Language::all();
?>

<div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="offcanvasExample">
    <div class="offcanvas-header">
        <div class="logo">
            <div class="align-items-center d-flex">
                <div class="logo-wrapper">
                    <a href="<?php echo e(route('home')); ?>" class="normal-logo" id="offcanvas-logo-normal">
                        
                        <img src="<?php echo e(siteLogo( 'dark', $general->active_template == 'default' ? true : false)); ?>" alt="logo">
                    </a>
                </div>
            </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
            aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <?php if(auth()->guard()->check()): ?>
            <div class="user-info">
                <div class="user-thumb">
                    <a href="<?php echo e(route('user.home')); ?>">
                        <img src="<?php echo e(getImage(getFilePath('userProfile') . '/' . auth()->user()->image)); ?>"
                            alt="user-thumb">
                    </a>
                </div>
                <a href="<?php echo e(route('user.home')); ?>">
                    <h4><?php echo e(auth()->user()->username); ?></h4>
                </a>
            </div>
        <?php endif; ?>

        <ul class="side-Nav">

            <?php if($pages): ?>
                <?php $__currentLoopData = $pages->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($data->link_type == 2): ?>
                        <li>
                            <a href="<?php echo e($data->url ?? ''); ?>" target="_blank"><?php echo e(__($data->title)); ?></a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a href="<?php echo e(route('pages',[$data->url])); ?>"><?php echo e(__($data->title)); ?></a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>



            <?php if(auth()->guard()->check()): ?>
                <li>
                    <a href="<?php echo e(route('user.home')); ?>" class="login-btn"><?php echo app('translator')->get('Dashboard'); ?></a>
                </li>
            <?php endif; ?>

            <?php if(auth()->guard()->guest()): ?>
                <li>
                    <a href="<?php echo e(route('user.login')); ?>">
                        <?php echo app('translator')->get('Login'); ?>
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('user.register')); ?>" class="login-btn"><?php echo app('translator')->get('SignUp'); ?></a>
                </li>
                <li class="language py-3">
                    <div class="language-box">
                        <i class="fa-solid fa-globe"></i>
                        <select class="select language-select form--control p-0 border-0 ">
                            <?php $__currentLoopData = $languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($lang->code); ?>"
                                    <?php if(Session::get('lang') == $lang->code): ?> selected <?php endif; ?>> <?php echo e(__($lang->name)); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</div>
<?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/presets/default/partials/sidebar_mobile_menu.blade.php ENDPATH**/ ?>