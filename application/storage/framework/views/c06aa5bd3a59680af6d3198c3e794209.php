<link href="<?php echo e(asset('assets/common/css/iziToast.min.css')); ?>" rel="stylesheet">
<link href="<?php echo e(asset('assets/common/css/iziToast_custom.css')); ?>" rel="stylesheet">
<script src="<?php echo e(asset('assets/common/js/iziToast.min.js')); ?>"></script>

<script>
    "use strict";
    const colors = {
        success: '#28c76f',
        error: '#eb2222',
        warning: '#ff9f43',
        info: '#1e9ff2',
    }

    const icons = {
        success: 'fas fa-check-circle',
        error: 'fas fa-times-circle',
        warning: 'fas fa-exclamation-triangle',
        info: 'fas fa-exclamation-circle',
    }

    const notifications = JSON.parse('<?php echo e(json_encode(session('notify', []))); ?>'.replace(/&quot;/g, '"'));
    const errors = JSON.parse('<?php echo e(json_encode($errors ? collect($errors->all())->unique() : [])); ?>'.replace(/&quot;/g, '"'));


    const triggerToaster = (status, message) => {
        iziToast[status]({
            title: status.charAt(0).toUpperCase() + status.slice(1),
            message: message,
            position: "topRight",
            backgroundColor: '#fff',
            icon: icons[status],
            iconColor: colors[status],
            progressBarColor: colors[status],
            titleSize: '1rem',
            messageSize: '1rem',
            titleColor: '#474747',
            messageColor: '#a2a2a2',
            timeout: 1500
        });
    }

    if (notifications.length) {
        notifications.forEach(element => {
            triggerToaster(element[0], element[1]);
        });
    }

    if (errors.length) {
        errors.forEach(error => {
            triggerToaster('error', error);
        });
    }

    function notify(status, message) {
        if (typeof message == 'string') {
            triggerToaster(status, message);
        } else {
            $.each(message, (i, val) => triggerToaster(status, val));
        }
    }
</script>

<?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/includes/notify.blade.php ENDPATH**/ ?>