@extends('../layouts.app')


@section('activities','ebd-w0')


@section('header')
    <h1 class="text-center text-6xl text-red-600">Tag</h1>
@endsection
   
@section('content')
    <div class="container mx-auto">
        <div class="overflow-x-auto">
            <table class="table w-full">
                <thead>
                    <tr>
                        <th>name</th>
                        <th>data</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($activities as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->date }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
