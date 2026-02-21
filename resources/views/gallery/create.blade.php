@extends('../layouts.app')

@section('content')
<div class="container mt-2">

    <div class="row items-center">
        <div class="col-lg-12 margin-tb flex justify-between items-center mb-4">
            <h2 class="text-3xl font-bold text-indigo-700">Add Tag</h2>

            <a class="btn btn-primary shadow-md hover:shadow-lg px-4 py-2 rounded-lg transition-all duration-200" 
               href="{{ route('gallery.index') }}">
                ← Back
            </a>
        </div>
    </div>

    @if(session('status'))
        <div class="alert alert-success mb-3 mt-1 shadow-sm rounded">
            {{ session('status') }}
        </div>
    @endif

    <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
        @csrf
        @method('POST')

        <div class="mb-4">
            <label class="block text-lg font-semibold text-gray-700 mb-1">Title Description:</label>

            <input class="w-full py-2 px-4 border border-gray-300 rounded-lg shadow-sm 
                         focus:ring-2 focus:ring-indigo-400 focus:border-indigo-500 transition duration-200"
                   name="name"
                   type="text"
                   placeholder="Tag Description">

            @error('name')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit"
                class="btn btn-primary mt-2 px-5 py-2 rounded-lg shadow-md hover:shadow-xl
                       bg-indigo-600 hover:bg-indigo-700 text-white transition-all duration-200">
            Submit
        </button>
    </form>
</div>
@endsection
