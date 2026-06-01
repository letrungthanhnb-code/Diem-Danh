@extends('layouts.admin')

@section('title', 'Chỉnh sửa Môn học')
@section('header_title', 'Cập nhật nội dung Môn học')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('subjects.index') }}" class="text-blue-500 hover:text-blue-700 flex items-center font-medium transition">
                <i class="fas fa-arrow-left mr-2"></i> Quay lại danh sách môn học
            </a>
        </div>

        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100">
            <div class="bg-yellow-500 p-4 text-white font-bold flex items-center shadow-md">
                <i class="fas fa-book-open mr-2 text-xl"></i>
                Chỉnh sửa môn: <span class="ml-1 italic font-normal underline">{{ $subject->name }}</span>
            </div>

            <div class="p-8">
                <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Tên môn học</label>
                            <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                <i class="fas fa-edit"></i>
                            </span>
                                <input type="text" name="name" value="{{ old('name', $subject->name) }}" required
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-400 outline-none transition font-semibold"
                                       placeholder="Nhập tên môn học...">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide text-yellow-700">Thời lượng hiện tại</label>
                                <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-clock"></i>
                                </span>
                                    <input type="text" name="duration" value="{{ old('duration', $subject->duration) }}" required
                                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-400 outline-none transition"
                                           placeholder="Ví dụ: 45 tiết...">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide text-yellow-700">Chuyên ngành đào tạo</label>
                                <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-graduation-cap"></i>
                                </span>
                                    <select name="major_id" required
                                            class="w-full pl-10 pr-4 py-3 border-2 border-yellow-100 rounded-xl focus:ring-2 focus:ring-yellow-400 outline-none transition bg-white font-medium">
                                        <option value="">-- Chọn chuyên ngành --</option>
                                        @foreach($majors as $major)
                                            <option value="{{ $major->id }}" {{ old('major_id', $subject->major_id) == $major->id ? 'selected' : '' }}>
                                                {{ $major->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 p-5 bg-yellow-50 rounded-2xl border border-yellow-100 flex items-center justify-between shadow-inner">
                    <span class="text-xs text-yellow-600 font-medium italic">
                        <i class="fas fa-history mr-1"></i> ID Môn học: #{{ $subject->id }}
                    </span>
                        <div class="flex space-x-3">
                            <a href="{{ route('subjects.index') }}" class="px-6 py-2 text-gray-500 font-bold hover:bg-gray-100 rounded-lg transition text-center">
                                Hủy bỏ
                            </a>
                            <button type="submit" class="px-10 py-2 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 shadow-lg transform hover:-translate-y-1 transition font-bold uppercase tracking-widest flex items-center">
                                <i class="fas fa-sync-alt mr-2"></i> Cập nhật môn học
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
