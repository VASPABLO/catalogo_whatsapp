<?php $__env->startSection('content'); ?>
<main>
    
<style>
    .floating-btn {
        padding: 5px 10px;
        display: flex;
        position: absolute;
        bottom: 50px;
        right: 50px;
        border-radius: 5px 0px 0px 5px;
        align-items: center;
        justify-content: center;
        background: white;
    }
    .open { color: green; }
    .closed { color: red; }
    
    #storeStatusBtn i{
        margin: 0px 5px;
    }
    
    .close {
        color: #aaa;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
    }
    .close:hover,.close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }
    
    .table-active { background-color: #dff0d8; }

    @media (max-width: 600px) {
        .floating-btn {
            width: auto;
            padding: 10px;
            font-size: 0.9em;
        }
    }

    /* 🔹 Header más compacto (reduce el alto de la franja blanca) */
    .header, .navbar, .top-header {
        padding-top: 5px;
        padding-bottom: 5px;
        min-height: 40px;
    }
    .header img, .navbar img, .top-header img {
        max-height: 20px;  /* ajusta 18–28px a gusto */
        height: auto;
    }

    /* 🔹 Carrusel de Blogs: que todas las cards estiren igual y la imagen sea uniforme */
    .blogs-slider .owl-stage {
        display: flex;
        align-items: stretch;
    }
    .blogs-slider .item,
    .blogs-slider .card {
        height: 100%;
    }
    .blogs-slider .card img {
        width: 100%;
        height: 220px;   /* ajustable 180–260px */
        object-fit: cover;
    }
</style>
    

<?php
$delivery_types = explode(',', helper::appdata($storeinfo->id)->delivery_type);
if (Session::has('table_id')) {
    $delivery_types = [3];
}
?>

    
<!-- 🔹 Contenido principal condicionado -->
<?php if(
    count(helper::footer_features(@$storeinfo->id)) > 0 ||
    (count($getcategory) > 0 && count($getitem) > 0) ||
    count($bannerimage) > 0 ||
    count($blogs) > 0
): ?>

    
    <?php if(helper::appdata($storeinfo->id)->banner != null): ?>
    <section class="mt-0 position-relative">
        <div class="theme-1">
            <img src="<?php echo e(helper::image_path(helper::appdata($storeinfo->id)->banner)); ?>" alt="">
        </div>
        <div class="leyer">
            <div class="container">
                <div class="theme-1banner-text">
                    <h1 class="col-md-6 col-11 col-lg-9 col-xl-6 text-center m-auto">
                        <?php echo e(helper::appdata($storeinfo->id)->description); ?>

                    </h1>
                </div>
                <button id="storeStatusBtn" class="btn btn-primary floating-btn" data-bs-toggle="modal" data-bs-target="#infomodal" style="background-color: white; color: black;">
                    <i class="fas fa-dot-circle <?php echo e(helper::getStoreStatus($storeinfo->id) == 'Abierto' ? 'open' : 'closed'); ?>" aria-hidden="true"></i>
                    <span><?php echo e(helper::getStoreStatus($storeinfo->id)); ?></span>
                    <i class="fas fa-clock"></i>
                </button>
            </div>
        </div>
    </section>
    <?php endif; ?>
    

    
    <?php if(count(helper::footer_features(@$storeinfo->id)) > 0): ?>
    <section class="bg-light py-3 mt-0">
        <div class="container">
            <div class="row my-1 justify-content-center align-items-center overflow-hidden">
                <?php $__currentLoopData = helper::footer_features(@$storeinfo->id); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-lg-3 col-sm-6 col-12">
                    <div class="card footer-card">
                        <div class="card-body d-flex align-items-center">
                            <h2 class="px-3 py-1 fs-3 theme1quality-image"><?php echo $feature->icon; ?></h2>
                            <div class="quality-content">
                                <h3><?php echo e($feature->title); ?></h3>
                                <p><?php echo e($feature->description); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
    

    
    <?php if(count($bannerimage) > 0): ?>
    <section class="banner-slider-section">
        <div class="container">
            <div class="row py-5">
                <div class="col">
                    <div class="owl-carousel banner-imges-slider owl-theme">
                        <?php $__currentLoopData = $bannerimage; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="item">
                            <div class="overflow-hidden rounded-5">
                                <img src="<?php echo e(helper::image_path($image->banner_image)); ?>" alt="" class="rounded-5">
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>
    

    
    <?php if(count($getcategory) > 0 && count($getitem) > 0): ?>
    <section class="theme-1-margin-top">
        <div class="container">
            <h3 class="page-title mb-1"><?php echo e(trans('labels.our_products')); ?></h3>
            <p class="page-subtitle line-limit-2 mt-0">
                <?php echo e(trans('labels.our_products_desc')); ?>

            </p>

            <ul class="navgation_lower overflow-auto theme-1-category-card py-3 m-0 flex-lg-wrap">
                <?php $__currentLoopData = $getcategory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $check_cat_count = 0; ?>
                    <?php $__currentLoopData = $getitem; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($category->id == $item->cat_id): ?>
                            <?php $check_cat_count++; ?>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($check_cat_count > 0): ?>
                        <li class="<?php echo e($key == 0 ? 'active1' : ''); ?> mb-4 mx-lg-0 mx-4 theme-1category-width" id="specs-<?php echo e($category->id); ?>">
                            <div class="theme-1active">
                                <img src="<?php echo e(helper::image_path($category->image)); ?>" alt="">
                                <p class="act-1 line-2"><?php echo e($category->name); ?></p>
                            </div>
                        </li>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>

            <?php if(helper::appdata($storeinfo->id)->template_type == 1): ?>
                <?php echo $__env->make('front.template-1.theme-grid', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php else: ?>
                <?php echo $__env->make('front.template-1.theme-list', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    

    
    <section class="theme-1-margin-top mb-5">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="subscription-main position-relative w-100 overflow-hidden">
                        <div class="overflow-hidden rounded-5">
                            <img src="<?php echo e(helper::image_path(helper::appdata($storeinfo->id)->subscribe_background)); ?>" class="img-fluid subscription-image rounded-2" style="width: 100%; height: auto;">
                            <div class="caption-subscription col-md-7 col-lg-6"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    

    
    <?php if(App\Models\SystemAddons::where('unique_identifier', 'blog')->first() != null &&
         App\Models\SystemAddons::where('unique_identifier', 'blog')->first()->activated == 1): ?>

        <?php
            $blog = ($storeinfo->allow_without_subscription == 1)
                ? 1
                : (@helper::get_plan($storeinfo->id)->blogs ?? 0);
        ?>

        <?php if($blog == 1 && count($blogs) > 0): ?>
        <section class="bg-light theme-1-margin-top">
            <div class="container overflow-hidden">
                <div class="row blogs-card">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="page-title mb-1"><?php echo e(trans('labels.blogs')); ?></h3>
                            <p class="page-subtitle line-limit-2 mb-4">
                                <?php echo e(trans('labels.blog_desc')); ?>

                            </p>
                        </div>
                        <div class="col-4 d-flex justify-content-end align-items-center">
                            <a href="<?php echo e(URL::to('/blog-list')); ?>" class="border text-dark p-1 rounded-3">
                                <span class="fs-8 p-1"><?php echo e(trans('labels.view_all')); ?></span>
                            </a>
                        </div>
                    </div>

                    <div class="col">
                        <div class="owl-carousel blogs-slider owl-theme">
                            <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blogItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(URL::to('/blog-details-'.$blogItem->slug)); ?>">
                                <div class="item">
                                    <div class="card h-100 rounded-5">
                                        <img src="<?php echo e(helper::image_path($blogItem->image)); ?>" alt="" class="rounded-5">
                                        <div class="card-body py-4">
                                            <div class="d-flex justify-content-between">
                                                <div class="blog-admin d-flex align-items-center gap-2">
                                                    <i class="fa-regular fa-user"></i>
                                                    <span><?php echo e($storeinfo->name); ?></span>
                                                </div>
                                                <div class="blog-deta d-flex align-items-center gap-2">
                                                    <i class="fa-regular fa-calendar"></i>
                                                    <span><?php echo e(helper::date_format($blogItem->created_at)); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <?php endif; ?>
    <?php endif; ?>
    

<?php else: ?>
    <?php echo $__env->make('front.nodata', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php endif; ?>

</main>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src="<?php echo e(url(env('ASSETSPATHURL') . 'web-assets/js/custom/cart.js')); ?>" type="text/javascript"></script>

<script>
// 🔹 Carrusel infinito y suave (desplazamiento continuo) para los blogs
$(function(){
    $('.blogs-slider').owlCarousel({
        loop: true,
        nav: false,
        dots: false,
        margin: 16,
        autoplay: true,
        autoplayTimeout: 0,        // 0/1 para “sin pausas”
        autoplaySpeed: 9000,       // velocidad media del desplazamiento
        smartSpeed: 9000,
        slideTransition: 'linear', // movimiento continuo
        autoplayHoverPause: true,
        responsive: {
            0:   { items: 1 },
            576: { items: 2 },
            992: { items: 3 }
        }
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.theme.default', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u806400198/domains/web-vasquez.com/public_html/resources/views/front/template-1/index.blade.php ENDPATH**/ ?>