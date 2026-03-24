<?php if(auth()->guard()->check()): ?>
   <div class="row mb-4 mx-0">
    <div class="dashboard-header d-flex justify-content-between align-items-center radius--24">
        <div class="navigator-text d-flex justify-content-center align-items-center">
            <div class="dashboard-body__bar">
                <span class="dashboard-body__bar-icon"><i class="las la-bars"></i></span>
            </div>
            <h6><?php echo e(__($pageTitle)); ?></h6>
        </div>

        <div class="user-info--wrap d-flex align-items-center gap-2">
            <a href="#" class="u-info dropdown-toggle d-flex align-items-center gap-2"
                data-bs-toggle="dropdown" aria-expanded="false">
                <div class="user-thumb">
                    <img src="<?php echo e(getImage(getFilePath('userProfile') . '/' . auth()->user()->image)); ?>"
                        alt="..." />
                </div>
                <div class="user--name d-flex align-items-center gap-2">
                    <h6 class="mb-0 name"><?php echo e(auth()->user()->fullname); ?></h6>
                    <i class="fa-solid fa-circle-chevron-down"></i>
                </div>
            </a>

            <ul class="dropdown-menu" style="">
                <li>
                    <a class="dropdown-item" href="<?php echo e(route('user.profile.setting')); ?>">
                        <i class="fa-regular fa-user"></i>
                        <?php echo app('translator')->get('Profile'); ?></a>
                </li>
                <li>
                    <a class="dropdown-item" href="<?php echo e(route('user.change.password')); ?>">
                        <i class="fa-solid fa-key"></i>
                        <?php echo app('translator')->get('Password'); ?></a>
                </li>
                <li>
                    <a class="dropdown-item" href="<?php echo e(route('user.twofactor')); ?>">
                        <i class="fa-solid fa-user-ninja"></i>
                        <?php echo app('translator')->get('2FA Security'); ?></a>
                </li>
                <li>
                    <a class="dropdown-item" href="<?php echo e(route('user.logout')); ?>">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <?php echo app('translator')->get('Logout'); ?></a>
                </li>
            </ul>
        </div>
    </div>
</div>
<?php endif; ?>
<?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/presets/default/partials/user/dashboard_header.blade.php ENDPATH**/ ?>