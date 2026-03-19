<?php $__env->startSection('title', 'Articles'); ?>

<?php $__env->startSection('content'); ?>

    <?php if(isset($journal) and isset($volume)): ?>
        <div class="flex items-center gap-2 text-sm mb-3">
            <a href="<?php echo e(route('journals.index')); ?>"
               class="text-blue-600 underline hover:text-blue-400">
                Journal Library
            </a>
            <span class="text-gray-400">/</span>
            <a href="<?php echo e(route('journals.show', $journal)); ?>"
               class="text-blue-600 underline hover:text-blue-400">
                <?php echo e($journal->name); ?>

            </a>
            <span class="text-gray-400">/</span>
            <span class="text-gray-500">
                <?php echo e($volume->label); ?>

            </span>
        </div>
        <header class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold">
                    Articles
                </h2>
                <p class="text-sm text-gray-500">
                    <?php echo e($journal->name); ?> · <?php echo e($volume->label); ?>

                </p>
            </div>
        </header>
    <?php else: ?>
        <div class="flex items-center gap-2 text-sm mb-3">
            <a href="<?php echo e(route('journal-apis.index')); ?>"
               class="text-blue-600 underline hover:text-blue-400">
                Article Sync
            </a>
            <span class="text-gray-400">/</span>
            <span class="text-gray-500">
                <?php echo e($journalApi->name); ?>

            </span>
        </div>
        <header class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold">
                    Articles
                </h2>
            </div>
        </header>
    <?php endif; ?>
    <div class="bg-white border rounded-lg overflow-hidden">

        <div class="max-h-[70vh] overflow-y-auto">
            <table class="w-full text-left border-collapse table-fixed">

                <colgroup>
                    <col class="w-3/5">
                    <col class="w-2/5">
                    <col class="w-20">
                </colgroup>

                <thead class="sticky top-0 bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500">
                        Title & Abstract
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
                            <?php if(isset($journal) && isset($volume)): ?>
                                <a href="<?php echo e(route('articles.show', [$journal, $volume, $article])); ?>"
                                   class="font-semibold text-sm text-gray-900 hover:underline">
                                    <?php echo e($article->title ?? '—'); ?>

                                </a>
                            <?php else: ?>
                                <a href="<?php echo e(route('journal-apis.articles.show', [$journalApi, $article])); ?>"
                                   class="font-semibold text-sm text-gray-900 hover:underline">
                                    <?php echo e($article->title ?? '—'); ?>

                                </a>
                            <?php endif; ?>


                            <div class="text-sm text-gray-600 mt-2 leading-relaxed line-clamp-3">
                                <?php echo e($article->abstract ?? ''); ?>

                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <?php if(!empty($article->keywords)): ?>
                                <div class="flex flex-wrap gap-1">
                                    <?php $__currentLoopData = $article->keywords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyword): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span
                                            class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">
                                            <?php echo e($keyword); ?>

                                        </span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php else: ?>
                                <span class="text-xs text-gray-400">-</span>
                            <?php endif; ?>
                        </td>

                        <td class="px-6 py-4 text-right align-top">
                            <form method="POST"
                                  action="<?php echo e(route('articles.updateStatus', $article)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>

                                <input type="hidden" name="include" value="0">

                                <input
                                    type="checkbox"
                                    <?php echo e($article->status === \App\Enums\ArticleStatus::INCLUDE ? 'checked' : ''); ?>

                                    onchange="
                                        fetch('<?php echo e(route('articles.updateStatus', $article)); ?>', {
                                            method: 'PATCH',
                                            headers: {
                                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                                'Accept': 'application/json',
                                                'Content-Type': 'application/json',
                                            },
                                            body: JSON.stringify({
                                                include: this.checked ? 1 : 0
                                            })
                                        });
                                    "
                                    class="w-4 h-4 accent-blue-600 cursor-pointer mt-1">
                            </form>
                        </td>

                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="3" class="px-6 py-10 text-center text-gray-500">
                            No articles found.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>

            </table>
        </div>

    </div>
    <?php if(!isset($journal) and !isset($volume)): ?>
        <form action="<?php echo e(route('articles.saveAll', $journalApi)); ?>" method="POST" class="mt-6">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>
            <div class="flex justify-center">
                <button
                    type="submit"
                    class="w-[50vw] bg-blue-600 hover:bg-blue-700
                       text-white text-lg font-semibold
                       py-2 rounded-lg
                       transition duration-200 ease-in-out
                       shadow hover:shadow-md">
                    Save
                </button>
            </div>
        </form>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/articles/index.blade.php ENDPATH**/ ?>