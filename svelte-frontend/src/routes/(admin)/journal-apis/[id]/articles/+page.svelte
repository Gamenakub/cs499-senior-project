<script lang="ts">
  export let data;
  export let form;

  const { journalApi, articles } = data;
</script>

<!-- Breadcrumb -->
<div class="flex items-center gap-2 text-sm mb-3">
  <a href="/journal-apis" class="text-blue-600 underline">
    Article Sync
  </a>
  <span class="text-gray-400">/</span>
  <a
    href={`/journal-apis/${journalApi?.id}`}
    class="text-blue-600 underline">
    {journalApi?.name}
  </a>
  <span class="text-gray-400">/</span>
  <span class="text-gray-500">Results</span>
</div>

<!-- Header -->
<div class="mb-6 space-y-1">
  <div class="text-xl font-semibold text-gray-900">
    {journalApi?.name}
  </div>

  <div class="text-sm text-gray-500">
    Synced Articles
  </div>
</div>

<div class="mb-4 p-3 rounded bg-yellow-100 text-yellow-800 text-sm border border-yellow-300">
  ⚠️ Disclaimer: ข้อมูลและการประมวลผลในหน้านี้สร้างขึ้นโดยแบบจำลองภาษาขนาดใหญ่ (Large Language Model)
  ซึ่งอาจมีความคลาดเคลื่อนหรือไม่สมบูรณ์ กรุณาตรวจสอบความถูกต้องก่อนนำไปใช้ในการตัดสินใจ
</div>

{#if form?.success}
  <div class="mb-4 p-3 rounded bg-green-100 text-green-700 text-sm">
    {form.message}
  </div>
{:else if form?.message}
  <div class="mb-4 p-3 rounded bg-red-100 text-red-700 text-sm">
    {form.message}
  </div>
{/if}

<form method="POST">
  <div class="mb-4 flex justify-end">
    <button
      type="submit"
      formaction="?/save"
      class="px-4 py-2 rounded-lg text-white text-sm font-medium
             bg-blue-600 hover:bg-blue-700">
      Save Imported Articles
    </button>
  </div>
</form>

<!-- Table -->
<div class="bg-white border rounded-lg overflow-hidden">
  <table class="w-full text-left table-fixed">

    <colgroup>
      <col class="w-4/12" />
      <col class="w-3/12" />
      <col class="w-3/12" />
      <col class="w-2/12" />
    </colgroup>

    <thead>
      <tr class="bg-gray-50 border-b">
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Title
        </th>
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Authors
        </th>
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Keywords
        </th>
        <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
          Status
        </th>
      </tr>
    </thead>

    <tbody class="divide-y">
      {#each articles as article}
        <tr class="hover:bg-gray-50">

          <td class="px-6 py-4 align-top">
            <div class="font-semibold text-sm text-gray-900">
              {article.title?.en || article.title?.th}
            </div>

            {#if article.title?.en && article.title?.th}
              <div class="text-xs text-gray-500 mt-1">
                {article.title.th}
              </div>
            {/if}
          </td>

          <td class="px-6 py-4 align-top">
            {#if article.authors?.length}
              <div class="flex flex-wrap gap-2">
                {#each article.authors as author}
                  <span class="text-xs px-3 py-1 rounded-full bg-gray-100">
                    {author.name?.en || author.name?.th}
                  </span>
                {/each}
              </div>
            {:else}
              <span class="text-xs text-gray-400">-</span>
            {/if}
          </td>

          <td class="px-6 py-4 align-top text-left">
            {#if article.keywords?.length}
              <div class="flex flex-wrap gap-2">
                {#each article.keywords as keyword}
                  <span
                    class="inline-block text-xs font-medium px-3 py-1 rounded-full bg-gray-100 text-gray-700">
                    {keyword}
                  </span>
                {/each}
              </div>
            {:else}
              <span class="text-xs text-gray-400">-</span>
            {/if}
          </td>

          <td class="px-6 py-4">
            <span
              class={`inline-block text-xs font-medium px-3 py-1 rounded-full ${
                article.status === 'include'
                  ? 'bg-green-100 text-green-700'
                  : 'bg-red-100 text-red-700'
              }`}>
              {article.status}
            </span>
          </td>

        </tr>
      {/each}

      {#if articles.length === 0}
        <tr>
          <td colspan="3" class="px-6 py-10 text-center text-gray-500">
            No articles found.
          </td>
        </tr>
      {/if}

    </tbody>

  </table>
</div>