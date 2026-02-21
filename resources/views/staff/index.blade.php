@extends('../layouts.app')

@section('title','Staff List')

@section('header')
    <h1 class="text-center text-5xl text-red-600 font-bold my-8">Tag</h1>
@endsection

@section('content')
<div class="max-w-6xl mx-auto px-4">

    <!-- Create button -->
    <div class="flex justify-end mb-6">
        <a
            href="{{ route('staff.create') }}"
            class="inline-flex items-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white
                   hover:bg-green-500 transition duration-200 shadow-md"
        >
            + Create Staff
        </a>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto bg-white rounded-xl shadow-lg">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">ID</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">ชื่อ</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">หน่วยงาน</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">จัดการ</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @foreach ($staffs as $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-800">
                        {{ $item->id }}
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-800">
                        {{ $item->title->tit_name }}
                        {{ $item->fname }}
                        {{ $item->lname }}
                    </td>

                    <td class="px-6 py-4 text-sm text-gray-800">
                        {{ $item->organization->org_name }}
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex justify-center gap-2">
                            <a
                                href="{{ route('staff.edit',$item->id) }}"
                                class="rounded-md bg-blue-500 px-3 py-1.5 text-xs font-medium text-white
                                       hover:bg-blue-600 transition"
                            >
                                Edit
                            </a>

                            <a
                                href="{{ route('staff.show',$item->id) }}"
                                class="rounded-md bg-yellow-400 px-3 py-1.5 text-xs font-medium text-black
                                       hover:bg-yellow-500 transition"
                            >
                                Detail
                            </a>

                            <form action="{{ route('staff.destroy',$item->id) }}" method="POST"
                                  onsubmit="return confirm('ยืนยันการลบข้อมูล?')">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="rounded-md bg-red-500 px-3 py-1.5 text-xs font-medium text-white
                                           hover:bg-red-600 transition"
                                >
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
