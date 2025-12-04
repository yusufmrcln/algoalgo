<?php if (isset($component)) { $__componentOriginal69dc84650370d1d4dc1b42d016d7226b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b = $attributes; } ?>
<?php $component = App\View\Components\GuestLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('guest-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GuestLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="text-center">
        <div class="mb-6">
            <h2 class="text-2xl font-semibold">Permintaan Terkirim</h2>
            <p class="text-gray-600">Jika email Anda terdaftar, kami telah mengirimkan link untuk mereset password. Periksa kotak masuk atau folder spam.</p>
        </div>

        <?php if(session('status')): ?>
            <div class="alert alert-success mb-4"><?php echo e(session('status')); ?></div>
        <?php endif; ?>

        <p class="text-sm text-gray-500">Jika Anda tidak menerima email dalam beberapa menit, Anda bisa mencoba lagi atau periksa konfigurasi email development. Panduan singkat tersedia di <code>DEVELOPMENT_MAIL_SETUP.md</code>.</p>

        <div class="mt-4">
            <a href="<?php echo e(route('login')); ?>" class="btn-submit">Kembali ke Login</a>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $attributes = $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $component = $__componentOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php /**PATH C:\laragon\www\web_algo\resources\views/auth/password-sent.blade.php ENDPATH**/ ?>