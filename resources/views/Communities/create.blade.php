@extends('layouts.app')

@section('title', 'Add Communities')
@section('nav_title', 'Communities Management')

@section('content')
    <div class="w-2/3 mx-auto my-10">

        {{-- หัวข้อหน้า --}}
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            Add Communities
        </h2>

        {{-- แสดงข้อความสำเร็จ ถ้ามี --}}
        @if ($message = session('success'))
            <div
                class="mb-6 bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md"
                role="alert"
            >
                <div class="flex">
                    <div class="py-1">
                        <svg
                            class="fill-current h-6 w-6 text-teal-500 mr-4"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 20 20"
                        >
                            <path
                                d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z"
                            />
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold">{{ $message }}</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- กล่องฟอร์ม --}}
        <div class="bg-white shadow-md rounded px-8 pt-6 pb-8">
            <form action="{{ route('Communities.store') }}" method="POST">
                @csrf

                {{-- ฟิลด์ Title Description --}}
                <div class="mb-4">
                    <label
                        for="name"
                        class="block text-gray-700 text-sm font-bold mb-2"
                    >
                        ชื่อ
                    </label>

                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        placeholder="โครงการพัฒนาชุมชนบ้านหนองบัว"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                               focus:outline-none focus:shadow-outline @error('name') border-red-500 @enderror"
                    >

                    @error('name')
                        <p class="text-red-500 text-xs italic mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label
                        for="name"
                        class="block text-gray-700 text-sm font-bold mb-2"
                    >
                        ละติจูด
                    </label>

                    <input
                        id="lat"
                        name="lat"
                        type="text"
                        value="{{ old('lat') }}"
                        placeholder="15.217835"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                               focus:outline-none focus:shadow-outline @error('lat') border-red-500 @enderror"
                    >

                    @error('lat')
                        <p class="text-red-500 text-xs italic mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label
                        for="long"
                        class="block text-gray-700 text-sm font-bold mb-2"
                    >
                        ลองจิจูด
                    </label>

                    <input
                        id="long"
                        name="long"
                        type="text"
                        value="{{ old('long') }}"
                        placeholder="104.893621"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                               focus:outline-none focus:shadow-outline @error('long') border-red-500 @enderror"
                    >

                    @error('long')
                        <p class="text-red-500 text-xs italic mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label
                        for="district"
                        class="block text-gray-700 text-sm font-bold mb-2"
                    >
                        อำเภอ
                    </label>

                    <input
                        id="district"
                        name="district"
                        type="text"
                        value="{{ old('district') }}"
                        placeholder="เมืองอุบลราชธานี"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                               focus:outline-none focus:shadow-outline @error('district') border-red-500 @enderror"
                    >

                    @error('district')
                        <p class="text-red-500 text-xs italic mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label
                        for="province"
                        class="block text-gray-700 text-sm font-bold mb-2"
                    >
                        จังหวัด
                    </label>

                    <input
                        id="province"
                        name="province"
                        type="text"
                        value="{{ old('province') }}"
                        placeholder="อุบลราชธานี"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
                               focus:outline-none focus:shadow-outline @error('province') border-red-500 @enderror"
                    >

                    @error('province')
                        <p class="text-red-500 text-xs italic mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- ปุ่ม Back ซ้าย / Submit ขวา --}}
                <div class="flex items-center justify-between mt-6">
                    <a
                        href="{{ route('Communities.index') }}"
                        class="font-bold rounded text-xs bg-gray-500 hover:bg-gray-600 text-white px-4 py-2"
                    >
                        Back
                    </a>

                    <button
                        type="submit"
                        class="font-bold rounded text-xs bg-blue-500 hover:bg-blue-600 text-white px-4 py-2"
                    >
                        Submit
                    </button>
                </div>

            </form>
        </div>

    </div>
@endsection
