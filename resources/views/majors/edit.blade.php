@extends('layouts.admin')

@section('title', 'Chỉnh sửa Chuyên ngành')
@section('header_title', 'Cập nhật Chuyên ngành')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('majors.index') }}" class="text-blue-500 hover:text-blue-700 flex items-center font-medium transition">
                <i class="fas fa-chevron-left mr-2"></i> Quay lại danh sách
            </a>
        </div>

        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100">
            <div class="bg-yellow-500 p-5 text-white font-bold flex items-center shadow-inner">
                <i class="fas fa-edit mr-3 text-xl"></i>
                Chỉnh sửa: <span class="ml-1 italic font-normal underline">{{ $major->name }}</span>
            </div>

            <div class="p-10">
                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
                        <p class="font-bold mb-1">Cập nhật thất bại:</p>
                        <ul class="list-disc pl-5 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('majors.update', $major->id) }}" method="POST">
                    @csrf
                    @method('PUT') {{-- Bắt buộc phải có để Laravel chạy hàm Update --}}

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-3 uppercase tracking-wider">
                                Tên chuyên ngành hiện tại
                            </label>
                            <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-yellow-600 transition-colors">
                                <i class="fas fa-university"></i>
                            </span>
                                <input type="text" name="name" value="{{ old('name', $major->name) }}" required
                                       class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-yellow-400 focus:ring-4 focus:ring-yellow-100 outline-none transition-all duration-300 font-semibold text-gray-700"
                                       placeholder="Nhập tên ngành cần sửa...">
                            </div>
                            <p class="mt-2 text-xs text-gray-400 italic font-medium">
                                <i class="fas fa-info-circle mr-1"></i> ID Ngành: #{{ $major->id }} (Không thể thay đổi ID)
                            </p>
                        </div>
                    </div>

                    <div class="mt-10 flex items-center justify-end space-x-3">
                        <a href="{{ route('majors.index') }}" class="px-6 py-3 text-gray-500 hover:bg-gray-100 rounded-xl font-bold transition">
                            Hủy thay đổi
                        </a>
                        <button type="submit" class="px-10 py-3 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 shadow-lg shadow-yellow-100 transform hover:-translate-y-1 transition-all duration-300 font-bold uppercase tracking-widest flex items-center">
                            <i class="fas fa-sync-alt mr-2"></i> CẬP NHẬT NGAY
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
