<?php $__env->startSection('content'); ?>

<div class="mx-auto min-h-[500px] p-6 sm:p-12 bg-white">
    <?php if(session()->has('status')): ?>
    <div class="bg-[#d1f7e8] border-l-4 border-[#048C6A] text-[#048C6A] px-4 py-3 rounded-lg shadow-inner mb-6">
        <p class="font-semibold">Success!</p>
        <p class="text-sm"><?php echo e(session('status')); ?></p>
    </div>
    <?php endif; ?>

    <div class="flex flex-col lg:flex-row gap-6">
        <!-- Sidebar Categories -->
        <div class="lg:w-1/4">
            <!-- Upload Photos Button - Moved to top -->
            <a href="<?php echo e(route('gallery.create')); ?>"
               class="mb-4 block w-full text-center px-6 py-3 bg-[#048C6A] text-white font-semibold rounded-lg hover:bg-[#036a4f] transition-colors duration-200">
                Upload Photos
            </a>
            
            <div class="bg-white border border-[#048C6A] rounded-lg overflow-hidden">
                <div class="bg-[#048C6A] text-white px-6 py-3 text-center font-semibold">
                    Select Category
                </div>
                <ul class="divide-y divide-[#e5e7eb]">
                    <?php $__currentLoopData = $categories->sortBy('name'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li>
                        <a href="<?php echo e(route('gallery.index', ['category' => $category->slug])); ?>" 
                           class="block px-6 py-3 hover:bg-[#f0fdf4] transition-colors duration-200 <?php echo e($currentCategory && $category->slug == $currentCategory->slug ? 'bg-[#d1f7e8]' : ''); ?>">
                            <?php echo e($category->name); ?>

                        </a>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="lg:w-3/4">
            <?php if($galleries->isEmpty()): ?>
            <div class="text-center py-12">
                <h1 class="text-2xl font-semibold text-gray-800 mb-2">No Photos Found</h1>
                <p class="text-gray-600">
                    <?php if($currentCategory): ?>
                    There are no photos in <?php echo e($currentCategory->name); ?>

                    <?php else: ?>
                    There are no photos in this category
                    <?php endif; ?>
                </p>
            </div>
            <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="border border-[#e5e7eb] rounded-lg overflow-hidden hover:shadow-md transition-shadow duration-300">
                    <div class="aspect-w-4 aspect-h-3 bg-gray-100 overflow-hidden">
                        <a href="<?php echo e(asset($gallery->path)); ?>" data-fancybox="gallery" data-caption="<?php echo e($gallery->title); ?>">
                            <img src="<?php echo e(asset($gallery->path)); ?>" 
                                 alt="<?php echo e($gallery->title); ?>" 
                                 class="w-full h-48 object-cover object-center">
                        </a>
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-[#048C6A]"><?php echo e($gallery->title); ?></h3>
                        <p class="text-sm text-gray-600 mt-1">
                            <?php echo e($gallery->created_at->format('d M Y')); ?> by <?php echo e($gallery->user->first_name); ?>

                        </p>
                        <form action="<?php echo e(route('gallery.destroy', $gallery->id)); ?>" method="POST" class="mt-3">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" 
                                    class="text-sm text-[#e53935] hover:text-[#b71c1c] flex items-center">
                                <i class="ri-delete-bin-line mr-1"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard_template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/vhosts/medic.umn.ac.id/httpdocs/resources/views/pages/gallery/index.blade.php ENDPATH**/ ?>