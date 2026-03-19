<script lang="ts">
  import { auth } from '$lib/stores/auth';
  import { goto } from '$app/navigation';

  function enterAdmin() {
    auth.login('admin');
    goto('/journals');
  }

  function enterUser() {
    auth.login('user');
    goto('/search');
  }
</script>

<div class="flex items-center justify-center h-screen bg-gray-100 gap-6">

  <button
    on:click={enterAdmin}
    class="px-6 py-3 bg-red-600 text-white rounded-lg shadow">
    Enter Admin
  </button>

  <button
    on:click={enterUser}
    class="px-6 py-3 bg-blue-600 text-white rounded-lg shadow">
    Enter User
  </button>

</div>