<script lang="ts">
	let { data } = $props();
	const { users } = data;

	import { goto } from '$app/navigation';

	function getStatusClass(status: string) {
		return status === 'active'
			? 'bg-green-100 text-green-700'
			: 'bg-red-100 text-red-700';
	}

	function formatDate(date: string) {
		if (!date) return '-';
		return new Date(date).toLocaleDateString('en-GB', {
			day: '2-digit',
			month: 'short',
			year: 'numeric'
		});
	}
</script>

<header class="flex items-center justify-between mb-6">
	<div>
		<h2 class="text-2xl font-bold">User Management</h2>
		<p class="text-sm text-gray-500">
			View system users
		</p>
	</div>
</header>

<div class="bg-white border rounded-lg overflow-hidden">
	<table class="w-full text-left table-fixed">

		<colgroup>
			<col class="w-2/5">
			<col class="w-1/6">
			<col class="w-1/6">
			<col class="w-1/6">
		</colgroup>

		<thead>
			<tr class="bg-gray-50 border-b">
				<th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
					User
				</th>
				<th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
					Role
				</th>
				<th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
					Status
				</th>
				<th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">
					Last Login
				</th>
			</tr>
		</thead>

		<tbody class="divide-y">
			{#each users as user}
				<tr class="hover:bg-gray-50">

					<td class="px-6 py-4">
						<div class="flex items-center gap-3 overflow-hidden">

							{#if user.profile_path}
								<img
									src={user.profile_path}
									class="w-10 h-10 rounded-full object-cover"
								/>
							{:else}
								<div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-semibold">
									{user.name?.[0]}
								</div>
							{/if}

							<div class="overflow-hidden">
								<div
									class="font-semibold text-sm text-gray-900 hover:underline cursor-pointer"
									on:click={() => goto(`/users/${user.id}`)}
								>
									{user.name}
								</div>

								<div class="text-xs text-gray-500 truncate">
									{user.email}
								</div>
							</div>
						</div>
					</td>

					<td class="px-6 py-4 text-sm text-gray-700">
						{user.role}
					</td>

					<td class="px-6 py-4">
						<span class={`px-2 py-1 text-xs font-semibold rounded ${getStatusClass(user.status)}`}>
							{user.status}
						</span>
					</td>

					<td class="px-6 py-4 text-sm text-gray-500">
						{formatDate(user.last_login)}
					</td>

				</tr>
			{/each}

			{#if users.length === 0}
				<tr>
					<td colspan="4" class="px-6 py-10 text-center text-gray-500">
						No users found.
					</td>
				</tr>
			{/if}

		</tbody>
	</table>
</div>