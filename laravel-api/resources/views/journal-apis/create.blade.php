@extends('layouts.sidebar')

@section('title', 'Create API')

@section('content')
    <h1 class="text-2xl font-semibold mb-4">Add New Journal API</h1>

    <div class="bg-white rounded">
        @include('journal-apis._form')
    </div>
@endsection
