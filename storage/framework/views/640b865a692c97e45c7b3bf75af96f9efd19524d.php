<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

       <title>SurfaceGuard</title>


        <!-- Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        
        <link rel="icon" href="/images/ico.png" type="image/png">
         <link rel="shortcut icon" href="/images/ico.png" type="image/png">

        
        <!-- Styles -->

        <script src="<?php echo e(url('js/tailwind.js')); ?>"></script>
        <script>
            tailwind.config = {
                theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Inter', 'serif'],
                        }
                    }
                }
            }
        </script>

        <?php echo \Livewire\Livewire::styles(); ?>

        <style>
            .flatpickr-day.selected, .flatpickr-day.startRange, .flatpickr-day.endRange, .flatpickr-day.selected.inRange, .flatpickr-day.startRange.inRange, .flatpickr-day.endRange.inRange, .flatpickr-day.selected:focus, .flatpickr-day.startRange:focus, .flatpickr-day.endRange:focus, .flatpickr-day.selected:hover, .flatpickr-day.startRange:hover, .flatpickr-day.endRange:hover, .flatpickr-day.selected.prevMonthDay, .flatpickr-day.startRange.prevMonthDay, .flatpickr-day.endRange.prevMonthDay, .flatpickr-day.selected.nextMonthDay, .flatpickr-day.startRange.nextMonthDay, .flatpickr-day.endRange.nextMonthDay {
                background: #306eff;
                -webkit-box-shadow: none;
                box-shadow: none;
                color: #fff;
                border-color: #306eff;
            }

            .w-18 {   width: 4.2rem; }
        </style>
        <style>
            [x-cloak] { display: none; }
        </style>

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')('resources/js/app.js'); ?>
    </head>
    <body class="font-sans antialiased bg-gray-50">
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.banner','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-banner'); ?>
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

    <div class="flex h-screen overflow-hidden bg-gray-100">
      
        
        
        <div class="hidden mobile-menu">
            <div class="fixed inset-0 z-40 flex md:hidden" role="dialog" aria-modal="true">
                <div class="fixed inset-0 bg-gray-600 bg-opacity-75" aria-hidden="true"></div>
                <div class="relative flex flex-col flex-1 w-full max-w-xs pt-5 pb-4 ">
                    <div class="absolute top-0 right-0 pt-2 -mr-12">
                        <button @click.prevent="showMenu = !showMenu " type="button" class="flex items-center justify-center w-10 h-10 ml-1 rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                            <span class="sr-only">Close sidebar</span>
                            <!-- Heroicon name: outline/x -->
                            
                        </button>
                    </div>

                    <div class="flex items-center flex-shrink-0 px-4">
                        <a href="<?php echo e(route('scans')); ?>"><img src="/vendor/logo.png" class="w-auto h-12" alt="LOGO"></a>
                    </div>
                    <div class="flex-1 h-0 mt-5 overflow-y-auto">
                        <nav class="px-2 space-y-1">
                            <a href="<?php echo e(route('dashboard')); ?>" class="<?php if(Request::getRequestUri() === '/dashboard'): ?> <?php echo e('bg-orange-500'); ?> <?php elseif(Request::getRequestUri() === '/'): ?> <?php echo e('bg-orange-500'); ?> <?php endif; ?> text-grey-800 group flex items-center px-2 py-2 text-sm font-medium rounded-md">
                                <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 w-6 h-6 mr-3 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                Dashboard 
                            </a>

                            <a href="<?php echo e(route('scans')); ?>" class="<?php if(Request::is('scan')): ?><?php echo e('bg-orange-500'); ?><?php endif; ?> text-grey-800 group flex items-center px-2 py-2 text-sm font-medium rounded-md">
                                <svg class="flex-shrink-0 w-6 h-6 mr-3 text-gray-800" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Scans
                            </a>

                            <a href="<?php echo e(route('vulnerabilities')); ?>" class="<?php if(Request::is('reports') OR Request::is('reports/*')): ?> <?php echo e('bg-orange-500'); ?> <?php endif; ?> text-grey-800 group flex items-center px-2 py-2 text-sm font-medium rounded-md">
                                <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 w-6 h-6 mr-3 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Vulnerabilities
                            </a>

                            

                            <a href="<?php echo e(route('users')); ?>" class="<?php if(Request::is('users')): ?> <?php echo e('bg-orange-500'); ?> <?php endif; ?> flex items-center px-2 py-2 text-sm font-medium text-gray-800 rounded-md group">
                                <!-- Heroicon name: outline/users -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 w-6 h-6 mr-3 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                  </svg>
                                User Management
                            </a>

                            <a href="<?php echo e(route('kb')); ?>" class="<?php if(Request::is('knowledgebase') OR Request::is('knowledgebase/*')): ?><?php echo e('bg-orange-500'); ?><?php endif; ?> text-grey-800 group flex items-center px-2 py-2 text-sm font-medium rounded-md">
                                <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 w-6 h-6 mr-3 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                                </svg>
                                Knowledge Base
                            </a>

                            

                            <a href="/user/profile" class="<?php if(Request::is('user/*')): ?><?php echo e('bg-orange-500'); ?><?php endif; ?> text-grey-800 group flex items-center px-2 py-2 text-sm font-medium rounded-md">
                                <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 w-6 h-6 mr-3 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                                  </svg>
                                Settings
                            </a>

                            <div class="mt-6 pt-6">
                                <div class="px-1 space-y-1">
                                
                        
                                 
                        
                                    
                                </div>
                            </div>
                        </nav>
                    </div>
                </div>

                <div class="flex-shrink-0 w-14" aria-hidden="true">
                    <!-- Dummy element to force sidebar to shrink to fit close icon -->
                </div>
            </div>
        </div>

        
        <div class="hidden  md:flex md:flex-shrink-0">
            <div class="flex flex-col w-64">
                <!-- Sidebar component, swap this element with another sidebar if you like -->
                <div class="flex flex-col flex-grow pt-5 pb-4 overflow-y-auto">
                <div class="flex items-center flex-shrink-0 px-4">
    <img class="w-auto h-18 ml-0" src="/images/logo.png" alt="SurfaceGuard">
</div>

                    <div class="flex flex-col flex-1 mt-5">
                        <nav class="flex-1 px-2 space-y-1">
                            <a href="<?php echo e(route('dashboard')); ?>" class="text-grey-800 group flex items-center px-2 py-2 text-sm font-medium rounded-md" onmouseover="this.style.backgroundColor='hwb(26 12.9% 2.7% / 0.3)';" onmouseout="this.style.backgroundColor='';" onclick="this.style.color='hwb(26 12.9% 2.7% / 0.3)';">
                                <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 w-6 h-6 mr-3 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                Dashboard 
                            </a>

                            <a href="<?php echo e(route('scans')); ?>" class="text-grey-800 group flex items-center px-2 py-2 text-sm font-medium rounded-md" onmouseover="this.style.backgroundColor='hwb(26 12.9% 2.7% / 0.3)';" onmouseout="this.style.backgroundColor='';" onclick="this.style.color='hwb(26 12.9% 2.7% / 0.3)';">
                                <svg class="flex-shrink-0 w-6 h-6 mr-3 text-gray-800" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Scans
                            </a>

                            <a href="<?php echo e(route('vulnerabilities')); ?>" class="text-grey-800 group flex items-center px-2 py-2 text-sm font-medium rounded-md" onmouseover="this.style.backgroundColor='hwb(26 12.9% 2.7% / 0.3)';" onmouseout="this.style.backgroundColor='';" onclick="this.style.color='hwb(26 12.9% 2.7% / 0.3)';">
                                <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 w-6 h-6 mr-3 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Vulnerabilities
                            </a>

                            

                            <a href="<?php echo e(route('users')); ?>" class="flex items-center px-2 py-2 text-sm font-medium text-gray-800 rounded-md group" onmouseover="this.style.backgroundColor='hwb(26 12.9% 2.7% / 0.3)';" onmouseout="this.style.backgroundColor='';" onclick="this.style.color='hwb(26 12.9% 2.7% / 0.3)';">
                                <!-- Heroicon name: outline/users -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 w-6 h-6 mr-3 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                  </svg>
                                User Management
                            </a>

                            <a href="<?php echo e(route('kb')); ?>" class="text-grey-800 group flex items-center px-2 py-2 text-sm font-medium rounded-md" onmouseover="this.style.backgroundColor='hwb(26 12.9% 2.7% / 0.3)';" onmouseout="this.style.backgroundColor='';" onclick="this.style.color='hwb(26 12.9% 2.7% / 0.3)';">
                                <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 w-6 h-6 mr-3 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                                </svg>
                                Knowledge Base
                            </a>

                            

                            <a href="/user/profile" class="text-grey-800 group flex items-center px-2 py-2 text-sm font-medium rounded-md" onmouseover="this.style.backgroundColor='hwb(26 12.9% 2.7% / 0.3)';" onmouseout="this.style.backgroundColor='';" onclick="this.style.color='hwb(26 12.9% 2.7% / 0.3)';">
                                <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 w-6 h-6 mr-3 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                                  </svg>
                                Settings
                            </a>

                            <div class="mt-6 pt-6">
                                <div class="px-1 space-y-1">
                                
                        
                                 
                        
                                    

                                    <a href="<?php echo e(route('about')); ?>" class="text-grey-800 group flex items-center px-2 py-2 text-sm font-medium rounded-md" onmouseover="this.style.backgroundColor='hwb(26 12.9% 2.7% / 0.3)';" onmouseout="this.style.backgroundColor='';" onclick="this.style.color='hwb(26 12.9% 2.7% / 0.3)';">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="mr-4 text-gray-800 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                          </svg>
                                        About
                                    </a>
                                    <!-- <a href="https://doc.guardiangrid.ai" class="text-grey-800 group flex items-center px-2 py-2 text-sm font-medium rounded-md" 
                                        onmouseover="this.style.backgroundColor='hwb(26 12.9% 2.7% / 0.3)';" 
                                        onmouseout="this.style.backgroundColor='';" 
                                        onclick="this.style.color='hwb(26 12.9% 2.7% / 0.3)';" 
                                        target=_blank>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="mr-4 text-gray-800 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5h12M9 3v18m6-10v10m4-14H5c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2z" />
                                            </svg>
                                            Online Documentation
                                        </a> -->


                                        <a href="https://doc.guardiangrid.ai" class="text-grey-800 group flex items-center px-2 py-2 text-sm font-medium rounded-md" 
                                            onmouseover="this.style.backgroundColor='hwb(26 12.9% 2.7% / 0.3)';" 
                                            onmouseout="this.style.backgroundColor='';" 
                                            onclick="this.style.color='hwb(26 12.9% 2.7% / 0.3)';" 
                                            target=_blank>
                                                <svg xmlns="http://www.w3.org/2000/svg" class="mr-4 text-gray-800 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 016.5 17H20M4 4.5A2.5 2.5 0 016.5 7H20m-16 0V17m0-10a2.5 2.5 0 012.5-2.5h11.8a2.2 2.2 0 012.2 2.2v12.6a2.2 2.2 0 01-2.2 2.2H6.5a2.5 2.5 0 01-2.5-2.5V7z" />
                                                </svg>
                                                Online Documentation
                                        </a>
                                                                                
                                </div>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex flex-col flex-1 w-0 overflow-hidden">
            
            <div class="relative z-10 flex flex-shrink-0 h-16 bg-white shadow">
                <button type="button" class="px-4 text-gray-500 border-r border-gray-200 focus:outline-none focus:ring-2 focus:ring-inset mobile-menu-button focus:ring-orange-500 md:hidden">
                    <span class="sr-only">Open sidebar</span>
                    <!-- Heroicon name: outline/menu-alt-2 -->
                    <svg x-show="!showMenu" class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                    </svg>
                </button>
             
                <div class="flex justify-between flex-1 pr-7">
                    <!-- Page Heading -->
                    <?php if(isset($header)): ?>
                        <header class="bg-white">
                            <div class="max-w-full px-4 py-6 mx-auto sm:px-6 lg:px-8">
                                <?php echo e($header); ?>

                            </div>
                        </header>
                    <?php endif; ?>
                    <div class="flex items-center ml-4 md:ml-6">








                        <!-- Profile dropdown -->
                        <div class="relative ml-3" x-data="{ open: false }" x-on:click.outside="open = false">
                            <div x-on:click="open = !open">
                                <button type="button" class="flex items-center max-w-xs text-sm bg-white rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                                    <span class="sr-only">Open user menu</span>
                                    <?php if(Laravel\Jetstream\Jetstream::managesProfilePhotos()): ?>
                                        <button class="flex text-sm transition border-2 border-blue-400 rounded-full focus:outline-none focus:border-gray-300">
                                            <img class="object-cover w-8 h-8 rounded-full" src="<?php echo e(Auth::user()->profile_photo_url); ?>" alt="<?php echo e(Auth::user()->name); ?>" />
                                        </button>
                                    <?php else: ?>
                                    <span class="inline-flex rounded-md">
                                        <button type="button" class="inline-flex items-center px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition bg-white border border-transparent rounded-md hover:text-gray-700 focus:outline-none">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </span>
                                    <?php endif; ?>
                                </button>
                            </div>
                            <div x-cloak>
                                <div
                                    x-show="open"
                                    x-transition:enter="transition linear duration-300"
                                    x-transition:enter-start="opacity-0 transform scale-75"
                                    x-transition:enter-end="opacity-100 transform scale-100"
                                    x-transition:leave="transition ease-in duration-300"
                                    x-transition:leave-start="opacity-100 transform scale-100"
                                    x-transition:leave-end="opacity-0 transform scale-75"
                                    class="absolute right-0 w-48 py-1 mt-2 origin-top-right bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
                                    role="menu"
                                    aria-orientation="vertical"
                                    aria-labelledby="user-menu-button"
                                    tabindex="-1">
                                    <!-- Active: "bg-gray-100", Not Active: "" -->
                                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.responsive-nav-link','data' => ['href' => ''.e(route('profile.show')).'','class' => 'block px-4 py-2 text-sm text-gray-700','role' => 'menuitem','tabindex' => '-1','id' => 'user-menu-item-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-responsive-nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('profile.show')).'','class' => 'block px-4 py-2 text-sm text-gray-700','role' => 'menuitem','tabindex' => '-1','id' => 'user-menu-item-0']); ?>Your Profile <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>



                                    <!-- Authentication -->
                                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                                        <?php echo csrf_field(); ?>

                                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'jetstream::components.responsive-nav-link','data' => ['href' => ''.e(route('logout')).'','onclick' => 'event.preventDefault();
                                    this.closest(\'form\').submit();']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('jet-responsive-nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('logout')).'','onclick' => 'event.preventDefault();
                                    this.closest(\'form\').submit();']); ?>
                                            <?php echo e(__('Log Out')); ?>

                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            
            <main class="relative flex-1 overflow-y-auto focus:outline-none">
                <div class="py-4">
                    <div class="max-w-full mx-auto">
                        <div>
                            <?php echo e($slot); ?>

                        </div>
                    </div>
                </div>
            </main>
            
        </div>
    </div>

    <?php echo $__env->yieldPushContent('modals'); ?>
    <?php echo \Livewire\Livewire::scripts(); ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/moment"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://unpkg.com/@popperjs/core@2"></script>
    <script src="https://unpkg.com/tippy.js@6"></script>
    <?php echo $__env->yieldPushContent('timezone-js'); ?>
    <?php echo $__env->yieldPushContent('swal'); ?>
    <?php echo $__env->yieldPushContent('apexcharts'); ?>
    <?php echo $__env->yieldPushContent('dashboard-charts'); ?>
    <script>
        // Grab HTML Elements
        const btn = document.querySelector("button.mobile-menu-button");
        const menu = document.querySelector(".mobile-menu");
    
        // Add Event Listeners
        btn.addEventListener("click", () => {
            menu.classList.toggle("hidden");
        });
    </script>
    <script>
        document.addEventListener('alpine:init', () => {
            // Magic: $tooltip
            Alpine.magic('tooltip', el => message => {
                let instance = tippy(el, { 
                    content: message, 
                    trigger: 'manual' 
                })
    
                instance.show()
    
                setTimeout(() => {
                    instance.hide()
    
                    setTimeout(() => instance.destroy(), 150)
                }, 2000)
            })
    
            // Directive: x-tooltip
            Alpine.directive('tooltip', (el, { expression }) => {
                tippy(el, { 
                    content: expression 
                })
            })
        })
    </script>
</script>
    </body>
</html>

<?php /**PATH /var/www/html/resources/views/layouts/app.blade.php ENDPATH**/ ?>