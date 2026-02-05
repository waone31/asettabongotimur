<!-- Pengumuman & Berita Section -->
<section class="mb-5 pb-5 fade-in-section">
    <h2 class="text-center section-title">Pengumuman & Berita</h2>
    <div class="row g-4 mt-4">
        <?php $__empty_1 = true; $__currentLoopData = $latestPengumuman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pengumuman): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-lg-6 col-xl-4">
                <div class="card h-100 news-card">
                    <img src="<?php echo e($pengumuman->gambar_url ? asset('storage/' . $pengumuman->gambar_url) : 'https://via.placeholder.com/400x250'); ?>" class="card-img-top" alt="<?php echo e($pengumuman->judul); ?>" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold mb-2"><?php echo e($pengumuman->judul); ?></h5>
                        <p class="card-text text-muted flex-grow-1"><?php echo e(Str::limit($pengumuman->isi, 100)); ?></p>
                        <div class="d-flex align-items-center text-muted mt-auto">
                            <i class="bi bi-calendar-event me-2"></i>
                            <small><?php echo e($pengumuman->created_at->format('d M Y')); ?></small>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 pt-0">
                        <a href="#" class="btn btn-sm btn-outline-primary">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <p class="text-center text-secondary mt-4">Belum ada pengumuman.</p>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php /**PATH C:\laragon\www\desapp\resources\views/public/partials/pengumuman.blade.php ENDPATH**/ ?>