<script lang="ts">
  import { invalidateAll } from '$app/navigation';
  import { onMount, onDestroy } from 'svelte';
  import { getEcho } from '$lib/broadcasting/echo';

  let { data, form } = $props();

  let apis = $state(data.apis);
  let loadingId: string | null = null;

  let echoInstance: any = null;

  onMount(() => {
    echoInstance = getEcho();
    if (!echoInstance) return;

    apis.forEach((api) => {
      echoInstance
        .private(`journal-sync.${api.id}`)
        .listen('.SyncProgressUpdated', (e) => {

          const i = apis.findIndex(a => a.id === api.id);
          if (i === -1) return;

          if (e.progress >= 100) {
            apis[i] = {
              ...apis[i],
              progress: 100,
              message: e.message,
              stage: e.stage
            };

            setTimeout(() => {
              invalidateAll();
            }, 1000);
            return;
          }

          apis[i] = {
            ...apis[i],
            progress: e.progress,
            message: e.message,
            stage: e.stage
          };
        });
    });
  });

  onDestroy(() => {
    if (!echoInstance) return;

    apis.forEach((api) => {
      echoInstance.leaveChannel(`journal-sync.${api.id}`);
    });
  });

  async function handleSubmit(event: SubmitEvent, id: string) {
    event.preventDefault();

    loadingId = id;

    try {
      const formEl = event.currentTarget as HTMLFormElement;

      const res = await fetch(formEl.action, {
        method: 'POST',
        body: new FormData(formEl)
      });

      let result;

      try {
        result = await res.json();
      } catch {
        result = null;
      }

      const i = apis.findIndex(a => a.id === id);
      if (i !== -1) {
        apis[i] = {
          ...apis[i],
          stage: 'starting',
          progress: 0,
          message: 'กำลังเริ่มต้น...'
        };
      }

    } catch (err) {
      console.error(err);
      alert('Request failed');
    } finally {
      loadingId = null;
    }
  }
</script>

<header class="flex items-center justify-between mb-6">
  <div>
    <h2 class="text-2xl font-bold">Article Sync</h2>
    <p class="text-sm text-gray-500">
      Manage Journal API and Sync Research Data
    </p>
  </div>

  <a
    href="/journal-apis/create"
    class="bg-blue-600 text-white px-4 py-2 rounded font-semibold">
    + Add New Journal API
  </a>
</header>

<div class="bg-white border rounded-lg overflow-hidden">
  <table class="w-full text-left">

    <thead>
      <tr class="bg-gray-50 border-b">
        <th class="px-6 py-3 text-xs font-bold text-gray-500">
          API Name
        </th>
        <th class="px-6 py-3 text-xs font-bold text-gray-500">
          Description
        </th>
        <th class="px-6 py-3 text-xs font-bold text-gray-500 text-right">
          Action
        </th>
      </tr>
    </thead>

    <tbody class="divide-y">
      {#each apis as api}
        <tr class="hover:bg-gray-50">

          <td class="px-6 py-4">
            <a
              href={`/journal-apis/${api.id}`}
              class="font-semibold text-sm text-gray-900 hover:underline">
              {api.name}
            </a>
          </td>

          <td class="px-6 py-4 text-sm text-gray-600">
            {api.description || '-'}
          </td>

          <td class="px-6 py-4 text-right">

            <!-- ✅ DONE -->
            {#if api.sync_status === 'done' || api.stage === 'done'}
              <a
                href={`/journal-apis/${api.id}/articles`}
                class="inline-flex items-center justify-center
                       w-28 h-10 text-sm font-semibold
                       bg-green-50 text-green-700 border border-green-200
                       rounded-md hover:bg-green-100">
                Results
              </a>

            <!-- ✅ กำลังทำ (มี stage เท่านั้นถึงจะแสดง) -->
            {:else if api.stage}
              <div class="w-28">
                <div class="text-xs text-gray-500">
                  {api.message ?? 'กำลังทำ...'}
                </div>

                <div class="w-full bg-gray-200 rounded h-2 mt-1">
                  <div
                    class="bg-blue-500 h-2 rounded transition-all"
                    style="width: {api.progress ?? 0}%"
                  />
                </div>
              </div>

            <!-- ✅ ยังไม่เคยกด -->
            {:else}
              <form
                method="POST"
                action="?/sync"
                on:submit={(e) => handleSubmit(e, api.id)}
                class="inline">

                <input type="hidden" name="id" value={api.id} />

                <button
                  type="submit"
                  disabled={loadingId === api.id}
                  class="relative inline-flex items-center justify-center
                         w-28 h-10 text-sm font-semibold
                         bg-blue-50 text-blue-700 border border-blue-200
                         rounded-md hover:bg-blue-100
                         disabled:opacity-60">

                  {#if loadingId === api.id}
                    <svg class="w-5 h-5 animate-spin"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">
                      <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 4v5h.582m15.356-2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0A8.003 8.003 0 014.582 15m15.356 2H15" />
                    </svg>
                  {:else}
                    Sync
                  {/if}

                </button>
              </form>
            {/if}

          </td>
        </tr>
      {/each}

      {#if apis.length === 0}
        <tr>
          <td colspan="3" class="text-center py-10 text-gray-500">
            No API found
          </td>
        </tr>
      {/if}
    </tbody>

  </table>
</div>