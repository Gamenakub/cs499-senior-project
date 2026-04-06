<script lang="ts">
  export let name: string;
  export let email: string;
</script>

<div class="bg-gray-50 p-3 rounded-xl">
  <div class="text-sm overflow-hidden">
    <div class="font-semibold truncate">{name}</div>
    <div class="text-gray-500 text-xs truncate">
      {email}
    </div>
  </div>
</div>