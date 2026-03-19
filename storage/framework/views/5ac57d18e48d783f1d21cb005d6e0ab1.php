<?php $__env->startSection('title', $user->name); ?>

<?php $__env->startSection('content'); ?>

    <div class="flex items-center gap-2 text-sm mb-3">
        <a href="<?php echo e(route('users.index')); ?>"
           class="text-blue-600 underline hover:text-blue-400">
            User Management
        </a>
        <span class="text-gray-400">/</span>
        <span class="text-gray-500"><?php echo e($user->name); ?></span>
    </div>

    <div class="mb-4">
        <div class="flex items-center gap-2">
            <h1 class="text-2xl font-semibold text-gray-800">
                <?php echo e($user->name); ?>

            </h1>

            <span class="text-xs font-medium px-2 py-0.5 rounded-full
                <?php echo e($user->status === \App\Enums\UserStatus::ACTIVE
                    ? 'bg-green-100 text-green-700'
                    : 'bg-red-100 text-red-700'); ?>">
                <?php echo e($user->status->label()); ?>

            </span>
        </div>

        <p class="text-sm text-gray-500 mt-1">
            User account details
        </p>
    </div>

    <div class="bg-white border border-gray-300 rounded-lg overflow-hidden">

        <div class="grid grid-cols-1 md:grid-cols-4">

            <div class="flex flex-col items-center justify-center p-6 border-b md:border-b-0 md:border-r border-gray-200">

                <div class="w-32 h-32 mb-4">
                    <?php if($user->profile_path): ?>
                        <img
                            src="<?php echo e($user->profile_path); ?>"
                            alt="<?php echo e($user->name); ?>"
                            class="w-full h-full rounded-full object-cover border border-gray-300"
                        >
                    <?php else: ?>
                        <div
                            class="w-full h-full rounded-full bg-gray-200 flex items-center justify-center
                                   text-gray-500 text-3xl font-semibold">
                            <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                        </div>
                    <?php endif; ?>
                </div>

                <div class="text-sm font-semibold text-gray-800 text-center">
                    <?php echo e($user->name); ?>

                </div>

                <div class="text-xs text-gray-500 mt-1 text-center break-all">
                    <?php echo e($user->email); ?>

                </div>
            </div>

            <div class="md:col-span-3 p-6">

                <div class="grid grid-cols-[200px_1fr] gap-y-4 text-sm">

                    <div class="text-gray-500">Name</div>
                    <div class="text-gray-800"><?php echo e($user->name); ?></div>

                    <div class="text-gray-500">Email</div>
                    <div class="text-gray-800"><?php echo e($user->email); ?></div>

                    <div class="text-gray-500">Role</div>
                    <div class="text-gray-800"><?php echo e($user->role->label()); ?></div>

                    <div class="text-gray-500">Status</div>
                    <div class="text-gray-800"><?php echo e($user->status->label()); ?></div>

                    <div class="text-gray-500">Email Verified At</div>
                    <div class="text-gray-800">
                        <?php echo e($user->email_verified_at
                            ? $user->email_verified_at->format('d M Y H:i')
                            : '-'); ?>

                    </div>

                    <div class="text-gray-500">Created At</div>
                    <div class="text-gray-800">
                        <?php echo e($user->created_at->format('d M Y H:i')); ?>

                    </div>

                    <div class="text-gray-500">Last Login</div>
                    <div class="text-gray-800">
                        <?php echo e($user->last_login->format('d M Y H:i')); ?>

                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-gray-200 flex justify-end gap-2">

            <form method="POST"
                  action="<?php echo e(route('users.destroy', $user)); ?>"
                  onsubmit="return confirm('Delete this user?')">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>

                <button
                    type="submit"
                    class="px-4 py-2 text-sm border border-red-300 text-red-600 rounded-md
                           hover:bg-red-50 transition">
                    Delete
                </button>
            </form>

            <a href="<?php echo e(route('users.edit', $user)); ?>"
               class="px-5 py-2 text-sm font-medium bg-blue-600 text-white rounded-md
                      hover:bg-blue-700 transition">
                Edit
            </a>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/users/show.blade.php ENDPATH**/ ?>