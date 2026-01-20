@extends('layouts.sidebar')

@section('title', 'Edit API')

@section('content')
    <h1 class="text-2xl font-semibold mb-4">Edit Journal API</h1>

    <div class="bg-white rounded">
        @include('journal-apis._form', ['journalApi' => $journalApi])
    </div>
@endsection
