<?php $__env->startSection('title', 'Create API'); ?>

<?php $__env->startSection('content'); ?>
    <h1 class="text-2xl font-semibold mb-4">Add New Journal API</h1>

    <div class="bg-white rounded">
        <?php echo $__env->make('journal-apis._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/journal-apis/create.blade.php ENDPATH**/ ?>