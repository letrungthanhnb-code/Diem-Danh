@extends('layouts.admin')

@section('title', 'Chỉnh sửa Khóa học')
@section('header_title', 'Cập nhật Niên khóa')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('school_years.index') }}" class="text-blue-500 hover:text-blue-700 flex items-center font-medium transition">
                <i class="fas fa-arrow-left mr-2"></i> Trở về danh sách
            </a>
        </div>

        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100">
            <div class="bg-yellow-500 p-4 text-white font-bold flex items-center shadow-md">
                <i class="fas fa-calendar-check mr-2 text-xl"></i>
                Chỉnh sửa: <span class="ml-1 italic font-normal underline">{{ $school_year->name }}</span>
            </div>

            <div class="p-8">
                <form action="{{ route('school_years.update', $school_year->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Tên khóa học</label>
                            <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-yellow-500 transition-colors">
                                <i class="fas fa-tag"></i>
                            </span>
                                <input type="text" name="name" value="{{ old('name', $school_year->name) }}" required
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-400 outline-none transition font-semibold"
                                       placeholder="Tên niên khóa...">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-yellow-700 mb-2 uppercase tracking-wide">Năm bắt đầu</label>
                                <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-hourglass-start"></i>
                                </span>
                                    <input type="text" name="start_year" value="{{ old('start_year', $school_year->start_year) }}" required
                                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-400 outline-none transition"
                                           placeholder="2024">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-yellow-700 mb-2 uppercase tracking-wide">Năm kết thúc</label>
                                <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-hourglass-end"></i>
                                </span>
                                    <input type="text" name="end_year" value="{{ old('end_year', $school_year->end_year) }}" required
                                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-400 outline-none transition"
                                           placeholder="2027">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 p-5 bg-yellow-50 rounded-2xl border border-yellow-100 flex items-center justify-between shadow-inner">
                        <div class="text-xs text-yellow-700 font-medium italic">
                            <i class="fas fa-info-circle mr-1"></i> ID Khóa học: #{{ $school_year->id }}
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('school_years.index') }}" class="px-6 py-2 text-gray-500 font-bold hover:bg-gray-100 rounded-lg transition text-center">
                                Hủy bỏ
                            </a>
                            <button type="submit" class="px-10 py-2 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 shadow-lg transform hover:-translate-y-1 transition font-bold uppercase tracking-widest flex items-center">
                                <i class="fas fa-sync-alt mr-2"></i> Cập nhật ngay
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
