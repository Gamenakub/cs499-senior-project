<script lang="ts">
	export let data;

	const { journal, issue, article } = data;
</script>

<main class="h-screen w-full overflow-y-auto p-6 bg-slate-50">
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

			<!-- Title -->
			{#if article?.title?.en || article?.title?.th}
			<div class="grid grid-cols-[180px_1fr] gap-y-2">
				<div class="text-gray-500">Title</div>
				<div>
					{article.title.en || article.title.th}
					{#if article.title.en && article.title.th}
						<div>{article.title.th}</div>
					{/if}
				</div>
			</div>
			{/if}

			<!-- Authors -->
			{#if article.authors?.length}
			<div class="grid grid-cols-[180px_1fr] gap-y-2">
				<div class="text-gray-500">Authors</div>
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
						<span class="inline-block text-xs font-medium px-3 py-1 rounded-full bg-gray-100 text-gray-700">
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
			{#if journal?.name?.en || journal?.name?.th}
			<div class="grid grid-cols-[180px_1fr] gap-y-2">
				<div class="text-gray-500">Journal</div>
				<div>
					{journal.name.en || journal.name.th}
					{#if journal.name.en && journal.name.th}
						<div>{journal.name.th}</div>
					{/if}
				</div>
			</div>
			{/if}

			<!-- Issue -->
			{#if issue?.name?.en || issue?.name?.th}
			<div class="grid grid-cols-[180px_1fr] gap-y-2">
				<div class="text-gray-500">Issue</div>
				<div>
					{issue.name.en || issue.name.th}
					{#if issue.name.en && issue.name.th}
						<div>{issue.name.th}</div>
					{/if}
				</div>
			</div>
			{/if}

		</div>
	</div>
</main>