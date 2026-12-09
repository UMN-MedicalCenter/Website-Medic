<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'name',
    'label',
    'type' => 'text',
    'value' => '',
    'placeholder' => null,
    'textarea' => false,
    'note' => null,
    'min' => null,
    'options' => [],
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'name',
    'label',
    'type' => 'text',
    'value' => '',
    'placeholder' => null,
    'textarea' => false,
    'note' => null,
    'min' => null,
    'options' => [],
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<div class="mb-6 px-5" id="<?php echo e($name); ?>-wrapper">
    <label for="<?php echo e($name); ?>" class="block text-[#048C6A] font-semibold text-sm mb-1"><?php echo e($label); ?></label>

    <?php if($textarea): ?>
        <textarea
            id="<?php echo e($name); ?>"
            name="<?php echo e($name); ?>"
            rows="4"
            placeholder="<?php echo e($placeholder); ?>"
            class="w-full px-4 py-2 border-2 border-[#048C6A] rounded-lg text-[#048C6A] bg-white shadow-inner outline-none focus:ring-2 focus:ring-[#06D6A0] font-medium resize-none <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
        ><?php echo e(old($name, $value)); ?></textarea>
    <?php elseif(!empty($options)): ?>
        <select
            id="<?php echo e($name); ?>"
            name="<?php echo e($name); ?>"
            class="w-full px-4 py-2 border-2 border-[#048C6A] rounded-lg text-[#048C6A] bg-white shadow-inner outline-none focus:ring-2 focus:ring-[#06D6A0] font-medium <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
        >
            <option value="" disabled selected>Pilih <?php echo e(strtolower($label)); ?></option>
            <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $optValue => $optLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($optValue); ?>" <?php echo e(old($name) == $optValue ? 'selected' : ''); ?>>
                    <?php echo e($optLabel); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    <?php else: ?>
        <input
            type="<?php echo e($type); ?>"
            name="<?php echo e($name); ?>"
            id="<?php echo e($name); ?>"
            <?php if($min !== null): ?> min="<?php echo e($min); ?>" <?php endif; ?>
            placeholder="<?php echo e($placeholder); ?>"
            value="<?php echo e(old($name, $value)); ?>"
            class="w-full px-4 py-2 border-2 border-[#048C6A] rounded-lg text-[#048C6A] bg-white shadow-inner outline-none focus:ring-2 focus:ring-[#06D6A0] font-medium <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
        />
    <?php endif; ?>

    <?php if($note): ?>
        <p class="text-sm text-gray-600 mt-1"><?php echo e($note); ?></p>
    <?php endif; ?>

    <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p class="text-red-500 text-sm font-semibold mt-1"><?php echo e($message); ?></p>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
<?php /**PATH /var/www/vhosts/medic.umn.ac.id/httpdocs/resources/views/components/form-group.blade.php ENDPATH**/ ?>