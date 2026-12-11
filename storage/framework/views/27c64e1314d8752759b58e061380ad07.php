
<?php $__env->startSection('title', 'Paket wisata'); ?>
<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/travel-cards.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/packages.css')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<section class="page-heading">
    <span class="eyebrow">Temukan perjalanan Anda</span>
    <h1>Destinasi dan paket wisata</h1>
    <p>Jelajahi pilihan perjalanan domestik, dari warisan budaya hingga pantai tropis. Pilih paket yang sesuai untuk liburan, perjalanan grup, atau study tour.</p>
</section>

<section class="recommendation-panel" aria-labelledby="recommendation-title">
    <div class="recommendation-heading">
        <span class="eyebrow">Pencarian sesuai keinginan Anda</span>
        <h2 id="recommendation-title">Bantu pilihkan paket wisata</h2>
        <p>Ceritakan minat dan kebutuhan perjalanan Anda untuk melihat paket yang paling sesuai.</p>
    </div>
    <form class="recommendation-form" method="get" action="<?php echo e(route('packages.index')); ?>">
        <div class="filter-field">
            <label for="interest-filter">Saya suka wisata</label>
            <select id="interest-filter" name="minat">
                <option value="">Semua jenis wisata</option>
                <?php $__currentLoopData = $interests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $interest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($interest['key']); ?>" <?php if(($preferences['minat'] ?? null) === $interest['key']): echo 'selected'; endif; ?>><?php echo e($interest['label']); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="filter-field">
            <label for="preferred-destination-filter">Destinasi pilihan</label>
            <select id="preferred-destination-filter" name="destinasi_preferensi">
                <option value="">Bebas / belum tahu</option>
                <?php $__currentLoopData = $destinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $destination): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($destination->id); ?>" <?php if((string) ($preferences['destinasi_preferensi'] ?? '') === (string) $destination->id): echo 'selected'; endif; ?>><?php echo e($destination->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="filter-field">
            <label for="budget-filter">Budget maks. per orang (Rp)</label>
            <input id="budget-filter" name="budget" type="number" min="0" max="1000000000" step="50000" placeholder="Contoh: 2000000" value="<?php echo e($preferences['budget'] ?? ''); ?>">
        </div>
        <div class="filter-field">
            <label for="duration-filter">Durasi yang diinginkan</label>
            <select id="duration-filter" name="durasi">
                <option value="">Bebas durasi</option>
                <?php $__currentLoopData = [1, 2, 3, 4, 5, 7]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $days): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($days); ?>" <?php if((string) ($preferences['durasi'] ?? '') === (string) $days): echo 'selected'; endif; ?>><?php echo e($days); ?> hari</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <button class="button button-small" type="submit">Cari rekomendasi</button>
        <?php if($preferences): ?>
            <a class="clear-filter" href="<?php echo e(route('packages.index')); ?>">Atur ulang</a>
        <?php endif; ?>
    </form>

    <?php if($recommendations->isNotEmpty()): ?>
        <div class="recommendation-results" aria-live="polite">
            <div class="recommendation-results-heading">
                <h3>Rekomendasi untuk Anda</h3>
                <p>Paket diurutkan berdasarkan kecocokan minat, destinasi, budget, dan durasi yang dipilih.</p>
            </div>
            <div class="card-grid">
                <?php $__currentLoopData = $recommendations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recommendation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php ($paket = $recommendation['package']); ?>
                    <article class="package-card recommendation-card">
                        <div class="package-art has-image">
                            <img class="package-art-image" src="<?php echo e($paket->wisata->image_url); ?>" alt="Pemandangan <?php echo e($paket->wisata->name); ?>" loading="lazy">
                            <span><?php echo e($paket->category); ?></span>
                        </div>
                        <div class="package-body">
                            <div class="muted small"><?php echo e($paket->wisata->name); ?><?php echo e($paket->wisata->province ? ', '.$paket->wisata->province : ''); ?></div>
                            <h3><?php echo e($paket->title); ?></h3>
                            <?php if($recommendation['reasons']): ?>
                                <ul class="recommendation-reasons">
                                    <?php $__currentLoopData = $recommendation['reasons']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reason): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($reason); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            <?php else: ?>
                                <p class="recommendation-fallback">Pilihan tersedia yang paling mendekati preferensi Anda.</p>
                            <?php endif; ?>
                            <div class="package-meta"><?php echo e($paket->duration_days); ?> hari <?php if($paket->duration_nights): ?> · <?php echo e($paket->duration_nights); ?> malam <?php endif; ?> · Kuota <?php echo e($paket->quota); ?> orang</div>
                            <div class="package-bottom">
                                <strong>Rp <?php echo e(number_format($paket->price, 0, ',', '.')); ?><small> / orang</small></strong>
                                <a class="text-link" href="<?php echo e(route('packages.show', $paket)); ?>">Lihat detail <span aria-hidden="true">→</span></a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php elseif($preferences): ?>
        <p class="recommendation-empty" role="status">Belum ada paket yang dapat direkomendasikan. Coba ubah preferensi Anda atau lihat semua paket di bawah.</p>
    <?php endif; ?>
</section>

<section class="package-listing" aria-label="Daftar paket wisata">
    <form class="package-filter" method="get" action="<?php echo e(route('packages.index')); ?>">
        <div class="filter-field">
            <label for="category-filter">Kategori</label>
            <select id="category-filter" name="kategori">
                <option value="">Semua kategori</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category); ?>" <?php if($selectedCategory === $category): echo 'selected'; endif; ?>><?php echo e($category); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="filter-field">
            <label for="destination-filter">Destinasi</label>
            <select id="destination-filter" name="destinasi">
                <option value="">Semua destinasi</option>
                <?php $__currentLoopData = $destinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $destination): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($destination->id); ?>" <?php if((string) $selectedDestination === (string) $destination->id): echo 'selected'; endif; ?>><?php echo e($destination->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <button class="button button-small" type="submit">Terapkan filter</button>
        <?php if($selectedCategory || $selectedDestination): ?>
            <a class="clear-filter" href="<?php echo e(route('packages.index')); ?>">Hapus filter</a>
        <?php endif; ?>
    </form>

    <div class="card-grid">
    <?php $__empty_1 = true; $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <article class="package-card">
            <div class="package-art has-image">
                <img class="package-art-image" src="<?php echo e($paket->wisata->image_url); ?>" alt="Pemandangan <?php echo e($paket->wisata->name); ?>" loading="lazy">
                <span><?php echo e($paket->category); ?></span>
            </div>
            <div class="package-body">
                <div class="muted small"><?php echo e($paket->wisata->name); ?><?php echo e($paket->wisata->province ? ', '.$paket->wisata->province : ''); ?></div>
                <h3><?php echo e($paket->title); ?></h3>
                <p class="clamp"><?php echo e($paket->description); ?></p>
                <div class="package-meta"><?php echo e($paket->duration_days); ?> hari <?php if($paket->duration_nights): ?> · <?php echo e($paket->duration_nights); ?> malam <?php endif; ?> · Kuota <?php echo e($paket->quota); ?> orang</div>
                <div class="package-bottom">
                    <strong>Rp <?php echo e(number_format($paket->price, 0, ',', '.')); ?><small> / orang</small></strong>
                    <a class="text-link" href="<?php echo e(route('packages.show', $paket)); ?>">Lihat detail <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="empty-state"><?php echo e($selectedCategory ? 'Belum ada paket pada kategori ini.' : 'Belum ada paket wisata yang dipublikasikan.'); ?></div>
    <?php endif; ?>
    </div>
    <?php if($packages->hasPages()): ?>
        <nav class="package-pagination" aria-label="Navigasi halaman paket wisata"><?php echo e($packages->links()); ?></nav>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\innes-arsen-wisata\resources\views/packages/index.blade.php ENDPATH**/ ?>