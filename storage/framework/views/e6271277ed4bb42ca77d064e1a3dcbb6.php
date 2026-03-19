<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $__env->yieldContent('title', 'ComSci Research AI'); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-gray-100 overflow-hidden">
<div class="flex h-screen">
    <div
        id="sidebarOverlay"
        class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden md:hidden">
    </div>
    <aside
        id="sidebar"
        class="fixed top-0 left-0 z-40 w-64 h-screen
           bg-white border-r border-gray-300
           flex flex-col
           transform -translate-x-full transition-transform duration-300
           md:static md:translate-x-0">
        <div>
            <div class="flex items-center justify-between p-4 md:hidden">
                <div class="font-bold text-blue-600">ComSci Research AI</div>
                <button id="closeSidebar" class="text-2xl">&times;</button>
            </div>

            <div class="hidden md:block p-6 font-bold text-xl text-blue-600">
                ComSci<br>Research AI
            </div>

            <nav class="px-4 space-y-1">

                <a href="<?php echo e(route('journals.index')); ?>"
                    class="block px-3 py-2 rounded
                    <?php echo e(request()->routeIs('journals.*') || request()->routeIs('articles.*')
                        ? 'bg-blue-50 text-blue-600 font-semibold'
                        : 'hover:bg-gray-100'); ?>">
                    Journal Library
                </a>

                <a href="<?php echo e(route('journal-apis.index')); ?>"
                   class="block px-3 py-2 rounded
                   <?php echo e(request()->routeIs('journal-apis.*')
                        ? 'bg-blue-50 text-blue-600'
                        : 'hover:bg-gray-100'); ?>">
                    Article Sync
                </a>

                <a href="<?php echo e(route('llm-apis.index')); ?>"
                   class="block px-3 py-2 rounded
                   <?php echo e(request()->routeIs('llm-apis.*')
                        ? 'bg-blue-50 text-blue-600'
                        : 'hover:bg-gray-100'); ?>">
                    LLM API Management
                </a>

                <a href="<?php echo e(route('users.index')); ?>"
                   class="block px-3 py-2 rounded
                    <?php echo e(request()->routeIs('users.*')
                        ? 'bg-blue-50 text-blue-600'
                        : 'hover:bg-gray-100'); ?>">
                    User Management
                </a>
            </nav>
        </div>

        <div class="mt-auto p-4 border-t border-gray-300">
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>

                <button type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2 rounded
               hover:bg-gray-100 text-red-500 text-left">
                    Logout
                </button>
            </form>


            <a href="<?php echo e(route('profile.edit')); ?>"
               class="flex px-3 py-2 rounded
          hover:bg-gray-100
          transition">

            <div class="flex items-center gap-3 mt-4">
                    <div class="flex-shrink-0">
                        <img
                            src="<?php echo e(Auth::user()->profile_path); ?>"
                            alt="Profile"
                            class="w-10 h-10 rounded-full object-cover flex-shrink-0"
                        >
                    </div>

                    <div class="text-sm overflow-hidden">
                        <div class="font-semibold truncate">
                            <?php echo e(Auth::user()->name); ?>

                        </div>
                        <div class="text-gray-500 truncate text-xs">
                            <?php echo e(Auth::user()->email); ?>

                        </div>
                    </div>
                </div>
            </a>
        </div>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">
        <div class="md:hidden flex items-center p-4 bg-white border-b">
            <button id="openSidebar" class="text-2xl mr-3">
                ☰
            </button>
            <div class="font-bold text-blue-600 text-2xl">
                ComSci Research AI
            </div>
        </div>
        <main class="flex-1 overflow-y-auto p-6">

            <?php if(session('success')): ?>
                <div class="mb-4 px-4 py-3 bg-green-100 border border-green-300 text-green-700 rounded">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="mb-4 px-4 py-3 bg-red-100 border border-red-300 text-red-700 rounded">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="mb-4 px-4 py-3 bg-red-100 border border-red-300 text-red-700 rounded">
                    <div class="font-semibold mb-1">
                        Please fix the following errors:
                    </div>
                    <ul class="list-disc list-inside text-sm">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>

        </main>


    </div>

</div>
</body>
</html>
<?php /**PATH /var/www/html/resources/views/layouts/sidebar.blade.php ENDPATH**/ ?>