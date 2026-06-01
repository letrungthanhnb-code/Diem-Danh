@extends('layouts.admin')

@section('title', 'Danh sách Lớp học')
@section('header_title', 'Quản lý Lớp học')

@section('content')
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6 shadow-sm flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 flex justify-between items-center">
        <h3 class="text-lg font-bold text-gray-600">
            <i class="fas fa-users-class mr-2 text-blue-500"></i>
            Danh sách các lớp đang quản lý
        </h3>
        <a href="{{ route('student_classes.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition flex items-center">
            <i class="fas fa-plus-square mr-2"></i> Thêm lớp học mới
        </a>
    </div>

    <div class="bg-white shadow-xl rounded-xl overflow-hidden border border-gray-100">
        <table class="min-w-full leading-normal">
            <thead>
            <tr class="sidebar-item text-white text-xs uppercase tracking-wider">
                <th class="px-6 py-4 text-left w-20">ID</th>
                <th class="px-6 py-4 text-left">Tên Lớp</th>
                <th class="px-6 py-4 text-left">Chuyên ngành</th>
                <th class="px-6 py-4 text-left">Năm học / Khóa</th>
                <th class="px-6 py-4 text-center">Hành động</th>
            </tr>
            </thead>
            <tbody class="text-gray-600 text-sm">
            @forelse($student_classes as $student_class)
                <tr class="border-b border-gray-200 hover:bg-blue-50 transition">
                    <td class="px-6 py-4 text-left">
                        <span class="font-bold text-gray-800">#{{ $student_class->id }}</span>
                    </td>
                    <td class="px-6 py-4 text-left">
                        <div class="flex items-center">
                            <div class="w-9 h-9 rounded bg-blue-100 flex items-center justify-center text-blue-600 mr-3">
                                <i class="fas fa-chalkboard"></i>
                            </div>
                            <span class="font-bold text-gray-800 text-base">{{ $student_class->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-left">
                            <span class="text-blue-700 font-medium">
                                <i class="fas fa-graduation-cap mr-1 text-gray-400"></i>
                                {{ $student_class->major->name ?? 'Chưa có ngành' }}
                            </span>
                    </td>
                    <td class="px-6 py-4 text-left">
                            <span class="bg-blue-50 text-blue-600 py-1 px-3 rounded-full text-xs font-bold border border-blue-200">
                                <i class="far fa-calendar-alt mr-1"></i>
                                {{ $student_class->school_year->name ?? 'Chưa có năm học' }}
                            </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center space-x-4">
                            <a href="{{ route('student_classes.edit', $student_class->id) }}"
                               class="text-blue-500 hover:text-blue-800 font-bold transition flex items-center"
                               title="Chỉnh sửa lớp">
                                <i class="fas fa-edit mr-1"></i> Sửa
                            </a>

                            <form action="{{ route('student_classes.destroy', $student_class->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-500 hover:text-red-800 font-bold transition flex items-center"
                                        onclick="return confirm('Bạn chắc chắn muốn xóa lớp: {{ $student_class->name }}?')">
                                    <i class="fas fa-trash-alt mr-1"></i> Xóa
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">
                        <i class="fas fa-layer-group text-4xl mb-3 block"></i>
                        Hiện tại chưa có lớp học nào trong hệ thống.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 text-right pr-4">
        <p class="text-xs text-gray-400">
            Hiển thị {{ count($student_classes) }} lớp học
        </p>
    </div>
@endsection
