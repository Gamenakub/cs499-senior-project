<script>
  import { goto } from '$app/navigation';
  import { page } from '$app/stores';
  import { onMount } from 'svelte';

  let status = 'default'; // success | already | already0 | invalid | expired

  onMount(() => {
    const params = $page.url.searchParams;

    if (params.get('success') === '1') {
      status = 'success';
    } else if (params.get('already') === '1') {
      status = 'already';
    } else if (params.get('already') === '0') {
      status = 'already0';
    } else if (params.get('error') === 'invalid') {
      status = 'invalid';
    } else if (params.get('error') === 'expired') {
      status = 'expired';
    }

    if (status === 'already' || status === 'success') {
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
    <div class="text-5xl mb-4">
      {#if status === 'success'} ✅
      {:else if status === 'already'} ℹ️
      {:else if status === 'already0'} ⚠️
      {:else} ❌
      {/if}
    </div>

    <!-- Title -->
    <h1 class="text-2xl font-bold mb-2">
      {#if status === 'success'}
        Email Verified Successfully
      {:else if status === 'already'}
        Already Verified
      {:else if status === 'already0'}
        Not Verified Yet
      {:else if status === 'invalid'}
        Invalid Verification Link
      {:else if status === 'expired'}
        Verification Link Expired
      {:else}
        Checking...
      {/if}
    </h1>

    <!-- Description -->
    <p class="text-gray-600 mb-6">
      {#if status === 'success'}
        Your email has been verified. Redirecting to login...
      {:else if status === 'already'}
        Your account is already verified. Redirecting to login...
      {:else if status === 'already0'}
        Your account is not verified yet. Please check your email.
      {:else if status === 'invalid'}
        The verification link is invalid.
      {:else if status === 'expired'}
        The verification link has expired. Please request a new one.
      {/if}
    </p>

    <!-- Button -->
    <button
      on:click={goToLogin}
      class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition"
    >
      Go to Login
    </button>

  </div>
</div>