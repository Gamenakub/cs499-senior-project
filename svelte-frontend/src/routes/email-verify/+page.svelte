<script>
  import { goto } from '$app/navigation';
  import { page } from '$app/stores';
  import { onMount } from 'svelte';

  let already = '0';

  onMount(() => {
    already = $page.url.searchParams.get('already') || '0';

    if (already === '1') {
      setTimeout(() => {
        goto('/login');
      }, 3000);
    }
  });

  function goToLogin() {
    goto('/login');
  }
</script>

<div class="min-h-screen flex items-center justify-center bg-gray-50">
  <div class="bg-white shadow-xl rounded-2xl p-8 max-w-md w-full text-center">
    
    <!-- Icon -->
    <div class="text-green-500 text-5xl mb-4">
      ✅
    </div>

    <!-- Title -->
    <h1 class="text-2xl font-bold mb-2">
      {#if already === '1'}
        Already Verified
      {:else}
        Registration Successful
      {/if}
    </h1>

    <!-- Description -->
    {#if already === '1'}
      <p class="text-gray-600 mb-6">
        Your account is already verified.
      </p>
      <p class="text-gray-600 mb-6">
        Redirecting to login...
      </p>
    {:else}
      <p class="text-gray-600 mb-2">
        We've sent a verification link to your email.
      </p>
      <p class="text-gray-600 mb-6">
        Please check your inbox and verify your account before logging in.
      </p>
    {/if}

    <!-- Button -->
    <button
      on:click={goToLogin}
      class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition"
    >
      Go to Login
    </button>

  </div>
</div>