<div>
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.headers.dashboard','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('headers.dashboard'); ?>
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
        
        <div class="max-w-full mx-auto sm:px-6 lg:px-6">

            <div>
                
                <dl class="mt-1 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="relative bg-white pt-5 px-4 pb-12 sm:pt-6 sm:px-6 shadow rounded-lg overflow-hidden">
                        <dt>
                            <div class="absolute bg-orange-500 rounded-md p-3">
                                <!-- Heroicon name: outline/users -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.618 5.984A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016zM12 9v2m0 4h.01" />
                                </svg>
                            </div>
                            <p class="ml-16 text-sm font-medium text-gray-500 truncate">Total Vulnerabilities</p>
                        </dt>
                        <dd class="ml-16 pb-6 flex items-baseline sm:pb-7">
                            <p class="text-2xl font-semibold text-gray-900"><?php echo e(number_format($allvuln)); ?></p>
                            
                            <div class="absolute bottom-0 inset-x-0 bg-gray-50 px-4 py-4 sm:px-6">
                                <div class="text-sm">
                                <a href="<?php echo e(route('vulnerabilities')); ?>" class="font-medium text-indigo-600 hover:text-indigo-500"> View all<span class="sr-only"> Total Vulnerabilities stats</span></a>
                                </div>
                            </div>
                        </dd>
                    </div>
                
                    <div class="relative bg-white pt-5 px-4 pb-12 sm:pt-6 sm:px-6 shadow rounded-lg overflow-hidden">
                        <dt>
                            <div class="absolute bg-orange-500 rounded-md p-3">
                                <!-- Heroicon name: outline/mail-open -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" />
                                  </svg>
                            </div>
                            <p class="ml-16 text-sm font-medium text-gray-500 truncate">Total Assets</p>
                        </dt>
                        <dd class="ml-16 pb-6 flex items-baseline sm:pb-7">
                            <p class="text-2xl font-semibold text-gray-900"><?php echo e(number_format($allAssets)); ?></p>
                            
                            <div class="absolute bottom-0 inset-x-0 bg-gray-50 px-4 py-4 sm:px-6">
                                <div class="text-sm">
                                <a 
                                href="#" 
                                x-data
                                x-tooltip="Coming soon"
                                class="font-medium cursor-not-allowed text-indigo-600 hover:text-indigo-500"> 
                                    View all<span class="sr-only"> Assets</span>
                                </a>
                                </div>
                            </div>
                        </dd>
                    </div>
                
                    <div class="relative bg-white pt-5 px-4 pb-12 sm:pt-6 sm:px-6 shadow rounded-lg overflow-hidden">
                        <dt>
                            <div class="absolute bg-orange-500 rounded-md p-3">
                                <!-- Heroicon name: outline/cursor-click -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </div>
                            <p class="ml-16 text-sm font-medium text-gray-500 truncate">Total Scans</p>
                        </dt>
                        <dd class="ml-16 pb-6 flex items-baseline sm:pb-7">
                            <p class="text-2xl font-semibold text-gray-900"><?php echo e(number_format($scansAll)); ?></p>
                            
                            <div class="absolute bottom-0 inset-x-0 bg-gray-50 px-4 py-4 sm:px-6">
                                <div class="text-sm">
                                <a href="<?php echo e(route('scans')); ?>" class="font-medium text-indigo-600 hover:text-indigo-500"> View all<span class="sr-only"> Total Scans</span></a>
                                </div>
                            </div>
                        </dd>
                    </div>
                </dl>
            </div>

            <div>
                
                <dl class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="relative h-96 bg-white py-2 pb-12 px-4 sm:pt-6 sm:px-6 shadow rounded-lg overflow-hidden">
                        <dd class="ml-24 py-8 flex items-baseline sm:pb-7">
                            <div id="piechart_3d" class="absolute inset-0 mb-8 h-auto"></div>
                            
                            <div class="absolute bottom-0 inset-x-0 bg-gray-50 px-4 py-4 sm:px-6">
                                <div class="text-sm">
                                <span class="font-medium text-indigo-600 hover:text-indigo-500"> Vulnerabilities by Severity<span class="sr-only"> Vulnerabilities by Severity</span></span>
                                </div>
                            </div>
                        </dd>
                    </div>
                
                    <div class="relative h-96 bg-white py-2 pb-12 px-4 sm:pt-6 sm:px-6 shadow rounded-lg overflow-hidden">
                        <dd class="ml-24 py-8 flex items-baseline sm:pb-7">
                            <div id="piechart" class="absolute inset-0 mb-8 h-auto"></div>
                            
                            <div class="absolute bottom-0 inset-x-0 bg-gray-50 px-4 py-4 sm:px-6">
                                <div class="text-sm">
                                <span class="font-medium text-indigo-600 hover:text-indigo-500"> Scans by Status<span class="sr-only"> Scans by Status</span></span>
                                </div>
                            </div>
                        </dd>
                    </div>

                    <div class="relative h-96 bg-white py-2 pb-12 px-4 sm:pt-1 sm:px-6 shadow rounded-lg overflow-hidden">
                        <dd class="py-8 flex items-baseline sm:pb-7">
                            <ul class="list-disc ml-4">
                                <?php $__currentLoopData = $top10Critical; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $top): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li wire:click="top10Details('<?php echo e($top->oid); ?>')" class="pb-1 cursor-pointer text-gray-600 text-base hover:text-indigo-500">
                                        <?php echo e($top->name); ?>

                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                            <div class="absolute bottom-0 inset-x-0 bg-gray-50 px-4 py-4 sm:px-6">
                                <div class="text-sm">
                                <span class="font-medium text-indigo-600 hover:text-indigo-500"> Top Critical Vulnerabilities<span class="sr-only"> Top Critical Vulnerabilities</span></span>
                                </div>
                            </div>
                        </dd>
                    </div>
                </dl>
            </div>

            <div>
                
                <dl class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-1 lg:grid-cols-1">

                    <div class="relative bg-white py-2 pb-12 px-4 sm:pt-6 sm:px-6 shadow rounded-lg overflow-hidden" style="height: 28rem;">
                        <dd class="ml-24 py-8 flex items-baseline sm:pb-7">
                            <div id="curve_chart" class="absolute inset-0 mb-8 h-auto"></div>
                            
                            <div class="absolute bottom-0 inset-x-0 bg-gray-50 px-4 py-4 sm:px-6">
                                <div class="text-sm">
                                <span class="font-medium text-indigo-600 hover:text-indigo-500"> Vulnerabilities by Month<span class="sr-only"> Vulnerabilities by Month</span></span>
                                </div>
                            </div>
                        </dd>
                    </div>
                </dl>
            </div>

            

        </div>
    </main>
</div>
<?php $__env->startPush('apexcharts'); ?>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<?php $__env->stopPush(); ?>
<?php $__env->startPush('dashboard-charts'); ?>
<script type="text/javascript">
    google.charts.load("current", {packages:["corechart"]});
    google.charts.setOnLoadCallback(drawChart);
    function drawChart() {
      var data = google.visualization.arrayToDataTable([
        ['Vulnerabilities', 'Count'],
        ['Critical',        <?php echo e($criticalvuln); ?>],
        ['High',            <?php echo e($highvuln); ?>],
        ['Medium',          <?php echo e($mediumvuln); ?>],
        ['Low',             <?php echo e($lowvuln); ?>],
        ['Informational',   <?php echo e($informational); ?>]
      ]);

      var options = {
        is3D: false,
        pieHole: 0.4,
        legend: 'none',
        colors: ['#f50057', '#ff1744', '#ffc400', '#64dd17', '#3d5afe']
      };

      var chart = new google.visualization.PieChart(document.getElementById('piechart_3d'));
      chart.draw(data, options);
    }
</script>
<script type="text/javascript">
    google.charts.load('current', {'packages':['corechart']});
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {

      var data = google.visualization.arrayToDataTable([
        ['Scans', 'Scans Created'],
        ['Total',     <?php echo e($scansAll); ?>],
        ['Completed',      <?php echo e($scansCompleted); ?>],
        ['New',  <?php echo e($scansNew); ?>],
        ['Stopped', <?php echo e($scansStopped); ?>],
        ['Running', <?php echo e($scansRunning); ?>]
      ]);

      var options = {
        is3D: false,
        legend: 'none',
        colors: ['#3f51b5', '#5c6bc0', '#7986cb', '#9fa8da', '#c5cae9']
      };

      var chart = new google.visualization.PieChart(document.getElementById('piechart'));

      chart.draw(data, options);
    }
</script>
<script type="text/javascript">
    google.charts.load('current', {'packages':['corechart']});
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
      var data = google.visualization.arrayToDataTable([
        ['Year', 'Vulnerabilities'],
        ['January',  <?php echo e($vulnJan); ?>],
        ['February',  <?php echo e($vulnFeb); ?>],
        ['March',  <?php echo e($vulnMar); ?>],
        ['April',  <?php echo e($vulnApr); ?>],
        ['May',  <?php echo e($vulnMay); ?>],
        ['June',  <?php echo e($vulnJun); ?>],
        ['July',  <?php echo e($vulnJul); ?>],
        ['August',  <?php echo e($vulnAug); ?>],
        ['September',  <?php echo e($vulnSep); ?>],
        ['October',  <?php echo e($vulnOct); ?>],
        ['November',  <?php echo e($vulnNov); ?>],
        ['December',  <?php echo e($vulnDec); ?>]
      ]);

      var options = {
        curveType: 'function',
        legend: 'none',
        colors: ['#3f51b5']
      };

      var chart = new google.visualization.LineChart(document.getElementById('curve_chart'));

      chart.draw(data, options);
    }
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /var/www/html/resources/views/livewire/dashboard/page.blade.php ENDPATH**/ ?>