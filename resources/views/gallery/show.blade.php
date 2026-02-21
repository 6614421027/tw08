@extends('../layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-lg-12 margin-tb">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="text-3xl font-bold text-indigo-700">Gallery Detail</h2>

                <a class="btn btn-primary shadow-md px-4 py-2 rounded-lg hover:opacity-90 transition" 
                   href="{{ route('gallery.index') }}">
                    ← Back
                </a>
            </div>

        </div>
    </div>

    <div class="p-4 border rounded-lg shadow-md bg-white w-50">
        <ul class="list-unstyled text-lg">
            <li class="mb-2">
                <span class="font-semibold text-gray-700">ID:</span>
                <span class="text-gray-900">{{ $gallery->id }}</span>
            </li>

            <li>
                <span class="font-semibold text-gray-700">Description:</span>
                <span class="text-gray-900">{{ $gallery->name }}</span>
            </li>
        </ul>
    </div>
</div>
@endsection
