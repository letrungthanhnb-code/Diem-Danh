@extends('layouts.admin')

@section('title', 'Tạo Điểm danh')
@section('header_title', 'Thiết lập Buổi học & Điểm danh')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('attendances.index') }}" class="text-blue-500 hover:text-blue-700 flex items-center font-medium transition">
                <i class="fas fa-chevron-left mr-2"></i> Quay lại nhật ký điểm danh
            </a>
        </div>

        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100">
            <div class="sidebar-item p-4 text-white font-bold flex items-center shadow-md">
                <i class="fas fa-calendar-check mr-2 text-xl"></i>
                Khai báo thông tin buổi học
            </div>

            <div class="p-8">
                <form action="{{ route('attendances.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                        <div class="space-y-6">
                            <h3 class="text-blue-600 font-bold border-b pb-2 text-sm uppercase tracking-wider">
                                <i class="fas fa-layer-group mr-1"></i> Đối tượng & Môn học
                            </h3>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Lớp học</label>
                                <select name="student_class_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition appearance-none bg-white font-medium">
                                    <option value="">-- Chọn lớp học --</option>
                                    @foreach($student_classes as $student_class)
                                        <option value="{{ $student_class->id }}" {{ old('student_class_id') == $student_class->id ? 'selected' : '' }}>
                                            {{ $student_class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Giảng viên đứng lớp</label>
                                <select name="teacher_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition appearance-none bg-white">
                                    <option value="">-- Chọn giảng viên --</option>
                                    @foreach($teachers as $teacher)
                                        <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                            {{ $teacher->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Môn học đào tạo</label>
                                <select name="subject_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition appearance-none bg-white">
                                    <option value="">-- Chọn môn học --</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                            {{ $subject->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <h3 class="text-blue-600 font-bold border-b pb-2 text-sm uppercase tracking-wider">
                                <i class="fas fa-clock mr-1"></i> Thời gian lên lớp
                            </h3>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Ngày điểm danh</label>
                                <input type="date" name="attendance_date" value="{{ old('attendance_date', date('Y-m-d')) }}" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1 uppercase italic text-green-600">Giờ vào lớp</label>
                                    <input type="time" name="start_time" value="{{ old('start_time') }}" required
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition bg-green-50">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1 uppercase italic text-red-600">Giờ ra về</label>
                                    <input type="time" name="end_time" value="{{ old('end_time') }}" required
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none transition bg-red-50">
                                </div>
                            </div>

                            <div class="p-4 bg-blue-50 rounded-lg border border-blue-100 mt-4 text-xs text-blue-600 leading-relaxed">
                                <i class="fas fa-lightbulb mr-1"></i> Lưu ý: Sau khi bấm <b>Lưu</b>, hệ thống sẽ tạo bản ghi điểm danh chính thức cho buổi học này.
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 p-5 bg-gray-50 rounded-2xl border border-gray-100 flex items-center justify-between shadow-inner">
                    <span class="text-xs text-gray-400 italic">
                        * Kiểm tra kỹ thông tin lớp & giảng viên.
                    </span>
                        <div class="flex space-x-3">
                            <button type="reset" class="px-6 py-2 text-gray-500 font-bold hover:bg-gray-200 rounded-lg transition">
                                Hủy bỏ
                            </button>
                            <button type="submit" class="px-10 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 shadow-lg transform hover:-translate-y-1 transition font-bold uppercase tracking-widest flex items-center">
                                <i class="fas fa-save mr-2"></i> Lưu buổi học
                                </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
