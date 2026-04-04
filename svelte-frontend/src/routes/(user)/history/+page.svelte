<script lang="ts">
  import { goto } from '$app/navigation';
  import { navigating } from '$app/stores';

  export let data;

  const { histories, meta, journalMap } = data;

  function formatDate(date: string) {
    return new Date(date).toLocaleString();
  }

  function joinLang(obj) {
    return obj?.en || obj?.th || '';
  }

  function formatHistory(h) {
    const p = h.payload;
    let parts: string[] = [];

    if (p?.query) {
      parts.push(`Query: ${p.query}`);
    }

    if (p?.journal_id && journalMap[p.journal_id]) {
      const journal = journalMap[p.journal_id];
      parts.push(`Journal: ${joinLang(journal.name)}`);

      if (p.issue_id) {
        const issue = journal.issues?.find(i => i.id === p.issue_id);
        if (issue) {
          parts.push(`Issue: ${joinLang(issue.name)}`);
        }
      }
    }

    if (p?.year_from || p?.year_to) {
      parts.push(`Year: ${p.year_from || '-'}-${p.year_to || '-'}`);
    }

    if (p?.authors?.length) {
      parts.push(`Authors: ${p.authors.join(', ')}`);
    }

    return parts.length ? parts.join(' • ') : 'Empty search';
  }

  $: currentPage = meta?.current_page ?? 1;
  $: lastPage = meta?.last_page ?? 1;

  $: isFirstPage = currentPage <= 1;
  $: isLastPage = currentPage >= lastPage;

  $: visiblePages = (() => {
    const delta = 2;
    const pages = [];

    for (
      let i = Math.max(1, currentPage - delta);
      i <= Math.min(lastPage, currentPage + delta);
      i++
    ) {
      pages.push(i);
    }

    return pages;
  })();

  function goToPage(page: number) {
    if (page < 1 || page > lastPage) return;

    goto(`?page=${page}&pagesize=${meta.per_page}`, {
      keepfocus: true,
      noScroll: true
    });
  }
</script>

<main class="p-6 bg-slate-50 min-h-screen">

  <div class="text-2xl font-semibold mb-6">
    Search History
  </div>

  <!-- Loading -->
  {#if $navigating}
    <div class="text-center py-4 text-gray-400">
      Loading...
    </div>
  {/if}

  <div class="bg-white border rounded-lg divide-y">

    {#each histories as h}
      <div
        class="p-4 hover:bg-gray-50 cursor-pointer"
        on:click={() => goto(`/history/${h.id}`)}
      >
        <div class="text-sm text-gray-900 font-medium">
          {formatHistory(h)}
        </div>

        <div class="text-xs text-gray-400 mt-1">
          {formatDate(h.created_at)}
        </div>
      </div>
    {/each}

    {#if histories.length === 0}
      <div class="p-6 text-center text-gray-500">
        No search history.
      </div>
    {/if}

  </div>

  <!-- Pagination -->
  {#if meta}
    <div class="flex justify-center mt-6 gap-2 flex-wrap">

      <!-- Prev -->
      <button
        on:click={() => goToPage(currentPage - 1)}
        disabled={isFirstPage || $navigating}
        class="px-3 py-1 border rounded text-sm disabled:opacity-50"
      >
        Prev
      </button>

      <!-- First -->
      {#if visiblePages[0] > 1}
        <button
          on:click={() => goToPage(1)}
          class="px-3 py-1 border rounded text-sm"
        >
          1
        </button>

        {#if visiblePages[0] > 2}
          <span class="px-2 text-gray-400">...</span>
        {/if}
      {/if}

      <!-- Middle -->
      {#each visiblePages as pageNum}
        <button
          on:click={() => goToPage(pageNum)}
          class="px-3 py-1 border rounded text-sm
          {currentPage === pageNum ? 'bg-black text-white' : ''}"
        >
          {pageNum}
        </button>
      {/each}

      <!-- Last -->
      {#if visiblePages[visiblePages.length - 1] < lastPage}
        {#if visiblePages[visiblePages.length - 1] < lastPage - 1}
          <span class="px-2 text-gray-400">...</span>
        {/if}

        <button
          on:click={() => goToPage(lastPage)}
          class="px-3 py-1 border rounded text-sm"
        >
          {lastPage}
        </button>
      {/if}

      <!-- Next -->
      <button
        on:click={() => goToPage(currentPage + 1)}
        disabled={isLastPage || $navigating}
        class="px-3 py-1 border rounded text-sm disabled:opacity-50"
      >
        Next
      </button>

    </div>
  {/if}

</main>