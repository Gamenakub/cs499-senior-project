<script lang="ts">
  import Breadcrumb from '$lib/components/Breadcrumb.svelte';
  import { goto } from '$app/navigation';
  export let data;

  const { name, issues, id } = data;
</script>

<!-- Breadcrumb -->
<Breadcrumb
  items={[
    { label: 'Journal Library', href: '/journals' },
    { label: name.en ?? name.th }
  ]}
/>

<!-- Header -->
<div class="mb-6 space-y-1">

  <div class="text-xl font-semibold text-gray-900">
    {name.en ?? name.th}
  </div>
    <div class="text-xl font-semibold text-gray-900">
      {name.en ? name.th : ''}
    </div>

</div>

<!-- Issues Table -->
<div class="bg-white border rounded-lg overflow-hidden">
  <table class="w-full text-left table-fixed">

    <colgroup>
      <col class="w-10/12" />
      <col class="w-2/12" />
    </colgroup>

    <thead>
      <tr class="bg-gray-50 border-b">
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Issues
        </th>
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Articles #
        </th>
      </tr>
    </thead>

    <tbody class="divide-y">
      {#each issues as issue}
        <tr class="hover:bg-gray-50">

          <td class="px-6 py-4">
            <div
              role="button"
              tabindex="0"
              class="font-semibold text-sm text-gray-900 hover:underline cursor-pointer"
              on:click={() =>
                goto(`/journals/${id}/issues/${issue.id}`, { noScroll: false })
              }
              on:keydown={(e) => {
                if (e.key === 'Enter') {
                  goto(`/journals/${id}/issues/${issue.id}`, { noScroll: false });
                }
              }}
            >
              <div>{issue.name.en ?? issue.name.th}</div>
              <div class="text-xs text-gray-500 mt-1">
                {issue.name.en ? issue.name.th : ''}
              </div>
            </div>
          </td>

          <td class="px-6 py-4 text-sm text-gray-700">
            {issue.articles_count}
          </td>

        </tr>
      {/each}
    </tbody>

  </table>
</div>