<script lang="ts">
	let { data } = $props();
	const { journal, issue, article } = data;

	import Breadcrumb from '$lib/components/Breadcrumb.svelte';

	let loading = false;
	let isFavorite = $state(article?.is_favorite ?? false);

	async function toggleFavorite() {
		if (!article?.id || loading) return;

		loading = true;

		const prev = isFavorite;

		// ✅ optimistic UI (กดแล้วเปลี่ยนทันที)
		isFavorite = !isFavorite;

		try {
			const res = await fetch(`/api/articles/${article.id}/favorite`, {
				method: prev ? 'DELETE' : 'POST'
			});

			if (!res.ok) throw new Error('Failed');

			// ✅ sync กับ server (กัน state เพี้ยน)
			const data = await res.json();
			if (typeof data?.is_favorite === 'boolean') {
				isFavorite = data.is_favorite;
			}

		} catch (err) {
			console.error(err);

			// ❌ rollback ถ้า request พัง
			isFavorite = prev;
		} finally {
			loading = false;
		}
	}
</script>

<main class="flex-1 overflow-y-auto p-6 bg-slate-50">

	<Breadcrumb
		items={[{ label: 'My Favorites', href: '/favorites' }]}
	/>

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

			<!-- FAVORITE -->
			<div class="grid grid-cols-[180px_1fr] gap-y-2">
				<div class="text-gray-500">Favorite</div>

				<div class="flex items-center gap-3">

					<button
						on:click={toggleFavorite}
						disabled={loading}
						class="text-4xl transition transform hover:scale-110 active:scale-95 disabled:opacity-50"
						title="Toggle favorite"
					>
						{#if isFavorite}
							<span class="text-red-500">❤️</span>
						{:else}
							<span class="text-gray-300">🤍</span>
						{/if}
					</button>

					<span class="text-sm text-gray-600">
						{#if loading}
							Updating...
						{:else}
							{isFavorite ? 'Favorited' : 'Not in favorites'}
						{/if}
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
					{journal?.name?.en}
					{#if journal?.name?.th}
						<div>{journal.name.th}</div>
					{/if}
				</div>
			</div>

			<!-- Issue -->
			<div class="grid grid-cols-[180px_1fr] gap-y-2">
				<div class="text-gray-500">Issue</div>
				<div>
					{issue?.name?.en || '-'}
					{#if issue?.name?.th}
						<div>{issue.name.th}</div>
					{/if}
				</div>
			</div>

		</div>
	</div>
</main>