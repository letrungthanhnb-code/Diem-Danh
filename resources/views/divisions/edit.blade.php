@extends('layouts.admin')

@section('title', 'Chỉnh sửa Phân công')
@section('header_title', 'Cập nhật Lịch giảng dạy')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('divisions.index') }}" class="text-blue-500 hover:text-blue-700 flex items-center font-medium transition">
                <i class="fas fa-arrow-left mr-2"></i> Quay lại danh sách
            </a>
        </div>

        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100">
            <div class="bg-yellow-500 p-4 text-white font-bold flex items-center shadow-inner">
                <i class="fas fa-calendar-check mr-2 text-xl"></i>
                Chỉnh sửa phân công ID: #{{ $division->id }}
            </div>

            <div class="p-8">
                <form action="{{ route('divisions.update', $division->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        {{-- Cột trái: Nội dung --}}
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase text-xs">Môn học</label>
                                <select name="subject_id" id="subject_select" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none transition bg-white">
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}" data-duration="{{ $subject->duration }}" {{ $division->subject_id == $subject->id ? 'selected' : '' }}>
                                            {{ $subject->name }} ({{ $subject->duration }} giờ)
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase text-xs">Lớp học</label>
                                <select name="student_class_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none transition bg-white">
                                    @foreach($student_classes as $student_class)
                                        <option value="{{ $student_class->id }}" {{ $division->student_class_id == $student_class->id ? 'selected' : '' }}>
                                            {{ $student_class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase text-xs">Giảng viên phụ trách</label>
                                <select name="teacher_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none transition bg-white">
                                    @foreach($teachers as $teacher)
                                        <option value="{{ $teacher->id }}" {{ $division->teacher_id == $teacher->id ? 'selected' : '' }}>
                                            {{ $teacher->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Cột phải: Thời gian --}}
                        <div class="space-y-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2 uppercase text-xs">Ngày bắt đầu</label>
                                    <input type="date" name="start_date" id="start_date" required value="{{ $division->start_date }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-blue-600 mb-2 uppercase text-xs">Kết thúc (Auto)</label>
                                    <input type="date" name="end_date" id="end_date" required readonly value="{{ $division->end_date }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-blue-50 font-bold text-blue-700 outline-none cursor-not-allowed">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4 p-4 bg-orange-50 rounded-xl border border-orange-100">
                                <div>
                                    <label class="block text-sm font-bold text-orange-700 mb-2 uppercase text-xs italic">Từ mấy giờ</label>
                                    <input type="time" name="start_time" id="start_time" required value="{{ $division->start_time ? \Carbon\Carbon::parse($division->start_time)->format('H:i') : '' }}"
                                           class="w-full px-4 py-2 border border-orange-200 rounded-lg focus:ring-2 focus:ring-orange-400 outline-none transition">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-orange-700 mb-2 uppercase text-xs italic">Đến mấy giờ</label>
                                    <input type="time" name="end_time" id="end_time" required value="{{ $division->end_time ? \Carbon\Carbon::parse($division->end_time)->format('H:i') : '' }}"
                                           class="w-full px-4 py-2 border border-orange-200 rounded-lg focus:ring-2 focus:ring-orange-400 outline-none transition">
                                </div>
                            </div>
                        </div>

                        {{-- Chọn thứ để rải lại lịch --}}
                        <div class="md:col-span-2 bg-gray-50 p-6 rounded-xl border border-gray-200">
                            <h3 class="font-bold text-gray-700 mb-2 flex items-center text-sm">
                                <i class="fas fa-calendar-day mr-2 text-blue-500"></i> Lịch dạy cố định (Tích lại để cập nhật lịch chi tiết)
                            </h3>
                            <div class="flex flex-wrap gap-4">
                                @php $days = [1 => 'Thứ 2', 2 => 'Thứ 3', 3 => 'Thứ 4', 4 => 'Thứ 5', 5 => 'Thứ 6', 6 => 'Thứ 7', 0 => 'Chủ Nhật']; @endphp
                                @foreach($days as $val => $label)
                                    <label class="flex items-center space-x-2 cursor-pointer group">
                                        <input type="checkbox" name="days[]" value="{{ $val }}" class="day-checkbox w-5 h-5 text-blue-600 border-gray-300 rounded">
                                        <span class="text-sm font-medium text-gray-600 group-hover:text-blue-600 transition">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <p id="session-info" class="mt-3 text-xs text-blue-500 italic font-medium"></p>
                        </div>

                        {{-- XÁC NHẬN ADMIN --}}
                        <div class="md:col-span-2 bg-yellow-50 p-6 rounded-xl border border-yellow-200">
                            <label class="block text-sm font-bold text-yellow-800 mb-2 uppercase text-xs">Người xác nhận thay đổi:</label>
                            <select name="admin_id" required class="w-full md:w-1/2 px-4 py-2 border-2 border-yellow-300 rounded-lg focus:ring-2 focus:ring-yellow-400 outline-none transition font-bold text-yellow-900 bg-white">
                                @foreach($admins as $admin)
                                    <option value="{{ $admin->id }}" {{ $division->admin_id == $admin->id ? 'selected' : '' }}>
                                        {{ $admin->name }} (Quản trị viên)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-10 flex justify-end space-x-4 border-t pt-6">
                        <button type="submit" class="px-12 py-2 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 shadow-lg transition font-bold uppercase tracking-widest">
                            <i class="fas fa-save mr-2"></i> Cập nhật ngay
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const subjectSelect = document.getElementById('subject_select');
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const startTimeInput = document.getElementById('start_time');
            const endTimeInput = document.getElementById('end_time');
            const dayCheckboxes = document.querySelectorAll('.day-checkbox');
            const sessionInfo = document.getElementById('session-info');

            function calculate() {
                const duration = parseInt(subjectSelect.options[subjectSelect.selectedIndex]?.getAttribute('data-duration'));
                const startDateValue = startDateInput.value;
                const startTimeValue = startTimeInput.value;
                const endTimeValue = endTimeInput.value;
                const selectedDays = Array.from(dayCheckboxes).filter(i => i.checked).map(i => parseInt(i.value));

                if (duration && startDateValue && startTimeValue && endTimeValue && selectedDays.length > 0) {
                    // 1. Tính toán số giờ học của 1 buổi từ start_time và end_time linh hoạt
                    const [startHours, startMinutes] = startTimeValue.split(':').map(Number);
                    const [endHours, endMinutes] = endTimeValue.split(':').map(Number);

                    let hoursPerSession = (endHours + endMinutes / 60) - (startHours + startMinutes / 60);

                    // Xử lý nếu thời gian bị lệch âm (ví dụ học qua đêm)
                    if (hoursPerSession <= 0) {
                        hoursPerSession += 24;
                    }

                    // 2. Tính tổng số buổi học dựa trên số giờ thực tế của buổi đó
                    const totalSessions = Math.ceil(duration / hoursPerSession);

                    // 3. Vòng lặp tìm ngày kết thúc
                    let currentDate = new Date(startDateValue);
                    let sessionsCount = selectedDays.includes(currentDate.getDay()) ? 1 : 0;

                    while (sessionsCount < totalSessions) {
                        currentDate.setDate(currentDate.getDate() + 1);
                        if (selectedDays.includes(currentDate.getDay())) sessionsCount++;
                    }

                    // 4. Đưa dữ liệu lên UI
                    endDateInput.value = currentDate.toISOString().split('T')[0];
                    sessionInfo.textContent = `* Mỗi buổi học ${hoursPerSession.toFixed(1).replace('.0', '')} tiếng. Dự kiến tạo lại ${totalSessions} buổi học cho tổng ${duration} giờ môn học.`;
                } else {
                    // Nếu thiếu thông tin (chưa tích thứ), giữ nguyên giá trị end_date từ DB ban đầu hoặc để rỗng tùy logic rải lịch của bạn
                    sessionInfo.textContent = "* Hãy tích chọn lại các Thứ trong tuần để tính toán lại ngày Kết thúc tự động.";
                }
            }

            // Lắng nghe sự kiện thay đổi của tất cả các trường nhập liệu
            [subjectSelect, startDateInput, startTimeInput, endTimeInput].forEach(el => el.addEventListener('change', calculate));
            dayCheckboxes.forEach(cb => cb.addEventListener('change', calculate));

            // Tính toán ngay khi load trang
            calculate();
        });
    </script>
@endsection
