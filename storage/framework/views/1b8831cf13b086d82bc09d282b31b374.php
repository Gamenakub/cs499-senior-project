<?php $__env->startSection('title', 'Journal Library'); ?>

<?php $__env->startSection('content'); ?>

    <header class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold">Journal Library</h2>
            <p class="text-sm text-gray-500">
                Browse available journals
            </p>
        </div>
    </header>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">

        <div class="bg-blue-50 border border-blue-200 rounded-xl p-5">
            <div class="text-sm font-semibold text-blue-700">
                Total Articles
            </div>
            <div class="mt-2 text-3xl sm:text-4xl font-bold text-blue-800">
                <?php echo e($stats->total); ?>

            </div>
            <div class="mt-1 text-xs text-blue-600">
                Saved articles in system
            </div>
        </div>

        <div class="bg-green-50 border border-green-200 rounded-xl p-5">
            <div class="text-sm font-semibold text-green-700">
                Included
            </div>
            <div class="mt-2 text-3xl sm:text-4xl font-bold text-green-800">
                <?php echo e($stats->included); ?>

            </div>
            <div class="mt-1 text-xs text-green-600">
                Marked as relevant
            </div>
        </div>

        <div class="bg-red-50 border border-red-200 rounded-xl p-5">
            <div class="text-sm font-semibold text-red-700">
                Excluded
            </div>
            <div class="mt-2 text-3xl sm:text-4xl font-bold text-red-800">
                <?php echo e($stats->excluded); ?>

            </div>
            <div class="mt-1 text-xs text-red-600">
                Marked as irrelevant
            </div>
        </div>

    </div>


    <div class="bg-white border rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse table-fixed">

            <colgroup>
                <col class="w-2/5">
                <col class="w-1/5">
                <col class="w-1/5">
                <col class="w-1/5">
            </colgroup>

            <thead>
            <tr class="bg-gray-50 border-b">
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Journal
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    ISSN
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Volumes
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Articles
                </th>
            </tr>
            </thead>

            <tbody class="divide-y">
            <?php $__empty_1 = true; $__currentLoopData = $journals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $journal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-50">

                    <td class="px-6 py-4 overflow-hidden">
                        <a href="<?php echo e(route('journals.show', $journal)); ?>"
                           class="font-semibold text-sm text-gray-900 hover:underline">
                            <?php echo e($journal->name ?? '—'); ?>

                        </a>
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-700">
                        <?php echo e($journal->issn ?? '—'); ?>

                    </td>

                    <td class="px-6 py-4 text-sm text-gray-700">
                        <?php echo e($journal->volumes_count); ?>

                    </td>

                    <td class="px-6 py-4 text-sm text-gray-700">
                        <?php echo e($journal->articles_count); ?>

                    </td>

                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                        No journals found.
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($journals->hasPages()): ?>
        <div class="flex justify-end mt-6">
            <?php echo e($journals->links()); ?>

        </div>
    <?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/journals/index.blade.php ENDPATH**/ ?>