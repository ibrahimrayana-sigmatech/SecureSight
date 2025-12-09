<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    'options' => "{dateFormat:'m/d/Y H:i', altFormat:'m/d/Y H:i', minDate: 'today', altInput:true, enableTime:true }",
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    'options' => "{dateFormat:'m/d/Y H:i', altFormat:'m/d/Y H:i', minDate: 'today', altInput:true, enableTime:true }",
]); ?>
<?php foreach (array_filter(([
    'options' => "{dateFormat:'m/d/Y H:i', altFormat:'m/d/Y H:i', minDate: 'today', altInput:true, enableTime:true }",
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<div wire:ignore>
    <input 
        x-data 
        x-init="flatpickr($refs.input, <?php echo e($options); ?> );" 
        x-ref="input" 
        type="text" 
        class="block border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 w-80 sm:text-sm" 
        data-input
        <?php echo e($attributes); ?> 
    />
</div>
<?php /**PATH /var/www/html/resources/views/components/input/datetime-picker.blade.php ENDPATH**/ ?>