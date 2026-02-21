@extends('layouts.app')

@section('title', 'Communities List')
@section('nav_title', 'Communities Management')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">รายการ Communities</h1>

    <a href="{{ route('Communities.create') }}"
       class="inline-flex items-center px-4 py-2 rounded-md bg-green-600 hover:bg-green-700 text-white text-sm font-medium">
        + เพิ่ม Communities ใหม่
    </a>
</div>

<div class="bg-white rounded-lg shadow border border-gray-200 overflow-x-auto">
    <table class="min-w-full">
        <thead class="bg-gray-100 border-b border-gray-200">
            <tr>
                <th class="px-4 py-2 text-left text-sm font-medium">ID</th>
                <th class="px-4 py-2 text-left text-sm font-medium">Name</th>
                <th class="px-4 py-2 text-left text-sm font-medium">Lat</th>
                <th class="px-4 py-2 text-left text-sm font-medium">Long</th>
                <th class="px-4 py-2 text-left text-sm font-medium">District</th>
                <th class="px-4 py-2 text-left text-sm font-medium">Province</th>
                <th class="px-4 py-2 text-center text-sm font-medium w-40">จัดการ</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($Communities as $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2 text-sm">{{ $item->id }}</td>
                    <td class="px-4 py-2 text-sm">{{ $item->name }}</td>
                    <td class="px-4 py-2 text-sm">{{ $item->lat }}</td>
                    <td class="px-4 py-2 text-sm">{{ $item->long }}</td>
                    <td class="px-4 py-2 text-sm">{{ $item->district }}</td>
                    <td class="px-4 py-2 text-sm">{{ $item->province }}</td>

                    <td class="px-4 py-2 text-center">
                        <div class="flex items-center justify-center space-x-2">

                            <a href="{{ route('Communities.show', $item->id) }}"
                               class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 rounded-md text-xs text-white">
                                Detail
                            </a>

                            <a href="{{ route('Communities.edit', $item->id) }}"
                               class="px-3 py-1 bg-blue-600 hover:bg-blue-700 rounded-md text-xs text-white">
                                Edit
                            </a>

                            <form action="{{ route('Communities.destroy', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('ยืนยันการลบรายการนี้?');">
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="px-3 py-1 bg-red-600 hover:bg-red-700 rounded-md text-xs text-white">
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

@endsection
