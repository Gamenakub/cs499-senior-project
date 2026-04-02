<script lang="ts">
	let { data } = $props();

	const articles = data.articles ?? [];
	const page = data.page ?? 1;
	const totalPages = data.totalPages ?? 1;
	const query = data.query ?? '';
	const sessionId = data.sessionId;
	const suggested = data.suggested;
	const currentYear = new Date().getFullYear();

	let authors = data.authors ?? [];
	let journals = data.journals ?? [];
	let selectedJournal = data.journalId ?? '';
	let selectedIssue = data.issueId ?? '';
	let yearFrom = data.yearFrom ?? '';
	let yearTo = data.yearTo ?? '';

	let issues: any[] = [];

	// load issues
	$effect(() => {
        if (!selectedJournal) {
            issues = [];
            return;
        }

        fetch(`/api/journals/${selectedJournal}`)
            .then((res) => res.json())
            .then((json) => {
                issues = Array.isArray(json)
                    ? json
                    : json?.issues ?? [];
            })
            .catch(() => {
                issues = [];
            });
    });

	const hasFilters =
		query ||
		authors.length ||
		yearFrom ||
		yearTo ||
		selectedJournal ||
		selectedIssue;

	function getJournalName() {
		const j = journals.find((j) => j.id === selectedJournal);
		return j?.name?.en || j?.name?.th || '-';
	}

	function getIssueName() {
		const i = issues.find((i) => i.id === selectedIssue);
		return i?.name?.en || i?.name?.th || '-';
	}
</script>

<div class="flex h-screen">

<!-- SIDEBAR (READ ONLY) -->
<aside class="w-96 bg-white border-r border-slate-200 flex flex-col">

	<div class="flex flex-col flex-1">

		<div class="flex-1 overflow-y-auto p-8 space-y-6">

			<h2 class="text-xl font-semibold mb-4">Search Summary</h2>

<div class="text-sm text-gray-700 space-y-2">

	{#if query}
		<div><span class="font-medium">Query:</span> {query}</div>
	{/if}

	{#if authors.length}
		<div>
			<span class="font-medium">Authors:</span>
			{authors.join(', ')}
		</div>
	{/if}

	{#if yearFrom || yearTo}
		<div>
			<span class="font-medium">Year:</span>
			{#if yearFrom && yearTo}
				{yearFrom} – {yearTo}
			{:else if yearFrom}
				≥ {yearFrom}
			{:else}
				≤ {yearTo}
			{/if}
		</div>
	{/if}

	{#if selectedJournal}
		<div>
			<span class="font-medium">Journal:</span> {getJournalName()}
		</div>
	{/if}

	{#if selectedIssue}
		<div>
			<span class="font-medium">Issue:</span> {getIssueName()}
		</div>
	{/if}

</div>

		</div>

	</div>

</aside>


<!-- RESULTS -->
<main class="flex-1 overflow-y-auto p-12 bg-slate-50">

	{#if !hasFilters}
		<div class="h-full flex items-center justify-center">
			<div class="text-center">
				<h2 class="text-2xl font-semibold text-gray-800 mb-2">
					No search data
				</h2>
			</div>
		</div>

	{:else if articles.length === 0}

		<div class="h-full flex items-center justify-center">
			<div class="text-center">
				<h2 class="text-2xl font-semibold text-gray-800 mb-2">
					No results found
				</h2>
			</div>
		</div>

	{:else}

		<header class="mb-10 space-y-4">
			<h1 class="text-3xl font-bold">
				Search Results (Session #{sessionId})
			</h1>

			{#if suggested && (suggested.broader?.length || suggested.narrower?.length)}
				<div>
					<h3 class="font-semibold uppercase text-sm text-slate-600 mb-3">
						Suggested Topics
					</h3>

					<div class="space-y-3">

						{#if suggested.broader?.length}
							<div class="flex flex-wrap gap-2">
								{#each suggested.broader as topic}
									<span class="text-xs px-3 py-1 rounded-full bg-gray-100">
										{topic}
									</span>
								{/each}
							</div>
						{/if}

						{#if suggested.narrower?.length}
							<div class="flex flex-wrap gap-2">
								{#each suggested.narrower as topic}
									<span class="text-xs px-3 py-1 rounded-full bg-gray-100">
										{topic}
									</span>
								{/each}
							</div>
						{/if}

					</div>
				</div>
			{/if}
		</header>

		<div class="space-y-8">
			{#each articles as article}
				<a href={`/articles/${article.id}`} target="_blank" class="block">
					<article class="bg-white border rounded-2xl p-8 hover:shadow-md space-y-4">

						<h2 class="text-lg font-semibold">
							{article.title.en || article.title.th}
						</h2>

						<div class="flex flex-wrap gap-2">
							{#each article.authors.sort((a,b)=>a.order-b.order) as author}
								<span class="text-xs px-3 py-1 bg-gray-100 rounded">
									{author.name.en || author.name.th}
								</span>
							{/each}
						</div>

						<div class="flex flex-wrap gap-2">
							{#each article.keywords as keyword}
								<span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded">
									{keyword}
								</span>
							{/each}
						</div>

						<p class="text-sm text-gray-600 line-clamp-3">
							{article.abstract.en || article.abstract.th}
						</p>

					</article>
				</a>
			{/each}
		</div>

		<!-- PAGINATION (GET) -->
		{#if totalPages > 1}
			<div class="flex justify-between mt-10">

                <a
                    href={`?page=${Math.max(1, page - 1)}`}
                    data-sveltekit-reload
                    class="px-4 py-2 border rounded {page <= 1 ? 'pointer-events-none opacity-50' : ''}"
                >
                    Previous
                </a>

				<div class="text-sm text-gray-500">
					Page {page} / {totalPages}
				</div>

				<a
                    href={`?page=${Math.min(totalPages, page + 1)}`}
                    data-sveltekit-reload
                    class="px-4 py-2 border rounded {page >= totalPages ? 'pointer-events-none opacity-50' : ''}"
                >
                    Next
                </a>

			</div>
		{/if}

	{/if}

</main>

</div>