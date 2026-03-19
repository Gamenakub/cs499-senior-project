<?php $__env->startSection('title', $journalApi->name); ?>

<?php $__env->startSection('content'); ?>

    <div class="flex items-center gap-2 text-sm mb-3">
        <a href="<?php echo e(route('journal-apis.index')); ?>"
           class="text-blue-600 underline hover:text-blue-400 hover:cursor-pointer">
            Article Sync
        </a>
        <span class="text-gray-400">/</span>
        <span class="text-gray-500"><?php echo e($journalApi->name); ?></span>
    </div>

    <div class="flex justify-between items-start mb-4">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-2xl font-semibold text-gray-800">
                    <?php echo e($journalApi->name); ?>

                </h1>

                <?php if($journalApi->status->value === 'active'): ?>
                    <span class="text-xs font-medium bg-green-100 text-green-700 px-2 py-0.5 rounded-full">
                    Active
                </span>
                <?php endif; ?>
            </div>

            <p class="text-sm text-gray-500 mt-1">
                API configuration details
            </p>
        </div>
    </div>

    <div class="bg-white border border-gray-300 rounded-lg">

        <div class="p-4 space-y-3">
            <div class="grid grid-cols-[160px_1fr] gap-y-2">
                <div class="text-sm text-gray-500">Endpoint</div>
                <div class="text-sm text-gray-800"><?php echo e($journalApi->endpoint); ?></div>

                <div class="text-sm text-gray-500">Query Parameter</div>
                <div class="text-sm text-gray-800"><?php echo e($journalApi->query_parameter); ?></div>

                <div class="text-sm text-gray-500">Status</div>
                <div class="text-sm text-gray-800 capitalize">
                    <?php echo e($journalApi->status->value); ?>

                </div>
            </div>
        </div>

        <div class="px-4 pb-4">
            <div class="text-sm font-medium text-gray-600 mb-1">
                Description
            </div>
            <div class="bg-gray-50 border border-gray-300 rounded-md p-3 text-sm text-gray-700">
                <?php echo e($journalApi->description ?: '-'); ?>

            </div>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 flex justify-end gap-2">
            <form method="POST"
                  action="<?php echo e(route('journal-apis.destroy', $journalApi)); ?>"
                  onsubmit="return confirm('Delete this API?')">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>

                <button
                    type="submit"
                    class="px-4 py-2 text-sm border border-red-300 text-red-600 rounded-md
                       hover:bg-red-50 transition">
                    Delete
                </button>
            </form>

            <a href="<?php echo e(route('journal-apis.edit', $journalApi)); ?>"
               class="px-5 py-2 text-sm font-medium bg-blue-600 text-white rounded-md
                  hover:bg-blue-700 transition">
                Edit
            </a>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/journal-apis/show.blade.php ENDPATH**/ ?>