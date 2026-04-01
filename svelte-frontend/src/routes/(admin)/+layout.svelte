<script lang="ts">
  import Sidebar from '$lib/components/Sidebar.svelte';
  import { auth } from '$lib/stores/auth';
  import { goto } from '$app/navigation';
  import { onMount } from 'svelte';

  let sidebarOpen = false;

  onMount(() => {
    auth.init();
    auth.subscribe(v => {
      if (!v) goto('/login');
    });
  });

  function logout() {
    auth.logout();
    goto('/login');
  }
</script>

<div class="flex h-screen overflow-hidden bg-gray-100">

  <Sidebar
    open={sidebarOpen}
    role="admin"
    onClose={() => sidebarOpen = false}
    onLogout={logout}
  />

  <div class="flex-1 flex flex-col">

    <div class="md:hidden p-4 bg-white border-b flex items-center">
      <button
        on:click={() => sidebarOpen = true}
        class="text-xl mr-3"
      >
        ☰
      </button>
      <div class="font-semibold text-blue-700">
        ComSci AI
      </div>
    </div>

    <main class="flex-1 overflow-y-auto p-6">
      <slot />
    </main>

  </div>

</div>
