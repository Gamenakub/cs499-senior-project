<div
    id="journalApiModal"
    class="fixed inset-0 hidden flex items-center justify-center z-50"
>
    <div class="absolute inset-0 bg-black/40"></div>

    <div class="relative bg-white w-full max-w-xl rounded-xl p-6">
        <h2 id="modalTitle" class="text-xl font-bold mb-4"></h2>

        <form id="apiForm" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethod">

            <div class="space-y-3">
                <input
                    id="apiName"
                    name="api_name"
                    class="w-full border p-2 rounded"
                    placeholder="API Name"
                >

                <input
                    id="apiEndpoint"
                    name="api_endpoint"
                    class="w-full border p-2 rounded"
                    placeholder="API Endpoint"
                >

                <input
                    id="queryParameter"
                    name="query_parameter"
                    class="w-full border p-2 rounded"
                    placeholder="Query parameter"
                >

                <textarea
                    id="description"
                    name="description"
                    class="w-full border p-2 rounded"
                    placeholder="Description"
                ></textarea>
            </div>

            <div class="mt-4 flex justify-end gap-3">
                <button
                    type="button"
                    id="closeJournalApi"
                    class="px-4 py-2 border rounded"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="px-4 py-2 rounded bg-blue-500 text-white"
                >
                    Save
                </button>
            </div>
        </form>
    </div>
</div>
