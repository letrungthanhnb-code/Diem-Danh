@extends('layouts.admin')

@section('title', 'Thêm Sinh viên')
@section('header_title', 'Hồ sơ Sinh viên mới')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('students.index') }}" class="text-blue-500 hover:text-blue-700 flex items-center font-medium transition">
                <i class="fas fa-chevron-left mr-2"></i> Trở về danh sách
            </a>
        </div>

        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100">
            <div class="sidebar-item p-4 text-white font-bold flex items-center shadow-md">
                <i class="fas fa-user-graduate mr-2 text-xl"></i>
                Nhập thông tin chi tiết sinh viên
            </div>

            <div class="p-8">
                <form action="{{ route('students.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="space-y-4">
                            <h3 class="text-blue-600 font-bold border-b pb-2 text-sm uppercase tracking-wider">
                                <i class="fas fa-info-circle mr-1"></i> Thông tin cơ bản
                            </h3>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Họ và tên</label>
                                <input type="text" name="name" required value="{{ old('name') }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition" placeholder="Nguyễn Văn A">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Giới tính</label>
                                    <select name="gender" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition">
                                        <option value="Nam">Nam</option>
                                        <option value="Nữ">Nữ</option>
                                        <option value="Khác">Khác</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Ngày sinh</label>
                                    <input type="date" name="birthday" required value="{{ old('birthday') }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Địa chỉ thường trú</label>
                                <input type="text" name="address" required value="{{ old('address') }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition" placeholder="Số nhà, tên đường, TP...">
                            </div>
                        </div>

                        <div class="space-y-4">
                            <h3 class="text-blue-600 font-bold border-b pb-2 text-sm uppercase tracking-wider">
                                <i class="fas fa-address-book mr-1"></i> Liên lạc & Lớp học
                            </h3>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Email sinh viên</label>
                                <input type="email" name="email" required value="{{ old('email') }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition" placeholder="sv@st.com">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Mật khẩu</label>
                                    <input type="password" name="password" required
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition" placeholder="••••••••">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Số điện thoại</label>
                                    <input type="text" name="phone_number" required value="{{ old('phone_number') }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition" placeholder="09xxxxxxx">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">SĐT Phụ huynh (Khẩn cấp)</label>
                                <input type="text" name="parent_phone" required value="{{ old('parent_phone') }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition" placeholder="08xxxxxxx">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Lớp học</label>
                                <select name="student_class_id" required class="w-full px-4 py-2 border-2 border-blue-100 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition font-bold text-blue-700">
                                    <option value="">-- Chọn lớp học --</option>
                                    @foreach($student_classes as $student_class)
                                        <option value="{{ $student_class->id }}" {{ old('student_class_id') == $student_class->id ? 'selected' : '' }}>
                                            {{ $student_class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 p-4 bg-gray-50 rounded-xl border border-gray-100 flex items-center justify-between shadow-inner">
                        <p class="text-xs text-gray-400 italic">
                            * Vui lòng kiểm tra kỹ thông tin trước khi nhấn Lưu.
                        </p>
                        <div class="flex space-x-3">
                            <button type="reset" class="px-6 py-2 bg-white border border-gray-300 text-gray-600 rounded-lg hover:bg-gray-100 transition font-bold shadow-sm">
                                Hủy bỏ
                            </button>
                            <button type="submit" class="px-10 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 shadow-lg transform hover:-translate-y-1 transition font-bold uppercase tracking-widest">
                                <i class="fas fa-save mr-2"></i> Lưu sinh viên
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
