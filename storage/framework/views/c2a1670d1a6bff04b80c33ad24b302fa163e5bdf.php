<div>
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.headers.scan','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('headers.scan'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    <main class="py-10">

        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.notification','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('notification'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

        <div class="max-w-full mx-auto sm:px-6 lg:px-6">
            
            <div>
                <h3 class="text-lg font-medium leading-6 text-gray-900">Scans</h3>
                <dl class="grid grid-cols-1 gap-5 mt-5 sm:grid-cols-4">
                    <div class="px-4 py-5 overflow-hidden bg-white rounded-lg shadow sm:p-6">
                        <dt class="text-sm font-medium text-gray-500 truncate">Total</dt>
                        <?php if($scansAll > 0): ?>
                            <dd class="mt-1 text-3xl font-semibold text-gray-900"><?php echo e($scansAll); ?></dd>
                        <?php else: ?>
                            <dd class="mt-1 text-3xl font-semibold text-gray-900">0</dd>
                        <?php endif; ?>
                    </div>
                
                    <div class="px-4 py-5 overflow-hidden bg-white rounded-lg shadow sm:p-6">
                        <dt class="text-sm font-medium text-gray-500 truncate">New</dt>
                        <?php if($scansNew > 0): ?>
                            <dd class="mt-1 text-3xl font-semibold text-gray-900"><?php echo e($scansNew); ?></dd>
                        <?php else: ?>
                            <dd class="mt-1 text-3xl font-semibold text-gray-900">0</dd>
                        <?php endif; ?>
                    </div>
                
                    <div class="px-4 py-5 overflow-hidden bg-white rounded-lg shadow sm:p-6">
                        <dt class="text-sm font-medium text-gray-500 truncate">Completed</dt>
                        <?php if($scansCompleted > 0): ?>
                            <dd class="mt-1 text-3xl font-semibold text-gray-900"><?php echo e($scansCompleted); ?></dd>
                        <?php else: ?>
                            <dd class="mt-1 text-3xl font-semibold text-gray-900">0</dd>
                        <?php endif; ?>
                    </div>

                    <div class="px-4 py-5 overflow-hidden bg-white rounded-lg shadow sm:p-6">
                        <dt class="text-sm font-medium text-gray-500 truncate">Running</dt>
                        <?php if($scansRunning > 0): ?>
                            <dd class="mt-1 text-3xl font-semibold text-gray-900"><?php echo e($scansRunning); ?></dd>
                        <?php else: ?>
                            <dd class="mt-1 text-3xl font-semibold text-gray-900">0</dd>
                        <?php endif; ?>
                    </div>
                </dl>
            </div>
                                                                
            <div class="overflow-hidden sm:rounded-lg">
                <div class="py-4 space-y-4">
                    <div class="mr-1 sm:flex sm:items-center sm:justify-between">
                        <div class="relative flex w-2/4 ml-1">
                            <svg width="20" height="20" fill="currentColor" class="absolute text-gray-400 transform -translate-y-1/2 left-2 top-1/2">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" />
                            </svg>
                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.text','data' => ['id' => 'name','wire:model' => 'search','type' => 'text','class' => 'block w-full py-2 pl-8 mt-1 text-sm text-black placeholder-gray-500 border border-gray-200 rounded-md focus:border-light-blue-500 focus:ring-1 focus:ring-light-blue-500 focus:outline-none','autofocus' => true,'placeholder' => 'Search']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('input.text'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'name','wire:model' => 'search','type' => 'text','class' => 'block w-full py-2 pl-8 mt-1 text-sm text-black placeholder-gray-500 border border-gray-200 rounded-md focus:border-light-blue-500 focus:ring-1 focus:ring-light-blue-500 focus:outline-none','autofocus' => true,'placeholder' => 'Search']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button.link','data' => ['class' => 'py-3 ml-4 text-indigo-600 hover:text-indigo-500','wire:click' => '$toggle(\'showFilters\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('button.link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-3 ml-4 text-indigo-600 hover:text-indigo-500','wire:click' => '$toggle(\'showFilters\')']); ?>
                                <?php if($showFilters): ?> Hide <?php endif; ?> Advanced Search
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                        </div>
                        <div class="flex justify-between space-x-2">
                            <div>
                                <?php if($selectPage || $selected): ?>
                                    <div>
                                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.button','data' => ['wire:click' => '$toggle(\'showDeleteModal\')','class' => 'hover:shadow']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => '$toggle(\'showDeleteModal\')','class' => 'hover:shadow']); ?>
                                            Delete Scans
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.button','data' => ['wire:click' => 'newScanModal','class' => 'hover:shadow']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'newScanModal','class' => 'hover:shadow']); ?>
                                New Scan
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            
                        </div>
                    </div>
                    <div>
                        <?php if($showFilters): ?>
                            <div class="relative flex p-4 bg-white border border-gray-200 rounded shadow-inner">
                                <div class="w-1/2 pr-2 space-y-4">
                                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.group','data' => ['inline' => true,'for' => 'filter-status','label' => 'Status']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('input.group'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['inline' => true,'for' => 'filter-status','label' => 'Status']); ?>
                                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.select','data' => ['wire:model' => 'filters.run_status','id' => 'filter-status']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('input.select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model' => 'filters.run_status','id' => 'filter-status']); ?>
                                            <option value="" disabled>Select Status...</option>
                                            <?php $__currentLoopData = App\Models\Task::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($value); ?>"><?php echo e($label); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>



                                </div>












                            </div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <?php if($stopPolling == 'No'): ?>
                            <div class="flex-col space-y-4" wire:poll.keep-alive.10000ms>
                        <?php elseif($stopPolling == 'Yes'): ?>
                            <div class="flex-col space-y-4">
                        <?php endif; ?>
                    </div>
                    
                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table','data' => ['class' => 'table-auto']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'table-auto']); ?>
                         <?php $__env->slot('head', null, []); ?> 
            
                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.heading','data' => ['sortable' => true,'wire:click' => 'sortBy(\'name\')','direction' => $sortField === 'name' ? $sortDirection : null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('table.heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['sortable' => true,'wire:click' => 'sortBy(\'name\')','direction' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sortField === 'name' ? $sortDirection : null)]); ?>Name <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.heading','data' => ['sortable' => true,'wire:click' => 'sortBy(\'run_status\')','direction' => $sortField === 'run_status' ? $sortDirection : null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('table.heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['sortable' => true,'wire:click' => 'sortBy(\'run_status\')','direction' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sortField === 'run_status' ? $sortDirection : null)]); ?>Status <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.heading','data' => ['sortable' => true,'wire:click' => 'sortBy(\'schedule\')','direction' => $sortField === 'schedule' ? $sortDirection : null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('table.heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['sortable' => true,'wire:click' => 'sortBy(\'schedule\')','direction' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sortField === 'schedule' ? $sortDirection : null)]); ?>Automatic Run   <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.heading','data' => ['sortable' => true,'wire:click' => 'sortBy(\'creation_time\')','direction' => $sortField === 'creation_time' ? $sortDirection : null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('table.heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['sortable' => true,'wire:click' => 'sortBy(\'creation_time\')','direction' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sortField === 'creation_time' ? $sortDirection : null)]); ?>Created <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.heading','data' => ['sortable' => true,'wire:click' => 'sortBy(\'modification_time\')','direction' => $sortField === 'creation_time' ? $sortDirection : null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('table.heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['sortable' => true,'wire:click' => 'sortBy(\'modification_time\')','direction' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sortField === 'creation_time' ? $sortDirection : null)]); ?>Modified <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.heading','data' => ['sortable' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('table.heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['sortable' => true]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                         <?php $__env->endSlot(); ?>
                         <?php $__env->slot('body', null, []); ?> 
                            <div>
                                <?php if($scans->count() > 0): ?>
                                    <?php $__currentLoopData = $scans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $scan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.row','data' => ['wire:loading.delay.class' => 'opacity-50','wire:target' => 'search']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('table.row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:loading.delay.class' => 'opacity-50','wire:target' => 'search']); ?>
                                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.cell','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('table.cell'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                                                <div class="flex items-center space-x-3" wire:key="<?php echo e($loop->index); ?>">
                                                    <div wire:key="<?php echo e($loop->index); ?>">
                                                        <?php if($scan->run_status == 1): ?>
                                                        <span wire:key="<?php echo e($loop->index); ?>" class="flex items-center justify-center w-4 h-4 bg-green-100 rounded-full animate-pulse" aria-hidden="true">
                                                            <span class="w-2 h-2 bg-green-700 rounded-full"></span>
                                                        </span>
                                                        <?php elseif($scan->run_status == 2): ?>
                                                        <span wire:key="<?php echo e($loop->index); ?>" class="flex items-center justify-center w-4 h-4 bg-indigo-100 rounded-full animate-pulse" aria-hidden="true">
                                                            <span class="w-2 h-2 bg-indigo-400 rounded-full"></span>
                                                        </span>
                                                        <?php elseif($scan->run_status == 3): ?>
                                                        <span wire:key="<?php echo e($loop->index); ?>" class="flex items-center justify-center w-4 h-4 bg-yellow-100 rounded-full animate-pulse" aria-hidden="true">
                                                            <span class="w-2 h-2 bg-yellow-400 rounded-full"></span>
                                                        </span>
                                                        <?php elseif($scan->run_status == 4): ?>
                                                        <span wire:key="<?php echo e($loop->index); ?>" class="flex items-center justify-center w-4 h-4 bg-blue-100 rounded-full animate-pulse" aria-hidden="true">
                                                            <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                                        </span>
                                                        <?php elseif($scan->run_status == 10 || $scan->run_status == 11): ?>
                                                        <span wire:key="<?php echo e($loop->index); ?>" class="flex items-center justify-center w-4 h-4 bg-red-100 rounded-full animate-pulse" aria-hidden="true">
                                                            <span class="w-2 h-2 bg-red-400 rounded-full"></span>
                                                        </span>
                                                        <?php elseif($scan->run_status == 12): ?>
                                                        <span wire:key="<?php echo e($loop->index); ?>" class="flex items-center justify-center w-4 h-4 bg-red-100 rounded-full animate-pulse" aria-hidden="true">
                                                            <span class="w-2 h-2 bg-red-400 rounded-full"></span>
                                                        </span>
                                                        <?php elseif($scan->run_status == 13): ?>
                                                        <span wire:key="<?php echo e($loop->index); ?>" class="flex items-center justify-center w-4 h-4 bg-red-300 rounded-full animate-pulse" aria-hidden="true">
                                                            <span class="w-2 h-2 bg-red-800 rounded-full"></span>
                                                        </span>
                                                        <?php elseif($scan->run_status == 18): ?>
                                                        <span wire:key="<?php echo e($loop->index); ?>" class="flex items-center justify-center w-4 h-4 bg-red-300 rounded-full animate-pulse" aria-hidden="true">
                                                            <span class="w-2 h-2 bg-gray-800 rounded-full"></span>
                                                        </span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <h2 wire:key="<?php echo e($loop->index); ?>" class="flex text-sm justify-self-auto">
                                                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button.link','data' => ['wire:key' => ''.e($loop->index).'','wire:click' => 'scanDetails(\''.e($scan->id).'\')','class' => 'font-semibold text-gray-500 hover:text-indigo-700']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('button.link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:key' => ''.e($loop->index).'','wire:click' => 'scanDetails(\''.e($scan->id).'\')','class' => 'font-semibold text-gray-500 hover:text-indigo-700']); ?>
                                                                <?php echo e($scan->name); ?>

                                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                                    </h2>
                                                </div>
                                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.cell','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('table.cell'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                                                <div wire:key="<?php echo e($loop->index); ?>">
                                                    <?php if($scan->run_status == 1): ?>
                                                    <span wire:key="<?php echo e($loop->index); ?>" class="inline-flex px-2 text-xs font-semibold leading-5 text-green-700 border border-green-700 rounded-full bord">
                                                        Completed
                                                    </span>
                                                    <?php elseif($scan->run_status == 2): ?>
                                                    <span wire:key="<?php echo e($loop->index); ?>" class="inline-flex px-2 text-xs font-semibold leading-5 text-indigo-600 border border-indigo-600 rounded-full">
                                                        New
                                                    </span>
                                                    <?php elseif($scan->run_status == 3): ?>
                                                    <span wire:key="<?php echo e($loop->index); ?>" class="inline-flex px-2 text-xs font-semibold leading-5 text-yellow-600 border border-yellow-600 rounded-full">
                                                      Starting
                                                    </span>
                                                    <?php elseif($scan->run_status == 4): ?>
                                                    <span wire:key="<?php echo e($loop->index); ?>" class="inline-flex px-2 text-xs font-semibold leading-5 text-green-500 border border-green-500 rounded-full">
                                                        Running
                                                    </span>
                                                    <?php elseif($scan->run_status == 10 || $scan->run_status == 11): ?>
                                                    <span wire:key="<?php echo e($loop->index); ?>" class="inline-flex px-2 text-xs font-semibold leading-5 text-red-700 border border-red-700 rounded-full">
                                                        Stopping
                                                    </span>
                                                    <?php elseif($scan->run_status == 12): ?>
                                                    <span wire:key="<?php echo e($loop->index); ?>" class="inline-flex px-2 text-xs font-semibold leading-5 text-red-700 border border-red-700 rounded-full">
                                                        Stopped
                                                    </span>
                                                    <?php elseif($scan->run_status == 13): ?>
                                                    <span wire:key="<?php echo e($loop->index); ?>" class="inline-flex px-2 text-xs font-semibold leading-5 text-red-700 border border-red-700 rounded-full">
                                                        Interrupted
                                                    </span>
                                                    <?php elseif($scan->run_status == 15): ?>
                                                    <span wire:key="<?php echo e($loop->index); ?>" class="inline-flex px-2 text-xs font-semibold leading-5 text-gray-700 border border-gray-700 rounded-full">
                                                        Stop Requested Error
                                                    </span>
                                                    <?php endif; ?>
                                                </div>
                                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.cell','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('table.cell'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                                                <div wire:key="<?php echo e($loop->index); ?>">
                                                    <span wire:key="<?php echo e($loop->index); ?>">
                                                        <?php if($scan->schedule == 0): ?>
                                                            <span 
                                                                wire:key="<?php echo e($loop->index); ?>" 
                                                                class="inline-flex px-2 text-xs font-semibold leading-5 text-zinc-500 rounded-full border border-zinc-500"
                                                            >
                                                                <?php echo e('No'); ?>

                                                            </span>
                                                        <?php else: ?>
                                                            <?php if(isset($scan->schedule_next_time) && !Str::contains($scan->schedule_next_time, '1970')): ?>
                                                                <span 
                                                                    wire:key="<?php echo e($loop->index); ?>" 
                                                                    class="inline-flex px-2 text-xs font-semibold leading-5 text-blue-500 border border-blue-500 rounded-full"
                                                                >
                                                                    <?php echo e($scan->schedule_next_time->diffForHumans()); ?>

                                                                </span>
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                    </span>
                                                </div>
                                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.cell','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('table.cell'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                                                <div wire:key="<?php echo e($loop->index); ?>">
                                                    <span><?php echo e($scan->creation_time->diffForHumans()); ?></span>
                                                </div>
                                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.cell','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('table.cell'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                                                <div wire:key="<?php echo e($loop->index); ?>" class="inline-flex space-x-2 text-sm leading-5 truncate">
                                                    <span wire:key="<?php echo e($loop->index); ?>">
                                                        <?php echo e($scan->modification_time->diffForHumans()); ?>

                                                    </span>
                                                </div>
                                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.cell','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('table.cell'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                                                <div class="flex flex-row justify-end space-x-3">
                                                    <div class="py-1 sm:py-1 sm:grid sm:grid-cols-6 sm:gap-2">
                                                        <div>
                                                            <?php if($scan->run_status == 2 or $scan->run_status == 1): ?>
                                                                <?php if(env('APP_ENV') === 'production'): ?>
                                                                    <?php if($scan->hidden == 0): ?>
                                                                        <div>
                                                                            <i 
                                                                                wire:key="<?php echo e($loop->index); ?>" 
                                                                                wire:click="taskStart('<?php echo e($scan->uuid); ?>')" 
                                                                                class="ml-1 text-green-600 cursor-pointer far fa-solid fa-play-circle fa-lg hover:text-green-700"
                                                                                x-data
                                                                                x-tooltip="Start Scan"
                                                                            >
                                                                            </i>
                                                                        </div>
                                                                    <?php elseif($scan->hidden == 2): ?>
                                                                        <div>
                                                                            <i 
                                                                                wire:key="<?php echo e($loop->index); ?>" 
                                                                                class="ml-1 text-indigo-300 cursor-not-allowed far fa-play-circle fa-lg" 
                                                                                x-data
                                                                                x-tooltip="Scan Locked"
                                                                            >
                                                                            </i>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                <?php elseif(env('APP_ENV') === 'demo'): ?>
                                                                        <div>
                                                                            <i 
                                                                                wire:key="<?php echo e($loop->index); ?>" 
                                                                                class="ml-1 text-green-300 cursor-not-allowed far fa-play-circle fa-lg hover:text-green-500" 
                                                                                x-data
                                                                                x-tooltip="Scan Disabled"
                                                                            >
                                                                            </i>
                                                                        </div>
                                                                <?php endif; ?>
                                                            <?php elseif($scan->run_status == 4): ?>
                                                                    <div>
                                                                        <i 
                                                                            wire:key="<?php echo e($loop->index); ?>" 
                                                                            wire:click="taskStop('<?php echo e($scan->uuid); ?>')" 
                                                                            class="ml-1 text-red-600 cursor-pointer far fa-pause-circle fa-lg hover:text-red-800" 
                                                                            x-data
                                                                            x-tooltip="Stop Scan"
                                                                            >
                                                                        </i>
                                                                    </div>
                                                            <?php elseif($scan->run_status == 12 || $scan->run_status == 13): ?>
                                                                <?php if($scan->hidden == 0): ?>
                                                                    <div>
                                                                        <i 
                                                                            wire:key="<?php echo e($loop->index); ?>" 
                                                                            wire:click="taskResume('<?php echo e($scan->uuid); ?>')" 
                                                                            class="ml-1 text-blue-600 cursor-pointer fas fa-redo-alt fa-lg hover:text-blue-900" 
                                                                            x-data
                                                                            x-tooltip="Restart Scan"
                                                                        >
                                                                        </i>
                                                                    </div>
                                                                <?php elseif($scan->hidden == 2): ?>
                                                                    <div>
                                                                        <i 
                                                                            wire:key="<?php echo e($loop->index); ?>" 
                                                                            class="ml-1 text-indigo-300 cursor-not-allowed fas fa-redo-alt fa-lg" 
                                                                            x-data
                                                                            x-tooltip="Restart Scan"
                                                                        >
                                                                        </i>
                                                                    </div>
                                                                <?php endif; ?>
                                                            <?php elseif($scan->run_status == 3 or $scan->run_status == 0 or $scan->run_status == 14 or $scan->run_status == 10 or $scan->run_status == 11): ?>
                                                                    <div>
                                                                        <i 
                                                                            wire:key="<?php echo e($loop->index); ?>" 
                                                                            class="ml-1 fas fa-spinner fa-lg animate-spin"
                                                                        >
                                                                        </i>
                                                                    </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="space-x-3">
                                                            <div>
                                                            <?php if($scan->run_status == 0 || $scan->run_status == 3 || $scan->run_status == 4 || $scan->run_status == 10 || $scan->run_status == 11 || $scan->run_status == 14 || $scan->run_status == 15 || $scan->run_status == 16 || $scan->run_status == 17): ?>
                                                                <div>
                                                                    <i 
                                                                        wire:key="<?php echo e($loop->index); ?>" 
                                                                        class="text-indigo-300 cursor-not-allowed fas fa-pencil-alt fa-lg" 
                                                                        x-data
                                                                        x-tooltip="Edit Scan"
                                                                    >
                                                                    </i>
                                                                </div>
                                                            <?php else: ?>
                                                                <?php if(env('APP_ENV') === 'demo'): ?>
                                                                    <div>
                                                                        <i 
                                                                            wire:key="<?php echo e($loop->index); ?>" 
                                                                            class="text-blue-600 cursor-not-allowed fas fa-pencil-alt fa-lg hover:text-blue-900" 
                                                                            x-data
                                                                            x-tooltip="Edit Scan"
                                                                        >
                                                                        </i>
                                                                    </div>
                                                                <?php else: ?>
                                                                    <?php if($scan->hidden == 0): ?>
                                                                        <div>
                                                                            <i 
                                                                                wire:key="<?php echo e($loop->index); ?>" 
                                                                                wire:click="edit('<?php echo e($scan->id); ?>')" 
                                                                                class="text-blue-600 cursor-pointer fas fa-pencil-alt fa-lg hover:text-blue-900" 
                                                                                x-data
                                                                                x-tooltip="Edit Scan"
                                                                            >
                                                                            </i>
                                                                        </div>
                                                                    <?php elseif($scan->hidden == 2): ?>
                                                                        <div>
                                                                            <i 
                                                                                wire:key="<?php echo e($loop->index); ?>" 
                                                                                class="text-indigo-300 cursor-not-allowed fas fa-pencil-alt fa-lg" 
                                                                                x-data
                                                                                x-tooltip="Edit Scan" 
                                                                            >
                                                                            </i>
                                                                        </div> 
                                                                    <?php endif; ?>
                                                                <?php endif; ?>
                                                            <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <?php if($scan->run_status == 0 || $scan->run_status == 3 || $scan->run_status == 4 || $scan->run_status == 10 || $scan->run_status == 11 || $scan->run_status == 14 || $scan->run_status == 15 || $scan->run_status == 16 || $scan->run_status == 17): ?>
                                                                <div>
                                                                    <i 
                                                                        wire:key="<?php echo e($loop->index); ?>" 
                                                                        class="text-indigo-300 cursor-not-allowed fas fa-copy fa-lg" 
                                                                        x-data
                                                                        x-tooltip="Clone Scan" 
                                                                    >
                                                                    </i>
                                                                </div>
                                                            <?php else: ?>
                                                                <?php if($scan->hidden == 0): ?>
                                                                    <div>
                                                                        <i 
                                                                            wire:key="<?php echo e($loop->index); ?>" 
                                                                            wire:click="taskClone('<?php echo e($scan->uuid); ?>')" 
                                                                            class="text-indigo-500 cursor-pointer fas fa-copy fa-lg hover:text-indigo-900" 
                                                                            x-data
                                                                            x-tooltip="Clone Scan" 
                                                                        >
                                                                        </i>
                                                                    </div>
                                                                <?php elseif($scan->hidden == 2): ?>
                                                                    <div>
                                                                        <i 
                                                                            wire:key="<?php echo e($loop->index); ?>" 
                                                                            class="text-indigo-300 cursor-not-allowed fas fa-copy fa-lg" 
                                                                            x-data
                                                                            x-tooltip="Clone Scan"
                                                                        >
                                                                        </i>
                                                                    </div>
                                                                <?php endif; ?>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div>
                                                            <?php if($scan->run_status == 0 || $scan->run_status == 3 || $scan->run_status == 4 || $scan->run_status == 10 || $scan->run_status == 11 || $scan->run_status == 14 || $scan->run_status == 15 || $scan->run_status == 16 || $scan->run_status == 17): ?>
                                                                <div>
                                                                    <i  
                                                                        wire:key="<?php echo e($loop->index); ?>" 
                                                                        class="text-indigo-300 cursor-not-allowed fas fa-lock fa-lg" 
                                                                        x-data
                                                                        x-tooltip="Unlock Scan"
                                                                    >
                                                                    </i>
                                                                </div>
                                                            <?php else: ?>
                                                                <?php if($scan->hidden == 0): ?>
                                                                    <div>
                                                                        <i 
                                                                            wire:key="<?php echo e($loop->index); ?>" 
                                                                            wire:click="taskLock('<?php echo e($scan->uuid); ?>')" 
                                                                            class="text-indigo-500 cursor-pointer fas fa-lock-open fa-lg hover:text-indigo-900" 
                                                                            x-data
                                                                            x-tooltip="Lock Scan"
                                                                        >
                                                                        </i>
                                                                    </div>
                                                                <?php elseif($scan->hidden == 2): ?>
                                                                    <div>
                                                                        <i 
                                                                            wire:key="<?php echo e($loop->index); ?>" 
                                                                            wire:click="taskUnlock('<?php echo e($scan->uuid); ?>')" 
                                                                            class="text-indigo-500 cursor-pointer fas fa-lock fa-lg hover:text-indigo-900" 
                                                                            x-data
                                                                            x-tooltip="Unlock Scan"
                                                                        >
                                                                        </i>
                                                                    </div>
                                                                <?php endif; ?>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div>
                                                            <?php if($scan->run_status == 0 || $scan->run_status == 3 || $scan->run_status == 4 || $scan->run_status == 10 || $scan->run_status == 11 || $scan->run_status == 14 || $scan->run_status == 15 || $scan->run_status == 16 || $scan->run_status == 17): ?>
                                                                <i 
                                                                    wire:key="<?php echo e($loop->index); ?>" 
                                                                    class="text-indigo-300 cursor-not-allowed fas fa-regular fa-file-export fa-lg" 
                                                                    x-data
                                                                    x-tooltip="Export Report"
                                                                >
                                                                </i>
                                                            <?php else: ?>
                                                                <i 
                                                                    wire:key="<?php echo e($loop->index); ?>" 
                                                                    wire:click="exportLastReport('<?php echo e($scan->id); ?>')" 
                                                                    class="text-indigo-500 cursor-pointer fas fa-regular fa-file-export fa-lg hover:text-indigo-900" 
                                                                    x-data
                                                                    x-tooltip="Export Report"
                                                                >
                                                                </i>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div>
                                                            <?php if(env('APP_ENV') === 'production'): ?>
                                                                <?php if($scan->run_status == 0 || $scan->run_status == 3 || $scan->run_status == 4 || $scan->run_status == 10 || $scan->run_status == 11 || $scan->run_status == 14 || $scan->run_status == 15 || $scan->run_status == 16 || $scan->run_status == 17): ?>
                                                                    <div>
                                                                        <i 
                                                                            wire:key="<?php echo e($loop->index); ?>" 
                                                                            class="text-indigo-300 cursor-not-allowed far fa-trash-alt fa-lg" 
                                                                            x-data
                                                                            x-tooltip="Delete Scan"
                                                                        >
                                                                        </i>
                                                                    </div>
                                                                <?php else: ?>
                                                                    <?php if($scan->hidden == 0): ?>
                                                                        <div>
                                                                            <i 
                                                                                wire:key="<?php echo e($loop->index); ?>" 
                                                                                wire:click="deleteShowModal('<?php echo e($scan->uuid); ?>')" 
                                                                                class="text-red-600 cursor-pointer far fa-trash-alt fa-lg hover:text-red-900" 
                                                                                x-data
                                                                                x-tooltip="Delete Scan"
                                                                            >
                                                                            </i>
                                                                        </div>
                                                                    <?php elseif($scan->hidden == 2): ?>
                                                                        <div>
                                                                            <i 
                                                                                wire:key="<?php echo e($loop->index); ?>" 
                                                                                class="text-indigo-300 cursor-not-allowed far fa-trash-alt fa-lg" 
                                                                                x-data
                                                                                x-tooltip="Delete Scan"
                                                                            >
                                                                            </i>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                <?php endif; ?>
                                                            <?php elseif(env('APP_ENV') === 'demo'): ?>
                                                                <div>
                                                                    <i 
                                                                        wire:key="<?php echo e($loop->index); ?>" 
                                                                        id="myButton" 
                                                                        x-data
                                                                        x-tooltip="Delete Scan"
                                                                    >
                                                                    </i>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                            </div>
                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.row','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('table.row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table.cell','data' => ['class' => 'px-6 py-4 whitespace-nowrap','colspan' => '100%']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('table.cell'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'px-6 py-4 whitespace-nowrap','colspan' => '100%']); ?>
                                        <span class="flex items-center justify-center space-x-2 text-lg font-medium text-gray-400">
                                            <i class="mr-2 fas fa-binoculars"></i>
                                            No scans found.
                                        </span>
                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            <?php endif; ?>
                         <?php $__env->endSlot(); ?>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                    <div class="mt-2">
                        <?php echo e($scans->links()); ?>

                    </div>
                    </div>
                </div>

                
                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.dialog-modal','data' => ['wire:key' => 'createModal-0','wire:model' => 'modalFormVisible','maxWidth' => 'mds']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-dialog-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:key' => 'createModal-0','wire:model' => 'modalFormVisible','maxWidth' => 'mds']); ?>
                     <?php $__env->slot('title', null, []); ?> 
                        <div class="flex items-center justify-between">
                            <div>
                                <?php echo e($pages[$currentPage]['heading']); ?>

                                <p class="max-w-2xl mt-1 text-sm text-gray-500">
                                    <?php echo e($pages[$currentPage]['subheading']); ?>

                                </p>
                            </div>
                            <div 
                                x-data
                                x-tooltip="Close"
                                wire:click="closeShowModal" 
                                wire:key="closeCreateScanModalButton-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-500 cursor-pointer hover:text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                     <?php $__env->endSlot(); ?>

                     <?php $__env->slot('content', null, []); ?> 
                        <nav aria-label="Progress">
                            <ol role="list" class="pt-2 pb-2 space-y-4 md:flex md:space-y-0 md:space-x-8">
                                <li class="md:flex-1">
                                    <a href="#" class="group pl-4 py-2 flex flex-col border-l-4 border-<?php if($currentPage === 1): ?><?php echo e('blue-400 animate-pulse'); ?><?php elseif($currentPage >= 2): ?><?php echo e('blue-700'); ?><?php endif; ?> hover:border-indigo-800 md:pl-0 md:pt-4 md:pb-0 md:border-l-0 md:border-t-4">
                                        <span class="text-xs font-semibold tracking-wide text-indigo-600 uppercase group-hover:text-indigo-800">Step 1</span>
                                        <span class="text-sm font-medium">Template</span>
                                    </a>
                                </li>

                                <li class="md:flex-1">
                                    <a href="#" class="group pl-4 py-2 flex flex-col border-l-4 border-<?php if($currentPage < 2): ?><?php echo e('gray-200'); ?><?php elseif($currentPage === 2): ?><?php echo e('blue-400 animate-pulse'); ?><?php elseif($currentPage >= 2): ?><?php echo e('blue-700'); ?><?php endif; ?> hover:border-gray-300 md:pl-0 md:pt-4 md:pb-0 md:border-l-0 md:border-t-4">
                                        <span class="text-xs font-semibold tracking-wide text-gray-500 uppercase group-hover:text-gray-700">Step 2</span>
                                        <span class="text-sm font-medium">Targets</span>
                                    </a>
                                </li>

                                <li class="md:flex-1">
                                    <a href="#" class="group pl-4 py-2 flex flex-col border-l-4 border-<?php if($currentPage <= 2): ?><?php echo e('gray-200'); ?><?php elseif($currentPage === 3): ?><?php echo e('indigo-400 animate-pulse'); ?><?php elseif($currentPage >= 4): ?><?php echo e('indigo-700'); ?><?php endif; ?>  hover:border-gray-300 md:pl-0 md:pt-4 md:pb-0 md:border-l-0 md:border-t-4">
                                        <span class="text-xs font-semibold tracking-wide text-gray-500 uppercase group-hover:text-gray-700">Step 3</span>
                                        <span class="text-sm font-medium">Credentials</span>
                                    </a>
                                </li>

                                <li class="md:flex-1">
                                    <a href="#" class="group pl-4 py-2 flex flex-col border-l-4 border-<?php if($currentPage <= 3): ?><?php echo e('gray-200'); ?><?php elseif($currentPage === 4): ?><?php echo e('blue-400 animate-pulse'); ?><?php elseif($currentPage >= 5): ?><?php echo e('blue-700'); ?><?php endif; ?> hover:border-blue-400 hover:animate-pulse md:pl-0 md:pt-4 md:pb-0 md:border-l-0 md:border-t-4">
                                        <span class="text-xs font-semibold tracking-wide text-gray-500 uppercase group-hover:text-gray-700">Step 4</span>
                                        <span class="text-sm font-medium">Schedules</span>
                                    </a>
                                </li>
                                
                                <li class="md:flex-1">
                                    <a href="#" class="group pl-4 py-2 flex flex-col border-l-4 border-<?php if($currentPage <= 4): ?><?php echo e('gray-200'); ?><?php elseif($currentPage === 5): ?><?php echo e('blue-400 animate-pulse'); ?><?php elseif($currentPage === 6): ?><?php echo e('blue-700'); ?><?php endif; ?> hover:border-blue-400 hover:animate-pulse md:pl-0 md:pt-4 md:pb-0 md:border-l-0 md:border-t-4">
                                        <span class="text-xs font-semibold tracking-wide text-gray-500 uppercase group-hover:text-gray-700">Step 5</span>
                                        <span class="text-sm font-medium">Notifications</span>
                                    </a>
                                </li>

                                <li class="md:flex-1">
                                    <a href="#" class="group pl-4 py-2 flex flex-col border-l-4 border-<?php if($currentPage <= 5): ?><?php echo e('gray-200'); ?><?php elseif($currentPage === 6): ?><?php echo e('blue-400 animate-pulse'); ?><?php endif; ?> hover:border-gray-300 md:pl-0 md:pt-4 md:pb-0 md:border-l-0 md:border-t-4">
                                        <span class="text-xs font-semibold tracking-wide text-gray-500 uppercase group-hover:text-gray-700">Step 6</span>
                                        <span class="text-sm font-medium">Review</span>
                                    </a>
                                </li>
                            </ol>
                        </nav>

                        <?php if($currentPage === 1): ?>
                        
                        
                        <div class="px-4 py-5 mt-2 border-t border-gray-200 sm:p-0">
                            <dl class="sm:divide-y sm:divide-gray-200">
                                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                    <dt class="mt-3 text-sm font-medium text-gray-500 sm:mt-3">
                                        Name
                                    </dt>
                                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                        <input 
                                            wire:key="scanName-12" 
                                            type="text" 
                                            wire:model.lazy="scanName" 
                                            name="name" 
                                            id="name" 
                                            class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm <?php if($errors->has('scanName')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md" placeholder="<?php if($errors->has('scanName')): ?><?php echo e('Required'); ?><?php else: ?><?php echo e(''); ?><?php endif; ?>" 
                                            aria-describedby="scan-name"
                                        >                                      
                                        <?php if($errors->first('scanName')): ?>
                                            <p class="mt-1 text-sm text-gray-500"><?php echo e($errors->first('scanName')); ?></p>
                                        <?php elseif(!$errors->first('scanName') && $scanName != ""): ?>
                                            <div class="flex flex-row mt-2 space-x-1">
                                                <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                </svg>
                                                <p class="text-sm text-gray-500">Scan name has been set</p>
                                            </div>
                                        <?php else: ?> 
                                            <p class="mt-1 text-sm text-gray-500">Required</p>
                                        <?php endif; ?>
                                    </dd>
                                </div><div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                    <dt class="mt-8 text-sm font-medium text-gray-500">
                                        Description
                                    </dt>
                                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                        <textarea 
                                            wire:key="scanDescription-12" 
                                            wire:model.lazy="scanDescription" 
                                            id="scanDescription" 
                                            name="scanDescription" 
                                            rows="3" 
                                            class="block max-w-xl border <?php if($errors->has('scanDescription')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md shadow-sm w-full focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="<?php if($errors->has('scanDescription')): ?><?php echo e('Required'); ?><?php else: ?><?php echo e(''); ?><?php endif; ?>">
                                        </textarea>
                                        <?php if($errors->first('scanDescription')): ?>
                                            <p class="mt-1 text-sm text-gray-500"><?php echo e($errors->first('scanDescription')); ?></p>
                                        <?php elseif(!$errors->first('scanDescription') && $scanDescription != ""): ?>
                                            <div class="flex flex-row mt-2 space-x-1">
                                                <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                </svg>
                                                <p class="text-sm text-gray-500">Description has been set</p>
                                            </div>
                                        <?php else: ?> 
                                            <p class="mt-1 text-sm text-gray-500">Required</p>
                                        <?php endif; ?>
                                    </dd>
                                </div>
                            </dl>
                        </div>

                        
                        <div class="flex flex-col items-center py-4 mt-2 lg:flex-row sm:border-t sm:border-gray-200 sm:pt-4">
                            <fieldset>
                                <?php if($scanConfigID == ""): ?>
                                    <?php if($errors->first('scanConfigID')): ?>
                                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.label','data' => ['class' => 'flex items-start justify-start mb-2','for' => 'name','value' => 'Please Select a Scan Policy']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'flex items-start justify-start mb-2','for' => 'name','value' => 'Please Select a Scan Policy']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                    <?php else: ?>
                                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.label','data' => ['class' => 'flex items-start justify-start mb-2','for' => 'name','value' => 'Select Scan Policy']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'flex items-start justify-start mb-2','for' => 'name','value' => 'Select Scan Policy']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div class="flex items-center mb-2">
                                        <svg class="w-5 h-5 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        <p class="ml-2 text-sm font-medium text-gray-500">Scan Policy Selected</p>
                                    </div>
                                <?php endif; ?>
                                    <div class="grid grid-cols-1 gap-4 -space-y-px bg-white rounded-md sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                                        <?php $__currentLoopData = $configs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $config): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <label class="relative flex p-4 border <?php if($errors->has('scanConfigID')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded cursor-pointer hover:bg-gray-50 hover:border-indigo-500 rounded-tl-md">
                                                <input 
                                                    wire:key="scanConfigID-0" 
                                                    wire:model.lazy="scanConfigID" 
                                                    value="<?php echo e($config->uuid); ?>" 
                                                    type="radio" 
                                                    name="scan-template" 
                                                    class="h-4 w-4 mt-0.5 cursor-pointer text-indigo-600 border-gray-300 focus:ring-indigo-500" 
                                                    aria-labelledby="scan-template-0-label" 
                                                    aria-describedby="scan-template-0-description"
                                                >
                                                <div class="flex flex-col ml-3">
                                                    <span id="privacy-setting-0-label" class="block text-sm font-medium text-gray-900">
                                                        <?php echo e($config->name); ?>

                                                    </span>
                                                    <span id="privacy-setting-0-description" class="block text-sm text-gray-500">
                                                        <?php echo e($config->comment); ?>

                                                    </span>
                                                </div>
                                            </label>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                            </fieldset>
                        </div>
                        

                        
                        <?php elseif($currentPage === 2): ?>

                        
                        
                        
                        <div class="py-5">
                            <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                <div class="sm:col-span-1">
                                    
                                    <?php if(!$errors->first('targetList') && $targetList != ""): ?> 
                                        <dt class="text-sm font-medium text-gray-500">
                                            Include Targets
                                        </dt>
                                        <div class="flex flex-row flex-shrink-0 mt-2 space-x-2">
                                            <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                            <dd class="text-sm text-gray-900">Assets configured</dd>
                                        </div>
                                    <?php elseif($errors->first('targetList')): ?> 
                                        <dt class="text-sm font-medium text-gray-500">
                                            Exclude Targets
                                        </dt>
                                        <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                            <svg class="w-5 h-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                </svg>
                                            <dd class="text-sm text-gray-900">Errors in assets</dd>
                                        </div>
                                    <?php else: ?>
                                        <dt class="text-sm font-medium text-gray-500">
                                            Include Targets
                                        </dt>
                                        <div class="flex flex-row flex-shrink-0 mt-2 space-x-2">
                                            <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                            </svg>
                                            <dd class="text-sm text-gray-900">No assets configured</dd>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="sm:col-span-1">
                                    <textarea 
                                        wire:key="targetList-0" 
                                        wire:model.lazy="targetList" 
                                        id="targetList" 
                                        name="targetList" 
                                        rows="3" 
                                        class="block max-w-xl border border-gray-300 rounded-md shadow-sm w-80 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    </textarea>
                                    
                                    <?php if($errors->first('targetList')): ?>
                                        <div class="flex flex-row py-1 space-x-1">
                                            <div class="flex-shrink-0">
                                                <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                            <p class="text-sm text-red-500">
                                                <?php echo e($errors->first('targetList')); ?>

                                            </p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="sm:col-span-1">
                                    <dt class="mt-4 text-sm font-medium text-gray-500">
                                        Do you want to exclude targets?
                                    </dt>
                                </div>
                                <div class="sm:col-span-1">
                                    <select 
                                        wire:key="toggleExcludeTargets-0" 
                                        wire:model="toggleExcludeTargets" 
                                        id="toggleExcludeTargets" 
                                        name="toggleExcludeTargets" 
                                        class="block py-2 pl-3 pr-10 mt-1 text-base border-gray-300 rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                    >
                                        <option value="No">No</option>
                                        <option value="Yes">Yes</option>
                                    </select>
                                </div>
                                <?php if($toggleExcludeTargets === 'Yes'): ?>
                                    <div class="sm:col-span-1">
                                        
                                        <?php if(!$errors->first('targetExclude') && $targetExclude != $targetList && !is_null($targetExclude)): ?> 
                                            <dt class="text-sm font-medium text-gray-500">
                                                Exclude Targets
                                            </dt>
                                            <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                                <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                </svg>
                                                <dd class="text-sm text-gray-900">Exclusion configured</dd>
                                            </div>
                                        <?php elseif($errors->first('targetExclude')): ?> 
                                            <dt class="text-sm font-medium text-gray-500">
                                                Exclude Targets
                                            </dt>
                                            <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                                <svg class="w-5 h-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                    </svg>
                                                <dd class="text-sm text-gray-900">Errors in exclusions</dd>
                                            </div>
                                        <?php else: ?>
                                            <dt class="text-sm font-medium text-gray-500">
                                                Exclude Targets
                                            </dt>
                                            <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                                <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                </svg>
                                                <dd class="text-sm text-gray-900">No exclusion configured</dd>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="sm:col-span-1">
                                        <textarea 
                                            wire:key="targetExclude-0" 
                                            wire:model.lazy="targetExclude" 
                                            id="targetExclude" 
                                            name="targetExclude" 
                                            rows="3" 
                                            class="block max-w-xl border border-gray-300 rounded-md shadow-sm w-80 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        </textarea>
                                        
                                        <?php if($errors->first('targetExclude')): ?>
                                            <div class="flex flex-row py-1 space-x-1">
                                                <div class="flex-shrink-0">
                                                    <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                    </svg>
                                                </div>
                                                <p class="text-sm text-red-500">
                                                    <?php echo e($errors->first('targetExclude')); ?>

                                                </p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </dl>
                        </div>
                        

                        
                        <div class="mt-2 overflow-hidden bg-white sm:rounded-lg">
                            <div class="py-5">
                                <h3 class="text-lg font-medium leading-6 text-gray-900">
                                    Port Scanning
                                </h3>
                                <p class="max-w-2xl mt-1 text-sm text-gray-500">
                                    A port scan is a method for determining which ports on a target are open.
                                </p>
                            </div>
                            <div class="py-5">
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                    <div class="sm:col-span-1">
                                        <?php if($targetPorts != "customports" || $portRange != ""): ?> 
                                            <dt class="text-sm font-medium text-gray-500">
                                                Ports to Scan
                                            </dt>
                                            <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                                <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                </svg>
                                                <dd class="text-sm text-gray-900">Ports configured</dd>
                                            </div>
                                        <?php else: ?>
                                            <dt class="text-sm font-medium text-gray-500">
                                                Ports to Scan
                                            </dt>
                                            <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                                <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                </svg>
                                                <dd class="text-sm text-gray-900">Configure custom ports</dd>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="sm:col-span-1">
                                        <select 
                                            wire:key="targetPorts-0" 
                                            wire:model="targetPorts" 
                                            id="location" 
                                            name="location" 
                                            class="block py-2 pl-3 pr-10 mt-1 text-base border-gray-300 rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        >
                                            
                                            <option value="fd591a34-56fd-11e1-9f27-406186ea4fc5">All TCP Ports from 1 to 65535</option>
                                            <option value="ab33f6b0-57f8-11e1-96f5-406186ea4fc5">Top TCP and UDP Ports</option>
                                            <option value="730ef368-57e2-11e1-a90f-406186ea4fc5">All TCP and Top 100 UDP Ports</option>
                                            <option value="customports">Custom</option>
                                        </select>
                                    </div>
                                </dl>
                                <?php if($targetPorts === 'customports'): ?>
                                    <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                        <div class="sm:col-span-1">
                                            <dt class="mt-12 text-sm font-medium text-gray-500">
                                                Custom Ports
                                            </dt>
                                        </div>
                                        <div class="sm:col-span-1">
                                            <div class="flex flex-col items-start py-4">
                                                <div class="flex flex-col py-4 lg:mr-3 lg:py-0">
                                                    <div class="sm:col-span-3">
                                                        <textarea 
                                                            wire:key="portRange-0" 
                                                            wire:model.lazy="portRange" 
                                                            placeholder="T:1-5,7,9,U:1-3,5,7,9" 
                                                            id="custom-ports" 
                                                            name="custom-ports" 
                                                            rows="3" 
                                                            class="block max-w-xl border border-gray-300 rounded-md shadow-sm w-80 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                        </textarea>
                                                    </div>
                                                    <?php if($errors->first('portRange')): ?>
                                                        <div class="flex flex-row py-1 space-x-1">
                                                            <div class="flex-shrink-0">
                                                                <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                                </svg>
                                                            </div>
                                                            <p class="text-sm text-red-500">
                                                                <?php echo e($errors->first('portRange')); ?>

                                                            </p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </dl>
                                <?php endif; ?>
                            </div>
                        </div>
                        

                        
                        <div class="mt-2 overflow-hidden bg-white sm:rounded-lg">
                            <div class="py-5">
                                <h3 class="text-lg font-medium leading-6 text-gray-900">
                                    Host Discovery Method
                                </h3>
                                <p class="max-w-2xl mt-1 text-sm text-gray-500">
                                    Host discovery refers to network hosts' enumeration to gather information about the hosts.
                                </p>
                            </div>
                            <div class="py-5">
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                    <div class="sm:col-span-1">
                                        <?php if($targetAlive != ""): ?> 
                                            <dt class="text-sm font-medium text-gray-500">
                                                Host Discovery
                                            </dt>
                                            <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                                <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                </svg>
                                                <dd class="text-sm text-gray-900">Discovery configured</dd>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="sm:col-span-1">
                                        <select 
                                            wire:key="targetAlive-0" 
                                            wire:model="targetAlive" 
                                            id="location" 
                                            name="location" 
                                            class="block py-2 pl-3 pr-10 mt-1 text-base <?php if($errors->has('targetAlive')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        >
                                            
                                            <option value="2">ICMP Ping</option>
                                            <option value="4">ARP Ping</option>
                                            <option value="7">ICMP, TCP-ACK Service & ARP Ping</option>
                                            <option value="3">ICMP & TCP-ACK Service Ping</option>
                                            <option value="8">Consider Alive</option>
                                            <option value="1">TCP-ACK Ping</option>
                                            <option value="16">TCP-SYN Ping</option>
                                            <option value="6">ICMP & ARP Ping</option>
                                            <option value="5">TCP-ACK & ARP Ping</option>
                                        </select>
                                    </div>
                                </dl>
                            </div>
                        </div>
                        

                        
                        <div class="mt-4 overflow-hidden bg-white sm:rounded-lg">
                            <div class="py-5">
                                <h3 class="text-lg font-medium leading-6 text-gray-900">
                                    Performance Settings
                                </h3>
                                <p class="max-w-2xl mt-1 text-sm text-gray-500">
                                    Configure scan speed and number of concurrent tests and hosts.
                                </p>
                            </div>
                            <div class="py-5">
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                    <div class="sm:col-span-1">
                                        <?php if($scanSpeed != ""): ?> 
                                            <dt class="text-sm font-medium text-gray-500">
                                                Scan Speed
                                            </dt>
                                            <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                                <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                </svg>
                                                <dd class="text-sm text-gray-900">Speed configured</dd>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="sm:col-span-1">
                                        <select 
                                            wire:key="scanSpeed-0" 
                                            wire:model="scanSpeed" 
                                            id="scanSpeed" 
                                            name="scanSpeed" 
                                            class="block py-2 pl-3 pr-10 mt-1 text-base <?php if($errors->has('scanSpeed')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        >
                                            
                                            <option value="1">Slow</option>
                                            <option value="2">Normal</option>
                                            <option value="3">Fast</option>
                                        </select>
                                    </div>
                                </dl>
                            </div>
                        </div>
                        

                        

                        <?php elseif($currentPage === 3): ?>

                        
                        
                        <div class="py-5">
                            <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                <div class="sm:col-span-1">
                                    
                                    <?php if($toggleSSHCredentials == "No"): ?> 
                                        <dt class="text-sm font-medium text-gray-500">
                                            SSH Credentials
                                        </dt>
                                        <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                            <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                            </svg>
                                            <dd class="text-sm text-gray-900">No credentials configured</dd>
                                        </div>
                                    <?php elseif($toggleSSHCredentials == "Yes" && $credentialType == "up"): ?>
                                        <dt class="text-sm font-medium text-gray-500">
                                            SSH Credentials
                                        </dt>
                                        <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                            <?php if(!$errors->first('sshLogin') && 
                                                !$errors->first('sshPassword') && 
                                                !empty($sshLogin) && 
                                                !empty($sshPassword)): ?> 
                                                <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                </svg>
                                            <?php else: ?> 
                                                <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                </svg>
                                            <?php endif; ?>
                                            <dd class="text-sm text-gray-900">
                                                <?php if(!$errors->first('sshLogin') && 
                                                    !$errors->first('sshPassword') && 
                                                    !empty($sshLogin) && 
                                                    !empty($sshPassword)): ?>
                                                    <?php echo e('Credentials provided'); ?> 
                                                <?php else: ?> 
                                                    <?php echo e('Please enter the credentials'); ?> 
                                                <?php endif; ?>
                                            </dd>
                                        </div>
                                    <?php elseif($toggleSSHCredentials == "Yes" && $credentialType == "usk"): ?>
                                        <dt class="text-sm font-medium text-gray-500">
                                            SSH Credentials
                                        </dt>
                                        <div class="flex flex-row flex-shrink-0 mt-2 space-x-2">
                                            <?php if(!$errors->first('sshLogin') && 
                                                !$errors->first('sshPhrase') && 
                                                !$errors->first('sshKey') &&
                                                !empty($sshLogin) && 
                                                !empty($sshPhrase) &&
                                                !empty($sshKey)): ?>
                                                <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                </svg>
                                            <?php else: ?>
                                                <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                </svg>
                                            <?php endif; ?>
                                            <dd class="text-sm text-gray-900">
                                                <?php if(!$errors->first('sshLogin') && 
                                                    !$errors->first('sshPhrase') && 
                                                    !$errors->first('sshKey') &&
                                                    !empty($sshLogin) && 
                                                    !empty($sshPhrase) &&
                                                    !empty($sshKey)): ?> 
                                                    <?php echo e('Credentials provided'); ?> 
                                                <?php else: ?>
                                                    <?php echo e('Please enter the credentials'); ?> 
                                                <?php endif; ?>
                                            </dd>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="sm:col-span-1">
                                    <select 
                                        wire:key="toggleSSHCredentials-0" 
                                        wire:model="toggleSSHCredentials" 
                                        id="toggle-ssh-credentials" 
                                        name="toggle-ssh-credentials" 
                                        class="block py-2 pl-3 pr-10 mt-1 text-base border-gray-300 rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                    >
                                        <option value="No">No</option>
                                        <option value="Yes">Yes</option>
                                    </select>
                                </div>
                                <div class="sm:col-span-1 mt--4">
                                <?php if($toggleSMBCredentials == "No"): ?> 
                                    <dt class="text-sm font-medium text-gray-500">
                                        Windows Credential
                                    </dt>
                                    <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                        <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                        </svg>
                                        <dd class="text-sm text-gray-900">No credentials configured</dd>
                                    </div>
                                <?php elseif($toggleSMBCredentials == "Yes"): ?> 
                                    <dt class="text-sm font-medium text-gray-500">
                                        Windows Credential
                                    </dt>
                                    <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                        <?php if(!$errors->first('smbLogin') && 
                                            !$errors->first('smbPassword') &&
                                            !empty($smbLogin) &&
                                            !empty($smbPassword)): ?> 
                                            <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                            </svg>
                                        <?php else: ?> 
                                            <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                            </svg>
                                        <?php endif; ?>
                                        <dd class="text-sm text-gray-900">
                                            <?php if(!$errors->first('smbLogin') && 
                                                !$errors->first('smbPassword') &&
                                                !empty($smbLogin) &&
                                                !empty($smbPassword)): ?>
                                                <?php echo e('Credentials provided'); ?> 
                                            <?php else: ?> 
                                                <?php echo e('Please enter the credentials'); ?> 
                                            <?php endif; ?>
                                        </dd>
                                    </div>
                                <?php endif; ?>
                                </div>
                                <div class="sm:col-span-1">
                                    <select 
                                        wire:key="toggleSMBCredentials-0" 
                                        wire:model="toggleSMBCredentials" 
                                        id="toggle-smb-credential" 
                                        name="toggle-smb-credential" 
                                        class="block py-2 pl-3 pr-10 mt-1 text-base border-gray-300 rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                    >
                                        <option value="No">No</option>
                                        <option value="Yes">Yes</option>
                                    </select>
                                </div>
                            </dl>
                        </div>

                        <?php if($toggleSSHCredentials === 'Yes'): ?>
                            <div class="py-5 mb-4 bg-white border-b border-gray-200">
                                <h3 class="text-lg font-medium leading-6 text-gray-900">
                                    SSH Credentials
                                </h3>
                            </div>

                            <dl class="grid grid-cols-1 py-2 gap-x-4 gap-y-8 sm:grid-cols-2">
                                <div class="sm:col-span-1">
                                    <dt class="mt-4 text-sm font-medium text-gray-500">
                                        Authentication Method
                                    </dt>
                                </div>
                                <div class="sm:col-span-1">
                                    <select 
                                        wire:key="credentialType-0" 
                                        wire:model="credentialType" 
                                        id="credential-type" 
                                        name="credential-type" 
                                        class="block py-2 pl-3 pr-10 mt-1 text-base border-gray-300 rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                    >
                                        <option value="up">Username + Password</option>
                                        <option value="usk">Username + SSH Key</option>
                                    </select>
                                </div>
                            </dl>

                            <dl class="grid grid-cols-1 py-2 gap-x-4 gap-y-8 sm:grid-cols-2">
                                <div class="sm:col-span-1">
                                    <dt class="mt-4 text-sm font-medium text-gray-500">
                                        Preferred SSH Port
                                    </dt>
                                </div>
                                <div class="sm:col-span-1">
                                    <input 
                                        wire:key="sshPort-0" 
                                        type="text" 
                                        wire:model.lazy="sshPort" 
                                        name="ssh-port" 
                                        id="ssh-port" 
                                        class="block border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 w-80 sm:text-sm" 
                                        aria-describedby="ssh-port"
                                    >
                                    <?php if($errors->first('sshPort')): ?>
                                        <div class="flex flex-row py-1 space-x-1">
                                            <div class="flex-shrink-0">
                                                <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                </svg>
                                                </div>
                                            <p class="text-sm text-red-500">
                                                <?php echo e($errors->first('sshPort')); ?>

                                            </p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </dl>

                            <?php if($credentialType === "up"): ?>
                                <div class="flex flex-col items-center py-4 lg:flex-row">
                                    <div class="flex flex-col py-4 lg:mr-16 lg:py-0">
                                        <div class="flex justify-between py-1">
                                            <label wire:key="sshLoginUP-label-0" for="location" class="block text-sm font-medium text-gray-700">Username</label>
                                            <span wire:key="sshLoginUP-span-0" class="items-end text-sm text-gray-500" id="email-optional">Required</span>
                                        </div>
                                        <div class="relative">
                                            <input 
                                                wire:key="sshLoginUP-0" 
                                                type="text" 
                                                wire:model.lazy="sshLogin" 
                                                name="ssh-login" 
                                                id="ssh-login" 
                                                placeholder="Please enter a username" 
                                                class="block <?php if($errors->has('sshLogin')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 w-80 sm:text-sm" 
                                                aria-describedby="ssh-login"
                                            >
                                            <?php if($errors->first('sshLogin')): ?>
                                                <div class="flex flex-row py-1 space-x-1">
                                                    <div class="flex-shrink-0">
                                                        <!-- Heroicon name: solid/x-circle -->
                                                        <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                        </svg>
                                                        </div>
                                                    <p class="text-sm text-red-500">
                                                        <?php echo e($errors->first('sshLogin')); ?>

                                                    </p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="flex flex-col py-4 lg:mr-16 lg:py-0">
                                        <div class="flex justify-between py-1">
                                            <label for="location" class="block text-sm font-medium text-gray-700">Password</label>
                                            <span class="items-end text-sm text-gray-500" id="email-optional">Required</span>
                                        </div>
                                        <div class="relative">
                                            <input 
                                                wire:key="sshPasswordUP-0" 
                                                type="password" 
                                                wire:model.lazy="sshPassword" 
                                                name="ssh-password" 
                                                placeholder="Please enter a password" 
                                                id="ssh-password" 
                                                class="block <?php if($errors->has('sshPassword')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 w-80 sm:text-sm" 
                                                aria-describedby="ssh-password"
                                            >
                                            <?php if($errors->first('sshPassword')): ?>
                                                <div class="flex flex-row py-1 space-x-1">
                                                    <div class="flex-shrink-0">
                                                        <!-- Heroicon name: solid/x-circle -->
                                                        <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                        </svg>
                                                        </div>
                                                    <p class="text-sm text-red-500">
                                                        <?php echo e($errors->first('sshPassword')); ?>

                                                    </p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php elseif($credentialType === "usk"): ?>
                                <div class="flex flex-col items-center py-4 lg:flex-row">
                                    <div class="flex flex-col py-4 lg:mr-16 lg:py-0">
                                        <div class="flex justify-between py-1">
                                            <label for="location" class="block text-sm font-medium text-gray-700">Username</label>
                                            <span class="items-end text-sm text-gray-500" id="ssh-username">Required</span>
                                        </div>
                                        <div class="relative">
                                            <input 
                                                wire:key="sshLoginUSK-0" 
                                                type="text" 
                                                wire:model.lazy="sshLogin" 
                                                name="ssh-username" 
                                                id="ssh-username" 
                                                placeholder="Enter username" 
                                                class="block <?php if($errors->has('sshLogin')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 w-80 sm:text-sm" 
                                                aria-describedby="ssh-username"
                                            >
                                            <?php if($errors->first('sshLogin')): ?>
                                                <div class="flex flex-row py-1 space-x-1">
                                                    <div class="flex-shrink-0">
                                                        <!-- Heroicon name: solid/x-circle -->
                                                        <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                        </svg>
                                                        </div>
                                                    <p class="text-sm text-red-500">
                                                        <?php echo e($errors->first('sshLogin')); ?>

                                                    </p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="flex flex-col py-4 lg:mr-16 lg:py-0">
                                        <div class="flex justify-between py-1">
                                            <label for="location" class="block text-sm font-medium text-gray-700">Passphrase</label>
                                            <span class="items-end text-sm text-gray-500" id="ssh-passphrase">Required</span> 
                                        </div>
                                        <div class="relative">
                                            <input 
                                                wire:key="sshPhrase-0" 
                                                type="password" 
                                                wire:model.lazy="sshPhrase" 
                                                name="passphrase" 
                                                placeholder="Enter passphrase" 
                                                id="passphrase" 
                                                class="block <?php if($errors->has('sshPhrase')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 w-80 sm:text-sm" 
                                                aria-describedby="passphrase"
                                            >
                                            <?php if($errors->first('sshPhrase')): ?>
                                                <div class="flex flex-row py-1 space-x-1">
                                                    <div class="flex-shrink-0">
                                                        <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                        </svg>
                                                        </div>
                                                    <p class="text-sm text-red-500">
                                                        <?php echo e($errors->first('sshPhrase')); ?>

                                                    </p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                    <div>
                                        <style>
                                            textarea {
                                                font-family:monospace;
                                            }
                                        </style>
                                        <div class="flex flex-col py-4 lg:mr-16 lg:py-0">
                                            <div class="flex justify-between py-1">
                                                <label wire:key="sshKey-label-0" for="sshKey" class="block text-sm font-medium text-gray-700">Key</label>
                                                <span wire:key="sshKey-span-0" class="items-end text-sm text-gray-500" id="ssh-key">Required</span> 
                                            </div>
                                            <div class="mt-1">
                                                <textarea 
                                                    wire:key="sshKey-0" 
                                                    wire:model.lazy="sshKey" 
                                                    placeholder="Only PKCS1 format generated with: ssh-keygen -t ecdsa -m pem" 
                                                    rows="8" 
                                                    name="sshKey" 
                                                    id="sshKey" 
                                                    class="block w-full <?php if($errors->has('sshKey')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                </textarea>
                                            <?php if($errors->first('sshKey')): ?>
                                                <div class="flex flex-row py-1 space-x-1">
                                                    <div class="flex-shrink-0">
                                                        <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                        </svg>
                                                    </div>
                                                    <p class="text-sm text-red-500">
                                                        <?php echo e($errors->first('sshKey')); ?>

                                                    </p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if($toggleSMBCredentials === 'Yes'): ?>
                            <div class="py-5 mb-4 bg-white border-b border-gray-200">
                                <h3 class="text-lg font-medium leading-6 text-gray-900">
                                    SMB Credentials
                                </h3>
                            </div>

                            <div class="flex flex-col items-center py-4 lg:flex-row">
                                <div class="flex flex-col py-4 lg:mr-16 lg:py-0">
                                    <div class="flex justify-between py-1">
                                        <label for="location" class="block text-sm font-medium text-gray-700">Username</label>
                                        <span class="items-end text-sm text-gray-500" id="smb-user">Required</span>
                                    </div>
                                    <div class="relative">
                                        <input 
                                            wire:key="smbLogin-0" 
                                            type="text" 
                                            wire:model.lazy="smbLogin" 
                                            name="smb-login" 
                                            id="smb-login" 
                                            placeholder="Enter a username" 
                                            class="block <?php if($errors->has('smbLogin')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 w-80 sm:text-sm" 
                                            aria-describedby="smb-login"
                                        >
                                        <?php if($errors->first('smbLogin')): ?>
                                            <div class="flex flex-row py-1 space-x-1">
                                                <div class="flex-shrink-0">
                                                    <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                    </svg>
                                                </div>
                                                <p class="text-sm text-red-500">
                                                    <?php echo e($errors->first('smbLogin')); ?>

                                                </p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <!-- Code block ends -->
                                <div class="flex flex-col py-4 lg:mr-16 lg:py-0">
                                    <div class="flex justify-between py-1">
                                        <label for="location" class="block text-sm font-medium text-gray-700">Password</label>
                                        <span class="items-end text-sm text-gray-500" id="smb-password">Required</span>
                                    </div>
                                    <div class="relative">
                                        <input 
                                            wire:key="smbPassword-0" 
                                            type="password" 
                                            wire:model.lazy="smbPassword" 
                                            name="name" 
                                            id="name" 
                                            placeholder="Please enter a password" 
                                            class="block <?php if($errors->has('smbPassword')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 w-80 sm:text-sm" 
                                            aria-describedby="scan-name"
                                        >
                                        <?php if($errors->first('smbPassword')): ?>
                                            <div class="flex flex-row py-1 space-x-1">
                                                <div class="flex-shrink-0">
                                                    <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                    </svg>
                                                </div>
                                                <p class="text-sm text-red-500">
                                                    <?php echo e($errors->first('smbPassword')); ?>

                                                </p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        

                        <?php elseif($currentPage === 4): ?>

                        
                        <dl class="grid grid-cols-1 py-4 gap-x-4 gap-y-8 sm:grid-cols-2">
                            <div class="sm:col-span-1">
                                <?php if($toggleSchedule == "Yes" && 
                                    !is_null($scheduleStartDate) && 
                                    !is_null($scheduleFrequency) &&
                                    !empty($scheduleFrequency)): ?>
                                    <dt class="text-sm font-medium text-gray-500">
                                        Schedule
                                    </dt>
                                    <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                        <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        <dd class="text-sm text-gray-900">Schedule configured</dd>
                                    </div>
                                <?php else: ?>
                                    <dt class="text-sm font-medium text-gray-500">
                                        Schedule
                                    </dt>
                                    <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                        <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                        </svg>
                                        <dd class="text-sm text-gray-900">Please configure the schedule</dd>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="sm:col-span-1">
                                <select wire:key="toggleSchedule-0" wire:model="toggleSchedule" id="toggleSchedule" name="toggleSchedule" class="block py-2 pl-3 pr-10 mt-1 text-base border-gray-300 rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="No">No</option>
                                    <option value="Yes">Yes</option>
                                </select>
                            </div>
                        </dl>

                        <?php if($toggleSchedule === 'Yes'): ?>
                        
                        <dl class="grid grid-cols-1 py-4 gap-x-4 gap-y-8 sm:grid-cols-2">
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">
                                    Start
                                </dt>
                                <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                    <dd class="text-sm text-gray-900">UTC Timezone</dd>
                                </div>
                            </div>
                            <div class="sm:col-span-1">
                                <div class="relative">
                                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.datetime-picker','data' => ['wire:key' => 'scheduleStartDate-0','wire:model.lazy' => 'scheduleStartDate','class' => 'w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('input.datetime-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:key' => 'scheduleStartDate-0','wire:model.lazy' => 'scheduleStartDate','class' => 'w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                    <?php if($errors->first('scheduleStartDate')): ?>
                                        <div class="flex flex-row py-1 space-x-1">
                                            <div class="flex-shrink-0">
                                                <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                            <p class="text-sm text-red-500">
                                                <?php echo e($errors->first('scheduleStartDate')); ?>

                                            </p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </dl>
                        
                        <dl class="grid grid-cols-1 py-4 gap-x-4 gap-y-8 sm:grid-cols-2">
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">
                                    Frequency
                                </dt>
                                <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                    <dd class="text-sm text-gray-900">The frequency at which a schedule has to be repeated</dd>
                                </div>
                            </div>
                            <div class="sm:col-span-1">
                                <div class="relative">
                                    <select 
                                        wire:key="scheduleFrequency-0" 
                                        wire:model="scheduleFrequency" 
                                        id="schedule-frequency" 
                                        name="schedule-frequency" 
                                        class="block py-2 pl-3 pr-10 mt-1 text-base border-gray-300 rounded-md js-example-basic-single w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                    >
                                        <option selected value="">Select Frequency</option>
                                        <option value="ONCE">Once</option>
                                        <option value="HOURLY">Hourly</option>
                                        <option value="DAILY">Daily</option>
                                        <option value="WEEKLY">Weekly</option>
                                        <option value="WORKWEEK">WorkWeek</option>
                                        <option value="MONTHLY">Monthly</option>
                                        
                                    </select>
                                    <?php if($errors->first('scheduleFrequency')): ?>
                                        <div class="flex flex-row py-1 space-x-1">
                                            <div class="flex-shrink-0">
                                                <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                            <p class="text-sm text-red-500">
                                                <?php echo e($errors->first('scheduleFrequency')); ?>

                                            </p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </dl>
                        
                            <?php if($scheduleFrequency === 'CUSTOM'): ?>
                            <dl class="grid grid-cols-1 py-4 gap-x-4 gap-y-8 sm:grid-cols-2">
                                <div class="sm:col-span-1">
                                    <dt class="mt-4 text-sm font-medium text-gray-500">
                                        Recurrence
                                    </dt>
                                </div>
                                <div class="sm:col-span-1">
                                    <div class="relative">
                                        <select 
                                            wire:key="scheduleRecurrence-0" 
                                            wire:model="scheduleRecurrence" 
                                            id="schedule-Recurrence" 
                                            name="schedule-Recurrence" 
                                            class="block py-2 pl-3 pr-10 mt-1 text-base border-gray-300 rounded-md js-example-basic-single w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        >
                                            <option selected value="">Select Recurrence</option>
                                            <option value="ONCE">Once</option>
                                            <option value="HOURLY">Hourly</option>
                                            <option value="DAILY">Daily</option>
                                            <option value="WEEKLY">Weekly</option>
                                            <option value="MONTHLY">Monthly</option>
                                        </select>
                                    </div>
                                </div>
                            </dl>
                            <?php endif; ?>
                        <?php endif; ?>

                        
                        <?php elseif($currentPage === 5): ?>

                        <div class="mt-1 overflow-hidden bg-white sm:rounded-lg">
                            <div class="py-5">
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                    <div class="sm:col-span-1">
                                        <dt class="text-sm font-medium text-gray-500">
                                            Email Notifications
                                        </dt>
                                        <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                            <dd class="text-sm text-gray-900">Send email notifications</dd>
                                        </div>
                                    </div>
                                    <div class="sm:col-span-1">
                                        <select 
                                            wire:key="emailNotification-01" 
                                            wire:model="emailNotification" 
                                            id="emailNotification" 
                                            name="emailNotification" 
                                            class="block py-2 pl-3 pr-10 mt-1 text-base <?php if($errors->has('emailNotification')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        >
                                            <option value="" selected>Select Option</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </dl>
                            </div>
                        </div>
                        
                        <?php if($emailNotification === 'Yes'): ?>
                            <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                <div class="sm:col-span-1">
                                    <dt class="mt-4 text-sm font-medium text-gray-500">
                                        To:
                                    </dt>
                                    <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                        <dd class="text-sm text-gray-900">Add just one email address</dd>
                                    </div>
                                </div>
                                <div class="sm:col-span-1">
                                    <div class="flex flex-col items-start py-4">
                                        <div class="flex flex-col py-0 lg:mr-3 lg:py-0">
                                            <div class="sm:col-span-1">
                                                <input 
                                                    wire:key="emailTo-0" 
                                                    type="text" 
                                                    wire:model.lazy="emailTo" 
                                                    name="to-email" 
                                                    id="to-email" 
                                                    placeholder="" 
                                                    class="block <?php if($errors->has('emailTo')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 w-80 sm:text-sm" 
                                                    aria-describedby="to-email"
                                                >
                                            </div>
                                            <?php if($errors->first('emailTo')): ?>
                                                <div class="flex flex-row py-1 space-x-1">
                                                    <div class="flex-shrink-0">
                                                        <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                        </svg>
                                                    </div>
                                                    <p class="text-sm text-red-500">
                                                        <?php echo e($errors->first('emailTo')); ?>

                                                    </p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </dl>
                        <?php endif; ?>

                        <?php elseif($currentPage === 6): ?>

                        
                                            
                        <div class="py-4">
                            <div>
                                <h3 class="text-lg font-medium leading-6 text-gray-900">
                                    Scan Information
                                </h3>
                                <p class="max-w-2xl mt-1 text-sm text-gray-500">
                                    Scan details and configuration
                                </p>
                            </div>
                            <div class="mt-5 border-t border-gray-200">
                                <dl class="sm:divide-y sm:divide-gray-200">
                                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                        <dt class="text-sm font-medium text-gray-500">
                                            Name
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                            <?php echo e($scanName); ?>

                                        </dd>
                                    </div>
                                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                        <dt class="text-sm font-medium text-gray-500">
                                            Description
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                            <?php echo e($scanDescription); ?>

                                        </dd>
                                    </div>
                                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                        <dt class="text-sm font-medium text-gray-500">
                                            Targets Included
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                            <?php echo e($targetList); ?>

                                        </dd>
                                    </div>
                                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                        <dt class="text-sm font-medium text-gray-500">
                                            Targets Excluded
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                            <?php if($toggleExcludeTargets === 'No'): ?>
                                                <?php echo e('No targets excluded from the assets in scope'); ?>

                                            <?php else: ?>
                                                <?php echo e($targetExclude); ?>

                                            <?php endif; ?>
                                        </dd>
                                    </div>
                                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                        <dt class="text-sm font-medium text-gray-500">
                                            Port Scanning
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                            <?php if($targetPorts === 'fd591a34-56fd-11e1-9f27-406186ea4fc5'): ?>
                                                <?php echo e('All TCP Ports from 1 to 65535'); ?>

                                            <?php elseif($targetPorts === 'ab33f6b0-57f8-11e1-96f5-406186ea4fc5'): ?>
                                                <?php echo e('Top TCP and UDP Ports'); ?>

                                            <?php elseif($targetPorts === '730ef368-57e2-11e1-a90f-406186ea4fc5'): ?>
                                                <?php echo e('All TCP Ports from 1 to 65535 and Top UDP ports'); ?>

                                            <?php elseif($targetPorts === 'customports'): ?>
                                                <?php echo e($portRange); ?>

                                            <?php endif; ?>
                                        </dd>
                                    </div>
                                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                        <dt class="text-sm font-medium text-gray-500">
                                            Host Discovery
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                            <?php if($targetAlive === '2'): ?>
                                                <?php echo e('ARP Ping'); ?>

                                            <?php elseif($targetAlive === '1'): ?>
                                                <?php echo e('ICMP Ping'); ?>

                                            <?php elseif($targetAlive === '6'): ?>
                                                <?php echo e('TCP-ACK Ping'); ?>

                                            <?php elseif($targetAlive === '7'): ?>
                                                <?php echo e('TCP-SYN Ping'); ?>

                                            <?php elseif($targetAlive === '5'): ?>
                                                <?php echo e('Consider Alive'); ?>

                                            <?php elseif($targetAlive === '8'): ?>
                                                <?php echo e('ICMP and ARP Ping'); ?>

                                            <?php elseif($targetAlive === '9'): ?>
                                                <?php echo e('TCP-ACK and ARP Ping'); ?>

                                            <?php elseif($targetAlive === '16'): ?>
                                                <?php echo e('TCP-SYN Service Ping'); ?>

                                            <?php elseif($targetAlive === '4'): ?>
                                                <?php echo e('ICMP and TCP-ACK Ping'); ?>

                                            <?php elseif($targetAlive === '3'): ?>
                                                <?php echo e('ICMP, TCP-ACK and ARP Ping'); ?>

                                            <?php endif; ?>
                                        </dd>
                                    </div>
                                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                        <dt class="text-sm font-medium text-gray-500">
                                            Speed
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                            <?php if($scanSpeed === '1'): ?>
                                                <?php echo e('Good for slow networks'); ?>

                                            <?php elseif($scanSpeed === '3'): ?>
                                                <?php echo e('Good for fast networks'); ?>

                                            <?php elseif($scanSpeed === '2'): ?>
                                                <?php echo e('Good for normal networks'); ?>

                                            <?php endif; ?>
                                        </dd>
                                    </div>
                                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                        <dt class="text-sm font-medium text-gray-500">
                                            Credentials
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                            <?php if($toggleSSHCredentials === 'Yes'): ?>
                                                <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-green-50 text-green-800">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 mr-1 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    SSH Credentials
                                                </span>
                                            <?php endif; ?>
                                            <?php if($toggleSMBCredentials === 'Yes'): ?>
                                                <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-green-50 text-green-800">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 mr-1 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    SMB Credentials
                                                </span>
                                            <?php endif; ?>
                                            <?php if($toggleSMBCredentials === 'No' && $toggleSSHCredentials === 'No'): ?>
                                                Unauthenticated Scan
                                            <?php endif; ?>
                                        </dd>
                                    </div>
                                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                        <dt class="text-sm font-medium text-gray-500">
                                            Schedule
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                            <?php if($toggleSchedule === 'Yes'): ?>
                                                <ul>
                                                    <li>Timezone: <?php echo e($timezone); ?></li>
                                                    <li>Frequency: 
                                                        <?php if($scheduleFrequency === 'WEEKLY'): ?>
                                                            <?php echo e('Weekly'); ?>

                                                        <?php elseif($scheduleFrequency === 'DAILY'): ?>
                                                            <?php echo e('Daily'); ?>

                                                        <?php elseif($scheduleFrequency === 'ONCE'): ?>
                                                            <?php echo e('Once'); ?>

                                                        <?php elseif($scheduleFrequency === 'MONTHLY'): ?>
                                                            <?php echo e('Monthly'); ?>

                                                        <?php elseif($scheduleFrequency === 'WORKWEEK'): ?>
                                                            <?php echo e('Workweek'); ?>

                                                        <?php elseif($scheduleFrequency === 'HOURLY'): ?>
                                                            <?php echo e('Hourly'); ?>

                                                        <?php endif; ?>
                                                    </li>
                                                    <li>Starts: <?php echo e($scheduleStartDate); ?></li>
                                                </ul>
                                            <?php else: ?>
                                                <?php echo e('Unscheduled'); ?>

                                            <?php endif; ?>
                                        </dd>
                                    </div>
                                    <?php if(!empty($emailTo)): ?>
                                        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                            <dt class="text-sm font-medium text-gray-500">
                                                Notification
                                            </dt>
                                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                                <?php echo e($emailTo); ?>

                                            </dd>
                                        </div>
                                    <?php endif; ?>
                                </dl>
                            </div>
                        </div>
                        
                        
                            
                        <?php endif; ?>
                     <?php $__env->endSlot(); ?>

                     <?php $__env->slot('footer', null, []); ?> 
                        <div class="flex items-center justify-between">
                            <?php if($currentPage === 1): ?>
                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.secondary-button','data' => ['wire:click' => 'closeShowModal']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-secondary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'closeShowModal']); ?>
                                    Cancel
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            <?php elseif($currentPage <= 6): ?>
                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.secondary-button','data' => ['wire:click' => 'backPage']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-secondary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'backPage']); ?>
                                    Back
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            <?php endif; ?>

                            <?php if($currentPage === 1): ?>
                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.button','data' => ['class' => 'ml-2','wire:click' => 'firstStepSubmit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ml-2','wire:click' => 'firstStepSubmit']); ?>
                                    Next
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            <?php elseif($currentPage === 2): ?>
                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.button','data' => ['class' => 'ml-2','wire:click' => 'secondStepSubmit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ml-2','wire:click' => 'secondStepSubmit']); ?>
                                    Next
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            <?php elseif($currentPage === 3): ?>
                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.button','data' => ['class' => 'ml-2','wire:click' => 'thirdStepSubmit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ml-2','wire:click' => 'thirdStepSubmit']); ?>
                                    Next
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            <?php elseif($currentPage === 4): ?>
                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.button','data' => ['class' => 'ml-2','wire:click' => 'fourthStepSubmit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ml-2','wire:click' => 'fourthStepSubmit']); ?>
                                    Next
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            <?php elseif($currentPage === 5): ?>
                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.button','data' => ['class' => 'ml-2','wire:click' => 'fifthStepSubmit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ml-2','wire:click' => 'fifthStepSubmit']); ?>
                                    Next
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            <?php elseif($currentPage === 6): ?>
                                <?php if(env('APP_ENV') === 'demo'): ?>
                                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.button','data' => ['class' => 'ml-2 cursor-not-allowed','wire:click' => 'saveCreateScan','disabled' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ml-2 cursor-not-allowed','wire:click' => 'saveCreateScan','disabled' => true]); ?>
                                        Save
                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                <?php else: ?>
                                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.button','data' => ['class' => 'ml-2','wire:click' => 'saveCreateScan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ml-2','wire:click' => 'saveCreateScan']); ?>
                                        Save
                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                     <?php $__env->endSlot(); ?>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

                <?php if($scans->count()): ?>
                    
                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal.dialog','data' => ['wire:model.defer' => 'deleteModalFormVisible','maxWidth' => 'mds']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('modal.dialog'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model.defer' => 'deleteModalFormVisible','maxWidth' => 'mds']); ?>
                         <?php $__env->slot('title', null, []); ?> 
                            Delete Scan
                         <?php $__env->endSlot(); ?>

                         <?php $__env->slot('content', null, []); ?> 
                            <div class="mt-5 mb-5 sm:flex sm:items-start">
                                <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 mx-auto bg-red-100 rounded-full sm:mx-0 sm:h-10 sm:w-10">
                                    <!-- Heroicon name: outline/exclamation -->
                                    <svg class="w-6 h-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <div class="mt-0 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                    <div class="mt-0">
                                        <p class="text-gray-500">
                                            Are you sure you want to delete this scan? Once the scan is deleted, all of its resources, results, reports, assets and data will be permanently deleted.
                                        </p>
                                    </div>
                                </div>
                            </div>
                         <?php $__env->endSlot(); ?>

                         <?php $__env->slot('footer', null, []); ?> 
                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.secondary-button','data' => ['wire:click' => 'closeDeleteShowModal']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-secondary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'closeDeleteShowModal']); ?>
                                <?php echo e(__('Cancel')); ?>

                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.danger-button','data' => ['class' => 'ml-2','wire:click' => 'taskDelete(\''.e($taskID).'\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-danger-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ml-2','wire:click' => 'taskDelete(\''.e($taskID).'\')']); ?>
                                Delete
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                         <?php $__env->endSlot(); ?>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

                    
                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.dialog-modal','data' => ['wire:model.defer' => 'deleteModalConfirmationFormVisible','maxWidth' => 'mds']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-dialog-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model.defer' => 'deleteModalConfirmationFormVisible','maxWidth' => 'mds']); ?>
                         <?php $__env->slot('title', null, []); ?> 
                            Scan Deleted Successfully
                         <?php $__env->endSlot(); ?>

                         <?php $__env->slot('content', null, []); ?> 
                            <?php echo e(__('The scan was deleted successfully')); ?>

                         <?php $__env->endSlot(); ?>

                         <?php $__env->slot('footer', null, []); ?> 
                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.secondary-button','data' => ['wire:click' => 'closeDeleteModalConfirmationForm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-secondary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'closeDeleteModalConfirmationForm']); ?>
                                <?php echo e(__('Close')); ?>

                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                         <?php $__env->endSlot(); ?>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

                    
                    <form wire:submit.prevent="deleteSelected">
                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal.dialog','data' => ['wire:model.defer' => 'showDeleteModal','maxWidth' => 'mds']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('modal.dialog'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model.defer' => 'showDeleteModal','maxWidth' => 'mds']); ?>
                             <?php $__env->slot('title', null, []); ?> 
                                Delete Scans
                             <?php $__env->endSlot(); ?>

                             <?php $__env->slot('content', null, []); ?> 
                                <div class="mt-5 mb-5 sm:flex sm:items-start">
                                    <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 mx-auto bg-red-100 rounded-full sm:mx-0 sm:h-10 sm:w-10">
                                        <!-- Heroicon name: outline/exclamation -->
                                        <svg class="w-6 h-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </div>
                                    <div class="mt-0 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                        <div class="mt-0">
                                            <p class="text-gray-500">
                                                Are you sure you want to delete these scans? This action is irreversible. Once they are deleted, all of their resources, results, reports, assets and data will be permanently deleted.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                             <?php $__env->endSlot(); ?>

                             <?php $__env->slot('footer', null, []); ?> 
                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.secondary-button','data' => ['wire:click' => '$set(\'showDeleteModal\', false)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-secondary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => '$set(\'showDeleteModal\', false)']); ?>
                                    Cancel
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.danger-button','data' => ['class' => 'ml-2','type' => 'submit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-danger-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ml-2','type' => 'submit']); ?>
                                    Delete
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                             <?php $__env->endSlot(); ?>
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                    </form>

                    
                    <div>
                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal.dialog','data' => ['wire:model' => 'showEditModal','maxWidth' => 'mds','wire:key' => 'editModal-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('modal.dialog'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model' => 'showEditModal','maxWidth' => 'mds','wire:key' => 'editModal-0']); ?>
                             <?php $__env->slot('title', null, []); ?> 
                                <div class="flex items-center justify-between">
                                    <div>
                                        Edit <?php echo e($pages[$currentPage]['heading']); ?> of Scan <?php echo e($scanName); ?>

                                        <p class="max-w-2xl mt-1 text-sm text-gray-500">
                                            <?php echo e($pages[$currentPage]['subheading']); ?>

                                        </p>
                                    </div>
                                    <div 
                                        x-data
                                        x-tooltip="Close"
                                        wire:click="closeEditModal" 
                                        wire:key="closeCreateScanModalButton-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-500 cursor-pointer hover:text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                </div>
                             <?php $__env->endSlot(); ?>
    
                             <?php $__env->slot('content', null, []); ?> 
                                <nav aria-label="Progress">
                                    <ol role="list" class="pt-2 pb-2 space-y-4 md:flex md:space-y-0 md:space-x-8">
                                        <li class="md:flex-1">
                                            <a href="#" class="group pl-4 py-2 flex flex-col border-l-4 border-<?php if($currentPage === 1): ?><?php echo e('blue-400 animate-pulse'); ?><?php elseif($currentPage >= 2): ?><?php echo e('blue-700'); ?><?php endif; ?> hover:border-indigo-800 md:pl-0 md:pt-4 md:pb-0 md:border-l-0 md:border-t-4">
                                                <span class="text-xs font-semibold tracking-wide text-indigo-600 uppercase group-hover:text-indigo-800">Step 1</span>
                                                <span class="text-sm font-medium">Template</span>
                                            </a>
                                        </li>
        
                                        <li class="md:flex-1">
                                            <a href="#" class="group pl-4 py-2 flex flex-col border-l-4 border-<?php if($currentPage < 2): ?><?php echo e('gray-200'); ?><?php elseif($currentPage === 2): ?><?php echo e('blue-400 animate-pulse'); ?><?php elseif($currentPage >= 2): ?><?php echo e('blue-700'); ?><?php endif; ?> hover:border-gray-300 md:pl-0 md:pt-4 md:pb-0 md:border-l-0 md:border-t-4">
                                                <span class="text-xs font-semibold tracking-wide text-gray-500 uppercase group-hover:text-gray-700">Step 2</span>
                                                <span class="text-sm font-medium">Targets</span>
                                            </a>
                                        </li>
        
                                        <li class="md:flex-1">
                                            <a href="#" class="group pl-4 py-2 flex flex-col border-l-4 border-<?php if($currentPage <= 2): ?><?php echo e('gray-200'); ?><?php elseif($currentPage === 3): ?><?php echo e('indigo-400 animate-pulse'); ?><?php elseif($currentPage >= 4): ?><?php echo e('indigo-700'); ?><?php endif; ?>  hover:border-gray-300 md:pl-0 md:pt-4 md:pb-0 md:border-l-0 md:border-t-4">
                                                <span class="text-xs font-semibold tracking-wide text-gray-500 uppercase group-hover:text-gray-700">Step 3</span>
                                                <span class="text-sm font-medium">Credentials</span>
                                            </a>
                                        </li>
        
                                        <li class="md:flex-1">
                                            <a href="#" class="group pl-4 py-2 flex flex-col border-l-4 border-<?php if($currentPage <= 3): ?><?php echo e('gray-200'); ?><?php elseif($currentPage === 4): ?><?php echo e('blue-400 animate-pulse'); ?><?php elseif($currentPage >= 5): ?><?php echo e('blue-700'); ?><?php endif; ?> hover:border-blue-400 hover:animate-pulse md:pl-0 md:pt-4 md:pb-0 md:border-l-0 md:border-t-4">
                                                <span class="text-xs font-semibold tracking-wide text-gray-500 uppercase group-hover:text-gray-700">Step 4</span>
                                                <span class="text-sm font-medium">Schedules</span>
                                            </a>
                                        </li>
                                        
                                        <li class="md:flex-1">
                                            <a href="#" class="group pl-4 py-2 flex flex-col border-l-4 border-<?php if($currentPage <= 4): ?><?php echo e('gray-200'); ?><?php elseif($currentPage === 5): ?><?php echo e('blue-400 animate-pulse'); ?><?php elseif($currentPage === 6): ?><?php echo e('blue-700'); ?><?php endif; ?> hover:border-blue-400 hover:animate-pulse md:pl-0 md:pt-4 md:pb-0 md:border-l-0 md:border-t-4">
                                                <span class="text-xs font-semibold tracking-wide text-gray-500 uppercase group-hover:text-gray-700">Step 5</span>
                                                <span class="text-sm font-medium">Notifications</span>
                                            </a>
                                        </li>
        
                                        <li class="md:flex-1">
                                            <a href="#" class="group pl-4 py-2 flex flex-col border-l-4 border-<?php if($currentPage <= 5): ?><?php echo e('gray-200'); ?><?php elseif($currentPage === 6): ?><?php echo e('blue-400 animate-pulse'); ?><?php endif; ?> hover:border-gray-300 md:pl-0 md:pt-4 md:pb-0 md:border-l-0 md:border-t-4">
                                                <span class="text-xs font-semibold tracking-wide text-gray-500 uppercase group-hover:text-gray-700">Step 6</span>
                                                <span class="text-sm font-medium">Review</span>
                                            </a>
                                        </li>
                                    </ol>
                                </nav>
    
                                <?php if($currentPage === 1): ?>
                                    <div class="px-4 py-5 border-t border-gray-200 sm:p-0">
                                        <dl class="sm:divide-y sm:divide-gray-200">
                                            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                                <dt class="mt-3 text-sm font-medium text-gray-500 sm:mt-3">
                                                    Name
                                                </dt>
                                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                                    <input 
                                                        wire:key="scanName-Edit-0" 
                                                        type="text" 
                                                        wire:model.lazy="scanName" 
                                                        name="name" 
                                                        id="name" 
                                                        class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm <?php if($errors->has('scanName')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md" 
                                                        placeholder="<?php if($errors->has('scanName')): ?><?php echo e('Required'); ?><?php else: ?><?php echo e('Scan name'); ?><?php endif; ?>" 
                                                        aria-describedby="scan-name"
                                                    >
                                                    <?php if($errors->first('scanName')): ?>
                                                        <p class="mt-1 text-sm text-red-500"><?php echo e($errors->first('scanName')); ?></p>
                                                    <?php elseif($scanName != ""): ?>
                                                        <div class="flex flex-row mt-2 space-x-1">
                                                            <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                            </svg>
                                                            <p class="text-sm text-gray-500">Configured</p>
                                                        </div>
                                                    <?php else: ?> 
                                                        <p class="mt-1 text-sm text-gray-500">Required</p>
                                                    <?php endif; ?>
                                                </dd>
                                            </div>
                                            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                                <dt class="mt-8 text-sm font-medium text-gray-500">
                                                    Description
                                                </dt>
                                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                                    <textarea 
                                                        wire:key="scanDescription-12" 
                                                        wire:model.lazy="scanDescription" 
                                                        id="targetList" 
                                                        name="targetList" 
                                                        rows="3" 
                                                        class="block max-w-xl border <?php if($errors->has('scanDescription')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md shadow-sm w-full focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" 
                                                        placeholder="<?php if($errors->has('scanDescription')): ?><?php echo e('Required'); ?><?php else: ?><?php echo e('Description'); ?><?php endif; ?>">
                                                    </textarea>
                                                    <?php if($errors->first('scanDescription')): ?>
                                                        <p class="mt-1 text-sm text-red-500"><?php echo e($errors->first('scanDescription')); ?></p>
                                                    <?php elseif($scanDescription != ""): ?>
                                                        <div class="flex flex-row mt-2 space-x-1">
                                                            <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                            </svg>
                                                            <p class="text-sm text-gray-500">Configured</p>
                                                        </div>
                                                    <?php else: ?> 
                                                        <p class="mt-1 text-sm text-gray-500">Required</p>
                                                    <?php endif; ?>
                                                </dd>
                                            </div>
                                        </dl>
                                    </div>
                                <?php elseif($currentPage === 2): ?>
                                    <div class="py-5">
                                        <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                            
                                            <div class="sm:col-span-1">
                                                
                                                <?php if(!$errors->first('targetList') && $targetList != ""): ?> 
                                                    <dt class="text-sm font-medium text-gray-500">
                                                        Include Targets
                                                    </dt>
                                                    <div class="flex flex-row flex-shrink-0 mt-2 space-x-2">
                                                        <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                        </svg>
                                                        <dd class="text-sm text-gray-900">Assets configured</dd>
                                                    </div>
                                                <?php elseif($errors->first('targetList')): ?> 
                                                    <dt class="text-sm font-medium text-gray-500">
                                                        Exclude Targets
                                                    </dt>
                                                    <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                                        <svg class="w-5 h-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                            </svg>
                                                        <dd class="text-sm text-gray-900">Errors in assets</dd>
                                                    </div>
                                                <?php else: ?>
                                                    <dt class="text-sm font-medium text-gray-500">
                                                        Include Targets
                                                    </dt>
                                                    <div class="flex flex-row flex-shrink-0 mt-2 space-x-2">
                                                        <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                        </svg>
                                                        <dd class="text-sm text-gray-900">No assets configured</dd>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="sm:col-span-1">
                                                <textarea 
                                                    wire:key="targetList-edit" 
                                                    wire:model.lazy="targetList" 
                                                    id="targetList" 
                                                    name="targetList" 
                                                    rows="3" 
                                                    class="block max-w-xl border border-gray-300 rounded-md shadow-sm w-80 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                </textarea>
                                                
                                                <?php if($errors->first('targetList')): ?>
                                                    <div class="flex flex-row py-1 space-x-1">
                                                        <div class="flex-shrink-0">
                                                            <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                            </svg>
                                                        </div>
                                                        <p class="text-sm text-red-500">
                                                            <?php echo e($errors->first('targetList')); ?>

                                                        </p>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="sm:col-span-1">
                                                <dt class="mt-4 text-sm font-medium text-gray-500">
                                                    Do you want to exclude targets?
                                                </dt>
                                            </div>
                                            <div class="sm:col-span-1">
                                                <select 
                                                    wire:key="toggleExcludeTargets-edit" 
                                                    wire:model="toggleExcludeTargets" 
                                                    id="toggle-exclude-targets" 
                                                    name="toggle-exclude-targets" 
                                                    class="block py-2 pl-3 pr-10 mt-1 text-base border-gray-300 rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                                >
                                                    <option value="No">No</option>
                                                    <option value="Yes">Yes</option>
                                                </select>
                                            </div>
                                            <?php if($toggleExcludeTargets === 'Yes'): ?>
                                                <div class="sm:col-span-1">
                                                    <?php if(!$errors->first('targetExclude') && $targetExclude != $targetList && $targetExclude != ''): ?> 
                                                        <dt class="text-sm font-medium text-gray-500">
                                                            Exclude Targets
                                                        </dt>
                                                        <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                                            <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                            </svg>
                                                            <dd class="text-sm text-gray-900">Exclusion configured</dd>
                                                        </div>
                                                    <?php elseif($errors->first('targetExclude')): ?> 
                                                        <dt class="text-sm font-medium text-gray-500">
                                                            Exclude Targets
                                                        </dt>
                                                        <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                                            <svg class="w-5 h-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                                </svg>
                                                            <dd class="text-sm text-gray-900">Errors in exclusions</dd>
                                                        </div>
                                                    <?php else: ?>
                                                        <dt class="text-sm font-medium text-gray-500">
                                                            Exclude Targets
                                                        </dt>
                                                        <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                                            <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                            </svg>
                                                            <dd class="text-sm text-gray-900">No exclusion configured</dd>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="sm:col-span-1">
                                                    <textarea 
                                                        wire:key="targetExclude-edit" 
                                                        wire:model.lazy="targetExclude" 
                                                        id="targetExclude" 
                                                        name="targetExclude" 
                                                        rows="3" 
                                                        class="block max-w-xl border border-gray-300 rounded-md shadow-sm w-80 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                    </textarea>
                                                    
                                                    <?php if($errors->first('targetExclude')): ?>
                                                        <div class="flex flex-row py-1 space-x-1">
                                                            <div class="flex-shrink-0">
                                                                <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                                </svg>
                                                            </div>
                                                            <p class="text-sm text-red-500">
                                                                <?php echo e($errors->first('targetExclude')); ?>

                                                            </p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </dl>
                                    </div>
    
                                    <div class="mt-2 overflow-hidden bg-white sm:rounded-lg">
                                        <div class="py-5">
                                            <h3 class="text-lg font-medium leading-6 text-gray-900">
                                                Port Scanning
                                            </h3>
                                            <p class="max-w-2xl mt-1 text-sm text-gray-500">
                                                A port scan is a method for determining which ports on a target are open.
                                            </p>
                                        </div>
                                        <div class="py-5">
                                            <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                                <div class="sm:col-span-1">
                                                    <?php if($targetPorts != "customports" || $portRange != ""): ?> 
                                                        <dt class="text-sm font-medium text-gray-500">
                                                            Ports to Scan
                                                        </dt>
                                                        <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                                            <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                            </svg>
                                                            <dd class="text-sm text-gray-900">Ports configured</dd>
                                                        </div>
                                                    <?php else: ?>
                                                        <dt class="text-sm font-medium text-gray-500">
                                                            Ports to Scan
                                                        </dt>
                                                        <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                                            <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                            </svg>
                                                            <dd class="text-sm text-gray-900">Configure custom ports</dd>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="sm:col-span-1">
                                                    <select 
                                                        wire:key="targetPorts-edit" 
                                                        wire:model="targetPorts" 
                                                        id="target-ports" 
                                                        name="target-ports" 
                                                        class="block py-2 pl-3 pr-10 mt-1 text-base border-gray-300 rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                                    >
                                                        <option value="fd591a34-56fd-11e1-9f27-406186ea4fc5">All TCP Ports from 1 to 65535</option>
                                                        <option value="ab33f6b0-57f8-11e1-96f5-406186ea4fc5">Top TCP and UDP Ports</option>
                                                        <option value="730ef368-57e2-11e1-a90f-406186ea4fc5">All TCP and Top 100 UDP Ports</option>
                                                        <option value="customports">Custom</option>
                                                    </select>
                                                </div>
                                            </dl>
                                            <?php if($targetPorts === 'customports'): ?>
                                                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                                    <div class="sm:col-span-1">
                                                        <dt class="mt-12 text-sm font-medium text-gray-500">
                                                            Custom Ports
                                                        </dt>
                                                    </div>
                                                    <div class="sm:col-span-1">
                                                        <div class="flex flex-col items-start py-4">
                                                            <div class="flex flex-col py-4 lg:mr-3 lg:py-0">
                                                                <div class="sm:col-span-3">
                                                                    <textarea 
                                                                        wire:key="portRange-edit" 
                                                                        wire:model.lazy="portRange" 
                                                                        placeholder="T:1-5,7,9,U:1-3,5,7,9" 
                                                                        id="port-range" 
                                                                        name="port-range" 
                                                                        rows="3" 
                                                                        class="block max-w-xl border border-gray-300 rounded-md shadow-sm w-80 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                                    </textarea>
                                                                </div>
                                                                <?php if($errors->first('portRange')): ?>
                                                                    <div class="flex flex-row py-1 space-x-1">
                                                                        <div class="flex-shrink-0">
                                                                            <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                                            </svg>
                                                                        </div>
                                                                        <p class="text-sm text-red-500">
                                                                            <?php echo e($errors->first('portRange')); ?>

                                                                        </p>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </dl>
                                            <?php endif; ?>
                                        </div>
                                    </div>
    
                                    <div class="mt-2 overflow-hidden bg-white sm:rounded-lg">
                                        <div class="py-5">
                                            <h3 class="text-lg font-medium leading-6 text-gray-900">
                                                Host Discovery Method
                                            </h3>
                                            <p class="max-w-2xl mt-1 text-sm text-gray-500">
                                                Host discovery refers to network hosts' enumeration to gather information about the hosts.
                                            </p>
                                        </div>
                                        <div class="py-5">
                                            <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                                <div class="sm:col-span-1">
                                                    <?php if($targetAlive != ""): ?> 
                                                        <dt class="text-sm font-medium text-gray-500">
                                                            Host Discovery
                                                        </dt>
                                                        <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                                            <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                            </svg>
                                                            <dd class="text-sm text-gray-900">Discovery configured</dd>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="sm:col-span-1">
                                                    <select 
                                                        wire:key="targetAlive-edit" 
                                                        wire:model="targetAlive" 
                                                        id="location" 
                                                        name="location" 
                                                        class="block py-2 pl-3 pr-10 mt-1 text-base <?php if($errors->has('targetAlive')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                                    >
                                                        <option value="2">ICMP Ping</option>
                                                        <option value="4">ARP Ping</option>
                                                        <option value="7">ICMP, TCP-ACK Service & ARP Ping</option>
                                                        <option value="3">ICMP & TCP-ACK Service Ping</option>
                                                        <option value="8">Consider Alive</option>
                                                        <option value="1">TCP-ACK Ping</option>
                                                        <option value="16">TCP-SYN Ping</option>
                                                        <option value="6">ICMP & ARP Ping</option>
                                                        <option value="5">TCP-ACK & ARP Ping</option>
                                                    </select>
                                                </div>
                                            </dl>
                                        </div>
                                    </div>
    
                                    <div class="mt-4 overflow-hidden bg-white sm:rounded-lg">
                                        <div class="py-5">
                                            <h3 class="text-lg font-medium leading-6 text-gray-900">
                                                Performance Settings
                                            </h3>
                                            <p class="max-w-2xl mt-1 text-sm text-gray-500">
                                                Configure scan speed and number of concurrent tests and hosts.
                                            </p>
                                        </div>
                                        <div class="py-5">
                                            <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                                <div class="sm:col-span-1">
                                                    <?php if($scanSpeed != ""): ?> 
                                                        <dt class="text-sm font-medium text-gray-500">
                                                            Scan Speed
                                                        </dt>
                                                        <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                                            <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                            </svg>
                                                            <dd class="text-sm text-gray-900">Speed configured</dd>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="sm:col-span-1">
                                                    <select 
                                                        wire:key="scanSpeed-edit" 
                                                        wire:model="scanSpeed" 
                                                        id="scanSpeed" 
                                                        name="scanSpeed" 
                                                        class="block py-2 pl-3 pr-10 mt-1 text-base <?php if($errors->has('scanSpeed')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                                    >
                                                        <option value="1">Slow</option>
                                                        <option value="2">Normal</option>
                                                        <option value="3">Fast</option>
                                                    </select>
                                                </div>
                                            </dl>
    
                                        </div>
                                    </div>
    
                                <?php elseif($currentPage === 3): ?>
                                    <div class="py-5">
                                        <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                            <?php if($hasSSHCredentials === 'Yes'): ?> 
                                                <div class="sm:col-span-1">
                                                    <dt class="text-sm font-medium text-gray-500">
                                                        SSH Credentials
                                                    </dt>
                                                    <dd class="mt-1 text-sm text-gray-900">
                                                        <div class="flex flex-row">
                                                            <?php if($credentialType == "usk"): ?>
                                                                <?php if($toggleSSHCredentials == 'Remove'): ?>
                                                                    <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                                    </svg>
                                                                    Removed
                                                                <?php elseif($toggleSSHCredentials == 'Edit'): ?>
                                                                    <?php if($errors->first('sshLogin') || 
                                                                        $errors->first('sshPhrase') || 
                                                                        $errors->first('sshKey') ||
                                                                        empty($sshLogin) ||
                                                                        empty($sshPhrase) ||
                                                                        empty($sshKey)): ?>
                                                                        <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                                        </svg>
                                                                        Editing
                                                                    <?php else: ?>
                                                                        <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                                        </svg>
                                                                        Configured
                                                                    <?php endif; ?>
                                                                <?php elseif($toggleSSHCredentials == '' || $toggleSSHCredentials == 'No'): ?>
                                                                    <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                                    </svg>
                                                                    Configured
                                                                <?php endif; ?>
                                                            <?php elseif($credentialType == "up"): ?>
                                                                <?php if($toggleSSHCredentials == 'Remove'): ?>
                                                                    <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                                    </svg>
                                                                    Removed
                                                                <?php elseif($toggleSSHCredentials == 'Edit'): ?>
                                                                    <?php if($errors->first('sshLogin') || 
                                                                        $errors->first('sshPassword') || 
                                                                        empty($sshLogin) ||
                                                                        empty($sshPassword)): ?>
                                                                        <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                                        </svg>
                                                                        Editing
                                                                    <?php else: ?>
                                                                        <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                                        </svg>
                                                                        Configured
                                                                    <?php endif; ?>
                                                                <?php elseif($toggleSSHCredentials == '' || $toggleSSHCredentials == 'No'): ?>
                                                                    <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                                    </svg>
                                                                    Configured
                                                                <?php endif; ?>
                                                            <?php endif; ?>
                                                        </div>
                                                    </dd>
                                                </div>
                                            <?php elseif($hasSSHCredentials === 'No'): ?>
                                                <?php if($credentialType == 'up'): ?>
                                                    <div class="sm:col-span-1">
                                                        <dt class="text-sm font-medium text-gray-500">
                                                            SSH Credentials
                                                        </dt>
                                                        <dd class="mt-1 text-sm text-gray-900">
                                                            <div class="flex flex-row">
                                                                <?php if($toggleSSHCredentials == "No" || $toggleSSHCredentials == ""): ?>
                                                                    <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                                    </svg>
                                                                    &nbsp; No credentials provided
                                                                <?php endif; ?>
                                                                <?php if($toggleSSHCredentials == 'Create'): ?>
                                                                    <?php if(!$errors->first('sshLogin') && !$errors->first('sshPassword') && !empty($sshLogin) && !empty($sshPassword)): ?> 
                                                                        <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                                        </svg>
                                                                        &nbsp; Entered
                                                                    <?php elseif($errors->first('sshLogin') || $errors->first('sshPassword') || empty($sshLogin) || empty($sshPassword)): ?> 
                                                                        <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                                        </svg>
                                                                        &nbsp; Creating
                                                                    <?php endif; ?>
                                                                <?php endif; ?>
                                                            </div>
                                                        </dd>
                                                    </div>
                                                <?php elseif($credentialType == 'usk'): ?>
                                                    <div class="sm:col-span-1">
                                                        <dt class="text-sm font-medium text-gray-500">
                                                            SSH Credentials
                                                        </dt>
                                                        <dd class="mt-1 text-sm text-gray-900">
                                                            <div class="flex flex-row">
                                                                <?php if($toggleSSHCredentials == "No" || $toggleSSHCredentials == ""): ?>
                                                                    <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                                    </svg>
                                                                    &nbsp; No credentials provided
                                                                <?php elseif($toggleSSHCredentials == 'Create'): ?>
                                                                    <?php if(!$errors->first('sshLogin') && !$errors->first('sshPhrase') && !$errors->first('sshKey') && !empty($sshLogin) && !empty($sshPhrase) && !empty($sshKey)): ?> 
                                                                        <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                                        </svg>
                                                                        &nbsp; Entered
                                                                    <?php else: ?> 
                                                                        <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                                        </svg>
                                                                        &nbsp; Creating
                                                                    <?php endif; ?>
                                                                <?php endif; ?>
                                                            </div>
                                                        </dd>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                            
                                            <div class="sm:col-span-1">
                                                <select 
                                                    wire:key="toggleSSHCredentials-edit" 
                                                    wire:model="toggleSSHCredentials" 
                                                    id="toggle-ssh-credentials" 
                                                    name="toggle-ssh-credentials" 
                                                    class="block py-2 pl-3 pr-10 mt-1 text-base border-gray-300 rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                                >
                                                    <?php if($hasSSHCredentials === 'Yes'): ?> 
                                                        <option selected value="">Select an option...</option>
                                                        <option value="Edit">Edit</option>
                                                        <option value="Remove">Remove</option>
                                                    <?php else: ?>
                                                        <option selected value="">Select an option</option>
                                                        <option value="Create">Create</option>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                            
                                            <div class="sm:col-span-1">
                                            <?php if($hasSMBCredentials === 'Yes'): ?> 
                                                <div class="sm:col-span-1">
                                                    <dt class="text-sm font-medium text-gray-500">Windows Credentials</dt>
                                                    <dd class="mt-1 text-sm text-gray-900">
                                                        <div class="flex flex-row">
                                                            <?php if($toggleSMBCredentials == 'Remove'): ?>
                                                                <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                                </svg>
                                                                Removed
                                                            <?php elseif($toggleSMBCredentials == 'Edit'): ?>
                                                                <?php if($errors->first('smbLogin') || 
                                                                        $errors->first('smbPassword') || 
                                                                        empty($smbLogin) ||
                                                                        empty($smbPassword)): ?>
                                                                        <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                                        </svg>
                                                                        Editing
                                                                    <?php else: ?>
                                                                        <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                                        </svg>
                                                                        Configured
                                                                    <?php endif; ?>
                                                            <?php elseif($toggleSMBCredentials == '' || $toggleSMBCredentials == 'No'): ?>
                                                                <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                                </svg>
                                                                Configured
                                                            <?php endif; ?>
                                                        </div>
                                                    </dd>
                                                </div>
                                            <?php elseif($hasSMBCredentials === 'No'): ?>
                                                <div class="sm:col-span-1">
                                                    <dt class="text-sm font-medium text-gray-500">
                                                        Windows Credentials
                                                    </dt>
                                                    <dd class="mt-1 text-sm text-gray-900">
                                                        <div class="flex flex-row">
                                                            <?php if($toggleSMBCredentials == 'No' || $toggleSMBCredentials == ''): ?>
                                                                <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                                </svg>
                                                                No credentials provided
                                                            <?php elseif($toggleSMBCredentials == 'Create'): ?>
                                                                <?php if($errors->first('smbLogin') || $errors->first('smbPassword') || empty($smbLogin) || empty($smbPassword)): ?> 
                                                                    <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                                    </svg>
                                                                    &nbsp; Creating
                                                                <?php elseif(!$errors->first('smbLogin') && !$errors->first('smbPassword') && !empty($smbLogin) && !empty($smbPassword)): ?> 
                                                                    <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                                    </svg>
                                                                    &nbsp; Entered
                                                                <?php endif; ?>
                                                            <?php endif; ?>
                                                        </div>
                                                    </dd>
                                                </div>
                                            <?php endif; ?>
                                            </div>
                                            
                                            <div class="sm:col-span-1">
                                                <select 
                                                    wire:key="toggleSMBCredentials-edit" 
                                                    wire:model="toggleSMBCredentials" 
                                                    id="toggle-smb-credentials" 
                                                    name="toggle-smb-credentials" 
                                                    class="block py-2 pl-3 pr-10 mt-1 text-base border-gray-300 rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                                >
                                                    <?php if($hasSMBCredentials === 'Yes'): ?> 
                                                        <option selected value="">Select an option...</option>
                                                        <option value="Edit">Edit</option>
                                                        <option value="Remove">Remove</option>
                                                    <?php else: ?>
                                                        <option selected value="">Select an option</option>
                                                        <option value="Create">Create</option>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                            
                                        </dl>
                                    </div>
    
                                    <?php if($toggleSSHCredentials === 'Edit' || $toggleSSHCredentials === 'Create'): ?>
                                        <div class="py-5 mb-4 bg-white border-b border-gray-200">
                                            <h3 class="text-lg font-medium leading-6 text-gray-900">
                                                SSH Credentials
                                            </h3>
                                        </div>
    
                                        <?php if($hasSSHCredentials === 'No'): ?>
                                            <dl class="grid grid-cols-1 py-2 gap-x-4 gap-y-8 sm:grid-cols-2">
                                                <div class="sm:col-span-1">
                                                    <dt class="mt-4 text-sm font-medium text-gray-500">
                                                        Authentication Method
                                                    </dt>
                                                </div>
                                                <div class="sm:col-span-1">
                                                    <select 
                                                        wire:key="credentialType-edit" 
                                                        wire:model="credentialType" 
                                                        id="credential-type" 
                                                        name="credential-type" 
                                                        class="block py-2 pl-3 pr-10 mt-1 text-base border-gray-300 rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                                    >
                                                        <option value="up">Username + Password</option>
                                                        <option value="usk">Username + SSH Key</option>
                                                    </select>
                                                </div>
                                            </dl>
                                        <?php endif; ?>
    
                                        <dl class="grid grid-cols-1 py-2 gap-x-4 gap-y-8 sm:grid-cols-2">
                                            <div class="sm:col-span-1">
                                                <dt class="mt-2 text-sm font-medium text-gray-500">
                                                    Preferred SSH Port
                                                </dt>
                                            </div>
                                            <div class="sm:col-span-1">
                                                <input 
                                                    wire:key="sshPort-edit" 
                                                    type="text" 
                                                    wire:model.lazy="sshPort" 
                                                    name="ssh-port" 
                                                    id="ssh-port" 
                                                    class="block border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 w-80 sm:text-sm" aria-describedby="scan-name"
                                                >
                                                <?php if($errors->first('sshPort')): ?>
                                                    <div class="flex flex-row py-1 space-x-1">
                                                        <div class="flex-shrink-0">
                                                            <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                            </svg>
                                                            </div>
                                                        <p class="text-sm text-red-500">
                                                            <?php echo e($errors->first('sshPort')); ?>

                                                        </p>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </dl>
    
                                        <?php if($credentialType === "up"): ?>
                                            <div class="flex flex-col items-center py-4 lg:flex-row">
                                                <!-- Code block starts -->
                                                <div class="flex flex-col py-4 lg:mr-16 lg:py-0">
                                                    <div class="flex justify-between py-1">
                                                        <label for="location" class="block text-sm font-medium text-gray-700">Username</label>
                                                        <span class="items-end text-sm text-gray-500" id="email-optional">Required</span>
                                                    </div>
                                                    <div class="relative">
                                                        <input 
                                                            wire:key="sshLogin-edit" 
                                                            type="text" 
                                                            wire:model.lazy="sshLogin" 
                                                            placeholder="<?php if($errors->has('sshLogin')): ?><?php echo e('Enter username'); ?><?php endif; ?>" name="name" id="name" class="block <?php if($errors->has('sshLogin')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 w-80 sm:text-sm" 
                                                            aria-describedby="scan-name"
                                                        >
                                                        <?php if($errors->first('sshLogin')): ?>
                                                            <div class="flex flex-row py-1 space-x-1">
                                                                <div class="flex-shrink-0">
                                                                    <!-- Heroicon name: solid/x-circle -->
                                                                    <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                                    </svg>
                                                                    </div>
                                                                <p class="text-sm text-red-500">
                                                                    <?php echo e($errors->first('sshLogin')); ?>

                                                                </p>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="flex flex-col py-4 lg:mr-16 lg:py-0">
                                                    <div class="flex justify-between py-1">
                                                        <label for="location" class="block text-sm font-medium text-gray-700">Password</label>
                                                        <span class="items-end text-sm text-gray-500" id="email-optional">Required</span>
                                                    </div>
                                                    <div class="relative">
                                                        <input 
                                                            wire:key="sshPassword-edit" 
                                                            type="password" 
                                                            placeholder="<?php if($errors->has('sshPassword')): ?><?php echo e('Enter password'); ?><?php endif; ?>" 
                                                            wire:model.lazy="sshPassword" 
                                                            name="ssh-password-edit" 
                                                            id="ssh-password-edit" 
                                                            class="block <?php if($errors->has('sshPassword')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 w-80 sm:text-sm" 
                                                            aria-describedby="scan-name"
                                                        >
                                                        <?php if($errors->first('sshPassword')): ?>
                                                            <div class="flex flex-row py-1 space-x-1">
                                                                <div class="flex-shrink-0">
                                                                    <!-- Heroicon name: solid/x-circle -->
                                                                    <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                                    </svg>
                                                                    </div>
                                                                <p class="text-sm text-red-500">
                                                                    <?php echo e($errors->first('sshPassword')); ?>

                                                                </p>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php elseif($credentialType === "usk"): ?>
                                            <div class="flex flex-col items-center py-4 lg:flex-row">
                                                <!-- Code block starts -->
                                                <div class="flex flex-col py-4 lg:mr-16 lg:py-0">
                                                    <div class="flex justify-between py-1">
                                                        <label for="location" class="block text-sm font-medium text-gray-700">Username</label>
                                                        <span class="items-end text-sm text-gray-500" id="ssh-username">Required</span>
                                                    </div>
                                                    <div class="relative">
                                                        <input 
                                                            wire:key="sshLogin-edit" 
                                                            type="text" 
                                                            wire:model.lazy="sshLogin" 
                                                            name="ssh-login" 
                                                            id="ssh-login" 
                                                            placeholder="<?php if($errors->has('sshLogin')): ?><?php echo e('Enter username'); ?><?php endif; ?>" class="block <?php if($errors->has('sshLogin')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 w-80 sm:text-sm" 
                                                            aria-describedby="scan-name"
                                                        >
                                                        <?php if($errors->first('sshLogin')): ?>
                                                            <div class="flex flex-row py-1 space-x-1">
                                                                <div class="flex-shrink-0">
                                                                    <!-- Heroicon name: solid/x-circle -->
                                                                    <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                                    </svg>
                                                                    </div>
                                                                <p class="text-sm text-red-500">
                                                                    <?php echo e($errors->first('sshLogin')); ?>

                                                                </p>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="flex flex-col py-4 lg:mr-16 lg:py-0">
                                                    <div class="flex justify-between py-1">
                                                        <label for="location" class="block text-sm font-medium text-gray-700">Passphrase</label>
                                                        <span class="items-end text-sm text-gray-500" id="ssh-key-phrase">Required</span>
                                                    </div>
                                                    <div class="relative">
                                                        <input 
                                                            wire:key="sshPhrase-edit" 
                                                            type="password" 
                                                            wire:model.lazy="sshPhrase" 
                                                            placeholder="<?php if($errors->has('sshPhrase')): ?><?php echo e('Please enter the passphrase'); ?><?php endif; ?>" name="name" id="name" class="block <?php if($errors->has('sshPhrase')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 w-80 sm:text-sm" 
                                                            aria-describedby="scan-name"
                                                        >
                                                        <?php if($errors->first('sshPhrase')): ?>
                                                            <div class="flex flex-row py-1 space-x-1">
                                                                <div class="flex-shrink-0">
                                                                    <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                                    </svg>
                                                                    </div>
                                                                <p class="text-sm text-red-500">
                                                                    <?php echo e($errors->first('sshPhrase')); ?>

                                                                </p>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <style>
                                                    textarea {
                                                        font-family:monospace;
                                                    }
                                                </style>
                                                <div class="flex flex-col py-4 lg:mr-16 lg:py-0">
                                                    <div class="flex justify-between py-1">
                                                        <label wire:key="sshKey-label-0" for="sshKey" class="block text-sm font-medium text-gray-700">Key</label>
                                                        <span wire:key="sshKey-span-0" class="items-end text-sm text-gray-500" id="ssh-key">Required</span> 
                                                    </div>
                                                    <div class="mt-1">
                                                        <textarea 
                                                            wire:key="sshKey-edit" 
                                                            wire:model.lazy="sshKey" 
                                                            placeholder="Only PKCS1 format generated with: ssh-keygen -t ecdsa -m pem" 
                                                            rows="8" 
                                                            name="sshKey" 
                                                            id="sshKey" 
                                                            class="block w-full <?php if($errors->has('sshKey')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                        </textarea>
                                                        <?php if($errors->first('sshKey')): ?>
                                                            <div class="flex flex-row py-1 space-x-1">
                                                                <div class="flex-shrink-0">
                                                                    <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                                    </svg>
                                                                </div>
                                                                <p class="text-sm text-red-500">
                                                                    <?php echo e($errors->first('sshKey')); ?>

                                                                </p>
                                                            </div>
                                                        <?php endif; ?>
                                                </div>
                                            </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    
                                    <?php if($toggleSMBCredentials === 'Edit' || $toggleSMBCredentials === 'Create'): ?>
                                        <div class="py-5 mb-4 bg-white border-b border-gray-200">
                                            <h3 class="text-lg font-medium leading-6 text-gray-900">
                                                SMB Credentials
                                            </h3>
                                        </div>
    
                                        <div class="flex flex-col items-center py-4 lg:flex-row">
                                            <!-- Code block starts -->
                                            <div class="flex flex-col py-4 lg:mr-16 lg:py-0">
                                                <div class="flex justify-between py-1">
                                                    <label for="location" class="block text-sm font-medium text-gray-700">Username</label>
                                                    <span class="items-end text-sm text-gray-500" id="email-optional">Required</span>
                                                </div>
                                                <div class="relative">
                                                    <input 
                                                        wire:key="smbLogin-edit" 
                                                        type="text" 
                                                        wire:model.lazy="smbLogin" 
                                                        name="smb-login" 
                                                        placeholder="<?php if($errors->has('smbLogin')): ?><?php echo e('Enter username'); ?><?php endif; ?>" id="name" class="block <?php if($errors->has('smbLogin')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 w-80 sm:text-sm" 
                                                        aria-describedby="smb-login"
                                                    >
                                                    <?php if($errors->first('smbLogin')): ?>
                                                        <div class="flex flex-row py-1 space-x-1">
                                                            <div class="flex-shrink-0">
                                                                <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                                </svg>
                                                            </div>
                                                            <p class="text-sm text-red-500">
                                                                <?php echo e($errors->first('smbLogin')); ?>

                                                            </p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <!-- Code block ends -->
                                            <div class="flex flex-col py-4 lg:mr-16 lg:py-0">
                                                <div class="flex justify-between py-1">
                                                    <label for="location" class="block text-sm font-medium text-gray-700">Password</label>
                                                    <span class="items-end text-sm text-gray-500" id="email-optional">Required</span>
                                                </div>
                                                <div class="relative">
                                                    <input 
                                                        wire:key="smbPassword-edit" 
                                                        type="password" 
                                                        wire:model.lazy="smbPassword" 
                                                        placeholder="<?php if($errors->has('smbPassword')): ?><?php echo e('Enter password'); ?><?php endif; ?>" name="name" id="name" class="block <?php if($errors->has('smbPassword')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 w-80 sm:text-sm" 
                                                        aria-describedby="scan-name"
                                                    >
                                                    <?php if($errors->first('smbPassword')): ?>
                                                        <div class="flex flex-row py-1 space-x-1">
                                                            <div class="flex-shrink-0">
                                                                <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                                </svg>
                                                            </div>
                                                            <p class="text-sm text-red-500">
                                                                <?php echo e($errors->first('smbPassword')); ?>

                                                            </p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
    
                                <?php elseif($currentPage === 4): ?>

        
                                
                                    <dl class="grid grid-cols-1 py-4 gap-x-4 gap-y-8 sm:grid-cols-2">
                                        <div class="sm:col-span-1">
                                            <?php if($hasSchedule === 'Yes'): ?> 
                                            <dt class="text-sm font-medium text-gray-500">Schedule</dt>
                                            <dd class="mt-1 text-sm text-gray-900">
                                                <div class="flex flex-row">
                                                    <?php if($toggleSchedule === 'Modify'): ?>
                                                        <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                        </svg>
                                                        Modifying schedule
                                                    <?php elseif($toggleSchedule === 'Remove'): ?>
                                                        <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                        </svg>
                                                        Schedule removed
                                                    <?php elseif($toggleSchedule != 'Modify' && $hasSchedule === 'Yes' && $toggleSchedule != 'Remove'): ?>
                                                        <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                        </svg>
                                                        Schedule configured
                                                    <?php endif; ?>
                                                </div>
                                            </dd>
                                            <?php else: ?>
                                            <dt class="text-sm font-medium text-gray-500">
                                                Schedule 
                                            </dt>
                                            <dd class="mt-1 text-sm text-gray-900">
                                                <div class="flex flex-row">
                                                    <?php if($toggleSchedule === 'Create'): ?>
                                                        <?php if(is_null($scheduleStartDate) || 
                                                            is_null($scheduleFrequency) || 
                                                            $scheduleFrequency == "" || 
                                                            $scheduleStartDate == ""
                                                            ): ?>
                                                            <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                            </svg>
                                                            &nbsp; Add a schedule
                                                        <?php elseif(!is_null($scheduleStartDate) && !is_null($scheduleFrequency)): ?>
                                                            <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                            </svg>
                                                            &nbsp; Schedule configured
                                                        <?php endif; ?>
                                                    <?php elseif($toggleSchedule != 'Create' && $hasSchedule === 'Yes' && $toggleSchedule != 'Remove'): ?>
                                                        <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                        </svg>
                                                        &nbsp; Schedule configured
                                                    <?php else: ?>
                                                        <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                        </svg>
                                                        &nbsp; No schedule configured
                                                    <?php endif; ?>
                                                </div>
                                            </dd>
                                            <?php endif; ?>
                                        </div>
                                        <div class="sm:col-span-1">
                                            <select 
                                                wire:key="toggleSchedule-edit" 
                                                wire:model="toggleSchedule" 
                                                id="toggleSchedule" 
                                                name="toggleSchedule" 
                                                class="block py-2 pl-3 pr-10 mt-1 text-base border-gray-300 rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                            >
                                                <?php if($this->hasSchedule === 'Yes'): ?> 
                                                    <option selected value="">Select option...</option>
                                                    <option value="Modify">Modify</option>
                                                    <option value="Remove">Remove</option>
                                                <?php else: ?>
                                                    <option selected value="">Select Option</option>
                                                    <option value="Create">Create</option>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                    </dl>
    
                                    <?php if($toggleSchedule === 'Create' || $toggleSchedule === 'Modify'): ?>
                                        <dl class="grid grid-cols-1 py-4 gap-x-4 gap-y-8 sm:grid-cols-2">
                                            <div class="sm:col-span-1">
                                                <dt class="text-sm font-medium text-gray-500">
                                                    Start
                                                </dt>
                                                <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                                    <dd class="text-sm text-gray-900">UTC Timezone</dd>
                                                </div>
                                            </div>
                                            <div class="sm:col-span-1">
                                                <div class="relative">
                                                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input.datetime-picker','data' => ['wire:key' => 'scheduleStartDate-edit','wire:model' => 'scheduleStartDate','class' => 'w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('input.datetime-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:key' => 'scheduleStartDate-edit','wire:model' => 'scheduleStartDate','class' => 'w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                                    <?php if($errors->first('scheduleStartDate')): ?>
                                                        <div class="flex flex-row py-1 space-x-1">
                                                            <div class="flex-shrink-0">
                                                                <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                                </svg>
                                                            </div>
                                                            <p class="text-sm text-red-500">
                                                                <?php echo e($errors->first('scheduleStartDate')); ?>

                                                            </p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </dl>
                                        <dl class="grid grid-cols-1 py-4 gap-x-4 gap-y-8 sm:grid-cols-2">
                                            <div class="sm:col-span-1">
                                                <dt class="text-sm font-medium text-gray-500">
                                                    Frequency
                                                </dt>
                                                <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                                    <dd class="text-sm text-gray-900">The frequency at which a schedule has to be repeated</dd>
                                                </div>
                                            </div>
                                            <div class="sm:col-span-1">
                                                <div class="relative">
                                                    <select 
                                                        wire:key="scheduleFrequency-edit" 
                                                        wire:model="scheduleFrequency" 
                                                        id="schedule-frequency" 
                                                        name="schedule-frequency" 
                                                        class="block py-2 pl-3 pr-10 mt-1 text-base border-gray-300 rounded-md js-example-basic-single w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                                    >
                                                        <option selected value="">Select Frequency</option>
                                                        <option value="ONCE">Once</option>
                                                        <option value="HOURLY">Hourly</option>
                                                        <option value="DAILY">Daily</option>
                                                        <option value="WEEKLY">Weekly</option>
                                                        <option value="WORKWEEK">Workweek</option>
                                                        <option value="MONTHLY">Monthly</option>
                                                    </select>
                                                    <?php if($errors->first('scheduleFrequency')): ?>
                                                        <div class="flex flex-row py-1 space-x-1">
                                                            <div class="flex-shrink-0">
                                                                <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                                </svg>
                                                            </div>
                                                            <p class="text-sm text-red-500">
                                                                <?php echo e($errors->first('scheduleFrequency')); ?>

                                                            </p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </dl>
                                    <?php endif; ?>
                                        
                                <?php elseif($currentPage === 5): ?>

         
                                <div class="mt-1 overflow-hidden bg-white sm:rounded-lg">
                                    <div class="py-5">
                                        <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                            <div class="sm:col-span-1">
                                                <dt class="text-sm font-medium text-gray-500">
                                                    Email notification
                                                </dt>
                                                <dd class="mt-1 text-sm text-gray-900">
                                                    <div class="flex flex-row">
                                                        <?php if($toggleNotification === 'Create' && !empty($this->email)): ?>
                                                            <?php if(!$errors->has($email)): ?>
                                                                <svg class="w-5 h-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                                </svg>
                                                                &nbsp; Notification configured
                                                            <?php endif; ?>
                                                        <?php elseif($toggleNotification != 'Create' && $hasNotification === 'Yes' && $toggleNotification != 'Remove'): ?>
                                                            <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                            </svg>
                                                            &nbsp; Notification configured
                                                        <?php elseif($toggleNotification === 'Remove'): ?>
                                                            <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                            </svg>
                                                            &nbsp; Notification removed
                                                        <?php else: ?>
                                                            <svg class="w-5 h-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                            </svg>
                                                            &nbsp; Notification not configured
                                                        <?php endif; ?>
                                                    </div>
                                                </dd>
                                            </div>
                                            <div class="sm:col-span-1">
                                                <?php if($hasNotification === 'Yes'): ?>
                                                    <select 
                                                        wire:key="toggleNotification-0" 
                                                        wire:model="toggleNotification" 
                                                        id="toggleNotification" 
                                                        name="toggleNotification" 
                                                        class="block py-2 pl-3 pr-10 mt-1 text-base <?php if($errors->has('toggleNotification')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                                    >
                                                        <option value="" selected>Select Option</option>
                                                        <option value="Edit">Edit</option>
                                                        <option value="Remove">Remove</option>
                                                    </select>
                                                <?php else: ?>
                                                    <select 
                                                        wire:key="toggleNotification-0" 
                                                        wire:model="toggleNotification" 
                                                        id="toggleNotification" 
                                                        name="toggleNotification" 
                                                        class="block py-2 pl-3 pr-10 mt-1 text-base <?php if($errors->has('toggleNotification')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md w-80 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                                    >
                                                        <option value="" selected>Select Option</option>
                                                        <option value="Create">Create</option>
                                                    </select>
                                                <?php endif; ?>
                                            </div>
                                        </dl>
                                    </div>
                                </div>
                                
                                <?php if($toggleNotification === 'Edit' || $toggleNotification === 'Create'): ?>
                                    <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                        <div class="sm:col-span-1">
                                            <dt class="mt-4 text-sm font-medium text-gray-500">
                                                Email
                                            </dt>
                                            <div class="flex flex-row flex-shrink-0 mt-1 space-x-2">
                                                <dd class="text-sm text-gray-900">Email address that will receive the notification</dd>
                                            </div>
                                        </div>
                                        <div class="sm:col-span-1">
                                            <div class="flex flex-col items-start py-4">
                                                <div class="flex flex-col py-4 lg:mr-3 lg:py-0">
                                                    <div class="sm:col-span-1">
                                                        
                                                        <input 
                                                            wire:key="email-edit" 
                                                            type="email" 
                                                            id="email"
                                                            autocomplete="email"
                                                            wire:model.lazy="email" 
                                                            class="block <?php if($errors->has('email')): ?><?php echo e('border-red-300'); ?><?php else: ?><?php echo e('border-gray-300'); ?><?php endif; ?> rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 w-80 sm:text-sm" 
                                                            aria-describedby="scan-name"
                                                        >
                                                    </div>
                                                    <?php if($errors->first('email')): ?>
                                                        <div class="flex flex-row py-1 space-x-1">
                                                            <div class="flex-shrink-0">
                                                                <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                                </svg>
                                                            </div>
                                                            <p class="text-sm text-red-500">
                                                                <?php echo e($errors->first('email')); ?>

                                                            </p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </dl>
                                <?php endif; ?>
    
                                <?php elseif($currentPage === 6): ?>
                                    <div class="py-4">
                                        <div>
                                            <h3 class="text-lg font-medium leading-6 text-gray-900">
                                                Scan Information
                                            </h3>
                                            <p class="max-w-2xl mt-1 text-sm text-gray-500">
                                                Scan details and configuration
                                            </p>
                                        </div>
                                        <div class="mt-5 border-t border-gray-200">
                                            <dl class="sm:divide-y sm:divide-gray-200">
                                                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                                    <dt class="text-sm font-medium text-gray-500">
                                                        Name
                                                    </dt>
                                                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                                        <?php echo e($scanName); ?>

                                                    </dd>
                                                </div>
                                                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                                    <dt class="text-sm font-medium text-gray-500">
                                                        Description
                                                    </dt>
                                                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                                        <?php echo e($scanDescription); ?>

                                                    </dd>
                                                </div>
                                                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                                    <dt class="text-sm font-medium text-gray-500">
                                                        Targets Included
                                                    </dt>
                                                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                                        <?php echo e($targetList); ?>

                                                    </dd>
                                                </div>
                                                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                                    <dt class="text-sm font-medium text-gray-500">
                                                        Targets Excluded
                                                    </dt>
                                                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                                        <?php if($toggleExcludeTargets === 'No'): ?>
                                                            <?php echo e('No targets excluded from the assets in scope'); ?>

                                                        <?php else: ?>
                                                            <?php echo e($targetExclude); ?>

                                                        <?php endif; ?>
                                                    </dd>
                                                </div>
                                                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                                    <dt class="text-sm font-medium text-gray-500">
                                                        Port Scanning
                                                    </dt>
                                                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                                        <?php if($targetPorts === 'fd591a34-56fd-11e1-9f27-406186ea4fc5'): ?>
                                                            <?php echo e('All TCP Ports from 1 to 65535'); ?>

                                                        <?php elseif($targetPorts === 'ab33f6b0-57f8-11e1-96f5-406186ea4fc5'): ?>
                                                            <?php echo e('Top TCP and UDP Ports'); ?>

                                                        <?php elseif($targetPorts === '730ef368-57e2-11e1-a90f-406186ea4fc5'): ?>
                                                            <?php echo e('All TCP Ports from 1 to 65535 and Top UDP ports'); ?>

                                                        <?php elseif($targetPorts === 'customports'): ?>
                                                            <?php echo e($portRange); ?>

                                                        <?php endif; ?>
                                                    </dd>
                                                </div>
                                                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                                    <dt class="text-sm font-medium text-gray-500">
                                                        Host Discovery
                                                    </dt>
                                                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                                        <?php if($targetAlive == '2'): ?>
                                                            <?php echo e('ARP Ping'); ?>

                                                        <?php elseif($targetAlive == '1'): ?>
                                                            <?php echo e('ICMP Ping'); ?>

                                                        <?php elseif($targetAlive == '6'): ?>
                                                            <?php echo e('TCP-ACK Ping'); ?>

                                                        <?php elseif($targetAlive == '7'): ?>
                                                            <?php echo e('TCP-SYN Ping'); ?>

                                                        <?php elseif($targetAlive == '5'): ?>
                                                            <?php echo e('Consider Alive'); ?>

                                                        <?php elseif($targetAlive == '8'): ?>
                                                            <?php echo e('ICMP and ARP Ping'); ?>

                                                        <?php elseif($targetAlive == '9'): ?>
                                                            <?php echo e('TCP-ACK and ARP Ping'); ?>

                                                        <?php elseif($targetAlive == '16'): ?>
                                                            <?php echo e('TCP-SYN Service Ping'); ?>

                                                        <?php elseif($targetAlive == '4'): ?>
                                                            <?php echo e('ICMP and TCP-ACK Ping'); ?>

                                                        <?php elseif($targetAlive == '3'): ?>
                                                            <?php echo e('ICMP, TCP-ACK and ARP Ping'); ?>

                                                        <?php endif; ?>
                                                    </dd>
                                                </div>
                                                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                                    <dt class="text-sm font-medium text-gray-500">
                                                        Speed
                                                    </dt>
                                                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                                        <?php if($scanSpeed == '1'): ?>
                                                            <?php echo e('Good for slow networks'); ?>

                                                        <?php elseif($scanSpeed == '3'): ?>
                                                            <?php echo e('Good for fast networks'); ?>

                                                        <?php elseif($scanSpeed == '2'): ?>
                                                            <?php echo e('Good for normal networks'); ?>

                                                        <?php endif; ?>
                                                    </dd>
                                                </div>
                                                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                                    <dt class="text-sm font-medium text-gray-500">
                                                        Credentials
                                                    </dt>
                                                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                                        <div class="flex flex-row space-x-2">
                                                        <?php if($toggleSSHCredentials === 'Create' || 
                                                            $toggleSSHCredentials === 'Modify' || 
                                                            $toggleSSHCredentials === 'Edit'): ?>
                                                            
                                                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                                                SSH Credential
                                                            </span>
                                                        <?php elseif($hasSSHCredentials === 'Yes' && $toggleSSHCredentials != 'Remove'): ?>
                                                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                                                SSH Credential
                                                            </span>
                                                        <?php endif; ?>
                                                        
                                                        <?php if($toggleSMBCredentials === 'Create' || 
                                                            $toggleSMBCredentials === 'Modify' || 
                                                            $toggleSMBCredentials === 'Edit' ): ?>
                                                            
                                                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                                                SMB Credential
                                                            </span>
                                                        <?php elseif($hasSMBCredentials === 'Yes' && $toggleSMBCredentials != 'Remove'): ?>
                                                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                                                SMB Credential
                                                            </span>
                                                        <?php endif; ?>
                                                        
                                                            <?php if($toggleSMBCredentials === 'Remove' || is_null($smbLogin)): ?>
                                                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                                               No SMB Credential
                                                            </span>
                                                            <?php endif; ?>

                                                            <?php if($toggleSSHCredentials === 'Remove' || is_null($sshLogin)): ?>
                                                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                                                No SSH Credential
                                                            </span>
                                                            <?php endif; ?>
                                                            
                                                        </div>
                                                    </dd>
                                                </div>
                                                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                                    <dt class="text-sm font-medium text-gray-500">
                                                        Schedule
                                                    </dt>
                                                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                                        <?php if($toggleSchedule === 'Create' ||
                                                            $toggleSchedule === 'Modify' || 
                                                            $toggleSchedule == "" && !empty($toggleSchedule)): ?>
                                                            <ul>
                                                                <li>Timezone: UTC</li>
                                                                <li>Frequency: <?php if($scheduleFrequency === 'WEEKLY'): ?>
                                                                    <?php echo e('Weekly'); ?>

                                                                    <?php elseif($scheduleFrequency === 'DAILY'): ?>
                                                                        <?php echo e('Daily'); ?>

                                                                    <?php elseif($scheduleFrequency === 'ONCE'): ?>
                                                                        <?php echo e('Once'); ?>

                                                                    <?php elseif($scheduleFrequency === 'MONTHLY'): ?>
                                                                        <?php echo e('Monthly'); ?>

                                                                    <?php elseif($scheduleFrequency === 'WORKWEEK'): ?>
                                                                        <?php echo e('Workweek'); ?>

                                                                    <?php elseif($scheduleFrequency === 'HOURLY'): ?>
                                                                        <?php echo e('Hourly'); ?>

                                                                    <?php endif; ?>
                                                                </li>
                                                                <li>Starts: <?php echo e($scheduleStartDate); ?></li>
                                                            </ul>
                                                        <?php elseif($toggleSchedule === 'Remove'): ?>
                                                            <?php echo e('Schedule removed'); ?>

                                                        <?php elseif($hasSchedule === 'Yes'): ?>
                                                            <?php echo e('Scheduled'); ?>

                                                        <?php else: ?>
                                                            <?php echo e('Unscheduled'); ?>

                                                        <?php endif; ?>
                                                    </dd>
                                                </div>
                                                <?php if(!empty($email)): ?>
                                                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4">
                                                        <dt class="text-sm font-medium text-gray-500">
                                                            Notification 
                                                        </dt>
                                                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                                            <?php echo e($email); ?>

                                                        </dd>
                                                    </div>
                                                <?php endif; ?>
                                            </dl>
                                        </div>
                                    </div>
                                <?php endif; ?>
                             <?php $__env->endSlot(); ?>
    
                             <?php $__env->slot('footer', null, []); ?> 
                                <div class="flex items-center justify-between">
                                    <?php if($currentPage === 1): ?>
                                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.secondary-button','data' => ['wire:click' => 'closeEditModal']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-secondary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'closeEditModal']); ?>Cancel <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                    <?php elseif($currentPage <= 6): ?>
                                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.secondary-button','data' => ['wire:click' => 'backPage']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-secondary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'backPage']); ?>Back <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                    <?php endif; ?>
    
                                    <?php if($currentPage === 1): ?>
                                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.button','data' => ['class' => 'ml-2','wire:click' => 'firstStepSubmit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ml-2','wire:click' => 'firstStepSubmit']); ?>Next <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                    <?php elseif($currentPage === 2): ?>
                                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.button','data' => ['class' => 'ml-2','wire:click' => 'secondStepSubmit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ml-2','wire:click' => 'secondStepSubmit']); ?>Next <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                    <?php elseif($currentPage === 3): ?>
                                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.button','data' => ['class' => 'ml-2','wire:click' => 'thirdStepSubmit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ml-2','wire:click' => 'thirdStepSubmit']); ?>Next <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                    <?php elseif($currentPage === 4): ?>
                                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.button','data' => ['class' => 'ml-2','wire:click' => 'fourthStepSubmit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ml-2','wire:click' => 'fourthStepSubmit']); ?>Next <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                    <?php elseif($currentPage === 5): ?>
                                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.button','data' => ['class' => 'ml-2','wire:click' => 'fifthStepSubmit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ml-2','wire:click' => 'fifthStepSubmit']); ?>Next <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                    <?php elseif($currentPage === 6): ?>
                                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.button','data' => ['class' => 'ml-2','wire:click' => 'saveEditScan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'ml-2','wire:click' => 'saveEditScan']); ?>Save <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                    <?php endif; ?>
                                </div>
                             <?php $__env->endSlot(); ?>
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </main>
</div>
<?php $__env->startPush('swal'); ?>
<script>
    Livewire.on('scan-created', function(e) {
        Swal.fire({
            title: e.title,
            icon: e.icon,
            iconColor: e.iconColor,
            timer: e.timer,
            toast: false,
            width: 600,
            padding: '3em',
            timerProgressBar: true,
            showConfirmButton: false,
            showClass: {
                popup: 'animate__animated animate__fadeIn'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOut'
            }
        })
    })
    
    Livewire.on('scan-start', function(e) {
        Swal.fire({
            title: e.title,
            icon: e.icon,
            iconColor: e.iconColor,
            timer: e.timer,
            toast: false,
            width: 600,
            padding: '3em',
            timerProgressBar: true,
            showConfirmButton: false,
            showClass: {
                popup: 'animate__animated animate__fadeIn'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOut'
            }
        })
    })

    Livewire.on('scan-stop', function(e) {
        Swal.fire({
            title: e.title,
            icon: e.icon,
            iconColor: e.iconColor,
            timer: e.timer,
            toast: false,
            width: 600,
            padding: '3em',
            timerProgressBar: true,
            showConfirmButton: false,
            showClass: {
                popup: 'animate__animated animate__fadeIn'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOut'
            }
        })
    })

    Livewire.on('scan-resume', function(e) {
        Swal.fire({
            title: e.title,
            icon: e.icon,
            iconColor: e.iconColor,
            timer: e.timer,
            toast: false,
            width: 600,
            padding: '3em',
            timerProgressBar: true,
            showConfirmButton: false,
            showClass: {
                popup: 'animate__animated animate__fadeIn'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOut'
            }
        })
    })

    Livewire.on('scan-deleted', function(e) {
        Swal.fire({
            title: e.title,
            icon: e.icon,
            iconColor: e.iconColor,
            timer: e.timer,
            toast: false,
            width: 600,
            padding: '3em',
            timerProgressBar: true,
            showConfirmButton: false,
            showClass: {
                popup: 'animate__animated animate__fadeIn'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOut'
            }
        })
    })

    Livewire.on('scan-modified', function(e) {
        Swal.fire({
            title: e.title,
            icon: e.icon,
            iconColor: e.iconColor,
            timer: e.timer,
            toast: false,
            width: 600,
            padding: '3em',
            timerProgressBar: true,
            showConfirmButton: false,
            showClass: {
                popup: 'animate__animated animate__fadeIn'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOut'
            }
        })
    })

    Livewire.on('error-modifying-scan', function(e) {
        Swal.fire({
            title: e.title,
            icon: e.icon,
            iconColor: e.iconColor,
            showConfirmButton: true,
            confirmButtonText: 'Close',
            text: e.text,
            toast: false,
            width: 600,
            padding: '3em',
            timerProgressBar: true,
            showClass: {
                popup: 'animate__animated animate__fadeIn'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOut'
            }
        })
    })

    Livewire.on('scan-clone', function(e) {
        Swal.fire({
            title: e.title,
            icon: e.icon,
            iconColor: e.iconColor,
            timer: e.timer,
            toast: false,
            width: 600,
            padding: '3em',
            timerProgressBar: true,
            showConfirmButton: false,
            showClass: {
                popup: 'animate__animated animate__fadeIn'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOut'
            }
        })
    })

    Livewire.on('scan-unlock', function(e) {
        Swal.fire({
            title: e.title,
            icon: e.icon,
            iconColor: e.iconColor,
            width: 600,
            padding: '3em',
            timer: e.timer,
            toast: false,
            timerProgressBar: true,
            showConfirmButton: false,
            showClass: {
                popup: 'animate__animated animate__fadeIn'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOut'
            }
        })
    })

    Livewire.on('scan-lock', function(e) {
        Swal.fire({
            title: e.title,
            icon: e.icon,
            iconColor: e.iconColor,
            width: 600,
            padding: '3em',
            timer: e.timer,
            toast: false,
            timerProgressBar: true,
            showConfirmButton: false,
            showClass: {
                popup: 'animate__animated animate__fadeIn'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOut'
            }
        })
    })
</script>
<?php $__env->stopPush(); ?><?php /**PATH /var/www/html/resources/views/livewire/scan/page.blade.php ENDPATH**/ ?>