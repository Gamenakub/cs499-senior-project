<script lang="ts">
  import { goto } from '$app/navigation';
  import { navigating } from '$app/stores';

  const { data } = $props();
  const { histories, meta } = data;

  function formatDateTime(date: string) {
    return new Date(date).toLocaleString('en-GB', {
      timeZone: 'Asia/Bangkok',
      day: '2-digit',
      month: 'short',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    });
  }

  // ✅ Svelte 5 fix
  const isNavigating = $derived($navigating);

  const currentPage = $derived(meta?.current_page ?? 1);
  const lastPage = $derived(meta?.last_page ?? 1);

  const isFirstPage = $derived(currentPage <= 1);
  const isLastPage = $derived(currentPage >= lastPage);

  function goToPage(page: number) {
    if (page < 1 || page > lastPage) return;

    const pageSize = meta?.per_page ?? 10;

    goto(`?page=${page}&pagesize=${pageSize}`, {
      keepfocus: true,
      noScroll: true
    });
  }
</script>

<main class="flex-1 overflow-y-auto p-6 bg-slate-50 h-screen">

  <!-- HEADER -->
  <header>
    <div class="mb-6">
      <div class="text-2xl font-semibold text-gray-900">
        Search History
      </div>
    </div>
  </header>

  <!-- EMPTY -->
  {#if histories.length === 0}
    <div class="h-full flex items-center justify-center">
      <div class="text-center">
        <h2 class="text-2xl font-semibold text-gray-800 mb-2">
          No search history
        </h2>
        <p class="text-gray-500 text-sm">
          Your search history will appear here
        </p>
      </div>
    </div>

  {:else}

    <div class="space-y-6">

      {#each histories as h}
        <a
          href={`/history/${h.id}`}
          class="block"
          on:click|preventDefault={() => goto(`/history/${h.id}`)}
        >
          <article class="bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-md transition space-y-4">

            <!-- DATE -->
            <div class="text-xs text-gray-400">
              {formatDateTime(h.created_at)}
            </div>

            <!-- BADGES ONLY -->
            <div class="flex flex-wrap gap-2">

              {#if h.display.query}
                <span class="text-xs px-3 py-1 rounded-full bg-blue-50 text-blue-700 font-medium">
                  Search: {h.display.query}
                </span>
              {/if}

              {#if h.display.journalName}
                <span class="text-xs px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 font-medium">
                  Journal: {h.display.journalName}
                </span>
              {/if}

              {#if h.display.issueName}
                <span class="text-xs px-3 py-1 rounded-full bg-purple-50 text-purple-700 font-medium">
                  Issue: {h.display.issueName}
                </span>
              {/if}

              {#if h.display.yearFrom || h.display.yearTo}
                <span class="text-xs px-3 py-1 rounded-full bg-gray-100 text-gray-700 font-medium">
                  Year:
                  {#if h.display.yearFrom && h.display.yearTo}
                    {h.display.yearFrom}–{h.display.yearTo}
                  {:else if h.display.yearFrom}
                    {h.display.yearFrom}–Present
                  {:else if h.display.yearTo}
                    Any–{h.display.yearTo}
                  {/if}
                </span>
              {/if}

              {#if h.display.authors?.length}
                {#each h.display.authors as author}
                  <span class="text-xs px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 font-medium">
                    Author: {author}
                  </span>
                {/each}
              {/if}

            </div>

          </article>
        </a>
      {/each}

    </div>

    <!-- PAGINATION -->
    {#if meta}
      <div class="flex justify-between items-center mt-10">

        <button
          on:click={() => goToPage(currentPage - 1)}
          disabled={isFirstPage || isNavigating}
          class="px-4 py-2 border rounded-lg text-sm hover:bg-gray-100 transition disabled:opacity-50"
        >
          Previous
        </button>

        <div class="text-sm text-slate-500">
          Page {currentPage} / {lastPage}
        </div>

        <button
          on:click={() => goToPage(currentPage + 1)}
          disabled={isLastPage || isNavigating}
          class="px-4 py-2 border rounded-lg text-sm hover:bg-gray-100 transition disabled:opacity-50"
        >
          Next
        </button>

      </div>
    {/if}

  {/if}

</main>