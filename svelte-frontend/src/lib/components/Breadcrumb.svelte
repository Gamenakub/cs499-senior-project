<script lang="ts">
  export let items: { label: string; href?: string }[] = [];
</script>

<nav class="flex items-center gap-2 text-sm mb-4">
  {#each items as item, i}
    {#if item.href}
      <a
        href={item.href}
        class="text-blue-600 underline hover:text-blue-400"
      >
        {item.label}
      </a>
    {:else}
      <span class="text-gray-500">
        {item.label}
      </span>
    {/if}

    {#if i < items.length - 1}
      <span class="text-gray-400">/</span>
    {/if}
  {/each}
</nav>
