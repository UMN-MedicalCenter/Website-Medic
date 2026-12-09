<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo e(config('app.name', 'Laravel')); ?></title>

    <!-- Tambahkan Tailwind -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-[#F8FFE5] font-roboto">
    <div class="min-h-screen flex items-center justify-center">
        <?php echo e($slot); ?>

    </div>
</body>
</html><?php /**PATH /var/www/vhosts/medic.umn.ac.id/httpdocs/resources/views/layouts/guest.blade.php ENDPATH**/ ?>