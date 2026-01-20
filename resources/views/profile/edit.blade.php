@extends('layouts.sidebar')

@section('title', 'Profile')

@section('content')

    <header class="mb-6">
        <h2 class="text-2xl font-bold">Profile</h2>
        <p class="text-sm text-gray-500">
            Manage your account settings
        </p>
    </header>

    <div class="space-y-6 max-w-3xl">

        <div class="p-6 bg-white border rounded-lg">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="p-6 bg-white border rounded-lg">
            @include('profile.partials.update-password-form')
        </div>

        <div class="p-6 bg-white border rounded-lg">
            @include('profile.partials.delete-user-form')
        </div>

    </div>

@endsection
