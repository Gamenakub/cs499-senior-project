<?php
    use App\Enums\LlmApiStatus;
?>

<a href="<?php echo e(route('llm-apis.show', $api)); ?>"
   class="block bg-white border rounded-xl px-6 py-4 shadow-sm
          hover:ring-2 hover:ring-blue-200 transition">

    <div class="flex justify-between items-center">

        <div>
            <h3 class="text-lg font-semibold">
                <?php echo e($api->name); ?>


                <?php if($api->status === LlmApiStatus::ACTIVE): ?>
                    <span class="ml-2 text-xs bg-green-100 text-green-700 px-2 py-1 rounded">
                        Active
                    </span>
                <?php endif; ?>
            </h3>

            <p class="text-sm text-gray-400">
                <?php echo e($api->description ?: 'No description'); ?>

            </p>
        </div>

        
        <form method="POST"
              action="<?php echo e(route('llm-apis.status', $api)); ?>"
              onclick="event.stopPropagation()">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>

            <input type="hidden" name="active" value="0">

            <label class="flex items-center gap-2 cursor-pointer">
                <input
                    type="checkbox"
                    name="active"
                    value="1"
                    <?php echo e($api->status === LlmApiStatus::ACTIVE ? 'checked' : ''); ?>

                    onchange="this.form.submit()"
                >
                <span class="text-sm">Active</span>
            </label>
        </form>

    </div>
</a>
<?php /**PATH /var/www/html/resources/views/llm-apis/_card.blade.php ENDPATH**/ ?>