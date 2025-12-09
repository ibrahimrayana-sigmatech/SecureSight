<div>
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.headers.vulnerabilities','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('headers.vulnerabilities'); ?>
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
    <main class="py-10" wire:poll.keep-alive>
        <!-- Page header -->
        <div class="max-w-full mx-auto pr-4 sm:px-6 md:flex md:items-center md:justify-between md:space-x-5 lg:max-w-full lg:px-6">
            <div class="flex items-center space-x-5">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900"><?php echo e($details->name); ?></h1>
                    <p class="text-sm font-medium text-gray-500">Found on <time datetime="2020-08-25"><?php echo e($details->date); ?></time></p>
                </div>
            </div>
        </div>

        <div class="mt-8 max-w-full mx-auto grid grid-cols-1 gap-6 sm:px-6 lg:max-w-full lg:grid-flow-col-dense lg:grid-cols-3">
            <div class="space-y-6 lg:col-start-1 lg:col-span-2">
                <!-- Description list-->
                <section aria-labelledby="applicant-information-title">
                    <div class="bg-white shadow sm:rounded-lg">
                        <div class="px-4 py-5 sm:px-6">
                            <h2 id="applicant-information-title" class="text-lg leading-6 font-medium text-gray-900">
                                Host Details
                            </h2>
                            <p class="mt-1 max-w-2xl text-sm text-gray-500">
                                Details about the affected asset
                            </p>
                        </div>
                        <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                            <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-3">
                                <div class="sm:col-span-1">
                                    <dt class="text-sm font-medium text-gray-500">
                                        Host
                                    </dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        <?php echo e($details->host); ?>

                                    </dd>
                                </div>
                                <div class="sm:col-span-1">
                                    <dt class="text-sm font-medium text-gray-500">
                                        Port
                                    </dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        <?php echo e($details->port); ?>

                                    </dd>
                                </div>
                                <?php if(empty($details->hostname)): ?>
                                    <div class="sm:col-span-1">
                                        <dt class="text-sm font-medium text-gray-500">
                                            Hostname
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-900">
                                            Unknown
                                        </dd>
                                    </div>
                                <?php else: ?>
                                    <div class="sm:col-span-1">
                                        <dt class="text-sm font-medium text-gray-500">
                                            Hostname
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-900">
                                            <?php echo e($details->hostname); ?>

                                        </dd>
                                    </div>
                                <?php endif; ?>
                            </dl>
                        </div>
                    </div>
                </section>

                <?php if(!empty($details->summary)): ?>
                    <section aria-labelledby="applicant-information-title">
                        <div class="bg-white shadow sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6">
                                <h2 id="applicant-information-title" class="text-lg leading-6 font-medium text-gray-900">
                                    Summary
                                </h2>
                                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                                    A brief statement about the vulnerability
                                </p>
                            </div>
                            <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <dd class="mt-1 text-sm text-gray-900">
                                            <?php echo e($details->summary); ?>

                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if(!empty($details->impact)): ?>
                    <section aria-labelledby="applicant-information-title">
                        <div class="bg-white shadow sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6">
                                <h2 id="applicant-information-title" class="text-lg leading-6 font-medium text-gray-900">
                                    Impact
                                </h2>
                                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                                    The type of harm an attack could cause if the vulnerability were exploited.
                                </p>
                            </div>
                            <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <dd class="mt-1 text-sm text-gray-900">
                                            <?php echo e($details->impact); ?>

                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if(!empty($details->insight)): ?>
                    <section aria-labelledby="applicant-information-title">
                        <div class="bg-white shadow sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6">
                                <h2 id="applicant-information-title" class="text-lg leading-6 font-medium text-gray-900">
                                    Insight
                                </h2>
                                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                                    To help you gain accurate and deep intuitive understanding of the vulnerability
                                </p>
                            </div>
                            <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <dd class="mt-1 text-sm text-gray-900">
                                            <?php echo e($details->insight); ?>

                                        </dd>
                                    </div>

                                </dl>
                            </div>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if(!empty($details->affected)): ?>
                    <section aria-labelledby="applicant-information-title">
                        <div class="bg-white shadow sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6">
                                <h2 id="applicant-information-title" class="text-lg leading-6 font-medium text-gray-900">
                                    Affected
                                </h2>
                                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                                    Affected Systems
                                </p>
                            </div>
                            <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <dd class="mt-1 text-sm text-gray-900">
                                            <?php echo e($details->affected); ?>

                                        </dd>
                                    </div>

                                </dl>
                            </div>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if(!empty($details->description)): ?>
                    <section aria-labelledby="applicant-information-title">
                        <div class="bg-white shadow sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6">
                                <h2 id="applicant-information-title" class="text-lg leading-6 font-medium text-gray-900">
                                    Evidence
                                </h2>
                                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                                    The available body of facts or information indicating whether this vulnerability is valid
                                </p>
                            </div>
                            <div class="border-t bg-indigo-50 border-gray-200 px-4 py-5 sm:px-6">
                                <dl class="grid bggrid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <dd class="mt-1 bg-text-sm text-gray-900 font-mono text-sm">
                                            <?php echo nl2br(e($details->description)); ?>

                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if(!empty($details->solution)): ?>
                    <section aria-labelledby="applicant-information-title">
                        <div class="bg-white shadow sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6">
                                <h2 id="applicant-information-title" class="text-lg leading-6 font-medium text-gray-900">
                                    Solution
                                </h2>
                                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                                    How to solve or mitigate the vulnerability
                                </p>
                            </div>
                            <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <dd class="mt-1 text-sm text-gray-900">
                                            <?php echo e($details->solution); ?>

                                        </dd>
                                    </div>

                                </dl>
                            </div>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if(!empty($details->vuldetect)): ?>
                    <section aria-labelledby="applicant-information-title">
                        <div class="bg-white shadow sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6">
                                <h2 id="applicant-information-title" class="text-lg leading-6 font-medium text-gray-900">
                                    Detection
                                </h2>
                                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                                    How the vulnerability was detected
                                </p>
                            </div>
                            <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <dd class="mt-1 text-sm text-gray-900">
                                            <?php echo e($details->vuldetect); ?>

                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </section>
                <?php endif; ?>


            <?php if($details->cve != 'NOCVE'): ?>
                    <section aria-labelledby="applicant-information-title">
                        <div class="bg-white shadow sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6">
                                <h2 id="applicant-information-title" class="text-lg leading-6 font-medium text-gray-900">
                                    CVE
                                </h2>
                                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                                    Common Vulnerabilities and Exposures
                                </p>
                            </div>
                            <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                    <div class="sm:col-span-1">
                                        <dd class="mt-1 text-sm text-gray-900">
                                           <ul>
                                               <?php $__currentLoopData = explode(",", $details->cve); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cvelist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                               <?php
                                                   $cve = trim($cvelist)
                                               ?>
                                               <li><a href="https://nvd.nist.gov/vuln/detail/<?php echo e($cve); ?>" title="<?php echo e($cve); ?>" target="_blank" rel="noopener noreferrer"><?php echo e($cve); ?></a></li>
                                               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                           </ul>
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if($details->xref != 'NOXREF'): ?>
                    <section aria-labelledby="applicant-information-title">
                        <div class="bg-white shadow sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6">
                                <h2 id="applicant-information-title" class="text-lg leading-6 font-medium text-gray-900">
                                    References
                                </h2>
                                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                                    Source of information in order to ascertain the vulnerability
                                </p>
                            </div>
                            <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <dd class="mt-1 text-sm text-gray-900">
                                           <ul>
                                               <?php $__currentLoopData = explode(",", $details->xref); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reflist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                   <?php
                                                       $regexurl = '/(http|https):\/\/(\w+:{0,1}\w*@)?(\S+)(:[0-9]+)?(\/|\/([\w#!:.?+=&%@!\-\/]))?/';
                                                       preg_match($regexurl, $reflist, $matches, PREG_UNMATCHED_AS_NULL);
                                                       $url= @$matches[0];
                                                   ?>
                                               <li><a href="<?php echo e($url); ?>" target="_blank" rel="noopener noreferrer" title="<?php echo e($url); ?>"><?php echo e($url); ?></a></li>
                                               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                           </ul>
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </section>
                <?php endif; ?>

            </div>

            <section aria-labelledby="timeline-title" class="lg:col-start-3 lg:col-span-1">
                <!-- This example requires Tailwind CSS v2.0+ -->
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Vulnerability Information</h3>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">CVE details and analysis.</p>
                    </div>
                    <div class="border-t border-gray-200 px-4 py-5 sm:p-0">
                        <dl class="sm:divide-y sm:divide-gray-200">
                            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500">Severity</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                    <?php if($details->cvss_base >= '9.0'): ?>
                                        <div class="inline-flex items-baseline px-2.5 py-0.5 rounded-full text-sm font-medium bg-red-800 text-red-50 md:mt-2 lg:mt-0">
                                            Critical
                                        </div>
                                    <?php elseif($details->cvss_base >= '7.0' && $details->cvss_base < '8.9'): ?>
                                        <div class="inline-flex items-baseline px-2.5 py-0.5 rounded-full text-sm font-medium bg-red-100 text-red-800 md:mt-2 lg:mt-0">
                                            High
                                        </div>
                                    <?php elseif($details->cvss_base >= '4.0' && $details->cvss_base <= '6.9'): ?>
                                        <div class="inline-flex items-baseline px-2.5 py-0.5 rounded-full text-sm font-medium bg-yellow-100 text-yellow-700 md:mt-2 lg:mt-0">
                                            Medium
                                        </div>
                                    <?php elseif($details->cvss_base >= '0.1' && $details->cvss_base <= '3.9'): ?>
                                        <div class="inline-flex items-baseline px-2.5 py-0.5 rounded-full text-sm font-medium bg-green-100 text-green-700 md:mt-2 lg:mt-0">
                                            Low
                                        </div>
                                    <?php elseif($details->cvss_base < '0.1'): ?>
                                        <div class="inline-flex items-baseline px-2.5 py-0.5 rounded-full text-sm font-medium bg-blue-100 text-blue-700 md:mt-2 lg:mt-0">
                                            Log
                                        </div>
                                    <?php else: ?>
                                        <?php echo e($details->CVSS); ?>

                                    <?php endif; ?>
                                </dd>
                            </div>
                            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500">CVSSv2 Score</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2"><?php echo e($details->cvss_base); ?></dd>
                            </div>
                            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500">CVSSv2 Base</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2"><?php echo e($details->cvssv2_base_vector); ?></dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </section>
        </div>
    </main>
</div>
<?php /**PATH /var/www/html/resources/views/livewire/vulnerabilities/page.blade.php ENDPATH**/ ?>