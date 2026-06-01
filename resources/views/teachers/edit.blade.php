@extends('layouts.admin')

@section('title', 'Chỉnh sửa Giảng viên')
@section('header_title', 'Cập nhật thông tin Giảng viên')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('teachers.index') }}" class="text-blue-500 hover:text-blue-700 flex items-center font-medium transition">
                <i class="fas fa-arrow-left mr-2"></i> Quay lại danh sách
            </a>
        </div>

        <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
            <div class="bg-yellow-500 p-4 text-white font-bold flex items-center">
                <i class="fas fa-user-edit mr-2"></i> Chỉnh sửa: {{ $teacher->name }}
            </div>

            <div class="p-8">
                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
                        <p class="font-bold">Lỗi nhập liệu:</p>
                        <ul class="list-disc pl-5 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('teachers.update', $teacher->id) }}" method="POST">
                    @csrf
                    @method('PUT') {{-- Bắt buộc phải có để Laravel hiểu đây là cập nhật --}}

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Họ và tên</label>
                            <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                <i class="fas fa-user"></i>
                            </span>
                                <input type="text" name="name" value="{{ old('name', $teacher->name) }}" required
                                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none transition">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Địa chỉ Email</label>
                            <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                <i class="fas fa-envelope"></i>
                            </span>
                                <input type="email" name="email" value="{{ old('email', $teacher->email) }}" required
                                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none transition">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Mật khẩu mới (Để trống nếu không đổi)</label>
                            <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                <i class="fas fa-key"></i>
                            </span>
                                <input type="password" name="password"
                                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none transition"
                                       placeholder="Nhập mật khẩu mới...">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Số điện thoại</label>
                            <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                <i class="fas fa-phone"></i>
                            </span>
                                <input type="text" name="phone_number" value="{{ old('phone_number', $teacher->phone_number) }}" required
                                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none transition">
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Chuyên ngành giảng dạy</label>
                            <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 border-r pr-2">
                                <i class="fas fa-graduation-cap"></i>
                            </span>
                                <select name="major_id" required
                                        class="w-full pl-12 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 appearance-none outline-none transition">
                                    <option value="">-- Chọn chuyên ngành --</option>
                                    @foreach($majors as $major)
                                        <option value="{{ $major->id }}" {{ (old('major_id', $teacher->major_id) == $major->id) ? 'selected' : '' }}>
                                            {{ $major->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 flex justify-end">
                        <a href="{{ route('teachers.index') }}" class="mr-4 px-6 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition font-bold text-center">
                            Hủy bỏ
                        </a>
                        <button type="submit" class="px-10 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 shadow-lg transform hover:-translate-y-1 transition font-bold uppercase tracking-wider">
                            Cập nhật giảng viên
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
