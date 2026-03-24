<div class="sidebar">
    <button class="res-sidebar-close-btn"><i class="fa-solid fa-xmark"></i></button>
    <div class="sidebar__inner">
        <div class="sidebar__logo">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar__main-logo">
                <img src="<?php echo e(siteLogo('dark', $general->active_template == 'default' ? true : false)); ?>" alt="<?php echo app('translator')->get('image'); ?>">
            </a>
        </div>

        <div class="sidebar__menu-wrapper">
            <ul class="sidebar__menu">
                <li class="sidebar-menu-item <?php echo e(menuActive('admin.dashboard')); ?>">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link ">
                        <i class="menu-icon fa-solid fa-chart-line"></i>
                        <span class="menu-title"><?php echo app('translator')->get('Dashboard'); ?></span>
                    </a>
                </li>

                <?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('category-management')): ?>
                <li class="sidebar-menu-item <?php echo e(menuActive('admin.category.*')); ?>">
                    <a href="<?php echo e(route('admin.category.list')); ?>" class="nav-link ">
                        <i class="menu-icon fa-solid fa-record-vinyl"></i>
                        <span class="menu-title"><?php echo app('translator')->get('Manage Category'); ?></span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('eskrow-management')): ?>
                <li class="sidebar-menu-item <?php echo e(menuActive('admin.escrow.*')); ?>">
                    <a href="<?php echo e(route('admin.escrow.index', 'all')); ?>" class="nav-link ">
                        <i class="menu-icon fa-solid fa-hands-holding-child"></i>
                        <span class="menu-title"><?php echo app('translator')->get('Manage Escrow'); ?></span>
                    </a>
                </li>
                <?php endif; ?>


                <?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('charge-management')): ?>
                <li class="sidebar-menu-item <?php echo e(menuActive('admin.charge')); ?>">
                    <a href="<?php echo e(route('admin.charge')); ?>" class="nav-link ">
                        <i class="menu-icon fa-solid fa-percent"></i>
                        <span class="menu-title"><?php echo app('translator')->get('Manage Charge'); ?></span>
                    </a>
                </li>
                <?php endif; ?>


                <?php if(auth()->guard('admin')->check() && collect(['role', 'staff'])->some(fn($perm) => auth()->guard('admin')->user()->hasPermission($perm))): ?>
                    <li class="sidebar-menu-item sidebar-dropdown <?php echo e(menuActive(['admin.role.*', 'admin.staff.*'])); ?>">
                        <a href="javascript:void(0)" class="<?php echo e(menuActive(['admin.role.*', 'admin.staff.*'], 3)); ?>">
                            <i class="menu-icon fas fa-user-shield"></i>
                            <span class="menu-title"><?php echo app('translator')->get('Staff & Roles'); ?></span>
                        </a>
                        <div class="sidebar-submenu <?php echo e(menuActive(['admin.role.*', 'admin.staff.*'], 2)); ?> ">
                            <ul>
                                <?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('role')): ?>
                                    <li class="sidebar-menu-item <?php echo e(menuActive('admin.role.*')); ?>">
                                        <a class="nav-link" href="<?php echo e(route('admin.role.index')); ?>">
                                            <i class="menu-icon fa-solid fa-circle"></i>
                                            <span class="menu-title"> <?php echo app('translator')->get('Roles'); ?></span>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('staff')): ?>
                                    <li class="sidebar-menu-item <?php echo e(menuActive('admin.staff.*')); ?>">
                                        <a class="nav-link" href="<?php echo e(route('admin.staff.index')); ?>">
                                            <i class="menu-icon fa-solid fa-circle"></i>
                                            <span class="menu-title"> <?php echo app('translator')->get('Staffs'); ?></span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <?php if(auth()->guard('admin')->check() && collect(['user-management', 'subscriber-management', 'support-ticket'])->some(fn($perm) => auth()->guard('admin')->user()->hasPermission($perm))): ?>
                    <li
                        class="sidebar-menu-item sidebar-dropdown <?php echo e(menuActive(['admin.users.*', 'admin.subscriber.*'])); ?>">
                        <a href="javascript:void(0)"
                            class="<?php echo e(menuActive(['admin.users.*', 'admin.subscriber.*'], 3)); ?>">
                            <i class="menu-icon fa-regular fa-user"></i>
                            <span class="menu-title"><?php echo app('translator')->get('Users'); ?></span>
                            <?php if($bannedUsersCount > 0 || $emailUnverifiedUsersCount > 0 || $mobileUnverifiedUsersCount > 0): ?>
                                <div class="blob white"></div>
                            <?php endif; ?>
                        </a>
                        <div
                            class="sidebar-submenu <?php echo e(menuActive(['admin.users.*', 'admin.subscriber.*'], 2)); ?> ">
                            <ul>
                                <?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('user-management')): ?>
                                    <li class="sidebar-menu-item <?php echo e(menuActive(['admin.users.all'])); ?>">
                                        <a class="nav-link" href="<?php echo e(route('admin.users.all')); ?>">
                                            <i class="menu-icon fa-solid fa-circle"></i>
                                            <span class="menu-title"> <?php echo app('translator')->get('All Users'); ?></span>
                                        </a>
                                    </li>

                                    <li class="sidebar-menu-item <?php echo e(menuActive(['admin.users.notification.all'])); ?>">
                                        <a class="nav-link" href="<?php echo e(route('admin.users.notification.all')); ?>">
                                            <i class="menu-icon fa-solid fa-circle"></i>
                                            <span class="menu-title"> <?php echo app('translator')->get('Notification to Users'); ?></span>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('subscriber-management')): ?>
                                    <li class="sidebar-menu-item <?php echo e(menuActive(['admin.subscriber.*'])); ?>">
                                        <a class="nav-link" href="<?php echo e(route('admin.subscriber.index')); ?>">
                                            <i class="menu-icon fa-solid fa-circle"></i>
                                            <span class="menu-title"> <?php echo app('translator')->get('Subscribers'); ?></span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <?php if(auth()->guard('admin')->check() && collect(['deposit-management', 'payment-method'])->some(fn($perm) => auth()->guard('admin')->user()->hasPermission($perm))): ?>
                    <li class="sidebar-menu-item sidebar-dropdown <?php echo e(menuActive(['admin.deposit.*', 'admin.gateway.*'])); ?>">
                        <a href="javascript:void(0)" class="<?php echo e(menuActive(['admin.deposit.*', 'admin.gateway.*'], 3)); ?>">
                            <i class="menu-icon fa-solid fa-dollar-sign"></i>
                            <span class="menu-title"><?php echo app('translator')->get('Payments'); ?></span>
                            <?php if(0 < $pendingDepositsCount): ?>
                                <div class="blob white"></div>
                            <?php endif; ?>
                        </a>
                        <div class="sidebar-submenu <?php echo e(menuActive(['admin.deposit.*', 'admin.gateway.*'], 2)); ?> ">
                            <ul>
                                <?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('deposit-management')): ?>
                                    <li class="sidebar-menu-item <?php echo e(menuActive('admin.deposit.*')); ?>">
                                        <a class="nav-link" href="<?php echo e(route('admin.deposit.log')); ?>">
                                            <i class="menu-icon fa-solid fa-circle"></i>
                                            <span class="menu-title"> <?php echo app('translator')->get('Deposits Log'); ?></span>
                                            <?php if(0 < $pendingDepositsCount): ?>
                                                <div class="blob white"></div>
                                            <?php endif; ?>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('payment-method')): ?>
                                    <li class="sidebar-menu-item <?php echo e(menuActive('admin.gateway.automatic.index')); ?>">
                                        <a class="nav-link" href="<?php echo e(route('admin.gateway.automatic.index')); ?>">
                                            <i class="menu-icon fa-solid fa-circle"></i>
                                            <span class="menu-title"> <?php echo app('translator')->get('Automatic Gateways'); ?></span>
                                        </a>
                                    </li>

                                    <li class="sidebar-menu-item <?php echo e(menuActive('admin.gateway.manual.index')); ?>">
                                        <a class="nav-link" href="<?php echo e(route('admin.gateway.manual.index')); ?>">
                                            <i class="menu-icon fa-solid fa-circle"></i>
                                            <span class="menu-title"> <?php echo app('translator')->get('Manual Gateways'); ?></span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <?php if(auth()->guard('admin')->check() && collect(['withdraw-management', 'withdraw-method'])->some(fn($perm) => auth()->guard('admin')->user()->hasPermission($perm))): ?>
                    <li
                        class="sidebar-menu-item sidebar-dropdown <?php echo e(menuActive(['admin.withdraw.details', 'admin.withdraw.log', 'admin.withdraw.method.*'])); ?>">
                        <a href="javascript:void(0)"
                            class="<?php echo e(menuActive(['admin.withdraw.details', 'admin.withdraw.log', 'admin.withdraw.method.*'], 3)); ?>">
                            <i class="menu-icon fa-regular fa-credit-card"></i>
                            <span class="menu-title"><?php echo app('translator')->get('Withdraw'); ?></span>
                            <?php if(0 < $pendingWithdrawCount): ?>
                                <div class="blob white"></div>
                            <?php endif; ?>
                        </a>
                        <div
                            class="sidebar-submenu <?php echo e(menuActive(['admin.withdraw.details', 'admin.withdraw.log', 'admin.withdraw.method.*'], 2)); ?> ">
                            <ul>
                                <?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('withdraw-management')): ?>
                                    <li
                                        class="sidebar-menu-item <?php echo e(menuActive(['admin.withdraw.details', 'admin.withdraw.log'])); ?>">
                                        <a class="nav-link" href="<?php echo e(route('admin.withdraw.log')); ?>">
                                            <i class="menu-icon fa-solid fa-circle"></i>
                                            <span class="menu-title"> <?php echo app('translator')->get('Withdrawals'); ?></span>
                                            <?php if(0 < $pendingWithdrawCount): ?>
                                                <div class="blob white"></div>
                                            <?php endif; ?>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('withdraw-method')): ?>
                                    <li class="sidebar-menu-item <?php echo e(menuActive('admin.withdraw.method.*')); ?>">
                                        <a class="nav-link" href="<?php echo e(route('admin.withdraw.method.index')); ?>">
                                            <i class="menu-icon fa-solid fa-circle"></i>
                                            <span class="menu-title"><?php echo app('translator')->get('Withdraw Methods'); ?></span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>



                <?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('reports')): ?>
                    <li class="sidebar-menu-item sidebar-dropdown <?php echo e(menuActive('admin.report.*')); ?>">
                        <a href="javascript:void(0)" class="<?php echo e(menuActive('admin.report.*', 3)); ?>">
                            <i class="menu-icon fa-solid fa-chart-line"></i>
                            <span class="menu-title"><?php echo app('translator')->get('Reports'); ?></span>
                        </a>
                        <div class="sidebar-submenu <?php echo e(menuActive('admin.report.*', 2)); ?> ">
                            <ul>
                                <li
                                    class="sidebar-menu-item <?php echo e(menuActive(['admin.report.transaction', 'admin.report.transaction.search'])); ?>">
                                    <a class="nav-link" href="<?php echo e(route('admin.report.transaction')); ?>">
                                        <i class="menu-icon fa-solid fa-circle"></i>
                                        <span class="menu-title"> <?php echo app('translator')->get('Transactions'); ?></span>
                                    </a>
                                </li>
                                <li
                                    class="sidebar-menu-item <?php echo e(menuActive(['admin.report.login.history', 'admin.report.login.ipHistory'])); ?>">
                                    <a class="nav-link" href="<?php echo e(route('admin.report.login.history')); ?>">
                                        <i class="menu-icon fa-solid fa-circle"></i>
                                        <span class="menu-title"> <?php echo app('translator')->get('Login Activities'); ?></span>
                                    </a>
                                </li>
                                <li class="sidebar-menu-item <?php echo e(menuActive('admin.report.notification.history')); ?>">
                                    <a class="nav-link" href="<?php echo e(route('admin.report.notification.history')); ?>">
                                        <i class="menu-icon fa-solid fa-circle"></i>
                                        <span class="menu-title"> <?php echo app('translator')->get('Notifications'); ?></span>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>
                <?php endif; ?>


                <?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('support-ticket')): ?>
                    <li class="sidebar-menu-item <?php echo e(menuActive(['admin.ticket.*'])); ?>">
                        <a href="<?php echo e(route('admin.ticket.index')); ?>" class="nav-link ">
                            <i class="menu-icon fa-solid fa-headset"></i>
                            <span class="menu-title"> <?php echo app('translator')->get('Support Ticket'); ?></span>
                            <?php if(0 < $pendingTicketCount): ?>
                                <div class="blob white">
                                </div>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if(auth()->guard('admin')->check() && collect(['website-menu-management', 'section-management', 'page-management'])->some(fn($perm) => auth()->guard('admin')->user()->hasPermission($perm))): ?>
                    <li
                        class="sidebar-menu-item sidebar-dropdown <?php echo e(menuActive(['admin.menu.*', 'admin.menuitem.*', 'admin.frontend.sections*', 'admin.custom.section.index', 'admin.frontend.manage.*'])); ?>">
                        <a href="javascript:void(0)"
                            class="<?php echo e(menuActive(['admin.menu.*', 'admin.menuitem.*', 'admin.frontend.sections*', 'admin.custom.section.index', 'admin.frontend.manage.*'], 3)); ?>">
                            <i class="menu-icon fa-solid fa-bars"></i>
                            <span class="menu-title"><?php echo app('translator')->get('Website Contents'); ?></span>
                        </a>
                        <div
                            class="sidebar-submenu <?php echo e(menuActive(['admin.menu.*', 'admin.menuitem.*', 'admin.frontend.sections*', 'admin.custom.section.index', 'admin.frontend.manage.*'], 2)); ?> ">
                            <ul>
                                <?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('page-management')): ?>
                                    <li class="sidebar-menu-item <?php echo e(menuActive('admin.frontend.manage.*')); ?>">
                                        <a class="nav-link" href="<?php echo e(route('admin.frontend.manage.pages')); ?>">
                                            <i class="me-1 fa-solid fa-file"></i>
                                            <span class="menu-title"> <?php echo app('translator')->get('Pages'); ?></span>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('website-menu-management')): ?>
                                    <li class="sidebar-menu-item <?php echo e(menuActive('admin.menu.*')); ?>">
                                        <a class="nav-link" href="<?php echo e(route('admin.menu.index')); ?>">
                                            <i class="me-1 fa-solid fa-bars-staggered"></i>
                                            <span class="menu-title"> <?php echo app('translator')->get('Website Menus'); ?></span>
                                        </a>
                                    </li>

                                    <li class="sidebar-menu-item <?php echo e(menuActive('admin.menuitem.*')); ?>">
                                        <a class="nav-link" href="<?php echo e(route('admin.menuitem.index')); ?>">
                                            <i class="me-1 fa-solid fa-list-ul"></i>
                                            <span class="menu-title"> <?php echo app('translator')->get('Menu Items'); ?></span>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('section-management')): ?>
                                    <li class="sidebar-menu-item <?php echo e(menuActive('admin.custom.section.index')); ?>">
                                        <a class="nav-link" href="<?php echo e(route('admin.custom.section.index')); ?>">
                                            <i class="me-1 fa-brands fa-html5"></i>
                                            <span class="menu-title"><?php echo app('translator')->get('Add HTML Section'); ?></span>
                                        </a>
                                    </li>

                                    <?php
                                        $lastSegment = collect(request()->segments())->last();
                                    ?>
                                    <?php $__currentLoopData = getPageSections(true); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $secs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if($secs['builder']): ?>
                                            <li class="sidebar-menu-item  <?php if($lastSegment == $k): ?> active <?php endif; ?> ">
                                                <a href="<?php echo e(route('admin.frontend.sections', $k)); ?>" class="nav-link">
                                                    <i class="me-1 fa-solid fa-table-cells-large"></i>
                                                    <span class="menu-title"><?php echo e(__($secs['name'])); ?></span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>

                            </ul>
                        </div>
                    </li>
                <?php endif; ?>


                <?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission('settings')): ?>
                    <li
                        class="sidebar-menu-item <?php echo e(menuActive(['admin.setting.index', 'admin.setting.logo.icon', 'admin.setting.notification.*', 'admin.seo', 'admin.setting.cookie', 'admin.setting.custom.css', 'admin.setting.maintenance', 'admin.language.key', 'admin.language.manage', 'admin.plugins.index'])); ?>">
                        <a href="<?php echo e(route('admin.setting.index')); ?>" class="nav-link">
                            <i class="menu-icon fa-solid fa-gear"></i>
                            <span class="menu-title"><?php echo app('translator')->get('Settings'); ?></span>
                        </a>
                    </li>
                <?php endif; ?>

                <li class="sidebar-menu-item">
                    <span class="nav-link admin__version">
                        <i class="menu-icon fa-solid fa-code-branch"></i>
                         <span class="menu-title"><?php echo app('translator')->get('Panel'); ?> <?php echo e(sysInfo()['admin_version']); ?></span>
                    </span>
                </li>

            </ul>
        </div>
    </div>
</div>



<?php $__env->startPush('script'); ?>
    <script>
        (function($) {
            'use strict';
            var $scroll = $('.sidebar__menu-wrapper');

            $('.sidebar-menu-item.active').each(function() {
                var itemPosition = $(this).offset().top - $scroll.offset().top + $scroll.scrollTop() - 110;
                $scroll.animate({
                    scrollTop: itemPosition
                }, 500);
            });
        })(jQuery);
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/admin/components/sidenav.blade.php ENDPATH**/ ?>