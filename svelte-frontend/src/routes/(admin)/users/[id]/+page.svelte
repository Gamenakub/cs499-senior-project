<script lang="ts">
	import { enhance } from '$app/forms';
	import Breadcrumb from '$lib/components/Breadcrumb.svelte';
	let { data, form } = $props();
	let { user } = data;

	$effect(() => {
		if (form?.error) {
			alert(form.error);
		}
	});

	function getStatusClass(status: string) {
		return status === 'active'
			? 'bg-green-100 text-green-700'
			: 'bg-red-100 text-red-700';
	}

	function formatDate(date: string) {
		if (!date) return '-';
		return new Date(date).toLocaleString('en-GB', {
			day: '2-digit',
			month: 'short',
			year: 'numeric',
			hour: '2-digit',
			minute: '2-digit'
		});
	}
</script>

<div class="space-y-6">
	<Breadcrumb
	items={[
		{ label: 'User Management', href: '/users' },
		{ label: user.name }
	]}
	/>
	<div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
		<div class="grid md:grid-cols-3">

			<div class="bg-gray-50 p-8 flex flex-col items-center text-center md:border-r">

				<div class="w-32 h-32 mb-4">
					{#if user.profile_path}
						<img
							src={user.profile_path}
							class="w-full h-full rounded-full object-cover border-4 border-white shadow"
						/>
					{:else}
						<div class="w-full h-full rounded-full bg-gray-200 flex items-center justify-center text-3xl font-semibold text-gray-500">
							{user.name?.[0]?.toUpperCase()}
						</div>
					{/if}
				</div>

				<div class="text-lg font-semibold text-gray-800">
					{user.name}
				</div>

				<div class="text-sm text-gray-500 mt-1 break-all">
					{user.email}
				</div>

				<span class={`mt-3 text-xs px-3 py-1 rounded-full ${getStatusClass(user.status)}`}>
					{user.status}
				</span>
			</div>

			<div class="p-8 md:col-span-2">

				<div class="grid sm:grid-cols-2 gap-4">

					<div>
						<div class="text-xs text-gray-500 mb-1">Name</div>
						<div class="bg-gray-50 p-3 rounded-lg font-medium">
							{user.name}
						</div>
					</div>

					<div>
						<div class="text-xs text-gray-500 mb-1">Email</div>
						<div class="bg-gray-50 p-3 rounded-lg font-medium">
							{user.email}
						</div>
					</div>

					<div>
						<div class="text-xs text-gray-500 mb-1">Role</div>
						<div class="bg-gray-50 p-3 rounded-lg font-medium capitalize">
							{user.role}
						</div>
					</div>

					<div>
						<div class="text-xs text-gray-500 mb-1">Status</div>
						<div class="bg-gray-50 p-3 rounded-lg font-medium capitalize">
							{user.status}
						</div>
					</div>

				</div>

				<div class="mt-8">
					<form method="POST" action="?/toggleBan">
						<button
							type="submit"
							class={`w-full py-3 rounded-lg text-sm font-semibold transition
							${user.status === 'active'
								? 'bg-red-600 text-white hover:bg-red-700'
								: 'bg-green-600 text-white hover:bg-green-700'}`}
						>
							{user.status === 'active' ? 'Ban User' : 'Unban User'}
						</button>
					</form>
				</div>

			</div>

		</div>
	</div>

	<div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

		<h3 class="text-xs font-semibold text-gray-400 uppercase mb-4 tracking-wider">
			Activity
		</h3>

		<div class="grid sm:grid-cols-3 gap-4">

			<div class="bg-gray-100 p-4 rounded-lg">
				<div class="text-sm text-gray-500 mb-1">Email Verified</div>
				<div class="font-medium text-gray-800">
					{formatDate(user.email_verified_at)}
				</div>
			</div>

			<div class="bg-gray-100 p-4 rounded-lg">
				<div class="text-sm text-gray-500 mb-1">Created</div>
				<div class="font-medium text-gray-800">
					{formatDate(user.created_at)}
				</div>
			</div>

			<div class="bg-gray-100 p-4 rounded-lg">
				<div class="text-sm text-gray-500 mb-1">Last Login</div>
				<div class="font-medium text-gray-800">
					{formatDate(user.last_login)}
				</div>
			</div>

		</div>

	</div>

</div>