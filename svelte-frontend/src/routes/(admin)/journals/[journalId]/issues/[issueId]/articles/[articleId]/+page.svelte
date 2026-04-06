<script lang="ts">
	import Breadcrumb from '$lib/components/Breadcrumb.svelte';

	let { data } = $props();
	const { article, journal, issue } = data;

	let loading = false;
	let currentStatus = $state(article?.status ?? 'exclude');

	async function toggleStatus() {
		if (!article?.id || loading) return;

		loading = true;

		try {
			const res = await fetch(
				`/api/articles/${article.id}/toggle`,
				{ method: 'PATCH' }
			);

			if (!res.ok) throw new Error('Failed to update status');

			const data = await res.json();

			// ✅ ใช้ค่าจริงจาก backend
			currentStatus = data.status;

		} catch (err) {
			console.error(err);
		} finally {
			loading = false;
		}
	}
</script>

<main>

	<!-- BREADCRUMB -->
	<div class="mb-4">
		<Breadcrumb
			items={[
				{ label: 'Journal Library', href: '/journals' },
				{
					label: journal?.name?.en ?? journal?.name?.th ?? '-',
					href: journal?.id ? `/journals/${journal.id}` : '#'
				},
				{
					label: issue?.name?.en ?? issue?.name?.th ?? '-',
					href:
						journal?.id && issue?.id
							? `/journals/${journal.id}/issues/${issue.id}`
							: '#'
				}
			]}
		/>
	</div>

	<!-- PAGE TITLE -->
	<div class="mb-6">
		{#if article?.title?.en}
			<div class="text-xl font-semibold text-gray-900">
				{article.title.en}
			</div>
		{/if}

		{#if article?.title?.th}
			<div class="text-xl font-semibold text-gray-900 mt-1">
				{article.title.th}
			</div>
		{/if}
	</div>

	<!-- Card -->
	<div class="bg-white border border-gray-300 rounded-lg overflow-hidden">
		<div class="p-6 space-y-6 text-sm">

			<!-- STATUS -->
			<div class="grid grid-cols-[180px_1fr] gap-y-2">
				<div class="text-gray-500">Status</div>
				<div class="flex items-center gap-3">

					<button
						on:click={toggleStatus}
						disabled={loading}
						class={`relative inline-flex h-6 w-11 items-center rounded-full transition ${
							currentStatus === 'include'
								? 'bg-green-500'
								: 'bg-gray-400'
						}`}
					>
						<span
							class={`inline-block h-4 w-4 transform rounded-full bg-white transition ${
								currentStatus === 'include'
									? 'translate-x-6'
									: 'translate-x-1'
							}`}
						/>
					</button>

					<span
						class={`inline-block text-xs font-medium px-3 py-1 rounded-full ${
							currentStatus === 'include'
								? 'bg-green-100 text-green-700'
								: 'bg-red-100 text-red-700'
						}`}
					>
						{currentStatus}
					</span>

				</div>
			</div>

			<!-- Title -->
			<div class="grid grid-cols-[180px_1fr] gap-y-2">
				<div class="text-gray-500">Title</div>
				<div>
					{article.title.en || article.title.th || '-'}
					{#if article.title.en && article.title.th}
						<div>{article.title.th}</div>
					{/if}
				</div>
			</div>

			<!-- Authors -->
			<div class="grid grid-cols-[180px_1fr] gap-y-2">
				<div class="text-gray-500">Authors</div>
				<div>
					{#if article.authors?.length}
						<div class="flex flex-wrap gap-2">
							{#each article.authors.sort((a,b)=>a.order-b.order) as author}
								<span class="inline-block text-xs font-medium px-3 py-1 rounded-full bg-gray-100 text-gray-700">
									{#if author.name.en && author.name.th}
										{author.name.en} | {author.name.th}
									{:else}
										{author.name.en || author.name.th}
									{/if}
								</span>
							{/each}
						</div>
					{:else}
						<span class="text-gray-400">-</span>
					{/if}
				</div>
			</div>

			<!-- Abstract -->
			<div class="grid grid-cols-[180px_1fr] gap-y-2">
				<div class="text-gray-500">Abstract</div>
				<div class="bg-gray-50 border border-gray-200 rounded-md p-4 space-y-4 whitespace-pre-line">
					{#if article.abstract.en || article.abstract.th}
						{#if article.abstract.en}
							<div>{article.abstract.en}</div>
						{/if}
						{#if article.abstract.th}
							<div>{article.abstract.th}</div>
						{/if}
					{:else}
						<span class="text-gray-400">-</span>
					{/if}
				</div>
			</div>

			<!-- Keywords -->
			<div class="grid grid-cols-[180px_1fr] gap-y-2">
				<div class="text-gray-500">Keywords</div>
				<div>
					{#if article.keywords?.length}
						<div class="flex flex-wrap gap-2">
							{#each article.keywords as keyword}
								<span class="inline-block text-xs font-medium px-3 py-1 rounded-full bg-gray-100 text-gray-700">
									{keyword}
								</span>
							{/each}
						</div>
					{:else}
						<span class="text-gray-400">-</span>
					{/if}
				</div>
			</div>

			<!-- DOI -->
			<div class="grid grid-cols-[180px_1fr] gap-y-2">
				<div class="text-gray-500">DOI</div>
				<div>{article.doi || '-'}</div>
			</div>

			<!-- Article URL -->
			<div class="grid grid-cols-[180px_1fr] gap-y-2">
				<div class="text-gray-500">Article URL</div>
				<div>
					{#if article.article_url}
						<a
							href={article.article_url}
							target="_blank"
							class="text-blue-600 underline break-all"
						>
							{article.article_url}
						</a>
					{:else}
						<span class="text-gray-400">-</span>
					{/if}
				</div>
			</div>

			<!-- Journal -->
			<div class="grid grid-cols-[180px_1fr] gap-y-2">
				<div class="text-gray-500">Journal</div>
				<div>
					{journal.name.en || journal.name.th || '-'}
					{#if journal.name.en && journal.name.th}
						<div>{journal.name.th}</div>
					{/if}
				</div>
			</div>

			<!-- Issue -->
			<div class="grid grid-cols-[180px_1fr] gap-y-2">
				<div class="text-gray-500">Issue</div>
				<div>
					{issue.name.en || issue.name.th || '-'}
					{#if issue.name.en && issue.name.th}
						<div>{issue.name.th}</div>
					{/if}
				</div>
			</div>

		</div>
	</div>
</main>