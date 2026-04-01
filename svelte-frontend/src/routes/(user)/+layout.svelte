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

<div class="flex h-screen bg-gray-100 overflow-hidden">

  <!-- Sidebar (ไม่ scroll) -->
  <Sidebar
    open={sidebarOpen}
    role="user"
    onClose={() => sidebarOpen = false}
    onLogout={logout}
  />

  <!-- Right side -->
  <div class="flex-1 flex flex-col min-w-0">

    <!-- Top bar -->
    <div class="md:hidden p-4 bg-white border-b flex items-center">
      <button on:click={() => sidebarOpen = true} class="text-xl mr-3">
        ☰
      </button>
      <div class="font-semibold text-blue-700">
        Thai Research System
      </div>
    </div>

    <!-- 👇 ตรงนี้สำคัญ -->
    <main class="flex-1 min-h-0 overflow-y-auto">
      <slot />
    </main>

  </div>

</div>