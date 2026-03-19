<?php $__env->startSection('title', 'Edit User'); ?>

<?php $__env->startSection('content'); ?>

    <div class="flex items-center gap-2 text-sm mb-3">
        <a href="<?php echo e(route('users.index')); ?>"
           class="text-blue-600 underline hover:text-blue-400">
            User Management
        </a>
        <span class="text-gray-400">/</span>
        <a href="<?php echo e(route('users.show', $user)); ?>"
           class="text-blue-600 underline hover:text-blue-400">
            <?php echo e($user->name); ?>

        </a>
        <span class="text-gray-400">/</span>
        <span class="text-gray-500">Edit</span>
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
            Edit user status
        </p>
    </div>

    <div class="bg-white border border-gray-300 rounded-lg overflow-hidden">

        <form method="POST" action="<?php echo e(route('users.update', $user)); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <?php
                $inputReadonly = 'w-full border border-gray-300 rounded-md px-3 py-2 text-sm
                                  bg-gray-50 text-gray-700 cursor-not-allowed';

                $inputEditable = 'w-full border border-gray-300 rounded-md px-3 py-2 text-sm
                                  focus:outline-none focus:border-blue-500
                                  focus:ring-1 focus:ring-blue-500';

                $errorBase = 'border-red-500 focus:border-red-500 focus:ring-red-500';

                $labelBase = 'block text-sm font-medium text-gray-600 mb-1';

                $errorText = 'text-xs text-red-600 mt-1';
            ?>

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

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="<?php echo e($labelBase); ?>">Name</label>
                            <input value="<?php echo e($user->name); ?>" disabled class="<?php echo e($inputReadonly); ?>">
                        </div>

                        <div>
                            <label class="<?php echo e($labelBase); ?>">Email</label>
                            <input value="<?php echo e($user->email); ?>" disabled class="<?php echo e($inputReadonly); ?>">
                        </div>

                        <div>
                            <label class="<?php echo e($labelBase); ?>">Role</label>
                            <input value="<?php echo e($user->role->label()); ?>" disabled class="<?php echo e($inputReadonly); ?>">
                        </div>

                        <div>
                            <label class="<?php echo e($labelBase); ?>">
                                Status <span class="text-red-500">*</span>
                            </label>

                            <?php
                                $cannotBan =
                                    $user->role === \App\Enums\UserRole::ADMIN ||
                                    $user->id === auth()->id();
                            ?>

                            <select
                                name="status"
                                required
                                class="<?php echo e($inputEditable); ?> <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($errorBase); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">

                                <option value="active"
                                    <?php if(old('status', $user->status->value) === 'active'): echo 'selected'; endif; ?>>
                                    Active
                                </option>

                                <option value="banned"
                                    <?php if($cannotBan): echo 'disabled'; endif; ?>
                                    <?php if(old('status', $user->status->value) === 'banned'): echo 'selected'; endif; ?>>
                                    Banned
                                </option>
                            </select>

                            <?php if($cannotBan): ?>
                                <p class="text-xs text-gray-500 mt-1">
                                    This account cannot be banned.
                                </p>
                            <?php endif; ?>

                            <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="<?php echo e($errorText); ?>"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label class="<?php echo e($labelBase); ?>">Email Verified At</label>
                            <input
                                value="<?php echo e($user->email_verified_at
                ? $user->email_verified_at->format('d M Y H:i')
                : '-'); ?>"
                                disabled
                                class="<?php echo e($inputReadonly); ?>">
                        </div>

                        <div>
                            <label class="<?php echo e($labelBase); ?>">Created At</label>
                            <input
                                value="<?php echo e($user->created_at->format('d M Y H:i')); ?>"
                                disabled
                                class="<?php echo e($inputReadonly); ?>">
                        </div>

                        <div>
                            <label class="<?php echo e($labelBase); ?>">Last Login</label>
                            <input
                                value="<?php echo e($user->last_login->format('d M Y H:i')); ?>"
                                disabled
                                class="<?php echo e($inputReadonly); ?>">
                        </div>

                    </div>
                </div>
            </div>

            <div class="px-6 py-4 border-t border-gray-200 flex justify-end gap-2">

                <a href="<?php echo e(route('users.show', $user)); ?>"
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

<?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/users/edit.blade.php ENDPATH**/ ?>