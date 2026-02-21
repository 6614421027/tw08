@extends('layouts.app')

@section('title', 'Edit Communities')

@section('content')
<div class="w-2/3 mx-auto my-10">

    <h2 class="text-2xl font-bold text-center mb-6">
        Edit Communities
    </h2>

    <div class="bg-white shadow-md rounded px-8 pt-6 pb-8">

        <form action="{{ route('Communities.update', $Community->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Name --}}
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $Community->name) }}"
                    placeholder="Name"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                           focus:outline-none focus:shadow-outline @error('name') border-red-500 @enderror"
                >

                @error('name')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Lat --}}
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Latitude
                </label>

                <input
                    type="text"
                    name="lat"
                    value="{{ old('lat', $Community->lat) }}"
                    placeholder="Latitude"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                           focus:outline-none focus:shadow-outline @error('lat') border-red-500 @enderror"
                >

                @error('lat')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Long --}}
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Longitude
                </label>

                <input
                    type="text"
                    name="long"
                    value="{{ old('long', $Community->long) }}"
                    placeholder="Longitude"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                           focus:outline-none focus:shadow-outline @error('long') border-red-500 @enderror"
                >

                @error('long')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- District --}}
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    District
                </label>

                <input
                    type="text"
                    name="district"
                    value="{{ old('district', $Community->district) }}"
                    placeholder="District"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                           focus:outline-none focus:shadow-outline @error('district') border-red-500 @enderror"
                >

                @error('district')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Province --}}
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Province
                </label>

                <input
                    type="text"
                    name="province"
                    value="{{ old('province', $Community->province) }}"
                    placeholder="Province"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                           focus:outline-none focus:shadow-outline @error('province') border-red-500 @enderror"
                >

                @error('province')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- ปุ่ม Back / Submit --}}
            <div class="flex items-center justify-between mt-6">

                <a
                    href="{{ route('Communities.index') }}"
                    class="font-bold rounded text-xs bg-green-500 hover:bg-green-500/80 text-white px-4 py-2"
                >
                    Back
                </a>

                <button
                    type="submit"
                    class="font-bold rounded text-xs bg-blue-500 hover:bg-blue-500/80 text-white px-4 py-2"
                >
                    Submit
                </button>
            </div>

        </form>

    </div>

</div>
@endsection