<?php $__env->startSection('title', $article->title ?? 'Article'); ?>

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
            <a href="<?php echo e(route('articles.index', [$journal, $volume])); ?>"
               class="text-blue-600 underline hover:text-blue-400">
                <?php echo e($volume->label); ?>

            </a>
        </div>
    <?php else: ?>
        <div class="flex items-center gap-2 text-sm mb-3">
            <a href="<?php echo e(route('journal-apis.index')); ?>"
               class="text-blue-600 underline hover:text-blue-400">
                Article Sync
            </a>
            <span class="text-gray-400">/</span>
            <a href="<?php echo e(route('journal-apis.articles', ['journalApi' => $journalApi])); ?>"
               class="text-blue-600 underline hover:text-blue-400">
                <?php echo e($journalApi->name); ?>

            </a>
        </div>
    <?php endif; ?>

    <div class="mb-6">
        <div class="flex items-center gap-3 flex-wrap">

            <h1 class="text-2xl font-semibold text-gray-800">
                <?php echo e($article->title ?? '—'); ?>

            </h1>

            <span class="text-xs font-medium px-3 py-1 rounded-full
                <?php echo e($article->status === \App\Enums\ArticleStatus::INCLUDE
                    ? 'bg-green-100 text-green-700'
                    : 'bg-red-100 text-red-700'); ?>">
                <?php echo e($article->status->label()); ?>

            </span>

        </div>
    </div>

    <div class="bg-white border border-gray-300 rounded-lg overflow-hidden">

        <div class="p-6 space-y-6 text-sm">

            <div class="grid grid-cols-[180px_1fr] gap-y-3">
                <div class="text-gray-500">Title</div>
                <div class="text-gray-800 font-medium">
                    <?php echo e($article->title ?? '—'); ?>

                </div>
            </div>
            <?php if(isset($journal) and isset($volume)): ?>
                <div class="grid grid-cols-[180px_1fr] gap-y-3">
                    <div class="text-gray-500">Journal</div>
                    <div class="text-gray-800"><?php echo e($journal->name); ?></div>

                    <div class="text-gray-500">Volume</div>
                    <div class="text-gray-800">
                        <?php echo e($volume->label); ?> (<?php echo e($volume->year); ?>)
                    </div>
                </div>
            <?php endif; ?>

            <div>
                <div class="grid grid-cols-[180px_1fr] gap-y-3">
                    <div class="text-gray-500">Authors</div>
                    <div>
                        <div class="flex flex-wrap gap-1">
                            <?php $__empty_1 = true; $__currentLoopData = $article->authors ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $author): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $clean = trim($author, " \"");
                                    if (str_contains($clean, ',')) {
                                        [$last, $first] = array_map('trim', explode(',', $clean, 2));
                                        $clean = "{$first} {$last}";
                                    }
                                ?>
                                <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">
                                <?php echo e($clean); ?>

                            </span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <span class="text-gray-400">-</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-[180px_1fr] gap-y-3">
                <div class="text-gray-500">Abstract</div>
                <div class="bg-gray-50 border border-gray-300 rounded-md p-4 text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                    <?php echo e($article->abstract ?? '-'); ?>

                </div>
            </div>

            <div class="grid grid-cols-[180px_1fr] gap-y-3">
                <div class="text-gray-500">Keywords</div>
                <div>
                    <div class="flex flex-wrap gap-1">
                        <?php $__empty_1 = true; $__currentLoopData = $article->keywords ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyword): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">
                            <?php echo e($keyword); ?>

                        </span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <span class="text-gray-400">-</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-[180px_1fr] gap-y-3">
                <div class="text-gray-500">Article Link</div>
                <div>
                    <?php if($article->article_url): ?>
                        <a href="<?php echo e($article->article_url); ?>"
                           target="_blank"
                           class="text-blue-600 underline break-all">
                            <?php echo e($article->article_url); ?>

                        </a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </div>
            </div>

            <div class="grid grid-cols-[180px_1fr] gap-y-3">
                <div class="text-gray-500">
                    Status
                </div>
                <div>
                <span class="inline-block text-xs font-medium px-3 py-1 rounded-full
                    <?php echo e($article->status === \App\Enums\ArticleStatus::INCLUDE
                        ? 'bg-green-100 text-green-700'
                        : 'bg-red-100 text-red-700'); ?>">
                    <?php echo e($article->status->label()); ?>

                </span>
                </div>
            </div>

        </div>
        <?php if(isset($journal) and isset($volume)): ?>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end gap-2">
                <form method="POST"
                      action="<?php echo e(route('articles.destroy', [$journal, $volume, $article])); ?>"
                      onsubmit="return confirm('Delete this article?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>

                    <button
                        type="submit"
                        class="px-4 py-2 text-sm border border-red-300 text-red-600 rounded-md
                           hover:bg-red-50 transition">
                        Delete
                    </button>
                </form>

                <a href="<?php echo e(route('articles.edit', [$journal, $volume, $article])); ?>"
                   class="px-5 py-2 text-sm font-medium bg-blue-600 text-white rounded-md
                      hover:bg-blue-700 transition">
                    Edit
                </a>
            </div>
        <?php endif; ?>

    </div>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/articles/show.blade.php ENDPATH**/ ?>