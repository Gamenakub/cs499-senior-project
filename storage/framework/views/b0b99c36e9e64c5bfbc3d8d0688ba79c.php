<?php $__env->startSection('title', $journal->name); ?>

<?php $__env->startSection('content'); ?>

    
    <div class="flex items-center gap-2 text-sm mb-3">
        <a href="<?php echo e(route('journals.index')); ?>"
           class="text-blue-600 underline hover:text-blue-400">
            Journal Library
        </a>
        <span class="text-gray-400">/</span>
        <span class="text-gray-500">
            <?php echo e($journal->name); ?>

        </span>
    </div>

    
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">
            <?php echo e($journal->name); ?>

        </h1>

        <p class="text-sm text-gray-500 mt-1">
            ISSN: <?php echo e($journal->issn ?? '—'); ?>

        </p>
    </div>

    
    <div class="bg-white border rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse table-fixed">

            <colgroup>
                <col class="w-2/5">
                <col class="w-1/5">
                <col class="w-1/5">
            </colgroup>

            <thead>
            <tr class="bg-gray-50 border-b">
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Volume
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Year
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Articles
                </th>
            </tr>
            </thead>

            <tbody class="divide-y">
            <?php $__empty_1 = true; $__currentLoopData = $journal->volumes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $volume): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-50">

                    
                    <td class="px-6 py-4 overflow-hidden">
                        <a href="<?php echo e(route('articles.index', [$journal, $volume])); ?>"
                           class="font-semibold text-sm text-gray-900 hover:underline">
                            <?php echo e($volume->label); ?>

                        </a>
                    </td>

                    
                    <td class="px-6 py-4 text-sm text-gray-700">
                        <?php echo e($volume->year); ?>

                    </td>

                    
                    <td class="px-6 py-4 text-sm text-gray-700">
                        <?php echo e($volume->articles_count ?? 0); ?>

                    </td>

                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="3" class="px-6 py-10 text-center text-gray-500">
                        No volumes found.
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>

        </table>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/journals/show.blade.php ENDPATH**/ ?>