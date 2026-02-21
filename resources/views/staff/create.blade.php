@extends('../layouts.app')

@section('title','Add Staff')

@section('header')
    <h1 class="text-center text-5xl text-red-600 font-bold my-8">
        Add Staff
    </h1>
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4">

    <!-- Card -->
    <div class="bg-white shadow-xl rounded-xl p-8">

        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">
                Add Staff
            </h2>

            <a
                href="{{ route('staff.index') }}"
                class="rounded-lg bg-gray-500 px-4 py-2 text-sm font-medium text-white
                       hover:bg-gray-600 transition"
            >
                ← Back
            </a>
        </div>

        <!-- Success message -->
        @if(session('status'))
            <div class="mb-6 rounded-lg bg-green-100 px-4 py-3 text-green-700">
                {{ session('status') }}
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('staff.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Title -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Title
                    </label>
                    <select
                        name="tit_id"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2
                               focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    >
                        @foreach ($titles as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->tit_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('tit_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Organization -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Organization
                    </label>
                    <select
                        name="org_id"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2
                               focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    >
                        @foreach ($organizations as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->org_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('org_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Firstname -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Firstname
                    </label>
                    <input
                        type="text"
                        name="fname"
                        placeholder="Firstname"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2
                               focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    >
                    @error('fname')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Lastname -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Lastname
                    </label>
                    <input
                        type="text"
                        name="lname"
                        placeholder="Lastname"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2
                               focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    >
                    @error('lname')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Submit -->
            <div class="mt-8 flex justify-end">
                <button
                    type="submit"
                    class="rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white
                           hover:bg-blue-700 transition shadow-md"
                >
                    Save Data
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
