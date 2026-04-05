<script lang="ts">
	let { data, form } = $props();

	const articles = $derived(form?.articles ?? data.articles ?? []);
	const page = $derived(form?.page ?? data.page ?? 1);
	const totalPages = $derived(form?.totalPages ?? data.totalPages ?? 1);
	const query = $derived(form?.query ?? data.query ?? '');
	const sessionId = $derived(form?.sessionId ?? data.sessionId);
	const suggested = $derived(form?.suggested ?? data.suggested);
	const previousFilters = $derived(form?.previousFilters ?? data.previousFilters ?? '');
	const currentYear = new Date().getFullYear();

	// ---------- STATE ----------
	let authors = $state<string[]>([]);
	let authorInput = $state('');
	let searchQuery = $state('');
	let journals = $state(data.journals ?? []);
	let issues = $state<any[]>([]);
	let selectedJournal = $state('');
	let selectedIssue = $state('');
	let yearFrom = $state('');
	let yearTo = $state('');

	// ---------- DERIVED ----------
	const hasFilters = $derived(
		!!(
			query ||
			authors.length ||
			yearFrom ||
			yearTo ||
			selectedJournal ||
			selectedIssue
		)
	);

	// ---------- INIT ----------
	$effect(() => {
		const source = form ?? data;

		searchQuery = source?.query ?? '';
		authors = source?.authors ?? [];

		selectedJournal = source?.journalId ?? '';
		selectedIssue = source?.issueId ?? '';

		yearFrom = source?.yearFrom ?? '';
		yearTo = source?.yearTo ?? '';
	});


	$effect(() => {
		if (!selectedJournal) {
			issues = [];
			return;
		}

		fetch(`/api/journals/${selectedJournal}`)
			.then((res) => res.json())
			.then((json) => {
				const list = Array.isArray(json)
					? json
					: json?.issues ?? [];

				issues = list;

				if (!list.find((i) => i.id === selectedIssue)) {
					selectedIssue = '';
				}
			})
			.catch(() => {
				issues = [];
			});
	});
	
	let showAdvanced = $state(false);

	$effect(() => {
		if (hasFilters) {
			showAdvanced = true;
		}
	});
</script>

<div class="flex h-screen">

<aside class="w-96 bg-white border-r border-slate-200 flex flex-col">

	<form method="POST" class="flex flex-col flex-1">

		<input type="hidden" name="sessionId" value={sessionId} />
		<input type="hidden" name="previousFilters" value={previousFilters} />

		<div class="flex-1 overflow-y-auto p-6 space-y-2">

			<!-- 🔍 MAIN SEARCH -->
			<div class="mb-6">
				<div class="mb-6">
					<div class="text-2xl font-semibold text-gray-900">
						Search
					</div>
				</div>
				<input
					name="query"
					class="w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
					placeholder="Search articles, keywords..."
					bind:value={searchQuery}
				/>
			</div>

			<!-- TOGGLE -->
			<button
				type="button"
				class="flex items-center justify-between w-full text-sm font-medium text-slate-700 py-2"
				onclick={() => (showAdvanced = !showAdvanced)}
			>
				<span>Advanced Filters</span>

				<svg
					class="w-4 h-4 text-slate-400 transition-transform duration-200"
					class:rotate-180={showAdvanced}
					fill="none"
					viewBox="0 0 24 24"
					stroke="currentColor"
				>
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
				</svg>
			</button>

			<!-- ⚙️ ADVANCED CONTENT -->
			{#if showAdvanced}
				<div class="space-y-4 border-t pt-6">

					<!-- AUTHOR -->
					<div>
						<label class="block text-xs font-semibold uppercase text-slate-500 mb-2">
							Author
						</label>

						{#if authors.length}
							<div class="flex flex-wrap gap-2 mb-2">
								{#each authors as author}
									<span class="px-3 py-1 rounded-full bg-slate-100 text-xs border flex gap-1">
										{author}
										<button
											type="button"
											onclick={() => (authors = authors.filter(a => a !== author))}
										>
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
							onkeydown={(e) => {
								if (e.key === 'Enter') {
									e.preventDefault();
									if (authorInput.trim()) {
										authors = [...authors, authorInput.trim()];
										authorInput = '';
									}
								}
							}}
						/>

						{#each authors as author}
							<input type="hidden" name="authors" value={author} />
						{/each}

						{#if authorInput.trim()}
							<input type="hidden" name="authors" value={authorInput.trim()} />
						{/if}
					</div>

					<!-- YEAR -->
					<div>
						<label class="block text-xs font-semibold uppercase text-slate-500 mb-2">
							Year Range
						</label>
						<div class="flex gap-2">
							<select name="year_from" class="w-full border px-3 py-2 rounded-lg text-sm" bind:value={yearFrom}>
								<option value="">Any</option>
								{#each Array(50) as _, i}
									{@const y = currentYear - i}
									<option value={y}>{y}</option>
								{/each}
							</select>

							<span class="flex items-center justify-center text-gray-400 text-sm">
								–
							</span>

							<select name="year_to" class="w-full border px-3 py-2 rounded-lg text-sm" bind:value={yearTo}>
								<option value="">Present</option>
								{#each Array(50) as _, i}
									{@const y = currentYear - i}
									<option value={y}>{y}</option>
								{/each}
							</select>
						</div>
					</div>

					<!-- JOURNAL -->
					<div>
						<label class="block text-xs font-semibold uppercase text-slate-500 mb-2">
							Journal
						</label>
						<select name="journal_id" class="w-full border px-3 py-2 rounded-lg text-sm" bind:value={selectedJournal}>
							<option value="">All Journals</option>
							{#each journals as j}
								<option value={j.id}>
									{j.name?.en ?? j.name?.th ?? 'Unknown Journal'}
								</option>
							{/each}
						</select>
					</div>

					<!-- ISSUE -->
					<div>
						<label class="block text-xs font-semibold uppercase text-slate-500 mb-2">
							Issue
						</label>
						<select name="issue_id" class="w-full border px-3 py-2 rounded-lg text-sm" bind:value={selectedIssue}>
							<option value="">All Issues</option>
							{#each issues as i}
								<option value={i.id}>
									{i.name?.en ?? i.name?.th ?? 'Unknown Issue'}
								</option>
							{/each}
						</select>
					</div>

				</div>
			{/if}

		</div>

		<!-- SUBMIT -->
		<div class="p-6 border-t">
			<button class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold">
				Search Articles
			</button>
		</div>

	</form>

</aside>

<!-- RESULTS -->
<main class="flex-1 overflow-y-auto p-12 bg-slate-50">
	{#if !hasFilters}

		<div class="h-full flex items-center justify-center">
			<div class="text-center">
				<h2 class="text-2xl font-semibold text-gray-800 mb-2">
					Start your search
				</h2>
				<p class="text-gray-500 text-sm">
					Use the filters on the left to find articles
				</p>
			</div>
		</div>

	{:else if articles.length === 0}

		<div class="h-full flex items-center justify-center">
			<div class="text-center">
				<h2 class="text-2xl font-semibold text-gray-800 mb-2">
					No results found
				</h2>
				<p class="text-gray-500 text-sm">
					Try adjusting your keywords or filters
				</p>
			</div>
		</div>

	{:else}

		<header class="mb-10 space-y-4">
			<h1 class="text-3xl font-bold">
				Showing results by Relevance
			</h1>

			{#if suggested && (suggested.broader?.length || suggested.narrower?.length)}
				<div>
					<h3 class="font-semibold uppercase text-sm text-slate-600 mb-3">
						Suggested Topics
					</h3>

					<div class="space-y-3">

						{#if suggested.broader?.length}
							<div class="flex flex-wrap items-center gap-x-3 gap-y-2">
								<span class="text-sm text-slate-500">Broader:</span>

								{#each suggested.broader as topic}
									<span class="text-xs px-3 py-1 rounded-full bg-gray-100">
										{topic}
									</span>
								{/each}
							</div>
						{/if}

						{#if suggested.narrower?.length}
							<div class="flex flex-wrap items-center gap-x-3 gap-y-2">
								<span class="text-sm text-slate-500">Narrower:</span>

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
				<a href={`/articles/${article.id}`} target="_blank" rel="noopener noreferrer">
					<article class="bg-white border border-gray-300 rounded-2xl p-8 mb-8 hover:shadow-md transition space-y-4">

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

						<div class="flex flex-wrap gap-2">
							{#each article.authors.sort((a,b)=>a.order-b.order) as author}
								<span class="text-xs px-3 py-1 rounded-full bg-gray-100 text-gray-700 font-medium">
									{author.name.en || author.name.th}
								</span>
							{/each}
						</div>

						<div class="flex flex-wrap gap-2">
							{#each article.keywords as keyword}
								<span class="text-xs px-3 py-1 rounded-full bg-blue-50 text-blue-600 font-medium">
									{keyword}
								</span>
							{/each}
						</div>

						<p class="text-sm text-gray-600 leading-relaxed line-clamp-3">
							{article.abstract.en || article.abstract.th}
						</p>

					</article>
				</a>
			{/each}
		</div>

		{#if totalPages > 1}
			<div class="flex justify-between mt-10">

				<form method="POST">
					<input type="hidden" name="query" value={query} />
					<input type="hidden" name="page" value={page - 1} />
					<input type="hidden" name="sessionId" value={sessionId} />
					<input type="hidden" name="previousFilters" value={previousFilters} />
					{#each authors as author}
						<input type="hidden" name="authors" value={author} />
					{/each}
					<input type="hidden" name="year_from" value={yearFrom} />
					<input type="hidden" name="year_to" value={yearTo} />
					<input type="hidden" name="journal_id" value={selectedJournal} />
					<input type="hidden" name="issue_id" value={selectedIssue} />
					<button disabled={page <= 1}>Previous</button>
				</form>

				<div class="text-sm text-slate-500">
					Page {page} / {totalPages}
				</div>

				<form method="POST">
					<input type="hidden" name="query" value={query} />
					<input type="hidden" name="page" value={page + 1} />
					<input type="hidden" name="sessionId" value={sessionId} />
					<input type="hidden" name="previousFilters" value={previousFilters} />
					{#each authors as author}
						<input type="hidden" name="authors" value={author} />
					{/each}
					<input type="hidden" name="year_from" value={yearFrom} />
					<input type="hidden" name="year_to" value={yearTo} />
					<input type="hidden" name="journal_id" value={selectedJournal} />
					<input type="hidden" name="issue_id" value={selectedIssue} />
					<button disabled={page >= totalPages}>Next</button>
				</form>

			</div>
		{/if}

	{/if}

</main>

</div>