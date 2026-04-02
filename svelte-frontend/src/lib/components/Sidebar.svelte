<script lang="ts">
  import SidebarItem from './SidebarItem.svelte';
  import ProfileCard from './ProfileCard.svelte';

  export let open: boolean = false;
  export let onClose: () => void;
  export let onLogout: () => void;

  export let role: 'admin' | 'user' = 'admin';
</script>

{#if open}
  <div
    class="fixed inset-0 bg-black/40 z-40 md:hidden"
    on:click={onClose}
  />
{/if}

<aside
  class={`fixed md:static z-50 w-64 h-screen bg-white
  flex flex-col
  transform transition-transform duration-300
  ${open ? 'translate-x-0' : '-translate-x-full md:translate-x-0'}`}
>

  <!-- Header -->
  <div class="flex items-center justify-between p-4">
    <div class="text-xl font-bold text-blue-700 leading-tight">
      TCI ComSci <br />
      Article Search
    </div>

    <button
      class="md:hidden text-xl"
      on:click={onClose}
    >
      ✕
    </button>
  </div>

  <!-- SidebarItem --->
  <div class="flex flex-col gap-2 px-4 flex-1">

    {#if role === 'admin'}
      <SidebarItem href="/journals" label="Journal Library" />
      <SidebarItem href="/articles" label="Article Sync" />
      <SidebarItem href="/llm" label="LLM API Management" />
      <SidebarItem href="/users" label="User Management" />
    {/if}

    {#if role === 'user'}
      <SidebarItem href="/search" label="Search" exact />
      <SidebarItem href="/favorites" label="My Favorites" />
      <SidebarItem href="/history" label="Search History" />
    {/if}

  </div>

  <!-- Bottom -->
  <div class="p-4 space-y-4">
   {#if role === 'admin'}
      <ProfileCard
      name="Admin Test"
      email="admin@test.com"
    />
    {/if}

    {#if role === 'user'}
      <ProfileCard
      name="User Test"
      email="user@test.com"
    />
    {/if}
  

    <button
      on:click={onLogout}
      class="w-full rounded-lg px-3 py-2 text-sm font-medium
      border border-red-600 text-red-600
      hover:bg-red-50 transition 
      hover:cursor-pointer"
    >
      Logout
    </button>

  </div>
</aside>
