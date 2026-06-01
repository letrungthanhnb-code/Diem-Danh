@extends('layouts.admin')

@section('title', 'Danh sách Sinh viên')
@section('header_title', 'Quản lý Sinh viên')

@section('content')
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-4 shadow-sm">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        </div>
    @endif

    <div class="mb-6 flex justify-between items-center">
        <div class="relative w-64">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                <i class="fas fa-search"></i>
            </span>
            <input type="text" placeholder="Tìm kiếm sinh viên..."
                   class="pl-10 pr-4 py-2 border rounded-lg w-full focus:outline-none focus:ring-2 focus:ring-blue-300">
        </div>

        <a href="{{ route('students.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition flex items-center">
            <i class="fas fa-user-plus mr-2"></i> Thêm sinh viên
        </a>
    </div>

    <div class="bg-white shadow-xl rounded-xl overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="min-w-full leading-normal">
                <thead>
                <tr class="sidebar-item text-white text-xs uppercase tracking-wider">
                    <th class="px-5 py-3 text-left">Mã SV</th>
                    <th class="px-5 py-3 text-left">Thông tin cơ bản</th>
                    <th class="px-5 py-3 text-left">Liên hệ</th>
                    <th class="px-5 py-3 text-left">Lớp học</th>
                    <th class="px-5 py-3 text-left">Thông tin khác</th>
                    <th class="px-5 py-3 text-center">Hành động</th>
                </tr>
                </thead>
                <tbody class="text-gray-600 text-sm">
                @foreach($students as $student)
                    <tr class="border-b border-gray-200 hover:bg-blue-50 transition">
                        <td class="px-5 py-4">
                            <span class="font-bold text-gray-800">#{{ $student->id }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-10 h-10 hidden md:block">
                                    <img class="w-full h-full rounded-full border border-gray-200"
                                         src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=random" alt="">
                                </div>
                                <div class="ml-3">
                                    <p class="text-blue-700 font-bold whitespace-no-wrap">{{ $student->name }}</p>
                                    <p class="text-gray-400 text-xs">{{ $student->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <p class="whitespace-no-wrap"><i class="fas fa-phone text-xs text-gray-400 mr-1"></i> {{ $student->phone_number }}</p>
                            <p class="text-xs text-gray-500 mt-1"><i class="fas fa-user-friends text-xs text-gray-400 mr-1"></i> Bố mẹ: {{ $student->parent_phone }}</p>
                        </td>
                        <td class="px-5 py-4">
                                <span class="relative inline-block px-3 py-1 font-semibold text-blue-900 leading-tight">
                                    <span aria-hidden class="absolute inset-0 bg-blue-200 opacity-50 rounded-full"></span>
                                    <span class="relative text-xs">{{ $student->student_class->name ?? 'Chưa có lớp' }}</span>
                                </span>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-xs"><b>GT:</b> {{ $student->gender }}</p>
                            <p class="text-xs"><b>Sinh:</b> {{ $student->birthday }}</p>
                            <p class="text-xs text-gray-400 italic mt-1 truncate w-32" title="{{ $student->address }}">
                                <i class="fas fa-map-marker-alt"></i> {{ $student->address }}
                            </p>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <div class="flex justify-center space-x-3">
                                <a href="{{ route('students.edit', $student->id) }}" class="text-blue-500 hover:text-blue-800 font-bold">
                                    <i class="fas fa-edit"></i> Sửa
                                </a>
                                <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-800 font-bold"
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa sinh viên {{ $student->name }}?')">
                                        <i class="fas fa-trash"></i> Xóa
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
