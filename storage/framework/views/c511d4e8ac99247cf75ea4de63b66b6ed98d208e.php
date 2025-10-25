<?php
$storeTimings = helper::getStoreTimings($storeinfo->id);

$delivery_types = explode(',', helper::appdata($storeinfo->id)->delivery_type);
if (Session::has('table_id')) {
    $delivery_types = [3];
}
?>

<style>
/* === Header compacto === */
.header-main{
  padding:6px 0;              /* ↓ alto del header */
  border-bottom:1px solid rgba(0,0,0,.06);
}

/* Ajuste de la barra interna */
.header-main .Navbar{
  min-height:56px;            /* altura mínima compacta */
  display:flex;
  align-items:center;
  justify-content:space-between;
}

/* Logo más pequeño para reducir alto total */
.header-main .logo img{
  max-height:70px;            /* ajústalo a 34–42px a tu gusto */
  height:auto;
  width:auto;
}

/* Opcional: compactar los items del menú */
.header-main .header-menu-items > li > a{
  padding-top:.35rem;
  padding-bottom:.35rem;
  line-height:1.2;
}

/* Si el header es fixed-top, empuja el body para que no lo tape */
body{
  padding-top:64px;           /* ≈ min-height (56) + padding */
}

/* En móviles, mantenlo igual de compacto */
@media (max-width: 576px){
  .header-main{ padding:6px 0; }
  .header-main .logo img{ max-height:34px; }
  body{ padding-top:60px; }
}
</style>

<header>
    <div class="header-main fixed-top">
        <?php if(env('Environment') == 'sendbox'): ?>
        <div class="sale">
            <div class="container">
                <div class="d-block d-md-flex justify-content-center align-items-center">
                    <p class="text-center"> <a href="#" target="_blank"></a></p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="container">
            <div class="Navbar">
                <a href="<?php echo e(URL::to(@$storeinfo->slug)); ?>" class="logo mx-2">
                    <img src="<?php echo e(helper::image_path(helper::appdata(@$storeinfo->id)->logo)); ?>" alt="">
                </a>

                <div class="d-flex align-items-center gap-3">
                    <nav class="align-items-center <?php echo e(session()->get('direction') == 2 ? 'menu-rtl' : 'menu'); ?>">
                        <div id="deletebtn">
                            <i class="fa-solid fa-xmark"></i>
                        </div>
                        <ul class="navbar-nav header-menu-items">
                            <li class="nav-item dropdown header-dropdown-menu px-4">
                                <a class="nav-link <?php echo e(request()->is(@$storeinfo->slug) ? 'active' : ''); ?> <?php echo e(request()->is('/') ? 'active' : ''); ?>" href="<?php echo e(URL::to(@$storeinfo->slug)); ?>">
                                    <?php echo e(trans('labels.home')); ?>

                                </a>
                            </li>
                            <li class="nav-item dropdown header-dropdown-menu px-4">
                                <a class="nav-link <?php echo e(request()->is(@$storeinfo->slug.'/aboutus') ? 'active' : ''); ?> <?php echo e(request()->is('aboutus') ? 'active' : ''); ?>" href="<?php echo e(URL::to(@$storeinfo->slug . '/aboutus')); ?>">
                                    <?php echo e(trans('labels.about_us')); ?>

                                </a>
                            </li>
                            <li class="nav-item dropdown header-dropdown-menu px-4">
                                <a class="nav-link <?php echo e(request()->is(@$storeinfo->slug.'/contact') ? 'active' : ''); ?> <?php echo e(request()->is('contact') ? 'active' : ''); ?>" href="<?php echo e(URL::to(@$storeinfo->slug . '/contact')); ?>">
                                    <?php echo e(trans('labels.contact_us')); ?>

                                </a>
                            </li>

                            <li class="nav-item dropdown header-dropdown-menu px-4">
                                <a href="javascript:void(0)" class="nav-link" data-bs-toggle="modal" data-bs-target="#searchModal">
                                    <i class="fa fa-search" aria-hidden="true"></i>
                                </a>
                            </li>
                            <!-- Bloque de acceso al carrito -->
                            <li class="nav-item dropdown header-dropdown-menu px-4 d-flex align-items-center">
                                <a class="nav-link position-relative <?php echo e(request()->is(@$storeinfo->slug.'/cart') ? 'active' : ''); ?> <?php echo e(request()->is('cart') ? 'active' : ''); ?>" href="<?php echo e(URL::to(@$storeinfo->slug . '/cart')); ?>">
                                    <span>
                                        <i class="fa fa-shopping-cart"></i> <?php echo e(trans('labels.my_cart')); ?>

                                    </span>
                                    <span class="cart-counting mx-2" id="cartcount"><?php echo e(helper::getcartcount($storeinfo->id, @Auth::user()->id)); ?></span>
                                </a>
                            </li>

                            <?php if(App\Models\SystemAddons::where('unique_identifier', 'customer_login')->first() != null &&
                                App\Models\SystemAddons::where('unique_identifier', 'customer_login')->first()->activated == 1): ?>
                                <?php if(Auth::user() && Auth::user()->type == 3): ?>
                                    <li class="nav-item dropdown header-dropdown-menu px-4 d-flex align-items-center d-lg-none">
                                        <a class="nav-link position-relative" href="<?php echo e(URL::to($storeinfo->slug . '/profile/')); ?>">
                                            <span><?php echo e(trans('labels.profile')); ?></span>
                                        </a>
                                    </li>
                                    <li class="nav-item dropdown header-dropdown-menu px-4 d-flex align-items-center d-lg-none">
                                        <a class="nav-link position-relative" href="<?php echo e(URL::to($storeinfo->slug . '/logout/')); ?>">
                                            <span><?php echo e(trans('labels.logout')); ?></span>
                                        </a>
                                    </li>
                                    <a href="" class="login-button-mobile login-buuton d-lg-none"><i class="fa fa-user ms-3"></i> <?php echo e(Auth::user()->name); ?></a>
                                <?php else: ?>
                                    <a href="<?php echo e(URL::to($storeinfo->slug . '/login/')); ?>" class="login-button-mobile login-buuton d-lg-none"><?php echo e(trans('labels.login')); ?></a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </ul>
                    </nav>

                    <?php if(App\Models\SystemAddons::where('unique_identifier', 'language')->first() != null &&
                        App\Models\SystemAddons::where('unique_identifier', 'language')->first()->activated == 1): ?>
                        <div class="btn-group">
                            <a class="nav-link d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="<?php echo e(helper::image_path(session()->get('flag'))); ?>" alt="" class="language-dropdown-image">
                            </a>
                            <ul class="dropdown-menu user-dropdown-menu <?php echo e(session()->get('direction') == 2 ? 'drop-menu-rtl' : 'drop-menu'); ?>">
                                <?php $__currentLoopData = helper::listoflanguage(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $languagelist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li>
                                        <a class="dropdown-item language-items d-flex text-start" href="<?php echo e(URL::to('/lang/change?lang=' . $languagelist->code)); ?>">
                                            <img src="<?php echo e(helper::image_path($languagelist->image)); ?>" alt="" class="language-items-img">
                                            <span class="px-2"><?php echo e($languagelist->name); ?></span>
                                        </a>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if(App\Models\SystemAddons::where('unique_identifier', 'customer_login')->first() != null &&
                        App.Models\SystemAddons::where('unique_identifier', 'customer_login')->first()->activated == 1): ?>
                        <?php if(Auth::user() && Auth::user()->type == 3): ?>
                            <a class="nav-link d-flex align-items-center mx-2 mx-md-0 d-none d-lg-block text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="<?php echo e(helper::image_path(@Auth::user()->image)); ?>" alt="" class="profile_image">
                            </a>
                            <ul class="dropdown-menu user-dropdown-menu">
                                <li>
                                    <a class="dropdown-item language-items" href="<?php echo e(URL::to($storeinfo->slug . '/profile/')); ?>">
                                        <i class="fa fa-user"></i>
                                        <p><?php echo e(trans('labels.profile')); ?></p>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item language-items" href="<?php echo e(URL::to($storeinfo->slug . '/logout/')); ?>">
                                        <i class="fa-solid fa-right-from-bracket"></i>
                                        <p><?php echo e(trans('labels.logout')); ?></p>
                                    </a>
                                </li>
                            </ul>
                        <?php else: ?>
                            <a href="<?php echo e(URL::to($storeinfo->slug . '/login/')); ?>" class="login-buuton d-none d-lg-block"><?php echo e(trans('labels.login')); ?></a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="bg-layer"></div>
        </div>
    </div>
</header>
<!--------------- mobile menu Section start ------------------>
<div class="mobile-menu-footer d-lg-none">
    <ul class="d-flex align-items-center mobile-menu-active p-0 m-0">
        <li class="nav-link position-relative">
            <a class="<?php echo e(request()->is(@$storeinfo->slug) ? 'active' : ''); ?> <?php echo e(request()->is('/') ? 'active' : ''); ?>" href="<?php echo e(URL::to(@$storeinfo->slug)); ?>">
                <i class="fa-light fa-house"></i>
                <span class="act-8"><?php echo e(trans('labels.home')); ?></span>
            </a>
        </li>
        <li class="nav-link position-relative">
            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#searchModal">
                <i class="fa-light fa-search"></i>
                <span class="act-8"><?php echo e(trans('labels.search')); ?></span>
            </a>
        </li>
        <?php if(request()->route()->getName() == 'front.home'): ?>
        <li class="nav-link position-relative">
            <a href="javascript:void(0)" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasBottom" aria-controls="offcanvasBottom">
                <i class="fa-light fa-box-archive"></i>
                <span class="act-8"><?php echo e(trans('labels.menu')); ?></span>
            </a>
        </li>
        <?php endif; ?>
        <li class="nav-link position-relative">
            <a href="<?php echo e(URL::to(@$storeinfo->slug . '/cart')); ?>" class="<?php echo e(request()->is(@$storeinfo->slug.'/cart') ? 'active' : ''); ?>">
                <i class="fa-light fa-bag-shopping position-relative">
                    <div class="cart-3 mx-2 d-lg-none " id="cartcount_mobile"><?php echo e(helper::getcartcount($storeinfo->id, @Auth::user()->id)); ?></div>
                </i>
                <span><?php echo e(trans('labels.menu_cart')); ?></span>
            </a>
        </li>
        <li class="nav-link position-relative">
            <a href="javascript:void(0)" class="togl-btn text-dark toggle_button">
                <i class="fa-light fa-ellipsis-vertical fs-6"></i>
                <span><?php echo e(trans('labels.more')); ?></span>
            </a>
        </li>
    </ul>
</div>
<!--------------- mobile menu Section End ------------------><?php /**PATH /home/u806400198/domains/web-vasquez.com/public_html/resources/views/front/theme/header.blade.php ENDPATH**/ ?>