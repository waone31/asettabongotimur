<!-- Aparat Desa Section -->
<section class="fade-in-section crew-carousel-section">
    <h2 class="text-center section-title">Aparat Desa</h2>
    
    <?php if($officials->isNotEmpty()): ?>
        <div class="crew-carousel">
            <button class="crew-arrow crew-left">‹</button>
            <div class="crew-track">
                <?php $__currentLoopData = $officials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $official): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="crew-card" data-index="<?php echo e($loop->index); ?>">
                    <img src="<?php echo e($official->image_url ? asset('storage/' . $official->image_url) : 'https://ui-avatars.com/api/?name=' . urlencode($official->name) . '&size=280'); ?>" alt="<?php echo e($official->name); ?>">
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <button class="crew-arrow crew-right">›</button>
        </div>

        <div class="crew-info">
            <h2 class="crew-name"></h2>
            <p class="crew-role"></p>
        </div>

        <div class="crew-dots">
             <?php $__currentLoopData = $officials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $official): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="crew-dot" data-index="<?php echo e($loop->index); ?>"></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php else: ?>
        <p class="text-center text-secondary mt-4">Data aparat desa belum tersedia.</p>
    <?php endif; ?>
</section>
<?php /**PATH C:\laragon\www\desapp\resources\views/public/partials/aparat-desa-carousel.blade.php ENDPATH**/ ?>