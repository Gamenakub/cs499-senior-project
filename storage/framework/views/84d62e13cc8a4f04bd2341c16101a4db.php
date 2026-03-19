<div
    x-show="open"
    x-transition
    class="fixed inset-0 bg-black/40 flex items-center justify-center z-50"
    @click.self="open = false"
>

    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl
                max-h-[90vh] overflow-y-auto">

        <form
            :action="edit
                ? `/llm-apis/${api.id}`
                : `<?php echo e(route('llm-apis.store')); ?>`"
            method="POST"
            class="p-6 space-y-4">

            <?php echo csrf_field(); ?>
            <template x-if="edit">
                <input type="hidden" name="_method" value="PUT">
            </template>

            <h2 class="text-xl font-bold mb-4"
                x-text="edit ? 'Edit API Key' : 'Add New API Key'">
            </h2>

            <input name="name" x-model="api.name"
                   class="w-full px-4 py-2 border rounded-lg"
                   placeholder="API Name">

            <input name="model" x-model="api.model"
                   class="w-full px-4 py-2 border rounded-lg"
                   placeholder="Model">

            <input name="version" x-model="api.version"
                   class="w-full px-4 py-2 border rounded-lg"
                   placeholder="Version">

            <input name="api_key" x-model="api.api_key"
                   class="w-full px-4 py-2 border rounded-lg"
                   placeholder="API Key">

            <textarea name="description" x-model="api.description"
                      class="w-full px-4 py-2 border rounded-lg"
                      rows="2"
                      placeholder="Description"></textarea>

            <textarea name="prompt" x-model="api.prompt"
                      class="w-full px-4 py-2 border rounded-lg"
                      rows="3"
                      placeholder="Prompt"></textarea>

            <div class="flex justify-end gap-3 pt-4">
                <button type="button"
                        @click="open = false"
                        class="px-5 py-2 border rounded-full">
                    Cancel
                </button>

                <button type="submit"
                        class="px-6 py-2 rounded-full bg-blue-600 text-white font-medium"
                        x-text="edit ? 'Update API' : 'Add API'">
                </button>
            </div>
        </form>
    </div>
</div>
<?php /**PATH /var/www/html/resources/views/llm-apis/_form-modal.blade.php ENDPATH**/ ?>