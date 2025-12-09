<div>
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.headers.about','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('headers.about'); ?>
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
            <section aria-labelledby="quick-links-title">
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">About</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">Application details</p>
                    </div>
                    <div class="border-t border-gray-200 px-4 py-5 sm:p-0">
                    <dl class="sm:divide-y sm:divide-gray-200">
                        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Name</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">SurfaceGuard</dd>
                        </div>
                        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Version</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">1.5.1</dd>
                        </div>
                        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">About</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">SurfaceGuard eases for you the vulnerability scanning, assessment, and management process.</dd>
                        </div>
                        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
    <dt class="text-sm font-medium text-gray-500">Benefits</dt>
    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
        <!-- Heading without bullet point -->
        <p class="font-semibold mb-2">Real life problems that SurfaceGuard solves for you:</p>

        <!-- List of 3 visible benefits -->
        <ul class="list-disc pl-5">
            <li>Assets Discovery</li>
            <li>Services Discovery</li>
            <li>Ports Discovery</li>
        </ul>

        <!-- Hidden list of more benefits (initially hidden) -->
        <ul id="more-benefits" class="list-disc pl-5 hidden">
            <li>Applications Discovery</li>
            <li>Vulnerability Scanning</li>
            <li>Vulnerability Assessment</li>
            <li>Attack Surface Management</li>
            <li>Security Observability</li>
            <li>Vulnerability Reporting</li>
            <li>Vulnerability Remediation</li>
            <li>Vulnerability Prioritization</li>
            <li>Vulnerability Validation</li>
            <li>Addressing Vulnerabilities for Compliance with PCI DSS, NIST, HIPAA, ISO, NERC, FISMA, NIS</li>
            <li>Security Audits</li>
            <li>IoT, OT, and SCADA Security Testing</li>
            <li>Hardening Testing</li>
        </ul>

        <!-- Button to show more benefits -->
        <button id="show-more-btn" class="mt-2 text-indigo-700 hover:text-indigo-800 cursor-pointer">
            Show More
        </button>
    </dd>
</div>

<!-- JavaScript to toggle the visibility of more benefits -->
<script>
    document.getElementById('show-more-btn').addEventListener('click', function() {
        var moreBenefits = document.getElementById('more-benefits');

        // Toggle the visibility of the hidden benefits
        if (moreBenefits.classList.contains('hidden')) {
            moreBenefits.classList.remove('hidden');
            this.textContent = 'Show Less'; // Change button text to "Show Less"
        } else {
            moreBenefits.classList.add('hidden');
            this.textContent = 'Show More'; // Revert button text to "Show More"
        }
    });
</script>
                        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Contact Support</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">info@sigmatechllc.com</dd>
                        </div>
                        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
    <dt class="text-sm font-medium text-gray-500">Emergency Contact</dt>
    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
        <!-- Button to show phone number -->
        <button id="show-phone-btn" class="text-indigo-700 hover:text-indigo-800 cursor-pointer">
            Phone Number
        </button>

        <!-- Phone number (hidden initially) -->
        <span id="phone-number" class="hidden">(800) 748-6602</span>
    </dd>
</div>

<!-- Script to handle the toggle functionality -->
<script>
    document.getElementById('show-phone-btn').addEventListener('click', function() {
        // Get the phone number span element
        var phoneNumber = document.getElementById('phone-number');

        // Check if it's currently hidden
        if (phoneNumber.classList.contains('hidden')) {
            // Show the phone number
            phoneNumber.classList.remove('hidden');
            // Change the button text
            this.textContent = 'Hide Phone Number';
        } else {
            // Hide the phone number
            phoneNumber.classList.add('hidden');
            // Revert the button text
            this.textContent = 'Phone Number';
        }
    });
</script>
                    </dl>
                    </div>
                </div>
            </section>
        </div>
    </main>
  
</div>
<?php /**PATH /var/www/html/resources/views/livewire/about.blade.php ENDPATH**/ ?>