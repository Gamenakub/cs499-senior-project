<script lang="ts">

  const { data } = $props()

  const { article } = data

</script>


<nav class="text-sm text-gray-500 mb-6">

  <a href="/search" class="hover:underline">
    Search
  </a>

  <span class="mx-2">/</span>

  <span class="text-gray-700">
    Article
  </span>

</nav>


<header class="mb-8">

  <h1 class="text-2xl font-bold text-gray-900">
    {article.title}
  </h1>

  <div class="mt-3 text-sm text-gray-600">

    {article.authors.join(', ')}

  </div>

  <div class="mt-1 text-sm text-gray-500">

    {article.journal} • {article.year}

  </div>

</header>



<div class="bg-white border rounded-xl p-8 space-y-6">

  <!-- DOI -->

  {#if article.doi}

  <div>

    <div class="text-xs uppercase text-gray-500 mb-1">
      DOI
    </div>

    <div class="text-sm">
      {article.doi}
    </div>

  </div>

  {/if}



  <!-- Keywords -->

  {#if article.keywords?.length}

  <div>

    <div class="text-xs uppercase text-gray-500 mb-2">
      Keywords
    </div>

    <div class="flex flex-wrap gap-2">

      {#each article.keywords as keyword}

        <span class="px-3 py-1 text-xs rounded-full bg-gray-100">

          {keyword}

        </span>

      {/each}

    </div>

  </div>

  {/if}



  <!-- Abstract -->

  <div>

    <div class="text-xs uppercase text-gray-500 mb-2">
      Abstract
    </div>

    <p class="text-sm text-gray-700 leading-relaxed">

      {article.abstract}

    </p>

  </div>



  <!-- Article link -->

  {#if article.url}

  <div>

    <a
      href={article.url}
      target="_blank"
      class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg text-sm"
    >
      View Full Article
    </a>

  </div>

  {/if}

</div>