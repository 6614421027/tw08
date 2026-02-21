@extends('../layouts.app')

@section('content')
<div class="max-w-4xl mx-auto my-10 px-4">

    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl font-bold text-gray-800">
            Edit Staff
        </h2>

        <a
            href="{{ route('staff.index') }}"
            class="rounded-lg bg-green-500 px-5 py-2 text-sm font-semibold text-white
                   hover:bg-green-600 transition shadow"
        >
            ← Back
        </a>
    </div>

    <!-- Success message -->
    @if ($message = Session::get('success'))
        <div class="mb-6 rounded-lg border-l-4 border-teal-500 bg-teal-100 px-4 py-3 text-teal-800 shadow">
            <p class="font-semibold">{{ $message }}</p>
        </div>
    @endif

    <!-- Card -->
    <div class="bg-white rounded-xl shadow-lg p-8">
        <form action="{{ route('staff.update',$staff->id) }}" method="POST">
            @csrf
            @method('PUT')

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
                            <option
                                value="{{ $item->id }}"
                                @selected($item->id == $staff->tit_id)
                            >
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
                            <option
                                value="{{ $item->id }}"
                                @selected($item->id == $staff->org_id)
                            >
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
                        value="{{ $staff->fname }}"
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
                        value="{{ $staff->lname }}"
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
                    Update Data
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
