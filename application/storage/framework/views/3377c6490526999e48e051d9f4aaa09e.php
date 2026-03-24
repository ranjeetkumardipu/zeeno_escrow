<nav class="navbar-wrapper">
    <div class="navbar__left">
        <button type="button" class="res-sidebar-open-btn me-3"><i class="fa-solid fa-bars"></i></button>

        <div class="header-favicon--wrap">
            <img src="<?php echo e(getImage(getFilePath('logoIcon') . '/favicon.png')); ?>" alt="...">
        </div>

        <form class="navbar-search">
            <input type="search" name="#0" class="navbar-search-field" id="searchInput" autocomplete="off"
                placeholder="<?php echo app('translator')->get('Search Options...'); ?>">
            <i class="fa-solid fa-magnifying-glass"></i>
            <ul class="search-list"></ul>
        </form>
    </div>
    <div class="navbar__right">
        <ul class="navbar__action-list">
            <li><span class="navbar-search-responsive-btn"><i class="fa-solid fa-magnifying-glass"></i></span></li>

            <li>
                <a title="<?php echo app('translator')->get('Visit Site'); ?>" href="<?php echo e(route('home')); ?>" target="_blank" class="btn btn-sm"><i class="fas fa-globe-americas"></i></a>
            </li>

            <li>
                <a title="<?php echo app('translator')->get('Clear Cache'); ?>" href="<?php echo e(route('admin.clear.cache')); ?>" class="btn btn-sm"><i class="menu-icon fa-solid fa-broom"></i></a>
            </li>

            <?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('admin-notification')): ?>
            <li class="dropdown">
                <button type="button" class="primary--layer" data-bs-toggle="dropdown" data-display="static"
                    aria-haspopup="true" aria-expanded="false">
                    <i class="far fa-bell"></i>
                    <?php if($adminNotificationCount > 0): ?>
                        <div class="new-not white"></div>
                    <?php endif; ?>
                </button>
                <div class="dropdown-menu dropdown-menu--md p-0 border-0 box--shadow1 dropdown-menu-right">
                    <div class="dropdown-menu__header">
                        <span class="caption"><?php echo app('translator')->get('Notification'); ?></span>
                        <?php if($adminNotificationCount > 0): ?>
                            <p><?php echo app('translator')->get('You have'); ?> <?php echo e($adminNotificationCount); ?> <?php echo app('translator')->get('unread notification'); ?></p>
                        <?php else: ?>
                            <p><?php echo app('translator')->get('No unread notification found'); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="dropdown-menu__body">
                        <?php $__currentLoopData = $adminNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('admin.notification.read', $notification->id)); ?>"
                                class="dropdown-menu__item">
                                <div class="navbar-notifi">
                                    <div class="navbar-notifi__left bg--green b-radius--rounded">
                                        <?php if(!empty($notification->user->image)): ?>
                                        <img src="<?php echo e(getImage(getFilePath('userProfile') . '/' . $notification->user?->image ?? '', getFileSize('userProfile'))); ?>" alt="<?php echo app('translator')->get('Profile Image'); ?>">
                                        <?php else: ?>
                                        <img src="<?php echo e(getImage('assets/images/general/default.png')); ?>" alt="<?php echo app('translator')->get('Profile Image'); ?>">
                                        <?php endif; ?>
                                    </div>
                                    <div class="navbar-notifi__right">
                                        <h6 class="notifi__title"><?php echo e(__($notification->title)); ?></h6>
                                        <span class="time"><i class="far fa-clock"></i>
                                            <?php echo e($notification->created_at->diffForHumans()); ?></span>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="dropdown-menu__footer">
                        <a href="<?php echo e(route('admin.notifications')); ?>" class="view-all-message">
                            <?php echo app('translator')->get('View all notification'); ?>
                        </a>
                    </div>
                </div>
            </li>
            <?php endif; ?>


            <li class="dropdown">
                <button type="button" class="" data-bs-toggle="dropdown" data-display="static"
                    aria-haspopup="true" aria-expanded="false">
                    <span class="navbar-user">
                        <span class="navbar-user__thumb">
                            <img src="<?php echo e(getImage('assets/admin/images/profile/' . auth()->guard('admin')->user()->image)); ?>" alt="image">
                            </span>
                        <span class="navbar-user__info">
                            <span class="navbar-user__name"><?php echo e(auth()->guard('admin')->user()->username); ?></span>
                        </span>
                        <span class="icon"><i class="fa-solid fa-angle-down"></i></span>
                    </span>
                </button>
                <div class="dropdown-menu dropdown-menu--sm p-0 border-0 box--shadow1 dropdown-menu-right">
                    <a href="<?php echo e(route('admin.profile')); ?>"
                        class="dropdown-menu__item d-flex align-items-center px-3 py-2">
                        <i class="dropdown-menu__icon las la-user"></i>
                        <span class="dropdown-menu__caption"><?php echo app('translator')->get('Profile'); ?></span>
                    </a>
                    <a href="<?php echo e(route('admin.logout')); ?>" class="dropdown-menu__item d-flex align-items-center px-3 py-2">
                        <i class="dropdown-menu__icon las la-chevron-circle-right"></i>
                        <span class="dropdown-menu__caption"><?php echo app('translator')->get('Logout'); ?></span>
                    </a>
                </div>
            </li>
        </ul>
    </div>
</nav>
<!-- navbar-wrapper end -->
<?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/admin/components/topnav.blade.php ENDPATH**/ ?>