<script>
  import { page } from '$app/stores';

  $: success = $page.url.searchParams.get('success');
  $: already = $page.url.searchParams.get('already');
</script>

{#if success}
  <h1>Email verified successfully!</h1>
{:else if already}
  <h1>Email already verified</h1>
{:else}
  <h1>Verification failed</h1>
{/if}