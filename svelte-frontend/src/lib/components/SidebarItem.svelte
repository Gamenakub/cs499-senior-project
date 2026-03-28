<script lang="ts">
  import { page } from '$app/stores';

  export let href: string;
  export let label: string;
  export let exact: boolean = false;

  $: active = exact
    ? $page.url.pathname === href
    : $page.url.pathname.startsWith(href);
</script>

<a
  href={href}
  class={`block px-4 py-2 rounded-lg text-sm font-medium transition
  ${active
    ? 'bg-blue-100 text-blue-700'
    : 'text-gray-700 hover:bg-gray-100'}`}
>
  {label}
</a>
