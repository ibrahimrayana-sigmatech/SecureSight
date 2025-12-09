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
                        My Scans
                    </a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <!-- Heroicon name: solid/chevron-right -->
                    <svg class="flex-shrink-0 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                    <a href="#" class="ml-4 text-sm font-medium text-gray-500 hover:text-gray-700" aria-current="page">
                        <?php if(isset($data)): ?>
                            <?php echo e($data); ?>

                        <?php else: ?>
                            My Reports
                        <?php endif; ?>
                    </a>
                </div>
            </li>
        </ol>
    </nav>
 <?php $__env->endSlot(); ?>
<?php /**PATH /var/www/html/resources/views/components/headers/vulnerabilities.blade.php ENDPATH**/ ?>