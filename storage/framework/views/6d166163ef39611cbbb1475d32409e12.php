
<?php $__env->startSection('title', 'Beranda'); ?>
<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/travel-cards.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/home.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/editorial.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<section class="home-hero" aria-labelledby="home-title">
    <div id="homeHero" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6500">
        <div class="carousel-inner">
            <?php $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="carousel-item <?php echo e($loop->first ? 'active' : ''); ?>">
                    <img class="home-hero-image" src="<?php echo e($slide['image']); ?>" alt="<?php echo e($slide['alt']); ?>" <?php if($loop->first): ?> fetchpriority="high" <?php else: ?> loading="lazy" <?php endif; ?>>
                    <div class="home-hero-shade"></div>
                    <div class="home-hero-copy">
                        <span class="hero-kicker"><span aria-hidden="true">✦</span> Perjalanan Anda, cerita istimewa</span>
                        <h1 <?php if($loop->first): ?> id="home-title" <?php endif; ?>><?php echo e($slide['title']); ?></h1>
                        <p><?php echo e($slide['description']); ?></p>
                        <div class="hero-actions">
                            <a class="button" href="<?php echo e(route('packages.index')); ?>">Pesan paket sekarang <span aria-hidden="true">→</span></a>
                            <a class="button button-outline-light" href="<?php echo e(route('editorial.explore')); ?>">Jelajahi wisata</a>
                        </div>
                        <div class="hero-assurance"><span aria-hidden="true">✓</span> Perjalanan domestik, study tour, dan layanan grup</div>
                    </div>
                    <div class="hero-caption"><span>INDONESIA</span><strong>Begitu banyak cerita untuk dijelajahi.</strong></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#homeHero" data-bs-slide="prev" aria-label="Slide sebelumnya">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#homeHero" data-bs-slide="next" aria-label="Slide berikutnya">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
    </div>
</section>

<section class="section home-packages" id="destinasi" aria-labelledby="packages-title">
    <div class="section-heading">
        <div><span class="eyebrow">Temukan perjalanan Anda</span><h2 id="packages-title">Paket wisata unggulan</h2></div>
        <a class="text-link" href="<?php echo e(route('packages.index')); ?>">Lihat semua paket <span aria-hidden="true">→</span></a>
    </div>
    <div class="card-grid">
        <?php $__empty_1 = true; $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $destinationImageUrl = $paket->wisata?->image_url;
            ?>
            <article class="package-card">
                <div class="package-art has-image">
                <img class="package-art-image" src="<?php echo e($destinationImageUrl); ?>" alt="Pemandangan <?php echo e($paket->wisata?->name); ?>" loading="lazy">
                    <span><?php echo e($paket->category); ?></span>
                </div>
                <div class="package-body">
                <div class="muted small"><?php echo e($paket->wisata?->name); ?><?php echo e($paket->wisata?->province ? ', '.$paket->wisata->province : ''); ?></div>
                    <h3><?php echo e($paket->title); ?></h3>
                <div class="package-meta"><?php echo e($paket->duration_days); ?> hari <?php if($paket->duration_nights): ?> · <?php echo e($paket->duration_nights); ?> malam <?php endif; ?> · Kuota <?php echo e($paket->quota); ?> orang</div>
                    <div class="package-bottom">
                        <strong>Rp <?php echo e(number_format($paket->price, 0, ',', '.')); ?><small> / orang</small></strong>
                        <a class="text-link" href="<?php echo e(route('packages.show', $paket)); ?>">Detail <span aria-hidden="true">→</span></a>
                    </div>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state">Paket wisata akan segera tersedia. Silakan hubungi tim kami untuk informasi lebih lanjut.</div>
        <?php endif; ?>
    </div>
</section>

<section class="section inspiration-section" id="artikel" aria-labelledby="articles-title">
    <div class="section-heading">
        <div><span class="eyebrow">Jelajahi lebih dalam</span><h2 id="articles-title">Cerita dan inspirasi perjalanan</h2></div>
        <span class="section-aside">Destinasi, budaya, dan kuliner Indonesia</span>
    </div>
    <div class="article-grid">
        <?php $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="article-card" id="<?php echo e(['artikel-jelajah', 'artikel-budaya', 'artikel-kuliner'][$loop->index]); ?>">
                <img src="<?php echo e($article['image']); ?>" alt="<?php echo e($article['alt']); ?>" loading="lazy">
                <div class="article-copy">
                    <span class="article-category"><?php echo e($article['category'] ?? ['Jelajah', 'Budaya & Sejarah', 'Kuliner'][$loop->index]); ?></span>
                    <h3><a href="<?php echo e(route('editorial.show', $article['slug'])); ?>"><?php echo e($article['title']); ?></a></h3>
                    <p><?php echo e($article['summary']); ?></p>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <section class="latest-news" aria-labelledby="latest-news-title">
        <div class="section-heading">
            <div><span class="eyebrow">Informasi perjalanan</span><h2 id="latest-news-title">Kabar dan panduan terbaru</h2></div>
            <a class="text-link" href="<?php echo e(route('editorial.news')); ?>">Lihat semua berita <span aria-hidden="true">→</span></a>
        </div>
        <div class="news-list">
            <?php $__currentLoopData = $latestNews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="news-item">
                    <span class="news-label">Informasi</span>
                    <h3><a href="<?php echo e(route('editorial.show', $article['slug'])); ?>"><?php echo e($article['title']); ?></a></h3>
                    <p><?php echo e($article['summary']); ?></p>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
</section>

<section class="company-panel" id="profil" aria-labelledby="profile-title">
    <div class="company-copy">
        <span class="eyebrow">Mitra perjalanan Anda</span>
        <h2 id="profile-title"><?php echo e($profile?->name ?: 'PT. Innes Arsen Wisata'); ?></h2>
        <p><?php echo e($profile?->description ?: 'Mitra perjalanan Anda untuk menjelajahi destinasi pilihan di Indonesia.'); ?></p>
        <?php if($profile?->address): ?><p class="company-address"><strong>Alamat</strong><br><?php echo e($profile->address); ?></p><?php endif; ?>
        <div class="contact-list">
            <?php if($profile?->phone): ?><a href="tel:<?php echo e($profile->phone); ?>">☎ <?php echo e($profile->phone); ?></a><?php endif; ?>
            <?php if($profile?->email): ?><a href="mailto:<?php echo e($profile->email); ?>">✉ <?php echo e($profile->email); ?></a><?php endif; ?>
        </div>
        <a class="text-link profile-packages-link" href="<?php echo e(route('profile.show')); ?>">Selengkapnya tentang perusahaan <span aria-hidden="true">→</span></a>
    </div>
    <div class="management">
        <h3>Tim manajemen</h3>
        <?php $__empty_1 = true; $__currentLoopData = $managers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manager): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="manager"><span class="manager-avatar"><?php echo e(mb_substr($manager->name, 0, 1)); ?></span><div><strong><?php echo e($manager->name); ?></strong><small><?php echo e($manager->position); ?></small></div></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="muted">Informasi tim manajemen akan diperbarui.</p>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\innes-arsen-wisata\resources\views/home.blade.php ENDPATH**/ ?>