<script lang="ts">
    import { onMount, onDestroy } from 'svelte';
    import { getEcho } from '$lib/broadcasting/echo';

	let { data } = $props();

    let progress = data.progress ?? 0;
    let status = data.status;
    let message = data.message ?? '';

    let channel;

	const articles = data.articles ?? [];
	const page = data.page ?? 1;
	const totalPages = data.totalPages ?? 1;
	const query = data.query ?? '';
	const sessionId = data.sessionId;
	const suggested = data.suggested;
	const currentYear = new Date().getFullYear();
	const searchDate = data.searchDate ?? null;

	let authors = data.authors ?? [];
	let journals = data.journals ?? [];

	let selectedJournal = data.journalId ? String(data.journalId) : '';
	let selectedIssue = data.issueId ? String(data.issueId) : '';

	let yearFrom = data.yearFrom ?? '';
	let yearTo = data.yearTo ?? '';

	let issues: any[] = data.issues ?? [];

	const hasFilters =
		query ||
		authors.length ||
		yearFrom ||
		yearTo ||
		selectedJournal ||
		selectedIssue;

    onMount(() => {
        if (!sessionId) return;

        const echo = getEcho();

        const channel = echo.private(`search.${sessionId}`)
            .listen('.SearchProgressUpdated', (e: any) => {
                if (e.stage === 'done') {
                    location.reload();
                }
            });
    });

    onDestroy(() => {
        if (channel) {
            channel.stopListening('.SearchProgressUpdated');
        }
    });

	function getJournalName() {
		const j = journals.find((j) => String(j.id) === selectedJournal);
		return j?.name?.en || j?.name?.th || '-';
	}

	function getIssueName() {
		const i = issues.find((i) => String(i.id) === selectedIssue);
		return i?.name?.en || i?.name?.th || '-';
	}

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
</script>

<div class="flex h-screen">

<!-- SIDEBAR (READ ONLY) -->
<aside class="w-96 bg-white border-r border-slate-200 flex flex-col">

	<div class="flex flex-col flex-1">

		<div class="flex-1 overflow-y-auto p-6 space-y-2">

			<!-- 🔍 MAIN SEARCH -->
			<div class="mb-6">
				<div class="mb-6">
					<div class="text-2xl font-semibold text-gray-900">
						Search
					</div>
				</div>

				<input
					class="w-full px-4 py-3 border rounded-xl text-sm bg-gray-50"
					value={query || '-'}
					readonly
				/>
			</div>

			<!-- ⚙️ ADVANCED (เปิดตลอด) -->
			<div class="space-y-4 border-t pt-6">

				<!-- AUTHOR -->
				<div>
					<label class="block text-xs font-semibold uppercase text-slate-500 mb-2">
						Author
					</label>

					{#if authors.length}
						<div class="flex flex-wrap gap-2">
							{#each authors as author}
								<span class="px-3 py-1 rounded-full bg-slate-100 text-xs border">
									{author}
								</span>
							{/each}
						</div>
					{:else}
						<div class="w-full px-3 py-2 border rounded-lg text-sm bg-gray-50 text-gray-400">
							-
						</div>
					{/if}
				</div>

				<!-- YEAR -->
				<div>
					<label class="block text-xs font-semibold uppercase text-slate-500 mb-2">
						Year Range
					</label>

					<div class="flex gap-2">
						<select
							class="w-full border px-3 py-2 rounded-lg text-sm bg-gray-50"
							bind:value={yearFrom}
							disabled
						>
							<option value="">Any</option>
							{#each Array(50) as _, i}
								{@const y = currentYear - i}
								<option value={y}>{y}</option>
							{/each}
						</select>

						<span class="flex items-center justify-center text-gray-400 text-sm">
							–
						</span>

						<select
							class="w-full border px-3 py-2 rounded-lg text-sm bg-gray-50"
							bind:value={yearTo}
							disabled
						>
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

					<select
						class="w-full border px-3 py-2 rounded-lg text-sm bg-gray-50"
						bind:value={selectedJournal}
						disabled
					>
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

					<select
						class="w-full border px-3 py-2 rounded-lg text-sm bg-gray-50"
						bind:value={selectedIssue}
						disabled
					>
						<option value="">All Issues</option>
						{#each issues as i}
							<option value={i.id}>
								{i.name?.en ?? i.name?.th ?? 'Unknown Issue'}
							</option>
						{/each}
					</select>
				</div>

			</div>

		</div>

	</div>

</aside>

<!-- RESULTS -->
<main class="relative flex-1 overflow-y-auto p-12 bg-slate-50">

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
{:else if status === 'processing'}
    <div class="absolute inset-0 flex items-center justify-center bg-white/70">
        <div class="animate-spin h-16 w-16 border-4 border-gray-400 border-t-gray-800 rounded-full"></div>
    </div>
	{:else if articles.length === 0}
		<div class="h-full flex items-center justify-center">
			<header class="mb-10 space-y-4">
				<h1 class="text-3xl font-bold">
					Search Results
				</h1>
			
				{#if searchDate}
					<div class="text-sm text-gray-500">
						Searched on {formatDateTime(searchDate)}
					</div>
				{/if}
			</header>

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
				Search Results
			</h1>

			{#if searchDate}
				<div class="text-sm text-gray-500">
					Searched on {formatDateTime(searchDate)}
				</div>
			{/if}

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
				<a href={`/articles/${article.id}`} target="_blank" rel="noopener noreferrer" class="block">
					<article class="bg-white border border-gray-300 rounded-2xl p-8 hover:shadow-md transition space-y-4">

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
									{author.name.en || author.name.th}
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
				</a>
			{/each}
		</div>

		<!-- PAGINATION (GET version เดิมของคุณ) -->
		{#if totalPages > 1}
			<div class="flex justify-between mt-10">

				<a
					href={`?page=${Math.max(1, page - 1)}`}
					data-sveltekit-reload
					class="px-4 py-2 border rounded-lg text-sm hover:bg-gray-100 transition {page <= 1 ? 'pointer-events-none opacity-50' : ''}"
				>
					Previous
				</a>

				<div class="text-sm text-slate-500">
					Page {page} / {totalPages}
				</div>

				<a
					href={`?page=${Math.min(totalPages, page + 1)}`}
					data-sveltekit-reload
					class="px-4 py-2 border rounded-lg text-sm hover:bg-gray-100 transition {page >= totalPages ? 'pointer-events-none opacity-50' : ''}"
				>
					Next
				</a>

			</div>
		{/if}

	{/if}

</main>

</div>