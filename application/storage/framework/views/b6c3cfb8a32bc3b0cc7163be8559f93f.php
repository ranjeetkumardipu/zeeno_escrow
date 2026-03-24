<?php
   $blogOneContent = getContent('blog_one.content',true);
    $blogOneElements = getContent('blog_one.element',false,3,true);?>

<section class="news-section py-100">
    <div class="container">
        <div class="row gy-5 justify-content-center">
            <div class="col-xl-7 col-lg-8 col-md-10">
                <div class="section-content-4 d-flex justify-content-center flex-column align-items-center mb-60">
                    <div class="d-inline-flex heading--wrap">
                        <h6 class="heading text--base text-center text--upper"><?php echo e(__($blogOneContent->data_values->heading)); ?></h6>
                    </div>
                    <h6 class="title wow animate__animated animate__fadeInUp text-center fs--32 fw--700 splite-text"
                        data-splitting data-wow-delay="0.2s"><?php echo e(__($blogOneContent->data_values->subheading)); ?></h6>
                    <p class="subtitle wow animate__animated animate__fadeInUp text-center fs-16 fw--400 w--80"
                        data-wow-delay="0.3s"><?php echo e(__(strWords($blogOneContent->data_values->description,30))); ?></p>
                </div>
            </div>
        </div>

        <div class="row justify-content-center gy-4">
            <?php $__currentLoopData = $blogOneElements ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6">                <div class="blog-card">
                    <div class="thumb">
                        <img class="fit--img" src="<?php echo e(getImage(getFilePath('blog_one').'/'."thumb_".$item->data_values->blog_image)); ?>" alt="...">
                        <img class="fit--img" src="<?php echo e(getImage(getFilePath('blog_one').'/'."thumb_".$item->data_values->blog_image)); ?>" alt="...">
                    </div>
                    <div class="blog-content">
                        <a href="<?php echo e(route('blog.details', ['slug' => slug($item->data_values->title), 'id' => $item->id])); ?>">
                            <h5 class="title fs--24 fw--600"><?php echo e(__(strLimit($item->data_values->title,50))); ?></h5>
                        </a>
                        <div class="fs--16 mb-30">
                            <?php
                                echo (strLimit($item->data_values->description,140))
                            ?>
                        </div>
                        <ul class="date--wrap radius--4 d-flex  justify-content-between align-items-center">
                            <li class="d-flex justify-content-start align-items-center gap--12">
                                <i class="fa-solid fa-calendar"></i>
                                <p class="text--white mb-0 fs--14 fw--400"><?php echo app('translator')->get('Post On'); ?> <?php echo e(showDateTime($item->created_at,"dM, Y")); ?></p>
                            </li>
                            <li class="d-flex justify-content-start align-items-center gap--12">
                                <i class="fa-solid fa-user"></i>
                                <p class="text--white fs--14 fw--400"><?php echo e($item->data_values->author); ?></p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>



<?php /**PATH /home/u656950068/domains/escrow.zeenotech.com/public_html/application/resources/views/presets/default/sections/blog_one.blade.php ENDPATH**/ ?>