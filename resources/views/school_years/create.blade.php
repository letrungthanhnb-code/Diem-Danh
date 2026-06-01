@extends('layouts.admin')

@section('title', 'Thêm Khóa học')
@section('header_title', 'Thiết lập Khóa học mới')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('school_years.index') }}" class="text-blue-500 hover:text-blue-700 flex items-center font-medium transition">
                <i class="fas fa-chevron-left mr-2"></i> Quay lại danh sách khóa học
            </a>
        </div>

        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100">
            <div class="sidebar-item p-4 text-white font-bold flex items-center shadow-md">
                <i class="fas fa-calendar-plus mr-2 text-xl"></i>
                Tạo mới niên khóa đào tạo
            </div>

            <div class="p-8">
                <form action="{{ route('school_years.store') }}" method="POST">
                    @csrf

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Tên khóa học</label>
                            <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-blue-500 transition-colors">
                                <i class="fas fa-tag"></i>
                            </span>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none transition"
                                       placeholder="Ví dụ: Khóa 18, Niên khóa 2024-2027...">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Năm bắt đầu</label>
                                <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-hourglass-start"></i>
                                </span>
                                    <input type="text" name="start_year" value="{{ old('start_year') }}" required
                                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none transition"
                                           placeholder="2024">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Năm kết thúc (Dự kiến)</label>
                                <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-hourglass-end"></i>
                                </span>
                                    <input type="text" name="end_year" value="{{ old('end_year') }}" required
                                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none transition"
                                           placeholder="2027">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 p-5 bg-gray-50 rounded-2xl border border-gray-100 flex items-center justify-between shadow-inner">
                        <div class="hidden md:block text-xs text-gray-400 italic">
                            <i class="fas fa-info-circle mr-1 text-blue-400"></i> Dữ liệu này dùng để phân loại lớp học theo năm.
                        </div>
                        <div class="flex space-x-3 w-full md:w-auto">
                            <button type="reset" class="flex-1 md:flex-none px-6 py-2 text-gray-500 font-bold hover:bg-gray-200 rounded-lg transition">
                                Hủy
                            </button>
                            <button type="submit" class="flex-1 md:flex-none px-10 py-2 bg-blue-500 text-white rounded-xl hover:bg-blue-600 shadow-lg transform hover:-translate-y-1 transition font-bold uppercase tracking-widest flex items-center justify-center">
                                <i class="fas fa-save mr-2"></i> Lưu khóa học
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
