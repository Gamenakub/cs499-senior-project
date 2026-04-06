<script lang="ts">
  import SidebarItem from '$lib/components/sidebar-item.svelte';
  import ProfileCard from '$lib/components/profile-card.svelte';
  import LogoutButton from '$lib/components/logout-button.svelte';
  export let open: boolean = false;
  export let onClose: () => void;

  export let user;
</script>

{#if open}
  <div
    class="fixed inset-0 bg-black/40 z-40 md:hidden"
    on:click={onClose}
    aria-label="Close sidebar"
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
      aria-label="Close sidebar"
    >
      ✕
    </button>
  </div>

  <!-- SidebarItem --->
  <div class="flex flex-col gap-2 px-4 flex-1">

    {#if user?.role === 'admin'}
      <SidebarItem href="/journals" label="Journal Library" />
      <SidebarItem href="/journal-apis" label="Article Sync" />
      <SidebarItem href="/users" label="Users" />
    {/if}

    {#if user?.role === 'user'}
      <SidebarItem href="/search" label="Search" exact />
      <SidebarItem href="/favorites" label="My Favorites" />
      <SidebarItem href="/history" label="Search History" />
    {/if}

  </div>

  <!-- Bottom -->
  <div class="p-4 space-y-3 w-full flex flex-col items-stretch">

    <ProfileCard
      name={user?.name}
      email={user?.email}
    />

    <LogoutButton />

  </div>
</aside>
