@extends('layouts.admin')

@section('title', 'Danh sách Chuyên ngành')
@section('header_title', 'Quản lý Chuyên ngành')

@section('content')
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6 shadow-sm">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        </div>
    @endif

    <div class="mb-6 flex justify-between items-center">
        <h3 class="text-lg font-bold text-gray-600">
            <i class="fas fa-list-ul mr-2 text-blue-500"></i>
            Tất cả ngành đào tạo
        </h3>
        <a href="{{ route('majors.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition flex items-center">
            <i class="fas fa-plus-circle mr-2"></i> Thêm ngành mới
        </a>
    </div>

    <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-xl overflow-hidden border border-gray-100">
        <table class="min-w-full leading-normal">
            <thead>
            <tr class="sidebar-item text-white text-xs uppercase tracking-wider">
                <th class="px-6 py-4 text-left w-24">Mã ngành</th>
                <th class="px-6 py-4 text-left">Tên chuyên ngành</th>
                <th class="px-6 py-4 text-center w-48">Hành động</th>
            </tr>
            </thead>
            <tbody class="text-gray-600 text-sm">
            @forelse($majors as $major)
                <tr class="border-b border-gray-200 hover:bg-blue-50 transition">
                    <td class="px-6 py-4">
                        <span class="font-bold text-gray-800">#{{ $major->id }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded bg-blue-100 flex items-center justify-center text-blue-500 mr-3">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <span class="font-semibold text-gray-700 text-base">{{ $major->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center space-x-4">
                            <a href="{{ route('majors.edit', $major->id) }}"
                               class="text-blue-500 hover:text-blue-800 font-bold flex items-center transition"
                               title="Chỉnh sửa">
                                <i class="fas fa-edit mr-1"></i> Sửa
                            </a>

                            <form action="{{ route('majors.destroy', $major->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-500 hover:text-red-800 font-bold flex items-center transition"
                                        onclick="return confirm('Xác nhận xóa ngành: {{ $major->name }}?')">
                                    <i class="fas fa-trash-alt mr-1"></i> Xóa
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-6 py-10 text-center text-gray-400 italic">
                        <i class="fas fa-info-circle mr-1"></i> Hiện chưa có ngành nào trong danh sách.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="max-w-4xl mx-auto mt-4 text-right">
        <p class="text-xs text-gray-400 italic">Tổng cộng: {{ count($majors) }} ngành đào tạo</p>
    </div>
@endsection
