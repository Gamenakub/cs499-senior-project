<script lang="ts">
  import Breadcrumb from '$lib/components/Breadcrumb.svelte';

  export let data;
  const { journal, issues } = data;
</script>

<!-- Breadcrumb -->
<Breadcrumb
  items={[
    { label: 'Journal Library', href: '/journals' },
    { label: journal.name_en }
  ]}
/>

<!-- Header -->
<div class="mb-6 space-y-1">

  <div class="text-xl font-semibold text-gray-900">
    {journal.name_en}
  </div>

  {#if journal.name_th}
    <div class="text-xl font-semibold text-gray-900">
      {journal.name_th}
    </div>
  {/if}

  <div class="text-sm text-gray-500 mt-2">
    ISSN: {journal.issn}
  </div>

</div>

<!-- Issue Table -->
<div class="bg-white border rounded-lg overflow-hidden">
  <table class="w-full text-left table-fixed">

    <colgroup>
      <col class="w-6/12" />
      <col class="w-3/12" />
      <col class="w-3/12" />
    </colgroup>

    <thead>
      <tr class="bg-gray-50 border-b">
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Issue
        </th>
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Published
        </th>
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Updated
        </th>
      </tr>
    </thead>

    <tbody class="divide-y">
      {#each issues as issue}
        <tr class="hover:bg-gray-50">

          <td class="px-6 py-4">
            <a
              href={`/journals/${journal.issn}/issues/${issue.id}`}
              class="font-semibold text-sm text-gray-900 hover:underline block"
            >
              <div>{issue.issue_en}</div>
              <div class="text-xs text-gray-500 mt-1">
                {issue.issue_th}
              </div>
            </a>
          </td>

          <td class="px-6 py-4 text-sm text-gray-700">
            {issue.published_at}
          </td>

          <td class="px-6 py-4 text-sm text-gray-700">
            {issue.updated_at}
          </td>

        </tr>
      {/each}
    </tbody>

  </table>
</div>
