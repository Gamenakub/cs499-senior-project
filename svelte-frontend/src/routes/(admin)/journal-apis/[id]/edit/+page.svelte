<script lang="ts">
  export let data;
  export let form;

  const journalApi = data.journalApi;
</script>

<div class="flex items-center gap-2 text-sm mb-3">
  <a href="/journal-apis" class="text-blue-600 underline">
    Article Sync
  </a>
  <span class="text-gray-400">/</span>
  <a
    href={`/journal-apis/${journalApi.id}`}
    class="text-blue-600 underline">
    {journalApi.name}
  </a>
  <span class="text-gray-400">/</span>
  <span class="text-gray-500">Edit</span>
</div>

<h1 class="text-2xl font-semibold mb-4">
  Edit Journal API
</h1>

<form method="POST" class="bg-white border rounded-lg p-4 space-y-4">

  <div>
    <label class="block text-sm font-medium mb-1">
      Name <span class="text-red-500">*</span>
    </label>

    <input
      name="name"
      value={form?.values?.name ?? journalApi.name ?? ''}
      class="w-full border rounded px-3 py-2 text-sm
        {form?.errors?.name ? 'border-red-500' : 'border-gray-300'}"
    />

    {#if form?.errors?.name}
      <p class="text-xs text-red-600 mt-1">{form.errors.name[0]}</p>
    {/if}
  </div>

  <div>
    <label class="block text-sm font-medium mb-1">
      Endpoint <span class="text-red-500">*</span>
    </label>

    <input
      name="endpoint"
      value={form?.values?.endpoint ?? journalApi.endpoint ?? ''}
      class="w-full border rounded px-3 py-2 text-sm
        {form?.errors?.endpoint ? 'border-red-500' : 'border-gray-300'}"
    />

    {#if form?.errors?.endpoint}
      <p class="text-xs text-red-600 mt-1">{form.errors.endpoint[0]}</p>
    {/if}
  </div>

  <div>
    <label class="block text-sm font-medium mb-1">
      Query Parameter <span class="text-red-500">*</span>
    </label>

    <input
      name="query_parameter"
      value={form?.values?.query_parameter ?? journalApi.query_parameter ?? ''}
      class="w-full border rounded px-3 py-2 text-sm
        {form?.errors?.query_parameter ? 'border-red-500' : 'border-gray-300'}"
    />

    {#if form?.errors?.query_parameter}
      <p class="text-xs text-red-600 mt-1">{form.errors.query_parameter[0]}</p>
    {/if}
  </div>

  <div>
    <label class="block text-sm font-medium mb-1">
      Description
    </label>

    <textarea
      name="description"
      rows="3"
      class="w-full border rounded px-3 py-2 text-sm
        {form?.errors?.description ? 'border-red-500' : 'border-gray-300'}"
    >{form?.values?.description ?? journalApi.description ?? ''}</textarea>

    {#if form?.errors?.description}
      <p class="text-xs text-red-600 mt-1">{form.errors.description[0]}</p>
    {/if}
  </div>

  <div class="flex justify-end gap-2 pt-4 border-t">
    <button
      type="button"
      on:click={() => history.back()}
      class="px-4 py-2 text-sm border rounded hover:bg-gray-50">
      Cancel
    </button>

    <button
      type="submit"
      class="px-5 py-2 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">
      Update
    </button>
  </div>

</form>