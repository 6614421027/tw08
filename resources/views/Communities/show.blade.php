@extends('layouts.app')

@section('title', 'Communities Detail')
@section('nav_title', 'Communities Management')

@section('content')

<div class="w-2/3 mx-auto my-10">

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Communities Detail</h2>

        <a href="{{ route('Communities.index') }}"
           class="rounded bg-gray-600 text-white px-4 py-2">
            Back
        </a>
    </div>

    <div class="bg-white shadow rounded px-8 py-6">
        <div class="mb-4">
            <strong>ID:</strong> {{ $Community->id }}
        </div>
        <div class="mb-4">
            <strong>Name:</strong> {{ $Community->name }}
        </div>
        <div class="mb-4">
            <strong>Lat:</strong> {{ $Community->lat }}
        </div>
        <div class="mb-4">
            <strong>Long:</strong> {{ $Community->long }}
        </div>
        <div class="mb-4">
            <strong>District:</strong> {{ $Community->district }}
        </div>
        <div class="mb-4">
            <strong>Province:</strong> {{ $Community->province }}
        </div>
    </div>

</div>

@endsection
