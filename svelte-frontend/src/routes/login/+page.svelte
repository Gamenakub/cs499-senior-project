<script lang="ts">
  import { auth } from '$lib/stores/auth';
  import { goto } from '$app/navigation';

  let email = '';
  let password = '';
  let message = '';

  function handleLogin(e: Event) {
    e.preventDefault();
    message = '';

    if (email === 'admin@test.com' && password === '1234') {
      auth.login('admin');
      goto('/journals');
    } else if (email === 'user@test.com' && password === '1234') {
      auth.login('user');
      goto('/search');
    } else {
      message = 'Invalid email or password';
    }
  }
</script>

<div class="flex items-center justify-center h-screen bg-gray-100">
  <form
    on:submit={handleLogin}
    class="bg-white p-8 rounded-xl shadow w-80 space-y-4"
  >
    <h2 class="text-xl font-semibold text-center">Mock Login</h2>

    <input
      type="text"
      placeholder="Email"
      bind:value={email}
      class="w-full border px-3 py-2 rounded"
    />

    <input
      type="password"
      placeholder="Password"
      bind:value={password}
      class="w-full border px-3 py-2 rounded"
    />

    {#if message}
      <p class="text-red-500 text-sm">{message}</p>
    {/if}

    <button
      type="submit"
      class="w-full bg-blue-600 text-white py-2 rounded"
    >
      Login
    </button>
  </form>
</div>