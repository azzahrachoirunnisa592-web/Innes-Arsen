<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Innes Arsen Wisata'); ?> - <?php echo e(config('app.name')); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    <?php if(request()->is('admin*')): ?><link rel="stylesheet" href="<?php echo e(asset('css/admin.css')); ?>"><?php endif; ?>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
<header class="site-header no-print">
    <nav class="navbar navbar-expand-xl nav-wrap container" aria-label="Navigasi situs">
        <a class="brand" href="<?php echo e(route('home')); ?>"><span class="brand-mark">IA</span><span>INNES ARSEN<small>WISATA & TRAVEL</small></span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="navbar-collapse collapse" id="mainNavigation">
            <div class="nav-links ms-auto">
                <a href="<?php echo e(route('home')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => request()->routeIs('home')]); ?>">Beranda</a>
                <a href="<?php echo e(route('packages.index')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => request()->routeIs('packages.*')]); ?>">Destinasi</a>
                <a href="<?php echo e(route('editorial.explore')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => request()->routeIs('editorial.explore')]); ?>">Jelajah</a>
                <a href="<?php echo e(route('editorial.culture')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => request()->routeIs('editorial.culture')]); ?>">Budaya &amp; Sejarah</a>
                <a href="<?php echo e(route('editorial.culinary')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => request()->routeIs('editorial.culinary')]); ?>">Kuliner</a>
                <a href="<?php echo e(route('profile.show')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => request()->routeIs('profile.show')]); ?>">Profil</a>
                <a href="<?php echo e(route('editorial.advertorial')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => request()->routeIs('editorial.advertorial')]); ?>">Advertorial</a>
                <a href="<?php echo e(route('editorial.news')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => request()->routeIs('editorial.news')]); ?>">Berita</a>
                <div class="dropdown">
                    <button class="language-button dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">ID</button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item active" href="<?php echo e(route('home')); ?>" aria-current="page">Bahasa Indonesia</a></li>
                        <li><span class="dropdown-item disabled">English — segera hadir</span></li>
                    </ul>
                </div>
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isAdmin()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>">Panel admin</a>
                        <a href="<?php echo e(route('admin.settings.index')); ?>">Pengaturan</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('customer.dashboard')); ?>">Pesanan saya</a>
                        <a href="<?php echo e(route('customer.profile.edit')); ?>">Profil saya</a>
                        <a href="<?php echo e(route('mous.index')); ?>">Kerja sama MoU</a>
                    <?php endif; ?>
                    <span class="nav-user"><?php echo e(auth()->user()->name); ?></span>
                    <form method="post" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button class="nav-logout" type="submit">Keluar</button></form>
                <?php else: ?>
                    <a class="button button-small" href="<?php echo e(route('login')); ?>">Masuk</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>

<main class="container page-content">
    <?php if(session('success')): ?><div class="alert alert-success" role="status"><?php echo e(session('success')); ?></div><?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-error" role="alert"><strong>Mohon periksa kembali:</strong><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
    <?php endif; ?>
    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer class="site-footer no-print">
    <div class="container footer-inner">
        <div class="footer-about">
            <a class="brand" href="<?php echo e(route('home')); ?>"><span class="brand-mark">IA</span><span>INNES ARSEN<small>WISATA &amp; TRAVEL</small></span></a>
            <p><?php echo e(isset($profile) && $profile?->description ? $profile->description : 'Mitra perjalanan Anda untuk menjelajahi destinasi pilihan di Indonesia.'); ?></p>
        </div>
        <div class="footer-links">
            <strong>Tautan cepat</strong>
            <a href="<?php echo e(route('home')); ?>">Beranda</a>
            <a href="<?php echo e(route('packages.index')); ?>">Paket wisata</a>
            <a href="<?php echo e(route('profile.show')); ?>">Profil perusahaan</a>
            <a href="<?php echo e(route('editorial.news')); ?>">Berita dan informasi</a>
        </div>
        <div class="footer-contact">
            <strong>Hubungi kami</strong>
            <?php if(isset($profile) && $profile?->phone): ?><a href="tel:<?php echo e($profile->phone); ?>"><?php echo e($profile->phone); ?></a><?php endif; ?>
            <?php if(isset($profile) && $profile?->email): ?><a href="mailto:<?php echo e($profile->email); ?>"><?php echo e($profile->email); ?></a><?php endif; ?>
            <?php if(config('profile.address')): ?><span><?php echo e(config('profile.address')); ?></span>
            <?php elseif(isset($profile) && $profile?->address): ?><span><?php echo e($profile->address); ?></span><?php endif; ?>
            <?php if(!isset($profile) || (!$profile?->phone && !$profile?->email && !$profile?->address)): ?><a href="<?php echo e(route('profile.show')); ?>">Lihat profil perusahaan</a><?php endif; ?>
        </div>
        <div class="footer-copyright">&copy; <?php echo e(date('Y')); ?> PT. Innes Arsen Wisata.<br>Hak cipta dilindungi.</div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const navigationToggle = document.querySelector('.navbar-toggler');
const mainNavigation = document.getElementById('mainNavigation');

if (navigationToggle && mainNavigation && !window.bootstrap) {
    navigationToggle.addEventListener('click', () => {
        const isOpen = mainNavigation.classList.toggle('show');
        navigationToggle.setAttribute('aria-expanded', String(isOpen));
    });
}

document.querySelectorAll('.language-button').forEach((button) => {
    button.addEventListener('click', () => {
        if (window.bootstrap) {
            return;
        }

        const menu = button.parentElement.querySelector('.dropdown-menu');
        const isOpen = menu.classList.toggle('show');
        button.setAttribute('aria-expanded', String(isOpen));
    });
});

document.querySelectorAll('[data-copy]').forEach((button) => {
    button.addEventListener('click', async () => {
        const value = button.dataset.copy;
        try {
            await navigator.clipboard.writeText(value);
            button.textContent = 'Tersalin';
            setTimeout(() => button.textContent = 'Salin nomor', 1800);
        } catch {
            const input = document.createElement('textarea');
            input.value = value;
            input.setAttribute('readonly', '');
            input.style.position = 'absolute';
            input.style.left = '-9999px';
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            input.remove();
            button.textContent = 'Tersalin';
            setTimeout(() => button.textContent = 'Salin nomor', 1800);
        }
    });
});

document.querySelectorAll('.package-art-image').forEach((image) => {
    image.addEventListener('error', () => {
        const artwork = image.closest('.package-art');
        if (artwork) {
            image.hidden = true;
            artwork.classList.add('image-unavailable');
        }
    }, { once: true });
});
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\innes-arsen-wisata\resources\views/layouts/app.blade.php ENDPATH**/ ?>