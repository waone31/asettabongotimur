<!-- Modern Dynamic Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top modern-navbar">
    <div class="container">
        <a class="navbar-brand fw-bold text-white d-flex align-items-center" href="#" style="text-shadow: 0 2px 4px rgba(0,0,0,0.3);">

            <span class="brand-text">DESA APP</span>
        </a>
        <button class="navbar-toggler modern-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <?php $__currentLoopData = $publicMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold modern-nav-link" href="<?php echo e(url($menu['path'])); ?>">
                            <span class="nav-text"><?php echo e($menu['name']); ?></span>
                        </a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </div>
</nav>
<?php /**PATH C:\laragon\www\desapp\resources\views/public/partials/navbar.blade.php ENDPATH**/ ?>