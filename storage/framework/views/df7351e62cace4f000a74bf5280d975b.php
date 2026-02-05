<nav class="sidebar" id="sidebar" x-data="{ open_utility: <?php echo e(request()->routeIs('admin.utility.*') ? 'true' : 'false'); ?>, open_pages: <?php echo e(request()->routeIs('admin.pages.*') ? 'true' : 'false'); ?>, open_master: <?php echo e(request()->routeIs('admin.jenis-barang.*') ? 'true' : 'false'); ?> }">
    <div class="sidebar-header">
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="brand-logo">
            <i class="bi bi-grid-1x2-fill me-2"></i>
            <span>SIAD Admin</span>
        </a>
    </div>
    
    <div class="sidebar-menu">
        <div class="menu-label">Menu Utama</div>
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>
        <a href="<?php echo e(route('admin.barang.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.barang.*') ? 'active' : ''); ?>">
            <i class="bi bi-box-seam"></i><span>Barang</span>
        </a>

        <div class="menu-label">Pengaturan</div>
        <a href="#" @click.prevent="open_pages = !open_pages" class="nav-link" :class="{ 'active': open_pages }">
            <i class="bi bi-layout-text-window-reverse"></i><span>Manajemen Hal.</span>
            <i class="bi bi-chevron-down dropdown-arrow" :class="{ 'rotate-180': open_pages }"></i>
        </a>
        <div class="submenu" x-show="open_pages" x-transition>
            <a href="<?php echo e(route('admin.pages.homepageManager.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.pages.homepageManager.*') ? 'active' : ''); ?>">Beranda</a>
            <a href="<?php echo e(route('admin.pages.menuManager.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.pages.menuManager.*') ? 'active' : ''); ?>">Menu</a>
        </div>

        <a href="#" @click.prevent="open_utility = !open_utility" class="nav-link" :class="{ 'active': open_utility }">
            <i class="bi bi-tools"></i><span>Utility</span>
            <i class="bi bi-chevron-down dropdown-arrow" :class="{ 'rotate-180': open_utility }"></i>
        </a>
        <div class="submenu" x-show="open_utility" x-transition>
            <a href="<?php echo e(route('admin.utility.labelGenerator')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.utility.labelGenerator') ? 'active' : ''); ?>">Label Generator</a>
            <a href="<?php echo e(route('admin.utility.imageManager.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.utility.imageManager.*') ? 'active' : ''); ?>">Kelola Gambar</a>
        </div>
    </div>

    <div class="sidebar-footer">
         <a href="#" class="nav-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-left"></i><span>Logout</span>
        </a>
        <form id="logout-form" action="<?php echo e(route('admin.logout')); ?>" method="POST" style="display: none;">
            <?php echo csrf_field(); ?>
        </form>
    </div>
</nav>
<?php /**PATH C:\laragon\www\desapp\resources\views/layouts/partials/admin-sidebar.blade.php ENDPATH**/ ?>