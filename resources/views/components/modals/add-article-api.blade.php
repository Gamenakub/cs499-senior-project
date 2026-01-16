<div id="addApiModal" class="fixed inset-0 z-50 hidden flex items-center justify-center">
    <div class="absolute inset-0 bg-black/40"></div>
    <div class="relative w-full p-4 sm:p-6 flex justify-center">
        <div
            class="w-full max-w-xl bg-white rounded-2xl sm:rounded-3xl shadow-2xl max-h-[90vh] overflow-hidden flex flex-col"
        >
            <div class="px-6 sm:px-8 py-5 border-b">
                <h2 class="text-xl sm:text-2xl font-bold">
                    Add New API
                </h2>
            </div>

            <div class="px-6 sm:px-8 py-6 overflow-y-auto flex-1 space-y-5">
                <div>
                    <label class="block font-medium mb-2">API Name</label>
                    <input class="w-full px-4 py-3 rounded-xl border"/>
                </div>

                <div>
                    <label class="block font-medium mb-2">API Endpoint</label>
                    <input class="w-full px-4 py-3 rounded-xl border"/>
                </div>

                <div>
                    <label class="block font-medium mb-2">
                        Query parameter (setSpec)
                    </label>
                    <input class="w-full px-4 py-3 rounded-xl border"/>
                </div>

                <div>
                    <label class="block font-medium mb-2">Description</label>
                    <textarea rows="4" class="w-full px-4 py-3 rounded-xl border"></textarea>
                </div>
            </div>

            <div class="px-6 sm:px-8 py-4 border-t flex flex-col sm:flex-row gap-3 sm:justify-between">
                <button type="button" id="closeAddApiModal" class="w-full sm:w-auto px-6 py-3 rounded-full border bg-white">
                    Cancel
                </button>

                <button class="w-full sm:w-auto px-6 py-3 rounded-full text-white font-medium bg-gradient-to-r from-blue-400 to-indigo-500">
                    Add API
                </button>
            </div>
        </div>
    </div>
</div>
