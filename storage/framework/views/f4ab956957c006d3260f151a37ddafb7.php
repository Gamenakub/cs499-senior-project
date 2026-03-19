<?php $__env->startSection('title', 'Edit Article'); ?>

<?php $__env->startSection('content'); ?>

    
    <div class="flex items-center gap-2 text-sm mb-3">
        <a href="<?php echo e(route('articles.show', [$journal, $volume, $article])); ?>"
           class="text-blue-600 underline hover:text-blue-400">
            Article Detail
        </a>
        <span class="text-gray-400">/</span>
        <span class="text-gray-500">Edit</span>
    </div>

    
    <div class="mb-4">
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

        <p class="text-sm text-gray-500 mt-1">
            Edit article status
        </p>
    </div>

    <div class="bg-white border border-gray-300 rounded-lg overflow-hidden">

        <form method="POST"
              action="<?php echo e(route('articles.update', [$journal, $volume, $article])); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <?php
                $readonly = 'w-full border border-gray-300 rounded-md px-3 py-2 text-sm
                             bg-gray-50 text-gray-700 cursor-not-allowed';

                $editable = 'w-full border border-gray-300 rounded-md px-3 py-2 text-sm
                             focus:outline-none focus:border-blue-500
                             focus:ring-1 focus:ring-blue-500';

                $label = 'block text-sm font-medium text-gray-600 mb-1';
            ?>

            <div class="p-6 space-y-6">

                <div>
                    <label class="<?php echo e($label); ?>">Title</label>
                    <input value="<?php echo e($article->title); ?>" disabled class="<?php echo e($readonly); ?>">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="<?php echo e($label); ?>">Journal</label>
                        <input value="<?php echo e($journal->name); ?>" disabled class="<?php echo e($readonly); ?>">
                    </div>

                    <div>
                        <label class="<?php echo e($label); ?>">Volume</label>
                        <input value="<?php echo e($volume->label); ?> (<?php echo e($volume->year); ?>)"
                               disabled class="<?php echo e($readonly); ?>">
                    </div>
                </div>

                <div>
                    <label class="<?php echo e($label); ?>">Authors</label>
                    <div class="space-y-2">
                        <?php $__empty_1 = true; $__currentLoopData = $article->authors ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $author): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <input
                                value="<?php echo e(str_contains($author, ',')
                                    ? trim(explode(',', $author)[1]) . ' ' . trim(explode(',', $author)[0])
                                    : $author); ?>"
                                disabled
                                class="<?php echo e($readonly); ?>">
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <input value="-" disabled class="<?php echo e($readonly); ?>">
                        <?php endif; ?>
                    </div>
                </div>

                <div>
                    <label class="<?php echo e($label); ?>">Abstract</label>
                    <textarea rows="6" disabled class="<?php echo e($readonly); ?>"><?php echo e($article->abstract); ?></textarea>
                </div>

                <div>
                    <label class="<?php echo e($label); ?>">Keywords</label>
                    <div class="space-y-2">
                        <?php $__empty_1 = true; $__currentLoopData = $article->keywords ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyword): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <input value="<?php echo e($keyword); ?>" disabled class="<?php echo e($readonly); ?>">
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <input value="-" disabled class="<?php echo e($readonly); ?>">
                        <?php endif; ?>
                    </div>
                </div>

                <div>
                    <label class="<?php echo e($label); ?>">Article Link</label>
                    <input value="<?php echo e($article->article_url); ?>" disabled class="<?php echo e($readonly); ?>">
                </div>

                
                <div class="max-w-sm">
                    <label class="<?php echo e($label); ?>">
                        Status <span class="text-red-500">*</span>
                    </label>

                    <select name="status" class="<?php echo e($editable); ?>">
                        <option value="include"
                            <?php if(old('status', $article->status->value) === 'include'): echo 'selected'; endif; ?>>
                            Include
                        </option>
                        <option value="exclude"
                            <?php if(old('status', $article->status->value) === 'exclude'): echo 'selected'; endif; ?>>
                            Exclude
                        </option>
                    </select>
                </div>

            </div>

            <div class="px-6 py-4 border-t border-gray-200 flex justify-end gap-2">
                <a href="<?php echo e(route('articles.show', [$journal, $volume, $article])); ?>"
                   class="px-4 py-2 text-sm border border-gray-300 rounded-md
                          hover:bg-gray-50 transition">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="px-5 py-2 text-sm font-medium bg-blue-600 text-white rounded-md
                           hover:bg-blue-700 transition">
                    Update
                </button>
            </div>

        </form>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/articles/edit.blade.php ENDPATH**/ ?>