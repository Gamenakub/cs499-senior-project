<script lang="ts">
  import Breadcrumb from '$lib/components/Breadcrumb.svelte';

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
      <col class="w-8/12" />
      <col class="w-4/12" />
    </colgroup>

    <thead>
      <tr class="bg-gray-50 border-b">
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Issues
        </th>
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Articles
        </th>
      </tr>
    </thead>

    <tbody class="divide-y">
      {#each issues as issue}
        <tr class="hover:bg-gray-50">

          <td class="px-6 py-4">
            <a
              href={`/journals/${id}/issues/${issue.id}`}
              class="font-semibold text-sm text-gray-900 hover:underline block"
            >
              <div>{issue.name.en ?? issue.name.th}</div>
              <div class="text-xs text-gray-500 mt-1">
                {issue.name.en ? issue.name.th : ''}
              </div>
            </a>
          </td>

          <td class="px-6 py-4 text-sm text-gray-700">
            {issue.articles_count}
          </td>

        </tr>
      {/each}
    </tbody>

  </table>
</div>