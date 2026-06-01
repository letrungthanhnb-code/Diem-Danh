@extends('layouts.admin')

@section('title', 'Sửa Điểm danh')
@section('header_title', 'Cập nhật Buổi học & Điểm danh')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('attendances.index') }}" class="text-blue-500 hover:text-blue-700 flex items-center font-medium transition">
                <i class="fas fa-chevron-left mr-2"></i> Quay lại nhật ký điểm danh
            </a>
        </div>

        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100">
            <div class="bg-amber-500 p-4 text-white font-bold flex items-center shadow-md">
                <i class="fas fa-edit mr-2 text-xl"></i>
                Chỉnh sửa thông tin buổi học #{{ $attendance->id }}
            </div>

            <div class="p-8">
                <form action="{{ route('attendances.update', $attendance->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                        <div class="space-y-6">
                            <h3 class="text-amber-600 font-bold border-b pb-2 text-sm uppercase tracking-wider">
                                <i class="fas fa-layer-group mr-1"></i> Đối tượng & Môn học
                            </h3>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Lớp học</label>
                                <select name="student_class_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-400 outline-none transition appearance-none bg-white font-medium">
                                    <option value="">-- Chọn lớp học --</option>
                                    @foreach($student_classes as $student_class)
                                        <option value="{{ $student_class->id }}" {{ old('student_class_id', $attendance->student_class_id) == $student_class->id ? 'selected' : '' }}>
                                            {{ $student_class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Giảng viên đứng lớp</label>
                                <select name="teacher_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-400 outline-none transition appearance-none bg-white">
                                    <option value="">-- Chọn giảng viên --</option>
                                    @foreach($teachers as $teacher)
                                        <option value="{{ $teacher->id }}" {{ old('teacher_id', $attendance->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                            {{ $teacher->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Môn học đào tạo</label>
                                <select name="subject_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-400 outline-none transition appearance-none bg-white">
                                    <option value="">-- Chọn môn học --</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}" {{ old('subject_id', $attendance->subject_id) == $subject->id ? 'selected' : '' }}>
                                            {{ $subject->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <h3 class="text-amber-600 font-bold border-b pb-2 text-sm uppercase tracking-wider">
                                <i class="fas fa-clock mr-1"></i> Thời gian lên lớp
                            </h3>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1 uppercase">Ngày điểm danh</label>
                                @php
                                    // Chuyển đổi định dạng ngày để input type="date" hiểu được (Y-m-d)
                                    try {
                                        $formattedDate = \Carbon\Carbon::parse($attendance->attendance_date)->format('Y-m-d');
                                    } catch (\Exception $e) {
                                        $formattedDate = $attendance->attendance_date;
                                    }
                                @endphp
                                <input type="date" name="attendance_date" value="{{ old('attendance_date', $formattedDate) }}" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-400 outline-none transition">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1 uppercase italic text-green-600">Giờ vào lớp</label>
                                    <input type="time" name="start_time" value="{{ old('start_time', $attendance->start_time) }}" required
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-400 outline-none transition bg-green-50">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1 uppercase italic text-red-600">Giờ ra về</label>
                                    <input type="time" name="end_time" value="{{ old('end_time', $attendance->end_time) }}" required
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-400 outline-none transition bg-red-50">
                                </div>
                            </div>

                            <div class="p-4 bg-amber-50 rounded-lg border border-amber-100 mt-4 text-xs text-amber-700 leading-relaxed">
                                <i class="fas fa-info-circle mr-1"></i> Bạn đang chỉnh sửa dữ liệu đã có. Hãy đảm bảo thông tin cập nhật là chính xác.
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 p-5 bg-gray-50 rounded-2xl border border-gray-100 flex items-center justify-between shadow-inner">
                    <span class="text-xs text-gray-400 italic">
                        * ID bản ghi: {{ $attendance->id }}
                    </span>
                        <div class="flex space-x-3">
                            <a href="{{ route('attendances.index') }}" class="px-6 py-2 text-gray-500 font-bold hover:bg-gray-200 rounded-lg transition text-center flex items-center">
                                Hủy bỏ
                            </a>
                            <button type="submit" class="px-10 py-2 bg-amber-600 text-white rounded-xl hover:bg-amber-700 shadow-lg transform hover:-translate-y-1 transition font-bold uppercase tracking-widest flex items-center">
                                <i class="fas fa-sync-alt mr-2"></i> Cập nhật dữ liệu
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
