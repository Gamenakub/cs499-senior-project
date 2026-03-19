<div
    x-cloak
    x-data="{ active: <?php echo e($active ? 'true' : 'false'); ?> }"
    class="flex flex-col items-center w-14"
>
    <button
        type="button"
        @click="
            active = !active;
            fetch('<?php echo e($url); ?>', {
                method: '<?php echo e($method); ?>',
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Accept': 'application/json',
                }
            });
        "
        class="relative w-11 h-6 rounded-full focus:outline-none"
        :class="active ? 'bg-green-500' : 'bg-gray-300'"
    >
        <span
            class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full transition"
            :class="active ? 'translate-x-5' : ''"
        ></span>
    </button>

    <span
        class="mt-1 text-xs font-medium"
        :class="active ? 'text-green-600' : 'text-gray-400'"
        x-text="active ? 'Active' : 'Inactive'"
    ></span>
</div>
<?php /**PATH /var/www/html/resources/views/components/buttons/toggle-button.blade.php ENDPATH**/ ?>