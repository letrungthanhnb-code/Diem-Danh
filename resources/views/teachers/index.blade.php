@extends('layouts.admin')

@section('title', 'Danh sách Giảng viên')
@section('header_title', 'Quản lý Đội ngũ Giảng viên')

@section('content')
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6 shadow-sm flex items-center">
            <i class="fas fa-check-circle mr-2 text-lg"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 flex justify-between items-center">
        <h3 class="text-lg font-bold text-gray-600">
            <i class="fas fa-chalkboard-teacher mr-2 text-blue-500"></i>
            Danh sách cán bộ giảng dạy
        </h3>
        <a href="{{ route('teachers.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition flex items-center transform hover:-translate-y-1">
            <i class="fas fa-user-plus mr-2"></i> Thêm giảng viên mới
        </a>
    </div>

    <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
        <table class="min-w-full leading-normal">
            <thead>
            <tr class="sidebar-item text-white text-xs uppercase tracking-wider font-bold">
                <th class="px-5 py-4 text-left w-16">ID</th>
                <th class="px-5 py-4 text-left">Họ và Tên</th>
                <th class="px-5 py-4 text-left">Liên hệ</th>
                <th class="px-5 py-4 text-left">Chuyên ngành</th>
                <th class="px-5 py-4 text-center">Thao tác</th>
            </tr>
            </thead>
            <tbody class="text-gray-600 text-sm">
            @forelse($teachers as $teacher)
                <tr class="border-b border-gray-200 hover:bg-blue-50 transition duration-200">
                    <td class="px-5 py-4 text-left font-bold text-gray-400">
                        #{{ $teacher->id }}
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold mr-3 border border-blue-200">
                                {{ substr($teacher->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-gray-900 font-bold text-base">{{ $teacher->name }}</p>
                                <p class="text-xs text-gray-400 italic">Mã GV: GV-{{ $teacher->id + 100 }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex flex-col space-y-1">
                                <span class="flex items-center text-gray-700">
                                    <i class="far fa-envelope mr-2 text-blue-400 w-4"></i> {{ $teacher->email }}
                                </span>
                            <span class="flex items-center text-gray-700">
                                    <i class="fas fa-phone-alt mr-2 text-green-400 w-4"></i> {{ $teacher->phone_number }}
                                </span>
                        </div>
                    </td>
                    <td class="px-5 py-4 text-left">
                            <span class="bg-blue-50 text-blue-700 py-1 px-3 rounded-full text-xs font-bold border border-blue-100">
                                <i class="fas fa-graduation-cap mr-1"></i>
                                {{ $teacher->major->name ?? 'Chưa có ngành' }}
                            </span>
                    </td>
                    <td class="px-5 py-4 text-center">
                        <div class="flex justify-center space-x-4">
                            <a href="{{ route('teachers.edit', $teacher->id) }}"
                               class="text-blue-500 hover:text-blue-800 font-bold transition flex items-center"
                               title="Chỉnh sửa thông tin">
                                <i class="fas fa-edit mr-1"></i> Sửa
                            </a>

                            <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-500 hover:text-red-800 font-bold transition flex items-center"
                                        onclick="return confirm('Bạn có chắc chắn muốn xóa giảng viên: {{ $teacher->name }}?')">
                                    <i class="fas fa-trash-alt mr-1"></i> Xóa
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-5 py-12 text-center text-gray-400 italic">
                        <i class="fas fa-user-slash text-4xl mb-3 block"></i>
                        Dữ liệu giảng viên đang trống.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 text-right pr-4">
        <p class="text-xs text-gray-400 italic font-medium">
            Tổng cộng: <span class="text-blue-600 font-bold">{{ count($teachers) }}</span> giảng viên đang hoạt động
        </p>
    </div>
@endsection
