<script lang="ts">
  import Breadcrumb from '$lib/components/Breadcrumb.svelte';
  import { goto } from '$app/navigation';
  export let data;

  const { journal, name, articles, id } = data;

  function joinLang(obj: { en?: string; th?: string }) {
    if (obj?.en && obj?.th) return `${obj.en} ${obj.th}`;
    return obj?.en || obj?.th || '';
  }
</script>

<!-- Breadcrumb -->
<Breadcrumb
  items={[
    { label: 'Journal Library', href: '/journals' },
    { label: journal.name.en ?? journal.name.th, href: `/journals/${journal.id}` },
    { label: name.en ?? name.th}
  ]}
/>

<!-- Header -->
<div class="mb-6 space-y-1">

  <!-- Issue Title -->
  <div class="text-xl font-semibold text-gray-900">
    {name.en ?? name.th }
  </div>
    <div class="text-xl font-semibold text-gray-900">
      {name.en ? name.th : ''}
    </div>

</div>

<!-- Articles Table -->
<div class="bg-white border rounded-lg overflow-hidden">
  <table class="w-full text-left table-fixed">

    <colgroup>
      <col class="w-4/12" />
      <col class="w-3/12" />
      <col class="w-3/12" />
      <col class="w-2/12" />
    </colgroup>

    <thead>
      <tr class="bg-gray-50 border-b">
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Title
        </th>
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Authors
        </th>
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Keywords
        </th>
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Status
        </th>
      </tr>
    </thead>

    <tbody class="divide-y">
      {#each articles as article}
        <tr class="hover:bg-gray-50">

          <!-- Title -->
          <td class="px-6 py-4 align-top text-left">
            <div
              role="button"
              tabindex="0"
              class="font-semibold text-sm text-gray-900 hover:underline cursor-pointer"
              on:click={() =>
                goto(
                  `/journals/${journal.id}/issues/${id}/articles/${article.article_id}`,
                  { noScroll: false }
                )
              }
              on:keydown={(e) => {
                if (e.key === 'Enter') {
                  goto(
                    `/journals/${journal.id}/issues/${id}/articles/${article.article_id}`,
                    { noScroll: false }
                  );
                }
              }}
            >
              <div>
                {article.title?.en || article.title?.th}
              </div>

              {#if article.title?.en && article.title?.th}
                <div class="text-xs text-gray-500 mt-1">
                  {article.title.th}
                </div>
              {/if}
            </div>
          </td>

          <!-- Authors -->
          <td class="px-6 py-4 align-top text-left">
            {#if article.authors?.length}
              <div class="flex flex-wrap gap-2">
                {#each [...article.authors].sort((a,b)=>a.order-b.order) as author}
                  <span
                    class="inline-block text-xs font-medium px-3 py-1 rounded-full bg-gray-100 text-gray-700"
                  >
                    {author.name?.en}
                    {#if author.name?.th}
                      {' / '}{author.name.th}
                    {/if}
                  </span>
                {/each}
              </div>
            {:else}
              <span class="text-xs text-gray-400">-</span>
            {/if}
          </td>

          <!-- Keywords -->
          <td class="px-6 py-4 align-top text-left">
            {#if article.keywords?.length}
              <div class="flex flex-wrap gap-2">
                {#each article.keywords as keyword}
                  <span
                    class="inline-block text-xs font-medium px-3 py-1 rounded-full bg-gray-100 text-gray-700">
                    {keyword}
                  </span>
                {/each}
              </div>
            {:else}
              <span class="text-xs text-gray-400">-</span>
            {/if}
          </td>

          <!-- Status -->
          <td class="px-6 py-4">
            <span
              class={`inline-block text-xs font-medium px-3 py-1 rounded-full ${
                article.status === 'include'
                  ? 'bg-green-100 text-green-700'
                  : 'bg-red-100 text-red-700'
              }`}
            >
              {article.status === 'include'
                ? 'include'
                : 'exclude'}
            </span>
          </td>

        </tr>
      {/each}

      {#if articles.length === 0}
        <tr>
          <td colspan="4" class="px-6 py-10 text-center text-gray-500">
            No articles found.
          </td>
        </tr>
      {/if}

    </tbody>

  </table>
</div>