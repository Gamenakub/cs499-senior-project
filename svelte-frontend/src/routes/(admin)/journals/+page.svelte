<script lang="ts">
  export let data;
  const { journals } = data;

  let stats = {
    total: 120,
    included: 80,
    excluded: 40
  };
</script>

<header class="flex items-center justify-between mb-6">
  <div>
    <h2 class="text-2xl font-bold">Journal Library</h2>
    <p class="text-sm text-gray-500">
      Browse available journals
    </p>
  </div>
</header>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
  <div class="bg-blue-50 border border-blue-200 rounded-xl p-5">
    <div class="text-sm font-semibold text-blue-700">
      Total Articles
    </div>
    <div class="mt-2 text-3xl font-bold text-blue-800">
      {stats.total}
    </div>
  </div>

  <div class="bg-green-50 border border-green-200 rounded-xl p-5">
    <div class="text-sm font-semibold text-green-700">
      Included
    </div>
    <div class="mt-2 text-3xl font-bold text-green-800">
      {stats.included}
    </div>
  </div>

  <div class="bg-red-50 border border-red-200 rounded-xl p-5">
    <div class="text-sm font-semibold text-red-700">
      Excluded
    </div>
    <div class="mt-2 text-3xl font-bold text-red-800">
      {stats.excluded}
    </div>
  </div>
</div>

<div class="bg-white border rounded-lg overflow-hidden">
  <table class="w-full text-left table-fixed">

    <colgroup>
      <col class="w-5/12" />
      <col class="w-3/12" />
      <col class="w-2/12" />
      <col class="w-2/12" />
    </colgroup>

    <thead>
      <tr class="bg-gray-50 border-b">
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Journal
        </th>
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          ISSN
        </th>
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Created
        </th>
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Updated
        </th>
      </tr>
    </thead>

    <tbody class="divide-y">
      {#each journals as journal}
        <tr class="hover:bg-gray-50">

          <!-- 2 ภาษา -->
          <td class="px-6 py-4">
            <a
              href={`/journals/${journal.issn}`}
              class="font-semibold text-sm text-gray-900 hover:underline block"
            >
              <div>{journal.name_en}</div>
              <div class="text-xs text-gray-500 mt-1">
                {journal.name_th}
              </div>
            </a>
          </td>

          <td class="px-6 py-4 text-sm text-gray-700">
            {journal.issn}
          </td>

          <td class="px-6 py-4 text-sm text-gray-700">
            {journal.created_at}
          </td>

          <td class="px-6 py-4 text-sm text-gray-700">
            {journal.updated_at}
          </td>

        </tr>
      {/each}

      {#if journals.length === 0}
        <tr>
          <td colspan="4" class="px-6 py-10 text-center text-gray-500">
            No journals found.
          </td>
        </tr>
      {/if}

    </tbody>
  </table>
</div>
