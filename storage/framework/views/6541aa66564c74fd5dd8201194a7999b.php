<?php $__env->startSection('title', 'User Management'); ?>

<?php $__env->startSection('content'); ?>

    <header class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold">User Management</h2>
            <p class="text-sm text-gray-500">
                View system users
            </p>
        </div>
    </header>

    <div class="bg-white border rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse table-fixed">

            <colgroup>
                <col class="w-2/5">
                <col class="w-1/6">
                <col class="w-1/6">
                <col class="w-1/6">
            </colgroup>

            <thead>
            <tr class="bg-gray-50 border-b">
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    User
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Role
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Status
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Last Login
                </th>
            </tr>
            </thead>

            <tbody class="divide-y">
            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-50">

                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3 overflow-hidden">
                            <img
                                src="<?php echo e($user->profile_path); ?>"
                                alt="Profile"
                                class="w-10 h-10 rounded-full object-cover flex-shrink-0"
                            >

                            <div class="overflow-hidden">
                                <a href="<?php echo e(route('users.show', $user)); ?>"
                                   class="font-semibold text-sm text-gray-900 hover:underline">
                                    <?php echo e($user->name); ?>

                                </a>
                                <div class="text-xs text-gray-500 truncate">
                                    <?php echo e($user->email); ?>

                                </div>
                            </div>
                        </div>
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-700 truncate">
                        <?php echo e($user->role->label()); ?>

                    </td>

                    <td class="px-6 py-4">
                    <span class="inline-block px-2 py-1 text-xs font-semibold rounded
                        <?php echo e($user->status === \App\Enums\UserStatus::ACTIVE
                            ? 'bg-green-100 text-green-700'
                            : 'bg-red-100 text-red-700'); ?>">
                        <?php echo e($user->status->label()); ?>

                    </span>
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                        <?php echo e($user->last_login->format('d M Y')); ?>

                    </td>

                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                        No users found.
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($users->hasPages()): ?>
        <?php
            $current = $users->currentPage();
            $last = $users->lastPage();
            $window = 5;
            $half = intdiv($window, 2);

            $start = max(1, $current - $half);
            $end = min($last, $start + $window - 1);
            $start = max(1, $end - $window + 1);
        ?>

        <div class="flex items-center justify-between mt-6 text-sm text-gray-600">

            <div>
                Showing
                <span class="font-semibold"><?php echo e($users->firstItem()); ?></span>
                –
                <span class="font-semibold"><?php echo e($users->lastItem()); ?></span>
                of
                <span class="font-semibold"><?php echo e($users->total()); ?></span>
                users
            </div>

            <div class="flex items-center space-x-1">

                <?php if($users->onFirstPage()): ?>
                    <span class="px-3 py-1 text-gray-400 border rounded cursor-not-allowed">
                    Prev
                </span>
                <?php else: ?>
                    <a href="<?php echo e($users->previousPageUrl()); ?>"
                       class="px-3 py-1 border rounded hover:bg-gray-100">
                        Prev
                    </a>
                <?php endif; ?>

                <?php for($page = $start; $page <= $end; $page++): ?>
                    <?php if($page === $current): ?>
                        <span class="px-3 py-1 bg-blue-600 text-white border rounded">
                        <?php echo e($page); ?>

                    </span>
                    <?php else: ?>
                        <a href="<?php echo e($users->url($page)); ?>"
                           class="px-3 py-1 border rounded hover:bg-gray-100">
                            <?php echo e($page); ?>

                        </a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if($users->hasMorePages()): ?>
                    <a href="<?php echo e($users->nextPageUrl()); ?>"
                       class="px-3 py-1 border rounded hover:bg-gray-100">
                        Next
                    </a>
                <?php else: ?>
                    <span class="px-3 py-1 text-gray-400 border rounded cursor-not-allowed">
                    Next
                </span>
                <?php endif; ?>

            </div>
        </div>
    <?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/users/index.blade.php ENDPATH**/ ?>