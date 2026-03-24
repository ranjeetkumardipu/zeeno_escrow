<div class="sidebar-menu radius--24">
    <span class="sidebar-menu__close"><i class="las la-times"></i></span>
    <div class="logo-wrapper px-3">
        <a href="<?php echo e(route('home')); ?>" class="normal-logo" id="normal-logo">
            <img src="<?php echo e(siteLogo( 'dark', $general->active_template == 'default' ? true : false)); ?>" alt="logo">
        </a>
    </div>

    <ul class="sidebar-menu-list">
        <li class="sidebar-menu-list__item">
            <a href="<?php echo e(route('user.home')); ?>" class="sidebar-menu-list__link <?php echo e(Route::is('user.home') ? 'active' : ''); ?>">
                <span class="icon"><i class="fa-solid fa-border-all"></i></span>
                <span class="text"><?php echo app('translator')->get('Dashboard'); ?></span>
            </a>
        </li>

        <li class="sidebar-menu-list__item has-dropdown <?php echo e(Route::is('user.escrow.new') || Route::is('user.escrow.list') || Route::is('user.escrow.get.offer.list') ? 'active': ''); ?>">
            <a href="javascript:void(0)" class="sidebar-menu-list__link">
                <span class="icon"><i class="fas fa-code-branch"></i></span>
                <span class="text"><?php echo app('translator')->get('Escrow'); ?></span>
            </a>
            <div class="sidebar-submenu <?php echo e(Route::is('user.escrow.new') || Route::is('user.escrow.list') || Route::is('user.escrow.get.offer.list') ? 'd-block' : ''); ?>">
                <ul class="sidebar-submenu-list">
                    <li class="sidebar-submenu-list__item <?php echo e(Route::is('user.escrow.new')  ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('user.escrow.new')); ?>" class="sidebar-submenu-list__link"><?php echo app('translator')->get("Create New"); ?></a>
                    </li>
                    <li class="sidebar-submenu-list__item <?php echo e(Route::is('user.escrow.list') ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('user.escrow.list')); ?>" class="sidebar-submenu-list__link"><?php echo app('translator')->get('My Escrow List'); ?></a>
                    </li>
                    <li class="sidebar-submenu-list__item <?php echo e(Route::is('user.escrow.get.offer.list') ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('user.escrow.get.offer.list')); ?>" class="sidebar-submenu-list__link"><?php echo app('translator')->get('Invited Escrow List'); ?></a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="sidebar-menu-list__item has-dropdown <?php echo e(Route::is('user.deposit.index') || Route::is('user.deposit.history') ? 'active' : ''); ?>">
            <a href="javascript:void(0)" class="sidebar-menu-list__link">
                <span class="icon"><i class="fa-solid fa-circle-dollar-to-slot"></i></span>
                <span class="text"><?php echo app('translator')->get('Deposit'); ?></span>
            </a>
            <div class="sidebar-submenu <?php echo e(Route::is('user.deposit.index') || Route::is('user.deposit.history') ? 'd-block' : ''); ?>">
                <ul class="sidebar-submenu-list">
                    <li class="sidebar-submenu-list__item <?php echo e(Route::is('user.deposit.index')  ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('user.deposit.index')); ?>" class="sidebar-submenu-list__link"><?php echo app('translator')->get("Deposit Now"); ?></a>
                    </li>
                    <li class="sidebar-submenu-list__item <?php echo e(Route::is('user.deposit.history') ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('user.deposit.history')); ?>" class="sidebar-submenu-list__link"><?php echo app('translator')->get('Deposit Log'); ?></a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="sidebar-menu-list__item has-dropdown <?php echo e(Route::is('user.withdraw') || Route::is('user.withdraw.history') ? 'active' : ''); ?>">
            <a href="javascript:void(0)" class="sidebar-menu-list__link">
                <span class="icon"><i class="fas fa-money-bill-alt"></i></span>
                <span class="text"><?php echo app('translator')->get('Withdraw'); ?></span>
            </a>
            <div class="sidebar-submenu <?php echo e(Route::is('user.withdraw') || Route::is('user.withdraw.history') ? 'd-block' : ''); ?>">
                <ul class="sidebar-submenu-list">
                    <li class="sidebar-submenu-list__item <?php echo e(Route::is('user.withdraw')  ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('user.withdraw')); ?>" class="sidebar-submenu-list__link"><?php echo app('translator')->get("Withdraw Now"); ?></a>
                    </li>
                    <li class="sidebar-submenu-list__item <?php echo e(Route::is('user.withdraw.history') ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('user.withdraw.history')); ?>" class="sidebar-submenu-list__link"><?php echo app('translator')->get("Withdraw Log"); ?></a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="sidebar-menu-list__item <?php echo e(Route::is('user.transactions') ? 'active' : ''); ?>">
            <a href="<?php echo e(route('user.transactions')); ?>" class="sidebar-menu-list__link">
                <span class="icon"><i class="fa-solid fa-arrow-right-arrow-left"></i></span>
                <span class="text"><?php echo app('translator')->get("Transactions"); ?></span>
            </a>
        </li>


        <li class="sidebar-menu-list__item has-dropdown <?php echo e(Route::is('ticket') || Route::is('ticket.open') || Route::is('ticket.view') ? 'active' : ''); ?>">
            <a href="javascript:void(0)" class="sidebar-menu-list__link">
                <span class="icon"><i class="fas fa-headset"></i></span>
                <span class="text"><?php echo app('translator')->get('Support Center'); ?></span>
            </a>
            <div class="sidebar-submenu <?php echo e(Route::is('ticket') || Route::is('ticket.open') || Route::is('ticket.view') ? 'd-block' : ''); ?>">
                <ul class="sidebar-submenu-list">
                    <li class="sidebar-submenu-list__item">
                        <a href="<?php echo e(route('ticket')); ?>" class="sidebar-submenu-list__link"><?php echo app('translator')->get("Ticket"); ?></a>
                    </li>
                    <li class="sidebar-submenu-list__item">
                        <a href="<?php echo e(route('ticket.open')); ?>" class="sidebar-submenu-list__link"><?php echo app('translator')->get("New Ticket"); ?></a>
                    </li>
                    
                        <li class="sidebar-submenu-list__item">
                            <a href="<?php echo e(route('user.help.center')); ?>" class="sidebar-submenu-list__link"><?php echo app('translator')->get('Video Guide'); ?> </a>
                        </li> 
                    
                </ul>
                
                
            </div>
        </li>
        
        
        
        

        <li class="sidebar-menu-list__item has-dropdown <?php echo e(Route::is('user.profile.setting') || Route::is('user.change.password') || Route::is('user.twofactor') ? 'active' : ''); ?>">
            <a href="javascript:void(0)" class="sidebar-menu-list__link">
                <span class="icon"><i class="fa-solid fa-gears"></i></span>
                <span class="text"><?php echo app('translator')->get('Setting'); ?></span>
            </a>
            <div class="sidebar-submenu <?php echo e(Route::is('user.profile.setting') || Route::is('user.change.password') || Route::is('user.twofactor') ? 'd-block' : ''); ?>">
                <ul class="sidebar-submenu-list">
                    <li class="sidebar-submenu-list__item">
                        <a href="<?php echo e(route('user.profile.setting')); ?>" class="sidebar-submenu-list__link"><?php echo app('translator')->get("Profile Setting"); ?></a>
                    </li>
                    <li class="sidebar-submenu-list__item">
                        <a href="<?php echo e(route('user.change.password')); ?>" class="sidebar-submenu-list__link"><?php echo app('translator')->get("Change Password"); ?>
                        </a>
                    </li>
                    <li class="sidebar-submenu-list__item">
                        <a href="<?php echo e(route('user.twofactor')); ?>" class="sidebar-submenu-list__link"><?php echo app('translator')->get("2Fa Security"); ?>
                        </a>
                    </li>
                </ul>
            </div>
        </li>
    </ul>
</div>
<?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/presets/default/partials/user/dashboard_sidebar_menu.blade.php ENDPATH**/ ?>