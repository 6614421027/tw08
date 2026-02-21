@extends('layouts.app')

@section('title', 'Staff Detail')
@section('nav_title', 'Staff Management')

@section('content')
<div class="max-w-4xl mx-auto my-10 px-4">

    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl font-bold text-gray-800">
            Staff Detail
        </h2>

        <a
            href="{{ route('staff.index') }}"
            class="rounded-lg bg-gray-600 px-5 py-2 text-sm font-semibold text-white
                   hover:bg-gray-700 transition shadow"
        >
            ← Back
        </a>
    </div>

    <!-- Card -->
    <div class="bg-white shadow-xl rounded-xl px-8 py-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-10">

            <div>
                <p class="text-sm text-gray-500">ID</p>
                <p class="text-lg font-semibold text-gray-800">
                    {{ $staff->id }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Title</p>
                <p class="text-lg font-semibold text-gray-800">
                    {{ $staff->title->tit_name }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">First Name</p>
                <p class="text-lg font-semibold text-gray-800">
                    {{ $staff->fname }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Last Name</p>
                <p class="text-lg font-semibold text-gray-800">
                    {{ $staff->lname }}
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Organization</p>
                <p class="text-lg font-semibold text-gray-800">
                    {{ $staff->organization->org_name }}
                </p>
            </div>

        </div>
    </div>

</div>
@endsection
