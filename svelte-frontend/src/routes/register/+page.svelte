<script lang="ts">
    import { enhance } from '$app/forms';
    import type { ActionData, SubmitFunction } from './$types';

    let { form }: { form: ActionData } = $props();

    let isLoading = $state(false);

    const handleRegister: SubmitFunction = () => {
        isLoading = true;

        return async ({ update }) => {
            await update();
            isLoading = false;
        };
    };
</script>

<div class="min-h-screen flex items-center justify-center bg-slate-50 px-4">
    <div class="max-w-md w-full bg-white p-8 rounded-2xl shadow-sm border border-slate-200">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-slate-900 mb-2">Register</h1>
            <p class="text-slate-500">TCI ComSci Article Search</p>
        </div>

        <form method="POST" use:enhance={handleRegister} class="space-y-5">

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">
                    Full Name
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    required
                    disabled={isLoading}
                    value={form?.name ?? ''}
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                    placeholder="John Doe"
                />
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">
                    Email Address
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    disabled={isLoading}
                    value={form?.email ?? ''}
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                    placeholder="you@example.com"
                />
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">
                    Password
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    disabled={isLoading}
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                />
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="confirmPassword" class="block text-sm font-medium text-slate-700 mb-1">
                    Confirm Password
                </label>
                <input
                    type="password"
                    id="confirmPassword"
                    name="confirmPassword"
                    required
                    disabled={isLoading}
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                />
            </div>

            <!-- Error -->
            {#if form?.message}
                <div class="p-3 bg-red-50 text-red-600 text-sm rounded-lg border border-red-100">
                    {form.message}
                </div>
            {/if}

            <!-- Submit -->
            <button
                type="submit"
                disabled={isLoading}
                class="w-full bg-blue-600 text-white py-2.5 rounded-lg font-medium hover:bg-blue-700 transition disabled:bg-blue-300 flex justify-center items-center gap-2"
            >
                {#if isLoading}
                    <svg class="animate-spin h-5 w-5 text-white" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"></circle>
                        <path fill="currentColor" class="opacity-75"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    Creating account...
                {:else}
                    Register
                {/if}
            </button>

        </form>

        <p class="text-sm text-center text-slate-500 mt-6">
            Already have an account?
            <a href="/login" class="text-blue-600 hover:underline font-medium">
                Sign in
            </a>
        </p>

    </div>
</div>