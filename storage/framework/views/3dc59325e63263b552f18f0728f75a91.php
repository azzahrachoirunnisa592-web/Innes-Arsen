
<?php $__env->startSection('title', 'Masuk'); ?>
<?php $__env->startSection('content'); ?>
<section class="auth-wrap"><div class="auth-intro"><span class="eyebrow">Selamat datang kembali</span><h1>Masuk ke akun Anda.</h1><p>Lihat status pesanan, lanjutkan pembayaran, atau pantau pengajuan kerja sama Anda.</p></div>
    <form class="form-card form-stack" method="post" action="<?php echo e(route('login.store')); ?>"><?php echo csrf_field(); ?>
        <h2>Masuk</h2><label>Email<input type="email" name="email" value="<?php echo e(old('email')); ?>" autocomplete="email" required autofocus></label>
        <label>Kata sandi<input type="password" name="password" autocomplete="current-password" required></label>
        <label class="check-row"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
        <button class="button button-block" type="submit">Masuk ke akun</button><p class="form-foot">Belum punya akun? <a href="<?php echo e(route('register')); ?>">Daftar sekarang</a></p>
    </form>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\innes-arsen-wisata\resources\views/auth/login.blade.php ENDPATH**/ ?>