<header class="admin-header no-print">
    <button class="btn btn-light d-lg-none me-3" id="sidebarToggle"><i class="bi bi-list"></i></button>
    
    <h5 class="mb-0 fw-bold d-none d-md-block"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h5>
    
    <div class="ms-auto" x-data="{ open: false }">
        <button @click="open = !open" class="btn btn-light">
            <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(Auth::guard('admin')->user()->username ?? 'A')); ?>&background=4f46e5&color=fff&size=32" class="rounded-circle" width="32" height="32" alt="user">
            <span class="d-none d-sm-inline ms-2"><?php echo e(Auth::guard('admin')->user()->username ?? 'Admin'); ?></span>
        </button>
        <div x-show="open" @click.outside="open = false" class="dropdown-menu dropdown-menu-end border-0 shadow-lg" style="position: absolute; display: block;">
            <div class="px-3 py-2">
                <div class="fw-bold"><?php echo e(Auth::guard('admin')->user()->username ?? 'Admin'); ?></div>
                <div class="text-muted small"><?php echo e(Auth::guard('admin')->user()->role ?? 'Administrator'); ?></div>
            </div>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Profil Saya</a></li>
            <li>
                <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Keluar
                </a>
            </li>
        </div>
    </div>
</header><?php /**PATH C:\laragon\www\desapp\resources\views/layouts/partials/admin-header.blade.php ENDPATH**/ ?>