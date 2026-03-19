<script lang="ts">
  import Breadcrumb from '$lib/components/Breadcrumb.svelte';
  import { toggleArticleStatus } from '$lib/api/articles';

  export let data;

  const { journal, issue, article } = data;

  let currentStatus = article.status;
  let loading = false;

  async function toggleStatus() {
    loading = true;
    const updated = await toggleArticleStatus(article.id);
    if (updated) currentStatus = updated.status;
    loading = false;
  }
</script>

<!-- Breadcrumb -->
<Breadcrumb
  items={[
    { label: 'Journal Library', href: '/journals' },
    { label: journal.name_en, href: `/journals/${journal.issn}` },
    { label: issue.issue_en, href: `/journals/${journal.issn}/issues/${issue.id}` },
    { label: article.title.en || article.title.th || 'Untitled' }
  ]}
/>

<!-- PAGE TITLE (outside card) -->
<div class="mb-6">
  {#if article.title.en}
    <div class="text-xl font-semibold text-gray-900">
      {article.title.en}
    </div>
  {/if}
  {#if article.title.th}
    <div class="text-xl font-semibold text-gray-900 mt-1">
      {article.title.th}
    </div>
  {/if}
</div>

<!-- Card -->
<div class="bg-white border border-gray-300 rounded-lg overflow-hidden">
  <div class="p-6 space-y-6 text-sm">

    <!-- Title Field -->
    <div class="grid grid-cols-[180px_1fr] gap-y-2">
      <div class="text-gray-500">Title</div>
      <div>
        {#if article.title.en}
          <div>{article.title.en}</div>
        {/if}
        {#if article.title.th}
          <div>{article.title.th}</div>
        {/if}
      </div>
    </div>

    <!-- Authors -->
    {#if article.authors?.length}
      <div class="grid grid-cols-[180px_1fr] gap-y-2">
        <div class="text-gray-500">Authors</div>
        <div class="flex flex-wrap gap-2">
          {#each article.authors.sort((a,b)=>a.order-b.order) as author}
            <span
              class="inline-block text-xs font-medium px-3 py-1 rounded-full bg-gray-100 text-gray-700"
            >
              {author.name.en}
              {#if author.name.th}
                {' / '}{author.name.th}
              {/if}
            </span>
          {/each}
        </div>
      </div>
    {/if}

    <!-- Abstract -->
    {#if article.abstract?.en || article.abstract?.th}
        <div class="grid grid-cols-[180px_1fr] gap-y-2">
            <div class="text-gray-500">Abstract</div>

            <div class="bg-gray-50 border border-gray-200 rounded-md p-4 space-y-4 whitespace-pre-line">

            {#if article.abstract.en}
                <div>{article.abstract.en}</div>
            {/if}

            {#if article.abstract.th}
                <div>{article.abstract.th}</div>
            {/if}

            </div>
        </div>
    {/if}

    <!-- Keywords -->
    {#if article.keywords?.length}
      <div class="grid grid-cols-[180px_1fr] gap-y-2">
        <div class="text-gray-500">Keywords</div>
        <div class="flex flex-wrap gap-2">
          {#each article.keywords as keyword}
            <span
              class="inline-block text-xs font-medium px-3 py-1 rounded-full bg-gray-100 text-gray-700"
            >
              {keyword}
            </span>
          {/each}
        </div>
      </div>
    {/if}

    <!-- DOI -->
    {#if article.doi}
      <div class="grid grid-cols-[180px_1fr] gap-y-2">
        <div class="text-gray-500">DOI</div>
        <div>{article.doi}</div>
      </div>
    {/if}

    <!-- Article URL -->
    {#if article.article_url}
      <div class="grid grid-cols-[180px_1fr] gap-y-2">
        <div class="text-gray-500">Article URL</div>
        <div>
          <a
            href={article.article_url}
            target="_blank"
            class="text-blue-600 underline break-all"
          >
            {article.article_url}
          </a>
        </div>
      </div>
    {/if}

    <!-- Journal -->
    <div class="grid grid-cols-[180px_1fr] gap-y-2">
      <div class="text-gray-500">Journal</div>
      <div>
        <div>{journal.name_en}</div>
        {#if journal.name_th}
          <div>{journal.name_th}</div>
        {/if}
        <div class="text-gray-500 text-xs mt-1">
          ISSN: {journal.issn}
        </div>
      </div>
    </div>

    <!-- Issue -->
    <div class="grid grid-cols-[180px_1fr] gap-y-2">
      <div class="text-gray-500">Issue</div>
      <div>
        <div>{issue.issue_en}</div>
        {#if issue.issue_th}
          <div>{issue.issue_th}</div>
        {/if}
        {#if issue.published_at}
          <div class="text-gray-500 text-xs mt-1">
            Published: {issue.published_at}
          </div>
        {/if}
      </div>
    </div>

    <!-- Status -->
    <div class="grid grid-cols-[180px_1fr] gap-y-2">
      <div class="text-gray-500">Status</div>
      <div class="flex items-center gap-3">

        <button
          on:click={toggleStatus}
          disabled={loading}
          class={`relative inline-flex h-6 w-11 items-center rounded-full transition ${
            currentStatus === 'included'
              ? 'bg-green-500'
              : 'bg-gray-400'
          }`}
        >
          <span
            class={`inline-block h-4 w-4 transform rounded-full bg-white transition ${
              currentStatus === 'included'
                ? 'translate-x-6'
                : 'translate-x-1'
            }`}
          />
        </button>

        <span
          class={`inline-block text-xs font-medium px-3 py-1 rounded-full ${
            currentStatus === 'included'
              ? 'bg-green-100 text-green-700'
              : 'bg-red-100 text-red-700'
          }`}
        >
          {currentStatus === 'included' ? 'Included' : 'Excluded'}
        </span>

      </div>
    </div>

  </div>
</div>
