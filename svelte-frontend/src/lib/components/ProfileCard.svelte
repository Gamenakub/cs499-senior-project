<script lang="ts">
  export let name: string;
  export let email: string;
  export let image: string;
</script>

<div class="flex items-center gap-3 bg-gray-50 p-3 rounded-xl">
  <img
    src={image}
    alt="Profile"
    class="w-12 h-12 rounded-full object-cover"
  />

  <div class="text-sm overflow-hidden">
    <div class="font-semibold truncate">{name}</div>
    <div class="text-gray-500 text-xs truncate">
      {email}
    </div>
  </div>
</div>
