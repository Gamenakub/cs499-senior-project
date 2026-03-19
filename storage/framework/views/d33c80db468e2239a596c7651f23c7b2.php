<?php $__env->startSection('title', 'Imported Articles'); ?>

<?php $__env->startSection('content'); ?>

    <header class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold">
                Imported Articles
            </h2>
            <p class="text-sm text-gray-500">
                Results from Journal API: <?php echo e($journalApi->name); ?>

            </p>
            <a href="<?php echo e(route('journal-apis.index')); ?>"
               class="text-sm text-blue-600 hover:underline">
                &lt; Back to Journal API
            </a>
        </div>
    </header>
    <div class="bg-white border rounded-lg overflow-hidden">

        <div class="max-h-[70vh] overflow-y-auto">
            <table class="w-full text-left border-collapse">
                <thead class="sticky top-0 bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500">
                        Title
                    </th>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500">
                        Journal
                    </th>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500">
                        Keywords
                    </th>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500 text-right">
                        Include
                    </th>
                </tr>
                </thead>

                <tbody class="divide-y">
                <?php $__empty_1 = true; $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50 align-top">

                        <td class="px-6 py-4">
                            <div class="font-semibold text-sm text-gray-900">
                                <?php echo e($article->title); ?>

                            </div>
                            <div class="text-xs text-gray-500 mt-1 line-clamp-2">
                                <?php echo e($article->abstract); ?>

                            </div>
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-600">
                            <?php echo e($article->journal->name ?? '-'); ?>

                        </td>

                        <td class="px-6 py-4">
                            <?php if(!empty($article->keywords)): ?>
                                <div class="flex flex-wrap gap-1">
                                    <?php $__currentLoopData = $article->keywords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyword): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">
                                        <?php echo e($keyword); ?>

                                    </span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php else: ?>
                                <span class="text-xs text-gray-400">-</span>
                            <?php endif; ?>
                        </td>

                        <td class="px-6 py-4 text-right">
                            <form method="POST"
                                  action="<?php echo e(route('articles.updateStatus', $article)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>

                                <input type="hidden" name="include" value="0">

                                <input
                                    type="checkbox"
                                    name="include"
                                    value="1"
                                    <?php echo e($article->status === \App\Enums\ArticleStatus::INCLUDE ? 'checked' : ''); ?>

                                    onchange="this.form.submit()"
                                    class="w-4 h-4 accent-blue-600 cursor-pointer"
                                >
                            </form>
                        </td>

                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                            No imported articles found.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>

        </div>

    </div>
    <div class="flex justify-center mt-6">
        <form method="POST"
              action="<?php echo e(route('articles.saveAll', $journalApi)); ?>"
              class="w-full max-w-md">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>

            <button type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold
                       hover:bg-blue-700 transition">
                Save
            </button>
        </form>
    </div>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/articles/imported.blade.php ENDPATH**/ ?>