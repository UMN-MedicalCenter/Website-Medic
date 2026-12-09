<div class="bg-[#ffe5e5] border-l-4 border-[#e53935] text-[#a01010] px-4 py-3 rounded-lg shadow-inner mb-4">
    <p class="font-semibold"><?php echo e($title ?? 'Error!'); ?></p>

    <!-- Periksa apakah $messages terdefinisi dan apakah array atau string -->
    <p class="text-sm">
        <?php if(isset($messages) && is_array($messages)): ?>
            
            <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span><?php echo e($msg); ?></span><br>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php elseif(isset($messages)): ?>
            
            <?php echo e($messages); ?>

        <?php endif; ?>
    </p>
</div>
<?php /**PATH /var/www/vhosts/medic.umn.ac.id/httpdocs/resources/views/components/input-error.blade.php ENDPATH**/ ?>