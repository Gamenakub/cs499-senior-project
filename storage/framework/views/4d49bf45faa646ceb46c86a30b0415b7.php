<?php $__env->startSection('title', 'Article Sync'); ?>

<?php $__env->startSection('content'); ?>

    <header class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold">Article Sync</h2>
            <p class="text-sm text-gray-500">Manage Journal API and Sync Research Data</p>
        </div>

        <a href="<?php echo e(route('journal-apis.create')); ?>"
           class="bg-blue-600 text-white px-4 py-2 rounded font-semibold">
            + Add New Journal API
        </a>
    </header>

    <div class="bg-white border rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
            <tr class="bg-gray-50 border-b">
                <th class="px-6 py-3 text-xs font-bold text-gray-500">
                    API Name
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500">
                    Description
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500">
                    Action
                </th>
            </tr>
            </thead>

            <tbody class="divide-y">
            <?php $__currentLoopData = $apis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $api): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6">
                        <a href="<?php echo e(route('journal-apis.show', $api)); ?>"
                           class="font-semibold text-sm text-gray-900 hover:underline">
                            <?php echo e($api->name); ?>

                        </a>
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-600 max-w-md">
                        <?php echo e($api->description ?: '-'); ?>

                    </td>
                    <td class="px-6">
                        <div class="flex justify-end items-center gap-4">

                            <?php if($api->sync_status === 'done'): ?>
                                <a href="<?php echo e(route('journal-apis.articles', ['journalApi' => $api])); ?>"
                                   class="
                                        relative inline-flex items-center justify-center
                                        w-28 h-10
                                        px-4 rounded-md text-sm font-semibold
                                        bg-green-50 text-green-700
                                        border border-green-200
                                        hover:bg-green-100 hover:border-green-300
                                        transition">
                                    Results
                                </a>
                            <?php else: ?>
                                <form method="POST"
                                      action="<?php echo e(route('journal-apis.sync', $api)); ?>"
                                      onsubmit="
                                        this.querySelector('.spinner').classList.remove('hidden');
                                        this.querySelector('.label').classList.add('hidden');
                                        this.querySelector('button').disabled = true;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit"
                                            class="
                                                relative inline-flex items-center justify-center
                                                w-28 h-10
                                                px-4 rounded-md text-sm font-semibold
                                                bg-blue-50 text-blue-700
                                                border border-blue-200
                                                hover:bg-blue-100 hover:border-blue-300
                                                transition
                                                disabled:opacity-60 disabled:cursor-not-allowed">
                                        <span class="label absolute inset-0 flex items-center justify-center">
                                            Sync
                                        </span>
                                        <span class="spinner hidden absolute inset-0 flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke-width="1.5"
                                                 stroke="currentColor"
                                                 class="w-5 h-5 animate-spin">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                            </svg>
                                        </span>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/journal-apis/index.blade.php ENDPATH**/ ?>