<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    'data' => null,
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    'data' => null,
]); ?>
<?php foreach (array_filter(([
    'data' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

 <?php $__env->slot('header', null, []); ?> 
    <nav class="flex max-w-full" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-4">
            <li>
                <div class="flex items-center">
                    <a href="<?php echo e(url('scan')); ?>" class="text-sm font-medium text-gray-500 hover:text-gray-700" aria-current="page">
                        Reports
                    </a>
                </div>
            </li>
        </ol>
    </nav>
 <?php $__env->endSlot(); ?>
<?php /**PATH /var/www/html/resources/views/components/headers/reports.blade.php ENDPATH**/ ?>