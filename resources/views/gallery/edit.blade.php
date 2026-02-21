@extends('../layouts.app')

@section('content')
<div class="w-2/3 mx-auto my-10">

    {{-- Title --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-extrabold text-gray-700">Edit Gallery</h2>

        <a class="inline-block bg-green-500 hover:bg-green-600 transition-all text-white px-4 py-2 rounded-lg shadow-md hover:shadow-lg text-sm font-semibold"
           href="{{ route('gallery.index') }}">
            ← Back
        </a>
    </div>

    {{-- Success Message --}}
    @if ($message = Session::get('success'))
        <div class="bg-teal-100 border-l-4 border-teal-600 p-4 rounded shadow">
            <p class="text-teal-700 font-semibold">{{ $message }}</p>
        </div>
    @endif

    {{-- Card --}}
    <div class="bg-white shadow-xl rounded-lg p-8 mt-6 border border-gray-100">
        <form action="{{ route('gallery.update',$gallery->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Title Description
                </label>

                <input 
                    type="text" 
                    name="name"
                    value="{{ $gallery->name }}"
                    placeholder="Title Description"

                    class="w-full px-4 py-2 rounded-lg border border-gray-300 shadow-sm 
                           focus:outline-none focus:ring-2 focus:ring-blue-400 
                           focus:border-blue-400 transition"
                >

                @error('name')
                <div class="text-red-600 text-sm mt-2">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-6">
                <button 
                    type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg 
                           font-semibold shadow-md hover:shadow-lg transition-all">
                    Submit
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
