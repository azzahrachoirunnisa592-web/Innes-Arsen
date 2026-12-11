
<?php $__env->startSection('title', $section['name']); ?>
<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/editorial.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<section class="page-heading editorial-heading">
    <span class="eyebrow"><?php echo e($section['name']); ?> · Inspirasi perjalanan</span>
    <h1><?php echo e($section['title']); ?></h1>
    <p><?php echo e($section['description']); ?></p>
</section>

<section class="editorial-grid" aria-label="Artikel <?php echo e($section['name']); ?>">
    <?php $__empty_1 = true; $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <article class="editorial-card">
            <a class="editorial-image" href="<?php echo e(route('editorial.show', $article['slug'])); ?>" aria-label="Baca <?php echo e($article['title']); ?>">
                <img src="<?php echo e($article['image']); ?>" alt="<?php echo e($article['alt']); ?>" loading="lazy">
            </a>
            <div class="editorial-card-body">
                <span class="article-category"><?php echo e($section['name']); ?></span>
                <h2><a href="<?php echo e(route('editorial.show', $article['slug'])); ?>"><?php echo e($article['title']); ?></a></h2>
                <p><?php echo e($article['summary']); ?></p>
                <a class="text-link" href="<?php echo e(route('editorial.show', $article['slug'])); ?>">Baca selengkapnya <span aria-hidden="true">→</span></a>
            </div>
        </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="empty-state">Konten akan segera diperbarui.</p>
    <?php endif; ?>
</section>

<section class="editorial-cta">
    <div>
        <span class="eyebrow">Rencanakan perjalanan</span>
        <h2>Temukan destinasi yang ingin Anda kunjungi</h2>
        <p>Lihat pilihan paket wisata yang tersedia atau hubungi tim kami untuk informasi lebih lanjut.</p>
    </div>
    <a class="button" href="<?php echo e(route('packages.index')); ?>">Lihat paket wisata</a>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\innes-arsen-wisata\resources\views/editorial/index.blade.php ENDPATH**/ ?>