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

    if (p.query) {
      parts.push(`Query: ${p.query}`);
    }

    if (p.journal_id && journalMap[p.journal_id]) {
      const journal = journalMap[p.journal_id];
      parts.push(`Journal: ${joinLang(journal.name)}`);

      if (p.issue_id) {
        const issue = journal.issues?.find(i => i.id === p.issue_id);
        if (issue) {
          parts.push(`Issue: ${joinLang(issue.name)}`);
        }
      }
    }

    if (p.year_from || p.year_to) {
      parts.push(`Year: ${p.year_from || '-'}-${p.year_to || '-'}`);
    }

    if (p.authors?.length) {
      parts.push(`Authors: ${p.authors.join(', ')}`);
    }

    return parts.length ? parts.join(' • ') : 'Empty search';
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
<a
  href={`?page=${Math.max(1, meta.current_page - 1)}&pagesize=${meta.per_page}`}
  data-sveltekit-reload
  class="px-3 py-1 border rounded text-sm
  {meta.current_page === 1 ? 'pointer-events-none opacity-50' : ''}"
>
  Prev
</a>

<!-- Pages -->
{#each Array(meta.last_page) as _, i}
  {@const pageNum = i + 1}
  <a
    href={`?page=${pageNum}&pagesize=${meta.per_page}`}
    data-sveltekit-reload
    class="px-3 py-1 border rounded text-sm
    {meta.current_page === pageNum ? 'bg-black text-white' : ''}"
  >
    {pageNum}
  </a>
{/each}

<!-- Next -->
<a
  href={`?page=${Math.min(meta.last_page, meta.current_page + 1)}&pagesize=${meta.per_page}`}
  data-sveltekit-reload
  class="px-3 py-1 border rounded text-sm
  {meta.current_page === meta.last_page ? 'pointer-events-none opacity-50' : ''}"
>
  Next
</a>

    </div>
  {/if}

</main>