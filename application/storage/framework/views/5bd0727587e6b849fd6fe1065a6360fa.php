<?php
    $marqueElements = getContent('marque.element', false, 15);
?>

<div class="marque--section pb-100">
    <div class="container">
        <div class="marque---wrap">
            <div class="marque--slider left-marq">
                <?php $__currentLoopData = $marqueElements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <ul class="marquee--item">
                        <li>
                            <img src="<?php echo e(getImage(getFilePath('marque').'/'.$item->data_values->image)); ?>" alt="<?php echo e($item->data_values->image); ?>">
                        </li>
                    </ul>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div><?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/presets/default/sections/marque.blade.php ENDPATH**/ ?>