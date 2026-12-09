<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-[#effaf5] p-6">
    <!-- Header -->
    <div class="bg-white rounded-lg border border-[#048C6A] shadow-md shadow-black/5 p-6 mb-6">
        <h1 class="text-2xl font-semibold text-[#144034] text-center mb-2">
            Accounts Management
        </h1>
        <p class="text-center text-lg text-[#144034]">Manage and organize user accounts</p>
        <p class="text-center text-sm text-gray-600 mt-2">Logged in as: <span class="font-semibold text-blue-600"><?php echo e(Auth::user()->getRoleNameAttribute()); ?></span></p>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-lg border border-[#048C6A] shadow-md shadow-black/5 p-6">
        <?php if(session()->has('status')): ?>
        <div class="mb-6">
            <div class="flex items-center p-4 mb-4 text-green-800 border border-green-300 rounded-lg bg-green-50"
                role="alert">
                <svg class="flex-shrink-0 inline w-4 h-4 lg:w-5 lg:h-5 me-3" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                </svg>
                <p class="text-sm font-medium">
                    <?php echo e(session()->get('status')); ?>

                </p>
            </div>
        </div>
        <?php endif; ?>

        <?php if(session()->has('error')): ?>
        <div class="mb-6">
            <div class="flex items-center p-4 mb-4 text-red-800 border border-red-300 rounded-lg bg-red-50"
                role="alert">
                <svg class="flex-shrink-0 inline w-4 h-4 lg:w-5 lg:h-5 me-3" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                </svg>
                <p class="text-sm font-medium">
                    <?php echo e(session()->get('error')); ?>

                </p>
            </div>
        </div>
        <?php endif; ?>

        <div class="flex flex-col space-y-4 justify-center sm:space-y-0 sm:flex-row sm:justify-between mb-5">
            <h2 class="text-xl font-semibold text-[#144034]">User Accounts (Total: <?php echo e($accounts->total()); ?>)</h2>
            <a href="<?php echo e(route('profile.create_admin')); ?>"
                class="border-2 border-[#048C6A] text-[#048C6A] font-semibold px-4 py-2 rounded-lg shadow-md hover:bg-[#048C6A] hover:text-white transition duration-300 flex items-center gap-2">
                <i class="ri-user-add-line"></i> Add New Account
            </a>
        </div>

        <?php if($accounts->isNotEmpty()): ?>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[540px]">
                <thead>
                    <tr class="bg-[#048C6A]/10">
                        <th class="text-[12px] uppercase tracking-wide font-semibold text-[#144034] py-3 px-4 text-left rounded-tl-md border-r border-[#048C6A]/20">
                            ID</th>
                        <th class="text-[12px] uppercase tracking-wide font-semibold text-[#144034] py-3 px-4 text-left border-r border-[#048C6A]/20">
                            Email</th>
                        <th class="text-[12px] uppercase tracking-wide font-semibold text-[#144034] py-3 px-4 text-left border-r border-[#048C6A]/20">
                            Name</th>
                        <th class="text-[12px] uppercase tracking-wide font-semibold text-[#144034] py-3 px-4 text-left border-r border-[#048C6A]/20">
                            Role</th>
                        <th class="text-[12px] uppercase tracking-wide font-semibold text-[#144034] py-3 px-4 text-left border-r border-[#048C6A]/20">
                            Created At</th>
                        <th class="text-[12px] uppercase tracking-wide font-semibold text-[#144034] py-3 px-4 text-left border-r border-[#048C6A]/20">
                            Updated At</th>
                        <th class="text-[12px] uppercase tracking-wide font-semibold text-[#144034] py-3 px-4 text-left rounded-tr-md">
                            Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-[#e0f2e9] <?php echo e(Auth::user()->id == $account->id ? 'bg-blue-50' : ''); ?>">
                        <td class="py-3 px-4 border-b border-[#048C6A]/20">
                            <span class="text-[13px] font-semibold text-[#144034]"><?php echo e($account->id); ?></span>
                        </td>
                        <td class="py-3 px-4 border-b border-[#048C6A]/20">
                            <a href="<?php echo e(route('profile.edit_admin', $account->id)); ?>" class="text-[#144034] text-sm font-medium hover:underline">
                                <?php echo e($account->email); ?>

                            </a>
                            <?php if(Auth::user()->id == $account->id): ?>
                            <span class="ml-2 px-2 py-0.5 text-xs bg-blue-100 text-blue-800 rounded-full">You</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-4 border-b border-[#048C6A]/20">
                            <span class="text-[13px] font-semibold text-[#144034]"><?php echo e($account->first_name); ?> <?php echo e($account->last_name); ?></span>
                        </td>
                        <td class="py-3 px-4 border-b border-[#048C6A]/20">
                            <?php if($account->is_admin == 2): ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                <i class="ri-shield-star-line mr-1"></i> Super Admin
                            </span>
                            <?php elseif($account->is_admin == 1): ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                <i class="ri-admin-line mr-1"></i> Admin
                            </span>
                            <?php else: ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <i class="ri-user-line mr-1"></i> User
                            </span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-4 border-b border-[#048C6A]/20">
                            <span class="text-[13px] font-medium text-gray-600"><?php echo e($account->formatted_created_at); ?></span>
                        </td>
                        <td class="py-3 px-4 border-b border-[#048C6A]/20">
                            <span class="text-[13px] font-medium text-gray-600"><?php echo e($account->formatted_updated_at); ?></span>
                        </td>
                        <td class="py-3 px-4 border-b border-[#048C6A]/20">
                            <div class="flex items-center gap-3">
                                <a href="<?php echo e(route('profile.edit_admin', $account->id)); ?>" 
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium transition-colors flex items-center gap-1">
                                    <i class="ri-edit-line"></i> Edit
                                </a>
                                
                                <?php if(Auth::user()->id != $account->id): ?>
                                <form action="<?php echo e(route('profile.destroy_admin', $account->id)); ?>" method="POST" 
                                      class="inline delete-form" 
                                      data-user-name="<?php echo e($account->first_name); ?> <?php echo e($account->last_name); ?>">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-800 text-sm font-medium transition-colors flex items-center gap-1">
                                        <i class="ri-delete-bin-line"></i> Delete
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="text-sm text-gray-600 mb-4 sm:mb-0">
                Showing <?php echo e($accounts->firstItem()); ?> to <?php echo e($accounts->lastItem()); ?> of <?php echo e($accounts->total()); ?> entries
            </div>
            <div><?php echo e($accounts->links('vendor.pagination.tailwind')); ?></div>
        </div>
        <?php else: ?>
        <div class="min-h-96 flex flex-col items-center justify-center p-10 border border-dashed border-[#048C6A] rounded-lg">
            <i class="ri-user-line text-6xl text-[#048C6A] mb-4"></i>
            <p class="text-xl font-semibold text-center text-[#144034]">No accounts found</p>
            <p class="text-center text-gray-500 mt-2">Start by creating your first account</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteForms = document.querySelectorAll('.delete-form');
    
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const userName = this.getAttribute('data-user-name');
            
            if (confirm(`Are you sure you want to delete ${userName}? This action cannot be undone.`)) {
                this.submit();
            }
        });
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard_template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/vhosts/medic.umn.ac.id/httpdocs/resources/views/profile/index.blade.php ENDPATH**/ ?>