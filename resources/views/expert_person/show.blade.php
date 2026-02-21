@extends('layouts.app')

@section('title', 'Expert Person Detail')
@section('nav_title', 'Expert Person Management')

@section('content')
<div class="max-w-4xl mx-auto my-10 px-4">

    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl font-bold text-gray-800">
            Expert Person Detail
        </h2>

        <a
            href="{{ route('expert_person.index') }}"
            class="rounded-lg bg-gray-600 px-5 py-2 text-sm font-semibold text-white
                   hover:bg-gray-700 transition shadow"
        >
            ← Back
        </a>
    </div>

    <!-- Card -->
    <div class="bg-white shadow-xl rounded-xl px-8 py-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-10">

            <!-- ID -->
            <div>
                <p class="text-sm text-gray-500">ID</p>
                <p class="text-lg font-semibold text-gray-800">
                    {{ $expert->id }}
                </p>
            </div>

            <!-- Community -->
            <div>
                <p class="text-sm text-gray-500">Community</p>
                <p class="text-lg font-semibold text-gray-800">
                    {{ $expert->community->name ?? '-' }}
                </p>
            </div>

            <!-- Firstname -->
            <div>
                <p class="text-sm text-gray-500">First Name</p>
                <p class="text-lg font-semibold text-gray-800">
                    {{ $expert->fname }}
                </p>
            </div>

            <!-- Lastname -->
            <div>
                <p class="text-sm text-gray-500">Last Name</p>
                <p class="text-lg font-semibold text-gray-800">
                    {{ $expert->lname }}
                </p>
            </div>

            <!-- Description -->
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Description</p>
                <p class="text-lg text-gray-800">
                    {{ $expert->description }}
                </p>
            </div>

        </div>
    </div>

</div>
@endsection
