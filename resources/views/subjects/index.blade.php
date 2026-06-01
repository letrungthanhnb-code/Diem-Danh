@extends('layouts.admin')

@section('title', 'Danh sách Môn học')
@section('header_title', 'Quản lý Môn học')

@section('content')
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-4 shadow-sm">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 flex justify-between items-center">
        <h3 class="text-lg font-bold text-gray-600 italic">Hệ thống chương trình đào tạo</h3>

        <a href="{{ route('subjects.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition flex items-center">
            <i class="fas fa-plus mr-2"></i> Thêm môn học
        </a>
    </div>

    <div class="bg-white shadow-xl rounded-xl overflow-hidden border border-gray-100">
        <table class="min-w-full leading-normal">
            <thead>
            <tr class="sidebar-item text-white text-xs uppercase tracking-wider">
                <th class="px-5 py-4 text-left w-20">ID</th>
                <th class="px-5 py-4 text-left">Môn học</th>
                <th class="px-5 py-4 text-center">Thời lượng</th>
                <th class="px-5 py-4 text-left">Chuyên ngành</th>
                <th class="px-5 py-4 text-center">Hành động</th>
            </tr>
            </thead>
            <tbody class="text-gray-600 text-sm">
            @foreach($subjects as $subject)
                <tr class="border-b border-gray-200 hover:bg-blue-50 transition">
                    <td class="px-5 py-4 text-left font-bold">
                        #{{ $subject->id }}
                    </td>
                    <td class="px-5 py-4 text-left">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 mr-3">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <span class="font-bold text-gray-800">{{ $subject->name }}</span>
                        </div>
                    </td>
                    <td class="px-5 py-4 text-center">
                            <span class="bg-gray-100 text-gray-600 py-1 px-3 rounded-full text-xs font-semibold">
                                <i class="far fa-clock mr-1"></i> {{ $subject->duration }} giờ
                            </span>
                    </td>
                    <td class="px-5 py-4 text-left">
                            <span class="text-blue-600 font-medium">
                                <i class="fas fa-graduation-cap mr-1 text-gray-400"></i>
                                {{ $subject->major->name ?? 'Chưa có ngành' }}
                            </span>
                    </td>
                    <td class="px-5 py-4 text-center">
                        <div class="flex justify-center space-x-4">
                            <a href="{{ route('subjects.edit', $subject->id) }}" class="text-blue-500 hover:text-blue-800 font-bold transition flex items-center">
                                <i class="fas fa-edit mr-1"></i> Sửa
                            </a>

                            <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-800 font-bold transition flex items-center"
                                        onclick="return confirm('Bạn có chắc chắn muốn xóa môn {{ $subject->name }}?')">
                                    <i class="fas fa-trash-alt mr-1"></i> Xóa
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    @if($subjects->isEmpty())
        <div class="bg-white p-10 text-center rounded-xl shadow-md mt-4">
            <p class="text-gray-400 italic">Chưa có môn học nào được cập nhật.</p>
        </div>
    @endif
@endsection
