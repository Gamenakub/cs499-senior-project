<?php $__env->startSection('title', 'Profile'); ?>

<?php $__env->startSection('content'); ?>

    <header class="mb-6">
        <h2 class="text-2xl font-bold">Profile</h2>
        <p class="text-sm text-gray-500">
            Manage your account settings
        </p>
    </header>

    <div class="space-y-6 w-full">

        <div class="p-6 bg-white border rounded-lg">
            <?php echo $__env->make('profile.partials.update-profile-information-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

        <div class="p-6 bg-white border rounded-lg">
            <?php echo $__env->make('profile.partials.update-password-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

        <div class="p-6 bg-white border rounded-lg">
            <?php echo $__env->make('profile.partials.delete-user-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/profile/edit.blade.php ENDPATH**/ ?>