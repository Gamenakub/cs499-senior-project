<script lang="ts">
	let { data, form } = $props();

	let authors = $state<string[]>([]);
	let authorInput = $state('');
	let searchQuery = $state('');

	$effect(() => {
		if (form?.query) {
			searchQuery = form.query;
		}
	});

	const articles = $derived(form?.articles ?? data.articles ?? []);
	const suggested = $derived(form?.suggested ?? data.suggested);
	const page = $derived(form?.page ?? data.page ?? 1);
	const totalPages = $derived(form?.totalPages ?? data.totalPages ?? 1);
	const query = $derived(form?.query ?? data.query ?? '');
	const sessionId = $derived(form?.sessionId ?? data.sessionId);
</script>

<div class="flex h-screen">

	<!-- SIDEBAR -->
	<aside class="w-96 bg-white border-r border-slate-200 flex flex-col">

      <form method="POST" class="flex flex-col flex-1">

			<div class="flex-1 overflow-y-auto p-8 space-y-6">

				<h2 class="text-xl font-semibold">Advanced Search</h2>

				<!-- SEARCH -->
				<div>
					<label class="block text-xs font-semibold uppercase text-slate-500 mb-2">
						Search
					</label>

					<input
						name="query"
						class="w-full px-3 py-2 border rounded-lg text-sm"
						placeholder="Search keywords..."
						bind:value={searchQuery}
					/>
				</div>

				<!-- AUTHORS -->
				<div>
					<label class="block text-xs font-semibold uppercase text-slate-500 mb-2">
						Author
					</label>

					{#if authors.length}
						<div class="flex flex-wrap gap-2 mb-2">
							{#each authors as author}
								<span class="px-3 py-1 rounded-full bg-slate-100 text-xs border flex gap-1">
									{author}
									<button type="button" on:click={() => authors = authors.filter(a => a !== author)}>
										×
									</button>
								</span>
							{/each}
						</div>
					{/if}

					<input
						type="text"
						class="w-full px-3 py-2 border rounded-lg text-sm"
						placeholder="Press enter to add author"
						bind:value={authorInput}
						on:keydown={(e) =>
							e.key === 'Enter' && (e.preventDefault(), authors = [...authors, authorInput.trim()], authorInput = '')
						}
					/>
				</div>

				<!-- YEAR -->
				<div>
					<label class="block text-xs font-semibold uppercase text-slate-500 mb-2">
						Year Range
					</label>

					<div class="grid grid-cols-2 gap-2">
						<select class="border px-3 py-2 rounded-lg text-sm">
							<option>From</option>
						</select>

						<select class="border px-3 py-2 rounded-lg text-sm">
							<option>To</option>
						</select>
					</div>
				</div>

				<!-- JOURNAL -->
				<div>
					<label class="block text-xs font-semibold uppercase text-slate-500 mb-2">
						Journal
					</label>

					<select class="w-full border px-3 py-2 rounded-lg text-sm">
						<option>All Journals</option>
					</select>
				</div>

				<!-- ISSUE -->
				<div>
					<label class="block text-xs font-semibold uppercase text-slate-500 mb-2">
						Issue
					</label>

					<select class="w-full border px-3 py-2 rounded-lg text-sm">
						<option>All Issues</option>
					</select>
				</div>

			</div>

			<div class="p-6 border-t">
				<button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold">
					Search Articles
				</button>
			</div>

		</form>

	</aside>


	<!-- RESULTS -->
	<main class="flex-1 overflow-y-auto p-12 bg-slate-50">

		<header class="mb-10">
			<h1 class="text-3xl font-bold mb-2">
				Showing results by Relevance
			</h1>

			<p class="text-slate-500">
				Found {articles.length} articles matching your criteria
			</p>
		</header>

		<!-- Suggested Topics -->
		<section class="bg-white border rounded-2xl p-8 mb-10">
			<h3 class="font-semibold uppercase text-sm text-slate-600 mb-4">
				Suggested Topics
			</h3>

			<div class="space-y-4">
				<div class="grid grid-cols-[180px_1fr] gap-4">
					<div class="text-sm text-slate-500">Broader Topics:</div>
					<div class="flex flex-wrap gap-2">
						{#each suggested.broader as topic}
							<span class="px-3 py-1 bg-slate-100 text-xs rounded-full border">
								{topic}
							</span>
						{/each}
					</div>
				</div>

				<div class="grid grid-cols-[180px_1fr] gap-4">
					<div class="text-sm text-slate-500">Narrower Topics:</div>
					<div class="flex flex-wrap gap-2">
						{#each suggested.narrower as topic}
							<span class="px-3 py-1 bg-blue-50 text-blue-600 text-xs rounded-full border">
								{topic}
							</span>
						{/each}
					</div>
				</div>
			</div>
		</section>

		<!-- Articles -->
		<div class="space-y-8">
			{#each articles as article}
				<article class="bg-white border rounded-2xl p-8 hover:shadow-md transition space-y-4">

					<!-- TITLE -->
					<div>
						<h2 class="text-lg font-semibold text-gray-900 hover:text-blue-600">
							{article.title.en || article.title.th}
						</h2>

						{#if article.title.en && article.title.th}
							<div class="text-sm text-gray-500 mt-1">
								{article.title.th}
							</div>
						{/if}
					</div>

					<!-- AUTHORS -->
					<div class="flex flex-wrap gap-2">
            {#each article.authors.sort((a,b)=>a.order-b.order) as author}
              <span class="text-xs px-3 py-1 rounded-full bg-gray-100 text-gray-700 font-medium">
                {#if author.name.en && author.name.th}
                  {author.name.en} | {author.name.th}
                {:else}
                  {author.name.en || author.name.th}
                {/if}
              </span>
            {/each}
					</div>

					<!-- KEYWORDS -->
					<div class="flex flex-wrap gap-2">
						{#each article.keywords as keyword}
							<span class="text-xs px-3 py-1 rounded-full bg-blue-50 text-blue-600 font-medium">
								{keyword}
							</span>
						{/each}
					</div>

					<!-- ABSTRACT -->
					<p class="text-sm text-gray-600 leading-relaxed line-clamp-3">
						{article.abstract.en || article.abstract.th}
					</p>

				</article>
			{/each}
		</div>

		<!-- Pagination -->
		{#if totalPages > 1}
			<div class="flex justify-between mt-10">

        <form method="POST">
          <input type="hidden" name="query" value={query} />
          <input type="hidden" name="page" value={page - 1} />
          <input type="hidden" name="sessionId" value={sessionId} />
          <input type="hidden" name="previousQuery" value={query} /> <!-- ✅ ตรงนี้ -->

          <button class="px-4 py-2 border rounded-lg" disabled={page <= 1}>
            Previous
          </button>
        </form>

				<div class="text-sm text-slate-500">
					Page {page} / {totalPages}
				</div>

      <form method="POST">
        <input type="hidden" name="query" value={query} />
        <input type="hidden" name="page" value={page + 1} />
        <input type="hidden" name="sessionId" value={sessionId} />
        <input type="hidden" name="previousQuery" value={query} /> <!-- ✅ ตรงนี้ -->

        <button class="px-4 py-2 border rounded-lg" disabled={page >= totalPages}>
          Next
        </button>
      </form>

			</div>
		{/if}

	</main>

</div>