<?php $__env->startSection('content'); ?>
    <div class="dashboard-container-wrap">
        <div class="dashboard-body">
            <div class="container-fluid">
                <!-- < dashboard header -->
                <?php echo $__env->make($activeTemplate . 'partials.user.dashboard_header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <!-- dashboard header /> -->
                <div class="row gy-4 pb-4">
                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-sm-6">
                        <a class="d-block" href="<?php echo e(route('user.deposit.index')); ?>">
                            <div class="wizard-card d-flex flex-column gap--8 position-relative radius--24">
                                <div class="content-wrap d-flex align-items-center justify-content-between gap--12">
                                    <h6 class="title fw--700 fs--16 mb-0"><?php echo app('translator')->get('Balance'); ?></h6>

                                    <div
                                        class="icon-wrap d-flex justify-content-center align-items-center position-relative overflow-hidden z--1">
                                        <i class="fa-solid fa-coins"></i>
                                    </div>
                                </div>
                                <div class="amount-wrap">
                                    <h6 class="amount mb-2"><?php echo e($general->cur_sym); ?>

                                        <?php echo e(showAmount($user['balance'])); ?></h6>
                                    <p class=""><?php echo app('translator')->get('Total'); ?> <?php echo e(showAmount($user['balance']).' '. $general->cur_text); ?>

                                        </p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-sm-6">
                        <a class="d-block" href="<?php echo e(route('user.deposit.history')); ?>">
                            <div class="wizard-card d-flex flex-column gap--8 position-relative radius--24">
                                <div class="content-wrap d-flex align-items-center justify-content-between gap--12">
                                    <h6 class="title fw--700 fs--16 mb-0"><?php echo app('translator')->get('Deposit'); ?></h6>
                                    <div
                                        class="icon-wrap d-flex justify-content-center align-items-center position-relative overflow-hidden z--1">
                                        <i class="fa-solid fa-money-bill-1-wave"></i>
                                    </div>
                                </div>
                                <div class="amount-wrap">
                                    <h6 class="amount mb-2"><?php echo e($general->cur_sym); ?>

                                        <?php echo e(showAmount($user['total_deposit'])); ?></h6>
                                    <p class=""> <?php echo app('translator')->get('Total'); ?> <?php echo e(showAmount($user['total_deposit']).' '. $general->cur_text); ?>

                                        </p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-sm-6">
                        <a class="d-block" href="<?php echo e(route('user.withdraw.history')); ?>">
                            <div class="wizard-card d-flex flex-column gap--8 position-relative radius--24">
                                <div class="content-wrap d-flex align-items-center justify-content-between gap--12">
                                    <h6 class="title fw--700 fs--16 mb-0"><?php echo app('translator')->get('Withdraw'); ?></h6>
                                    <div
                                        class="icon-wrap d-flex justify-content-center align-items-center position-relative overflow-hidden z--1">
                                        <i class="fa-regular fa-file-lines"></i>
                                    </div>
                                </div>
                                <div class="amount-wrap">
                                    <h6 class="amount mb-2">
                                        <?php echo e($general->cur_sym . ' ' . showAmount($user['total_withdraw'])); ?>

                                    </h6>
                                    <p class="">
                                        <?php echo app('translator')->get('Total'); ?> <?php echo e(showAmount($user['total_withdraw']).' '. $general->cur_text); ?>

                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-sm-6">
                        <a class="d-block" href="<?php echo e(route('ticket.open')); ?>">
                            <div class="wizard-card d-flex flex-column gap--8 position-relative radius--24">
                                <div class="content-wrap d-flex align-items-center justify-content-between gap--12">
                                    <h6 class="title fw--700 fs--16 mb-0">
                                        <?php echo app('translator')->get('Support Ticket'); ?>
                                    </h6>
                                    <div
                                        class="icon-wrap d-flex justify-content-center align-items-center position-relative overflow-hidden z--1">
                                        <i class="fa-solid fa-ticket"></i>
                                    </div>
                                </div>
                                <div class="amount-wrap">
                                    <h6 class="amount mb-2"><?php echo e($user['total_ticket']); ?></h6>
                                    <p class=""><?php echo app('translator')->get('Open Ticket'); ?></p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-sm-6">
                        <a class="d-block" href="<?php echo e(route('ticket.open')); ?>">
                            <div class="wizard-card d-flex flex-column gap--8 position-relative radius--24">
                                <div class="content-wrap d-flex align-items-center justify-content-between gap--12">
                                    <h6 class="title fw--700 fs--16 mb-0">
                                        <?php echo app('translator')->get('Reply Ticket'); ?>
                                    </h6>
                                    <div
                                        class="icon-wrap d-flex justify-content-center align-items-center position-relative overflow-hidden z--1">
                                        <i class="fas fa-reply"></i>
                                    </div>
                                </div>
                                <div class="amount-wrap">
                                    <h6 class="amount mb-2"><?php echo e($user['reply_ticket']); ?></h6>
                                    <p class=""><?php echo app('translator')->get('Reply Ticket'); ?></p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-sm-6">
                        <a class="d-block" href="<?php echo e(route('ticket')); ?>">
                            <div class="wizard-card d-flex flex-column gap--8 position-relative radius--24">
                                <div class="content-wrap d-flex align-items-center justify-content-between gap--12">
                                    <h6 class="title fw--700 fs--16 mb-0">
                                        <?php echo app('translator')->get('View Ticket'); ?>
                                    </h6>
                                    <div
                                        class="icon-wrap d-flex justify-content-center align-items-center position-relative overflow-hidden z--1">
                                        <i class="fas fa-times-circle"></i>
                                    </div>
                                </div>
                                <div class="amount-wrap">
                                    <h6 class="amount mb-2"><?php echo e($user['close_ticket']); ?></h6>
                                    <p class=""><?php echo app('translator')->get('Close Ticket'); ?></p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-sm-6">
                        <a class="d-block" href="<?php echo e(route('user.escrow.list')); ?>">
                            <div class="wizard-card d-flex flex-column gap--8 position-relative radius--24">
                                <div class="content-wrap d-flex align-items-center justify-content-between gap--12">
                                    <h6 class="title fw--700 fs--16 mb-0">
                                        <?php echo app('translator')->get('Escrow'); ?>
                                    </h6>
                                    <div
                                        class="icon-wrap d-flex justify-content-center align-items-center position-relative overflow-hidden z--1">
                                        <i class="fas fa-handshake"></i>
                                    </div>
                                </div>
                                <div class="amount-wrap">
                                    <h6 class="amount mb-2"><?php echo e($escrow['total']); ?></h6>
                                    <p class=""><?php echo app('translator')->get('Total Escrow'); ?></p>
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-sm-6">
                        <a class="d-block" href="<?php echo e(route('user.escrow.list')); ?>">
                            <div class="wizard-card d-flex flex-column gap--8 position-relative radius--24">
                                <div class="content-wrap d-flex align-items-center justify-content-between gap--12">
                                    <h6 class="title fw--700 fs--16 mb-0"><?php echo app('translator')->get('Not Accepted Escrow'); ?></h6>

                                    <div
                                        class="icon-wrap d-flex justify-content-center align-items-center position-relative overflow-hidden z--1">
                                        <i class="fas fa-handshake-slash"></i>
                                    </div>
                                </div>
                                <div class="amount-wrap">
                                    <h6 class="amount mb-2"><?php echo e($escrow['not_accepted']); ?></h6>
                                    <p class=""><?php echo app('translator')->get('Total Not Accepted'); ?></p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-sm-6">
                        <a class="d-block" href="<?php echo e(route('user.escrow.list')); ?>">
                            <div class="wizard-card d-flex flex-column gap--8 position-relative radius--24">
                                <div class="content-wrap d-flex align-items-center justify-content-between gap--12">
                                    <h6 class="title fw--700 fs--16 mb-0"><?php echo app('translator')->get('Running Escrow'); ?></h6>
                                    <div
                                        class="icon-wrap d-flex justify-content-center align-items-center position-relative overflow-hidden z--1">
                                        <i class="fas fa-redo"></i>
                                    </div>
                                </div>
                                <div class="amount-wrap">
                                    <h6 class="amount mb-2"><?php echo e($escrow['running']); ?></h6>
                                    <p class=""><?php echo app('translator')->get('Total Running'); ?></p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-sm-6">
                        <a class="d-block" href="<?php echo e(route('user.escrow.list')); ?>">
                            <div class="wizard-card d-flex flex-column gap--8 position-relative radius--24">
                                <div class="content-wrap d-flex align-items-center justify-content-between gap--12">
                                    <h6 class="title fw--700 fs--16 mb-0">
                                        <?php echo app('translator')->get('Completed Escrow'); ?>
                                    </h6>

                                    <div
                                        class="icon-wrap d-flex justify-content-center align-items-center position-relative overflow-hidden z--1">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                </div>
                                <div class="amount-wrap">
                                    <h6 class="amount mb-2"><?php echo e($escrow['dispatched']); ?></h6>
                                    <p class=""><?php echo app('translator')->get('Total Completed'); ?></p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-sm-6">
                        <a class="d-block" href="<?php echo e(route('user.escrow.list')); ?>">
                            <div class="wizard-card d-flex flex-column gap--8 position-relative radius--24">
                                <div class="content-wrap d-flex align-items-center justify-content-between gap--12">
                                    <h6 class="title fw--700 fs--16 mb-0">
                                        <?php echo app('translator')->get('Disputed Escrow'); ?>
                                    </h6>

                                    <div
                                        class="icon-wrap d-flex justify-content-center align-items-center position-relative overflow-hidden z--1">
                                        <i class="fas fa-pause-circle"></i>
                                    </div>
                                </div>
                                <div class="amount-wrap">
                                    <h6 class="amount mb-2"><?php echo e($escrow['disputed']); ?></h6>
                                    <p class=""><?php echo app('translator')->get('Total Disputed'); ?></p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-sm-6">
                        <a class="d-block" href="<?php echo e(route('user.escrow.list')); ?>">
                            <div class="wizard-card d-flex flex-column gap--8 position-relative radius--24">
                                <div class="content-wrap d-flex align-items-center justify-content-between gap--12">
                                    <h6 class="title fw--700 fs--16 mb-0">
                                        <?php echo app('translator')->get('Canceled Escrow'); ?>
                                    </h6>

                                    <div
                                        class="icon-wrap d-flex justify-content-center align-items-center position-relative overflow-hidden z--1">
                                        <i class="fas fa-window-close"></i>
                                    </div>
                                </div>
                                <div class="amount-wrap">
                                    <h6 class="amount mb-2"><?php echo e($escrow['canceled']); ?></h6>
                                    <p class=""><?php echo app('translator')->get('Total Canceled'); ?></p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="row m-0">
                <div class="col-lg-12">
                    <div class="tbl-wrap">

                        <h6 class="mb-4"><?php echo app('translator')->get('Recent Escrow'); ?></h6>
                        <table class="table table--responsive--lg">
                            <thead>
                                <tr>
                                    <th><?php echo app('translator')->get('Title'); ?></th>
                                    <th><?php echo app('translator')->get('Category'); ?></th>
                                    <th><?php echo app('translator')->get('Amount with Charge'); ?></th>
                                    <th><?php echo app('translator')->get('Payer of Charges'); ?></th>
                                    <th><?php echo app('translator')->get('Number'); ?></th>
                                    <th><?php echo app('translator')->get('Buyer - Seller'); ?></th>
                                    <th><?php echo app('translator')->get('Status'); ?></th>
                                    <th><?php echo app('translator')->get('Action'); ?></th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php $__empty_1 = true; $__currentLoopData = $escrows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td data-label="Title"> <?php echo e(__($item->title)); ?> </td>
                                        <td> <?php echo e(__($item?->category?->name ?? '')); ?> </td>
                                        <td data-label="Amount"><?php echo e($general->cur_sym); ?><?php echo e(showAmount($item->amount + $item->charge)); ?></td>
                                        <td data-label="Charge Payer">
                                            <?php if($item->charge_sender == 1): ?>
                                                <?php echo app('translator')->get('Seller'); ?>
                                            <?php elseif($item->charge_sender == 2): ?>
                                                <?php echo app('translator')->get('Buyer'); ?>
                                            <?php else: ?>
                                                <?php echo app('translator')->get('50% - 50%'); ?>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo e(__($item->escrow_number)); ?></td>

                                        <td>
                                            <?php if($item->seller_id == auth()->user()->id): ?>
                                                <span><?php echo app('translator')->get('Selling to'); ?>
                                                    <?php echo e(__($item->buyer?->username ?? $item->mail_invitation)); ?>

                                                </span>
                                            <?php else: ?>
                                                <span><?php echo app('translator')->get('Buying from'); ?>
                                                    <?php echo e(__($item->seller?->username ?? $item->mail_invitation)); ?>

                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <td data-label="Action">
                                            <?php if($item->status == 0): ?>
                                                <span class="badge badge--warning"><?php echo app('translator')->get('Not Accepted'); ?></span>
                                            <?php elseif($item->status == 1): ?>
                                                <span class="badge badge--success"><?php echo app('translator')->get('Dispatched'); ?></span>
                                            <?php elseif($item->status == 2): ?>
                                                <span class="badge badge--success"><?php echo app('translator')->get('Accepted'); ?></span>
                                            <?php elseif($item->status == 3): ?>
                                                <span class="badge badge--primary"><?php echo app('translator')->get('Disputed'); ?></span>
                                            <?php else: ?>
                                                <span class="badge badge--danger"><?php echo app('translator')->get('Canceled'); ?></span>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <a href="<?php echo e(route('user.escrow.details', $item->id)); ?>"
                                                class="tbl-btn--sm p-3 btn btn--sm btn--base"><i class="fas fa-eye"></i></a>
                                        </td>

                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td class="text-muted text-center text--white" colspan="100%">
                                            <?php echo e(__($emptyMessage)); ?>

                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($activeTemplate . 'layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/presets/default/user/dashboard.blade.php ENDPATH**/ ?>