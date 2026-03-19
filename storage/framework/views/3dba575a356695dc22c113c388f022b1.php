<?php $__env->startSection('title', 'LLM API Management'); ?>

<?php $__env->startSection('content'); ?>

    <header class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold">LLM API Management</h2>
            <p class="text-sm text-gray-500">Enable or disable APIs used by the system</p>
        </div>

        <a href="<?php echo e(route('llm-apis.create')); ?>"
           class="bg-blue-600 text-white px-4 py-2 rounded font-semibold">
            +  Add New LLM API
        </a>
    </header>

    <div class="bg-white border rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
            <tr class="bg-gray-50 border-b">
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    API Name & Model
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
                    Description
                </th>
                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase text-right">
                    Active
                </th>
            </tr>
            </thead>

            <tbody class="divide-y">
            <?php $__currentLoopData = $apis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $api): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <a href="<?php echo e(route('llm-apis.show', $api)); ?>"
                           class="font-semibold text-sm text-gray-900 hover:underline">
                            <?php echo e($api->name); ?>

                        </a>
                        <div class="text-xs text-gray-500">
                            <?php echo e($api->model); ?>

                        </div>
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-600 max-w-md">
                        <?php echo e($api->description ?: '-'); ?>

                    </td>

                    <td class="px-6 py-4">
                        <div class="flex justify-end">
                            <form method="POST"
                                  action="<?php echo e(route('llm-apis.status', $api)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>

                                <input type="hidden" name="active" value="0">

                                <input
                                    type="checkbox"
                                    name="active"
                                    value="1"
                                    <?php echo e($api->status === \App\Enums\LlmApiStatus::ACTIVE ? 'checked' : ''); ?>

                                    onchange="this.form.submit()"
                                    class="w-6 h-6 accent-blue-600 cursor-pointer"
                                >
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/llm-apis/index.blade.php ENDPATH**/ ?>