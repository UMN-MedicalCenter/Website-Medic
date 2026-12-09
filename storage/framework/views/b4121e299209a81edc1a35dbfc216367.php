

<?php $__env->startSection('content'); ?>
<div class="min-h-screen flex flex-col items-center justify-center px-4 text-center">
    <!-- Logo -->

    <div class="rounded-full bg-[#53b490] p-4 shadow-[0px_0px_20px_rgba(0,0,0,0.5) flex items-center justify-center shadow-lg]">
        <img src="<?php echo e(asset('images/logo.webp')); ?>" alt="Logo"
        class="w-48 h-48 md:w-60 md:h-60 rounded-full object-cover shadow-[0px_0px_10px_rgba(0,0,0,0.3)]">
    </div>

    <!-- Judul -->
    <h1 class="text-[#222222] text-3xl font-bold mt-6 font-poppins">
        <?php echo e($pageTitle ?? 'Halaman'); ?> Dalam Pengerjaan
    </h1>

    <!-- Pesan -->
    <p class="text-[#222222] mt-4 max-w-md font-roboto">
        Mohon maaf untuk sekarang halaman alive belum 
        tersedia. Silahkan datang di lain waktu.  
        <br><br>Terima kasih!
    </p>

    <!-- Tombol Kembali -->
    <a href="<?php echo e(route('home')); ?>" class="mt-6 bg-[#06D6A0] text-white font-bold py-3 px-6 rounded-lg shadow-md transition-all duration-300 hover:bg-[#05C295]">
        Kembali ke Home
    </a>
</div>

<?php if (isset($component)) { $__componentOriginal8a8716efb3c62a45938aca52e78e0322 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a8716efb3c62a45938aca52e78e0322 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.footer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8a8716efb3c62a45938aca52e78e0322)): ?>
<?php $attributes = $__attributesOriginal8a8716efb3c62a45938aca52e78e0322; ?>
<?php unset($__attributesOriginal8a8716efb3c62a45938aca52e78e0322); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8a8716efb3c62a45938aca52e78e0322)): ?>
<?php $component = $__componentOriginal8a8716efb3c62a45938aca52e78e0322; ?>
<?php unset($__componentOriginal8a8716efb3c62a45938aca52e78e0322); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/vhosts/medic.umn.ac.id/httpdocs/resources/views/pages/alive/index.blade.php ENDPATH**/ ?>