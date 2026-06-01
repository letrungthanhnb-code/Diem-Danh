@extends('layouts.admin')

@section('title', 'Thêm Chuyên ngành')
@section('header_title', 'Thêm mới Chuyên ngành')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('majors.index') }}" class="text-blue-500 hover:text-blue-700 flex items-center font-medium transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Quay lại danh sách
            </a>
        </div>

        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100">
            <div class="sidebar-item p-5 text-white font-bold flex items-center">
                <i class="fas fa-graduation-cap mr-3 text-xl"></i>
                Thông tin ngành đào tạo mới
            </div>

            <div class="p-10">
                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
                        <ul class="list-disc pl-5 text-sm font-medium">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('majors.store') }}" method="POST">
                    @csrf

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-3 uppercase tracking-wider">
                                Tên chuyên ngành
                            </label>
                            <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-blue-500 transition-colors">
                                <i class="fas fa-edit"></i>
                            </span>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                       class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-400 focus:ring-4 focus:ring-blue-100 outline-none transition-all duration-300"
                                       placeholder="Ví dụ: Công nghệ thông tin, Quản trị kinh doanh...">
                            </div>
                            <p class="mt-2 text-xs text-gray-400 italic">* Lưu ý: Tên ngành không được trùng lặp với các ngành đã có.</p>
                        </div>
                    </div>

                    <div class="mt-10 flex items-center justify-end space-x-4">
                        <button type="reset" class="px-6 py-3 text-gray-500 hover:text-gray-700 font-bold transition">
                            Xóa trắng
                        </button>
                        <button type="submit" class="px-8 py-3 bg-blue-500 text-white rounded-xl hover:bg-blue-600 shadow-lg shadow-blue-200 transform hover:-translate-y-1 transition-all duration-300 font-bold uppercase tracking-widest">
                            <i class="fas fa-save mr-2"></i> Lưu ngành mới
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
