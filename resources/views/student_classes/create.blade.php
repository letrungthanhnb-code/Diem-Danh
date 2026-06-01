@extends('layouts.admin')

@section('title', 'Thêm Lớp học')
@section('header_title', 'Tạo mới Lớp học')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('student_classes.index') }}" class="text-blue-500 hover:text-blue-700 flex items-center font-medium transition">
                <i class="fas fa-arrow-left mr-2"></i> Quay lại danh sách lớp
            </a>
        </div>

        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100">
            <div class="sidebar-item p-4 text-white font-bold flex items-center shadow-md">
                <i class="fas fa-users mr-2 text-xl"></i>
                Thiết lập thông tin lớp học mới
            </div>

            <div class="p-8">
                <form action="{{ route('student_classes.store') }}" method="POST">
                    @csrf

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Tên lớp học</label>
                            <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-blue-500 transition-colors">
                                <i class="fas fa-id-card-alt"></i>
                            </span>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none transition"
                                       placeholder="Ví dụ: WD18301, IT1702...">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Chuyên ngành</label>
                                <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-graduation-cap"></i>
                                </span>
                                    <select name="major_id" required
                                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none transition bg-white font-medium appearance-none">
                                        <option value="">-- Chọn chuyên ngành --</option>
                                        @foreach($majors as $major)
                                            <option value="{{ $major->id }}" {{ old('major_id') == $major->id ? 'selected' : '' }}>
                                                {{ $major->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                                        <i class="fas fa-caret-down"></i>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Khóa / Năm học</label>
                                <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                                    <select name="school_year_id" required
                                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none transition bg-white font-medium appearance-none">
                                        <option value="">-- Chọn năm học --</option>
                                        @foreach($school_years as $school_year)
                                            <option value="{{ $school_year->id }}" {{ old('school_year_id') == $school_year->id ? 'selected' : '' }}>
                                                {{ $school_year->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                                        <i class="fas fa-caret-down"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 p-5 bg-gray-50 rounded-2xl border border-gray-100 flex items-center justify-between shadow-inner">
                    <span class="text-xs text-gray-400 italic font-medium">
                        <i class="fas fa-info-circle mr-1 text-blue-400"></i> Dữ liệu này dùng để quản lý sinh viên.
                    </span>
                        <div class="flex space-x-3">
                            <button type="reset" class="px-6 py-2 text-gray-500 font-bold hover:bg-gray-200 rounded-lg transition">
                                Xóa trắng
                            </button>
                            <button type="submit" class="px-10 py-2 bg-blue-500 text-white rounded-xl hover:bg-blue-600 shadow-lg transform hover:-translate-y-1 transition font-bold uppercase tracking-widest flex items-center">
                                <i class="fas fa-save mr-2"></i> Lưu lớp học
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
