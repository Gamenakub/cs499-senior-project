<?php
    $isEdit = isset($llmApi);

    $inputBase = 'w-full border border-gray-300 rounded-md px-3 py-2 text-sm
                  focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500';

    $errorBase = 'border-red-500 focus:border-red-500 focus:ring-red-500';

    $labelBase = 'block text-sm font-medium text-gray-600 mb-1';

    $errorText = 'text-xs text-red-600 mt-1';
?>

<form method="POST"
      action="<?php echo e($isEdit
          ? route('llm-apis.update', $llmApi)
          : route('llm-apis.store')); ?>"
      class="p-4 space-y-4 bg-white border border-gray-300 rounded-lg">

    <?php echo csrf_field(); ?>
    <?php if($isEdit): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div>
            <label class="<?php echo e($labelBase); ?>">
                Name <span class="text-red-500">*</span>
            </label>
            <input
                name="name"
                required
                value="<?php echo e(old('name', $llmApi->name ?? '')); ?>"
                class="<?php echo e($inputBase); ?> <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($errorBase); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
            >
            <?php $__errorArgs = ['name'];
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
            <label class="<?php echo e($labelBase); ?>">
                Model <span class="text-red-500">*</span>
            </label>
            <input
                name="model"
                required
                value="<?php echo e(old('model', $llmApi->model ?? '')); ?>"
                class="<?php echo e($inputBase); ?> <?php $__errorArgs = ['model'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($errorBase); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
            >
            <?php $__errorArgs = ['model'];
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
            <label class="<?php echo e($labelBase); ?>">
                Version <span class="text-red-500">*</span>
            </label>
            <input
                name="version"
                required
                value="<?php echo e(old('version', $llmApi->version ?? '')); ?>"
                class="<?php echo e($inputBase); ?> <?php $__errorArgs = ['version'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($errorBase); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
            >
            <?php $__errorArgs = ['version'];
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
            <label class="<?php echo e($labelBase); ?>">
                Status <span class="text-red-500">*</span>
            </label>
            <select
                name="status"
                required
                class="<?php echo e($inputBase); ?> <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($errorBase); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <option value="">-- Select --</option>
                <option value="active"
                    <?php if(old('status', $llmApi->status->value ?? '') === 'active'): echo 'selected'; endif; ?>>
                    Active
                </option>
                <option value="inactive"
                    <?php if(old('status', $llmApi->status->value ?? '') === 'inactive'): echo 'selected'; endif; ?>>
                    Inactive
                </option>
            </select>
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
    </div>

    <div>
        <label class="<?php echo e($labelBase); ?>">
            API Key <span class="text-red-500">*</span>
        </label>
        <input
            name="api_key"
            required
            value="<?php echo e(old('api_key', $llmApi->api_key ?? '')); ?>"
            class="<?php echo e($inputBase); ?> <?php $__errorArgs = ['api_key'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($errorBase); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
        >
        <?php $__errorArgs = ['api_key'];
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
        <label class="<?php echo e($labelBase); ?>">
            Description
        </label>
        <textarea
            name="description"
            rows="3"
            class="<?php echo e($inputBase); ?> <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($errorBase); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
        ><?php echo e(old('description', $llmApi->description ?? '')); ?></textarea>
        <?php $__errorArgs = ['description'];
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
        <label class="<?php echo e($labelBase); ?>">
            System Prompt <span class="text-red-500">*</span>
        </label>
        <textarea
            name="prompt"
            rows="8"
            required
            class="<?php echo e($inputBase); ?> font-mono <?php $__errorArgs = ['prompt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($errorBase); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
        ><?php echo e(old('prompt', $llmApi->prompt ?? '')); ?></textarea>
        <?php $__errorArgs = ['prompt'];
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

    <div class="px-4 py-3 -mx-4 border-t border-gray-200 flex justify-end gap-2">
        <button
            type="button"
            onclick="window.location.href='<?php echo e($isEdit
                ? route('llm-apis.show', $llmApi)
                : route('llm-apis.index')); ?>'"
            class="px-4 py-2 text-sm border border-gray-300 rounded-md
                   hover:bg-gray-50 transition">
            Cancel
        </button>

        <button
            type="submit"
            class="px-5 py-2 text-sm font-medium bg-blue-600 text-white rounded-md
                   hover:bg-blue-700 transition">
            <?php echo e($isEdit ? 'Update' : 'Save'); ?>

        </button>
    </div>
</form>
<?php /**PATH /var/www/html/resources/views/llm-apis/_form.blade.php ENDPATH**/ ?>