@extends('layouts.admin')

@section('title', 'Danh sách Khóa học')
@section('header_title', 'Quản lý Khóa học / Niên khóa')

@section('content')
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6 shadow-sm flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 flex justify-between items-center">
        <h3 class="text-lg font-bold text-gray-600">
            <i class="fas fa-calendar-alt mr-2 text-blue-500"></i>
            Quản lý các mốc niên khóa
        </h3>
        <a href="{{ route('school_years.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition flex items-center">
            <i class="fas fa-calendar-plus mr-2"></i> Thêm khóa học mới
        </a>
    </div>

    <div class="max-w-5xl mx-auto bg-white shadow-xl rounded-xl overflow-hidden border border-gray-100">
        <table class="min-w-full leading-normal">
            <thead>
            <tr class="sidebar-item text-white text-xs uppercase tracking-wider">
                <th class="px-6 py-4 text-left w-20">ID</th>
                <th class="px-6 py-4 text-left">Tên Khóa học</th>
                <th class="px-6 py-4 text-center">Năm bắt đầu</th>
                <th class="px-6 py-4 text-center">Năm kết thúc</th>
                <th class="px-6 py-4 text-center w-48">Hành động</th>
            </tr>
            </thead>
            <tbody class="text-gray-600 text-sm">
            @forelse($school_years as $school_year)
                <tr class="border-b border-gray-200 hover:bg-blue-50 transition">
                    <td class="px-6 py-4 text-left">
                        <span class="font-bold text-gray-800">#{{ $school_year->id }}</span>
                    </td>
                    <td class="px-6 py-4 text-left">
                        <div class="flex items-center">
                            <div class="w-9 h-9 rounded bg-blue-100 flex items-center justify-center text-blue-600 mr-3 shadow-sm">
                                <i class="fas fa-history"></i>
                            </div>
                            <span class="font-bold text-gray-800 text-base">{{ $school_year->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                            <span class="bg-green-50 text-green-700 py-1 px-3 rounded-md text-xs font-bold border border-green-200">
                                {{ $school_year->start_year }}
                            </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                            <span class="bg-red-50 text-red-700 py-1 px-3 rounded-md text-xs font-bold border border-red-200">
                                {{ $school_year->end_year }}
                            </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center space-x-4">
                            <a href="{{ route('school_years.edit', $school_year->id) }}"
                               class="text-blue-500 hover:text-blue-800 font-bold transition flex items-center"
                               title="Sửa niên khóa">
                                <i class="fas fa-edit mr-1"></i> Sửa
                            </a>

                            <form action="{{ route('school_years.destroy', $school_year->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-500 hover:text-red-800 font-bold transition flex items-center"
                                        onclick="return confirm('Xác nhận xóa khóa học: {{ $school_year->name }}?')">
                                    <i class="fas fa-trash-alt mr-1"></i> Xóa
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">
                        <i class="fas fa-hourglass-start text-4xl mb-3 block"></i>
                        Dữ liệu niên khóa đang trống.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="max-w-5xl mx-auto mt-4 text-right pr-4">
        <p class="text-xs text-gray-400 italic">
            Tổng cộng có {{ count($school_years) }} khóa học trong hệ thống
        </p>
    </div>
@endsection
