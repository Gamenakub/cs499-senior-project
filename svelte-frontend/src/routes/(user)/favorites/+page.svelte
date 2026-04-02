<script lang="ts">
  import Breadcrumb from '$lib/components/Breadcrumb.svelte';
  import { goto } from '$app/navigation';

  export let data;

  const { articles } = data;

  function joinLang(obj: { en?: string; th?: string }) {
    if (obj?.en && obj?.th) return `${obj.en} ${obj.th}`;
    return obj?.en || obj?.th || '';
  }
</script>

<!-- Header -->
<main class="flex-1 overflow-y-auto p-6 bg-slate-50 h-screen">
<div class="mb-6">
  <div class="text-2xl font-semibold text-gray-900">
    My Favorite Articles
  </div>
</div>

<!-- Table -->
<div class="bg-white border rounded-lg overflow-hidden">
  <table class="w-full text-left table-fixed">

    <colgroup>
      <col class="w-4/12" />
      <col class="w-2/12" />
      <col class="w-3/12" />
      <col class="w-3/12" />

    </colgroup>

    <thead>
      <tr class="bg-gray-50 border-b">
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Title
        </th>
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Journal / Issue
        </th>
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Authors
        </th>
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Keywords
        </th>
      </tr>
    </thead>

    <tbody class="divide-y">
      {#each articles as article}
        <tr class="hover:bg-gray-50">

          <!-- Title -->
          <td class="px-6 py-4 align-top">
            <div
              class="font-semibold text-sm text-gray-900 hover:underline cursor-pointer"
              role="button"
              tabindex="0"
              on:click={() =>
                goto(
                  `/favorites/${article.article_id}`
                )
              }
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

          <!-- Journal / Issue -->
          <td class="px-6 py-4 align-top text-sm text-gray-700">
            <div class="font-medium">
              {joinLang(article.journal?.name)}
            </div>
            <div class="text-xs text-gray-500">
              {joinLang(article.issue?.name)}
            </div>
          </td>

          <!-- Authors -->
          <td class="px-6 py-4 align-top">
            {#if article.authors?.length}
              <div class="flex flex-wrap gap-2">
                {#each [...article.authors].sort((a,b)=>a.order-b.order) as author}
                  <span class="text-xs px-3 py-1 bg-gray-100 rounded-full">
                    {author.name?.en}
                  </span>
                {/each}
              </div>
            {:else}
              <span class="text-xs text-gray-400">-</span>
            {/if}
          </td>

          <!-- Keywords -->
          <td class="px-6 py-4 align-top">
            {#if article.keywords?.length}
              <div class="flex flex-wrap gap-2">
                {#each article.keywords as keyword}
                  <span class="text-xs px-3 py-1 bg-gray-100 rounded-full">
                    {keyword}
                  </span>
                {/each}
              </div>
            {:else}
              <span class="text-xs text-gray-400">-</span>
            {/if}
          </td>

        </tr>
      {/each}

      {#if articles.length === 0}
        <tr>
          <td colspan="5" class="px-6 py-10 text-center text-gray-500">
            No favorite articles.
          </td>
        </tr>
      {/if}

    </tbody>
  </table>
</div>
</main>