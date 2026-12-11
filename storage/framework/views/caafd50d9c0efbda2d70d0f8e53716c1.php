
<?php $__env->startSection('title', 'Profil perusahaan'); ?>
<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/profile.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<section class="profile-hero" aria-labelledby="profile-title">
    <div class="profile-hero-overlay"></div>
    <div class="profile-hero-copy">
        <span class="profile-hero-kicker">Tentang kami</span>
        <h1 id="profile-title">Profil Perusahaan</h1>
        <p><?php echo e($profile?->name ?: 'PT. Innes Arsen Wisata'); ?> · Melayani perjalanan sejak 2011</p>
        <a class="button profile-hero-button" href="#sejarah">Kenali perusahaan kami</a>
    </div>
</section>

<section class="profile-intro" id="sejarah" aria-labelledby="history-title">
    <div class="profile-intro-copy">
        <span class="eyebrow">Sejak 2011 · Kota Metro, Lampung</span>
        <h2 id="history-title">Mitra perjalanan Anda menjelajahi Indonesia</h2>
        <p><?php echo e($content['history']); ?></p>
        <p><?php echo e($profile?->description ?: 'Menyediakan layanan transportasi dan perjalanan pariwisata untuk membantu pelanggan merencanakan perjalanan dengan nyaman.'); ?></p>
    </div>
    <aside class="profile-fact-card">
        <span class="profile-fact-icon" aria-hidden="true">IA</span>
        <span class="eyebrow">Lokasi perusahaan</span>
        <h3><?php echo e($profile?->name ?: 'PT. Innes Arsen Wisata'); ?></h3>
        <p><?php echo e($content['address']); ?></p>
        <?php if($profile?->phone): ?><a href="tel:<?php echo e($profile->phone); ?>">Telepon: <?php echo e($profile->phone); ?></a><?php endif; ?>
        <?php if($profile?->email): ?><a href="mailto:<?php echo e($profile->email); ?>">Email: <?php echo e($profile->email); ?></a><?php endif; ?>
        <a class="profile-instagram" href="<?php echo e($content['instagram_url']); ?>" target="_blank" rel="noopener noreferrer">
            <span aria-hidden="true">◎</span> Instagram <?php echo e($content['instagram_handle']); ?>

        </a>
    </aside>
</section>

<section class="profile-values" aria-label="Visi dan misi perusahaan">
    <article class="profile-vision">
        <span class="eyebrow">Arah dan tujuan</span>
        <h2>Visi</h2>
        <p><?php echo e($content['vision']); ?></p>
    </article>
    <article class="profile-mission">
        <span class="eyebrow">Komitmen pelayanan</span>
        <h2>Misi</h2>
        <ol>
            <?php $__currentLoopData = $content['missions']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><span aria-hidden="true"><?php echo e(str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)); ?></span><?php echo e($mission); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ol>
    </article>
</section>

<section class="profile-services" aria-labelledby="services-title">
    <div class="profile-section-heading">
        <div><span class="eyebrow">Layanan kami</span><h2 id="services-title">Perjalanan untuk berbagai kebutuhan</h2></div>
        <a class="text-link" href="<?php echo e(route('packages.index')); ?>">Lihat paket wisata <span aria-hidden="true">→</span></a>
    </div>
    <div class="row g-3">
        <?php $__currentLoopData = $content['services']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-12 col-md-6 col-xl-4">
                <article class="profile-service-card h-100">
                    <span class="profile-service-icon" aria-hidden="true"><?php echo e(str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)); ?></span>
                    <h3><?php echo e($service['title']); ?></h3>
                    <p><?php echo e($service['description']); ?></p>
                </article>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<section class="profile-management" aria-labelledby="management-title">
    <div class="profile-section-heading">
        <div><span class="eyebrow">Orang di balik perjalanan</span><h2 id="management-title">Struktur manajemen</h2></div>
        <span class="profile-section-note">Informasi mengikuti data manajemen perusahaan.</span>
    </div>
    <div class="profile-team-grid">
        <?php $__empty_1 = true; $__currentLoopData = $managers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manager): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="profile-team-card">
                <span class="manager-avatar" aria-hidden="true"><?php echo e(mb_substr($manager->name, 0, 1)); ?></span>
                <div>
                    <h3><?php echo e($manager->name); ?></h3>
                    <p class="profile-team-position"><?php echo e($manager->position); ?></p>
                    <?php if($manager->bio): ?><p><?php echo e($manager->bio); ?></p><?php endif; ?>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="profile-empty">Informasi struktur manajemen belum ditambahkan.</p>
        <?php endif; ?>
    </div>
</section>

<section class="profile-lower-grid" aria-label="Galeri dan artikel terbaru">
    <div class="profile-gallery">
        <div class="profile-section-heading">
            <div><span class="eyebrow">Galeri</span><h2>Suasana perjalanan dan pelayanan</h2></div>
            <a class="profile-instagram-button" href="<?php echo e($content['instagram_url']); ?>" target="_blank" rel="noopener noreferrer">
                <span aria-hidden="true">◎</span> Instagram <?php echo e($content['instagram_handle']); ?>

            </a>
        </div>
        <p class="profile-gallery-note">Dokumentasi kegiatan kantor dan perjalanan wisata perusahaan.</p>
        <div class="profile-gallery-grid">
            <?php $__empty_1 = true; $__currentLoopData = $galleryImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <figure class="profile-gallery-item">
                    <img src="<?php echo e(Storage::disk('public')->url($photo->image_path)); ?>" alt="<?php echo e($photo->caption ?: $photo->title); ?>" loading="lazy">
                    <figcaption><?php echo e($photo->caption ?: $photo->title); ?></figcaption>
                </figure>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="profile-gallery-empty">
                    <p>Foto dokumentasi asli akan tampil di galeri setelah diunggah melalui panel admin.</p>
                    <a href="<?php echo e($content['instagram_url']); ?>" target="_blank" rel="noopener noreferrer">Lihat Instagram perusahaan <span aria-hidden="true">↗</span></a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <aside class="profile-latest-posts" aria-labelledby="latest-posts-title">
        <span class="eyebrow">Informasi perjalanan</span>
        <h2 id="latest-posts-title">Artikel terbaru</h2>
        <div class="profile-post-list">
            <?php $__empty_1 = true; $__currentLoopData = $latestPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article class="profile-post">
                    <img src="<?php echo e($post['image']); ?>" alt="" loading="lazy">
                    <div>
                        <span>Berita &amp; informasi</span>
                        <h3><a href="<?php echo e(route('editorial.show', $post['slug'])); ?>"><?php echo e($post['title']); ?></a></h3>
                        <a class="profile-post-link" href="<?php echo e(route('editorial.show', $post['slug'])); ?>">Baca artikel <span aria-hidden="true">→</span></a>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="profile-empty">Artikel terbaru akan segera ditampilkan.</p>
            <?php endif; ?>
        </div>
        <a class="button button-light profile-all-posts" href="<?php echo e(route('editorial.news')); ?>">Lihat semua berita</a>
    </aside>
</section>

<section class="profile-contact-cta">
    <div>
        <span class="eyebrow">Mari rencanakan perjalanan</span>
        <h2>Butuh informasi untuk perjalanan Anda?</h2>
        <p>Jelajahi paket yang tersedia atau hubungi tim kami untuk mendiskusikan kebutuhan perjalanan.</p>
    </div>
    <div class="profile-cta-actions">
        <a class="button" href="<?php echo e(route('packages.index')); ?>">Jelajahi destinasi</a>
        <?php if($profile?->phone): ?><a class="button button-light" href="tel:<?php echo e($profile->phone); ?>">Hubungi kami</a><?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\innes-arsen-wisata\resources\views/profile/show.blade.php ENDPATH**/ ?>