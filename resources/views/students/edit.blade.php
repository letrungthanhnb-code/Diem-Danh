@extends('layouts.admin')

@section('title', 'Chỉnh sửa Sinh viên')
@section('header_title', 'Cập nhật thông tin Sinh viên')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('students.index') }}" class="text-blue-500 hover:text-blue-700 flex items-center font-medium transition">
                <i class="fas fa-arrow-left mr-2"></i> Quay lại danh sách
            </a>
        </div>

        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100">
            <div class="bg-yellow-500 p-4 text-white font-bold flex items-center shadow-md">
                <i class="fas fa-user-edit mr-2 text-xl"></i>
                Chỉnh sửa hồ sơ: {{ $student->name }}
            </div>

            <div class="p-8">
                <form action="{{ route('students.update', $student->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                        <div class="space-y-5">
                            <h3 class="text-yellow-600 font-bold border-b border-yellow-100 pb-2 text-sm uppercase tracking-wider">
                                <i class="fas fa-id-card mr-1"></i> Lý lịch trích ngang
                            </h3>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Họ và tên</label>
                                <input type="text" name="name" value="{{ old('name', $student->name) }}" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none transition font-semibold">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Giới tính</label>
                                    <select name="gender" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none transition">
                                        <option value="Nam" {{ old('gender', $student->gender) == 'Nam' ? 'selected' : '' }}>Nam</option>
                                        <option value="Nữ" {{ old('gender', $student->gender) == 'Nữ' ? 'selected' : '' }}>Nữ</option>
                                        <option value="Khác" {{ old('gender', $student->gender) == 'Khác' ? 'selected' : '' }}>Khác</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Ngày sinh</label>
                                    <input type="date" name="birthday" value="{{ old('birthday', $student->birthday) }}" required
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none transition">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Địa chỉ thường trú</label>
                                <input type="text" name="address" value="{{ old('address', $student->address) }}" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none transition">
                            </div>
                        </div>

                        <div class="space-y-5">
                            <h3 class="text-yellow-600 font-bold border-b border-yellow-100 pb-2 text-sm uppercase tracking-wider">
                                <i class="fas fa-user-shield mr-1"></i> Tài khoản & Liên lạc
                            </h3>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Email (Tài khoản)</label>
                                <input type="email" name="email" value="{{ old('email', $student->email) }}" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none transition">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1 text-red-500">Mật khẩu mới</label>
                                    <input type="password" name="password"
                                           class="w-full px-4 py-2 border border-dashed border-yellow-400 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none transition bg-yellow-50"
                                           placeholder="Để trống nếu giữ cũ">
                                    <p class="text-[10px] text-gray-400 mt-1 italic">* Chỉ nhập khi cần đổi</p>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">SĐT Cá nhân</label>
                                    <input type="text" name="phone_number" value="{{ old('phone_number', $student->phone_number) }}" required
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none transition">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">SĐT Phụ huynh</label>
                                <input type="text" name="parent_phone" value="{{ old('parent_phone', $student->parent_phone) }}" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none transition">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Lớp học hiện tại</label>
                                <select name="student_class_id" required class="w-full px-4 py-2 border-2 border-yellow-200 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none transition font-bold text-yellow-800">
                                    <option value="">-- Chọn lớp học --</option>
                                    @foreach($student_classes as $student_class)
                                        <option value="{{ $student_class->id }}" {{ old('student_class_id', $student->student_class_id) == $student_class->id ? 'selected' : '' }}>
                                            {{ $student_class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 p-5 bg-yellow-50 rounded-xl border border-yellow-100 flex items-center justify-between shadow-inner">
                        <div class="text-xs text-yellow-700 font-medium italic">
                            <i class="fas fa-info-circle mr-1"></i> ID Sinh viên: #{{ $student->id }}
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('students.index') }}" class="px-6 py-2 bg-white border border-gray-300 text-gray-600 rounded-lg hover:bg-gray-100 transition font-bold shadow-sm">
                                Hủy bỏ
                            </a>
                            <button type="submit" class="px-10 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 shadow-lg transform hover:-translate-y-1 transition font-bold uppercase tracking-widest">
                                <i class="fas fa-sync-alt mr-2"></i> Lưu thay đổi
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
