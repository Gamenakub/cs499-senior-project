<script lang="ts">
  let { data } = $props();
  const { journals, stats } = data;
  import { goto } from '$app/navigation';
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
      <col class="w-1" />
    </colgroup>

    <thead>
      <tr class="bg-gray-50 border-b">
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Journal
        </th>
      </tr>
    </thead>

    <tbody class="divide-y">
      {#each journals as journal}
        <tr class="hover:bg-gray-50">

          <td class="px-6 py-4">
            <div
              role="button"
              tabindex="0"
              on:click={() => goto(`/journals/${journal.id}`, { noScroll: false })}
              class="font-semibold text-sm text-gray-900 hover:underline cursor-pointer"
            >
              <div>{journal.name.en ?? journal.name.th}</div>
              <div class="text-xs text-gray-500 mt-1">
                {journal.name.en ? journal.name.th : ''}
              </div>
            </div>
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
