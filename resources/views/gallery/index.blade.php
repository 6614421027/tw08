@extends('../layouts.app')

@section('galley','ebd-w0')

@section('header')
    <h1 class="text-center text-5xl font-bold text-indigo-600 drop-shadow-md py-6">
        Tag Management
    </h1>
@endsection

@section('content')
<div class="container mx-auto mt-6">

    <!-- Add Button -->
    <div class="flex justify-end mb-4">
        <a class="btn px-6 py-2 border border-indigo-500 text-indigo-600 bg-white rounded-xl shadow-md 
            hover:bg-indigo-500 hover:text-white hover:scale-105 transition duration-200"
            href="{{ route('gallery.create') }}"
>
            + Add Gallery
        </a>
    </div>

    <div class="overflow-x-auto shadow-lg rounded-xl border border-gray-200 bg-white">
        <table class="table table-zebra w-full">
            <thead class="bg-indigo-500 text-white text-lg">
                <tr>
                    <th class="py-3 text-center">ID</th>
                    <th class="py-3">คำอธิบาย</th>
                    <th class="py-3 text-center w-48">จัดการ</th>
                </tr>
            </thead>

            <tbody class="text-gray-700 text-base">
                @foreach ($gallery as $item)
                <tr class="hover:bg-indigo-50 transition duration-150">
                    <td class="text-center font-semibold">{{ $item->id }}</td>
                    <td>{{ $item->name }}</td>
                    <td class="text-center">
                        <div class="flex justify-center space-x-2">

                            <!-- Detail button -->
                            <a class="btn btn-sm border border-blue-500 text-blue-600 bg-white rounded-lg shadow 
                                hover:bg-blue-500 hover:text-white hover:scale-105 transition duration-200"
                                href="{{ route('gallery.show',$item->id) }}">
                                Detail
                            </a>

                            <!-- Edit button -->
                            <a class="btn btn-sm border border-yellow-500 text-yellow-600 bg-white rounded-lg shadow 
                                hover:bg-yellow-500 hover:text-white hover:scale-105 transition duration-200"
                                href="{{ route('gallery.edit',$item->id) }}">
                                Edit
                            </a>

                            <!-- Delete button -->
                            <form action="{{ route('gallery.destroy',$item->id) }}" method="POST"
                                  onsubmit="return confirm('ต้องการลบข้อมูลนี้หรือไม่?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="btn btn-sm border border-red-500 text-red-600 bg-white rounded-lg shadow 
                                    hover:bg-red-500 hover:text-white hover:scale-105 transition duration-200">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>
@endsection
