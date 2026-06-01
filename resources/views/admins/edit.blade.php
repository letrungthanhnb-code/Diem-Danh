@extends('layouts.admin')

@section('title', 'Chỉnh sửa Admin')
@section('header_title', 'Chỉnh sửa tài khoản Admin')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md border-t-4 border-yellow-400">
        <div class="flex items-center mb-6">
            <a href="{{ route('admins.index') }}" class="text-blue-500 hover:text-blue-700 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h3 class="text-xl font-bold text-gray-700">Cập nhật thông tin: {{ $admin->name }}</h3>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admins.update', $admin->id) }}" method="POST">
            @csrf
            @method('PUT') {{-- BẮT BUỘC phải có dòng này để Laravel chạy hàm update --}}

            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Họ và tên</label>
                    <input type="text" name="name" value="{{ old('name', $admin->name) }}"
                           class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-300 focus:outline-none"
                           placeholder="Nhập họ tên..." required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Địa chỉ Email</label>
                    <input type="email" name="email" value="{{ old('email', $admin->email) }}"
                           class="w-full px-4 py-2 border rounded-md bg-gray-50 focus:outline-none"
                           placeholder="admin@example.com" required>
                    <p class="text-xs text-gray-400 mt-1">* Email nên là duy nhất và hạn chế thay đổi.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu mới (Để trống nếu không đổi)</label>
                    <input type="password" name="password"
                           class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-300 focus:outline-none"
                           placeholder="••••••••">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number', $admin->phone_number) }}"
                           class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-blue-300 focus:outline-none"
                           placeholder="09xx xxx xxx">
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-3">
                <a href="{{ route('admins.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">Hủy bỏ</a>
                <button type="submit" class="px-6 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 shadow-md font-bold transition">
                    CẬP NHẬT NGAY
                </button>
            </div>
        </form>
    </div>
@endsection
