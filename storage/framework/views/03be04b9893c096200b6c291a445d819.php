<?php $__env->startSection('content'); ?>

<div class="p-8 bg-white min-h-[500px] rounded-lg shadow-md">
    <div class="mb-8">
        <h1 class="text-2xl font-semibold text-[#048C6A] mb-2">Upload Photos to Gallery</h1>
        <p class="text-gray-600">Upload and manage your gallery images (all images will be converted to WebP format)</p>
    </div>

    <form action="<?php echo e(route('gallery.upload')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>

        <!-- Error Messages -->
        <?php if($errors->any()): ?>
        <div class="bg-[#ffe5e5] border-l-4 border-[#e53935] text-[#a01010] px-4 py-3 rounded-lg shadow-inner mb-4">
            <p class="font-semibold">Error!</p>
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <p class="text-sm"><?php echo e($error); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>

        <!-- Category Selection -->
        <div class="mb-6">
            <label for="category" class="block text-[#048C6A] font-semibold text-sm mb-1">Category</label>
            <select id="category" name="category_id" required
                class="w-full px-4 py-2 border-2 border-[#048C6A] rounded-lg text-[#048C6A] bg-white shadow-inner outline-none focus:ring-2 focus:ring-[#06D6A0] font-medium">
                <option value="" disabled selected>Select a category</option>
                <?php $__currentLoopData = $categories->sortBy('name'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <!-- Title Input -->
        <div class="mb-6">
            <label for="title" class="block text-[#048C6A] font-semibold text-sm mb-1">Image Title</label>
            <input type="text" id="title" name="title" required
                placeholder="Enter a descriptive title for your image"
                class="w-full px-4 py-2 border-2 border-[#048C6A] rounded-lg text-[#048C6A] bg-white shadow-inner outline-none focus:ring-2 focus:ring-[#06D6A0] font-medium">
        </div>

        <!-- User ID (hidden) -->
        <input type="hidden" name="user_id" value="<?php echo e(auth()->id()); ?>">

        <!-- File Upload -->
        <div class="mb-6">
            <label for="images" class="block text-[#048C6A] font-semibold text-sm mb-1">Select Images</label>
            <input type="file" id="images" name="images[]" multiple required
                accept="image/*"
                class="w-full px-4 py-2 border-2 border-[#048C6A] rounded-lg text-[#048C6A] bg-white shadow-inner outline-none focus:ring-2 focus:ring-[#06D6A0] font-medium">
            <p class="text-sm text-gray-600 mt-1">Supported formats: JPEG, PNG, GIF, BMP, SVG, WebP. All images will be converted to WebP format.</p>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-between items-center mt-8">
            <a href="<?php echo e(route('gallery.index')); ?>" 
               class="border-2 border-[#048C6A] text-[#048C6A] font-semibold px-4 py-2 rounded-lg shadow-md hover:bg-[#048C6A] hover:text-white transition duration-300">
                <i class="fas fa-arrow-left mr-2"></i> Back to Gallery
            </a>
            <button type="submit"
                    class="border-2 border-[#048C6A] text-[#048C6A] font-semibold px-4 py-2 rounded-lg shadow-md hover:bg-[#048C6A] hover:text-white transition duration-300">
                <i class="fas fa-check-circle mr-2"></i> Upload Files
            </button>
        </div>
    </form>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard_template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/vhosts/medic.umn.ac.id/httpdocs/resources/views/pages/gallery/create.blade.php ENDPATH**/ ?>