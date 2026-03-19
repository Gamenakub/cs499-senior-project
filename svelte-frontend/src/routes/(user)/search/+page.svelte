<script lang="ts">

  const { data } = $props()

  const { articles, suggested } = data

</script>


<header class="mb-10">

  <h1 class="text-3xl font-bold mb-2">
    Showing results by Relevance
  </h1>

  <p class="text-slate-500">
    Found {articles.length} articles matching your criteria
  </p>

</header>


<!-- Suggested Topics -->

<section class="bg-white border rounded-2xl p-8 space-y-6 mb-10">

  <h3 class="font-semibold uppercase text-sm tracking-wider text-slate-600">
    Suggested Topics
  </h3>


  <div class="space-y-4">


    <!-- Broader -->

    <div class="grid grid-cols-[180px_1fr] gap-4">

      <div class="text-sm text-slate-500">
        Broader Topics:
      </div>

      <div class="flex flex-wrap gap-2">

        {#each suggested.broader as topic}

          <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs border">
            {topic}
          </span>

        {/each}

      </div>

    </div>



    <!-- Narrower -->

    <div class="grid grid-cols-[180px_1fr] gap-4">

      <div class="text-sm text-slate-500">
        Narrower Topics:
      </div>

      <div class="flex flex-wrap gap-2">

        {#each suggested.narrower as topic}

          <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-xs border">
            {topic}
          </span>

        {/each}

      </div>

    </div>



    <!-- Related -->

    <div class="grid grid-cols-[180px_1fr] gap-4">

      <div class="text-sm text-slate-500">
        Related Topics:
      </div>

      <div class="flex flex-wrap gap-2">

        {#each suggested.related as topic}

          <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs border">
            {topic}
          </span>

        {/each}

      </div>

    </div>

  </div>

</section>



<!-- Article Results -->

<div class="space-y-8">

  {#each articles as article}

    <article class="bg-white border rounded-2xl p-8 hover:shadow-md transition">

      <h2 class="text-xl font-bold mb-3 hover:text-blue-600 transition">
        {article.title}
      </h2>

      <div class="flex gap-2 text-sm text-slate-500 mb-4">

        <span class="font-medium">
          {article.author}
        </span>

        <span>•</span>

        <span class="italic">
          {article.journal}
        </span>

        <span>•</span>

        <span>
          {article.year}
        </span>

      </div>

      <p class="text-sm text-slate-600 leading-relaxed">
        {article.abstract}
      </p>

    </article>

  {/each}

</div>