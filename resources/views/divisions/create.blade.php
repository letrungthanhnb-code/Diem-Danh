@extends('layouts.admin')

@section('title', 'Thêm Phân công')
@section('header_title', 'Tạo Phân công giảng dạy mới')

@section('content')
    <div class="max-w-4xl mx-auto">
        <form action="{{ route('divisions.store') }}" method="POST">
            @csrf
            <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100">
                <div class="sidebar-item p-4 text-white font-bold flex items-center shadow-md bg-blue-600">
                    <i class="fas fa-calendar-alt mr-2"></i> Thiết lập lịch và thời gian chi tiết
                </div>

                <div class="p-8 space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        {{-- Cột trái: Nội dung --}}
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase text-xs">Môn học</label>
                                <select name="subject_id" id="subject_select" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none bg-white">
                                    <option value="">-- Chọn môn học --</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}" data-duration="{{ $subject->duration }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                            {{ $subject->name }} ({{ $subject->duration }} giờ)
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase text-xs">Lớp học</label>
                                <select name="student_class_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none bg-white">
                                    @foreach($student_classes as $student_class)
                                        <option value="{{ $student_class->id }}">{{ $student_class->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase text-xs">Giảng viên phụ trách</label>
                                <select name="teacher_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none bg-white">
                                    @foreach($teachers as $teacher)
                                        <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Cột phải: Thời gian --}}
                        <div class="space-y-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2 uppercase text-xs">Ngày bắt đầu</label>
                                    <input type="date" name="start_date" id="start_date" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-blue-600 mb-2 uppercase text-xs">Kết thúc (Tự động)</label>
                                    <input type="date" name="end_date" id="end_date" required readonly class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-blue-50 font-bold text-blue-700">
                                </div>
                            </div>

                            {{-- Ô chọn giờ được tối ưu hóa đồng bộ thuật toán tính toán --}}
                            <div class="grid grid-cols-2 gap-4 p-4 bg-orange-50 rounded-xl border border-orange-100">
                                <div>
                                    <label class="block text-sm font-bold text-orange-700 mb-2 uppercase text-xs italic">Từ mấy giờ</label>
                                    <input type="time" name="start_time" id="start_time" required class="w-full px-4 py-2 border border-orange-200 rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-orange-700 mb-2 uppercase text-xs italic">Đến mấy giờ</label>
                                    <input type="time" name="end_time" id="end_time" required class="w-full px-4 py-2 border border-orange-200 rounded-lg">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Bảng chọn thứ trong tuần --}}
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                        <h3 class="font-bold text-gray-700 mb-4 flex items-center text-sm">
                            <i class="fas fa-calendar-day mr-2 text-blue-500"></i> Lịch học cố định hàng tuần
                        </h3>
                        <div class="flex flex-wrap gap-4">
                            @php $days = [1 => 'Thứ 2', 2 => 'Thứ 3', 3 => 'Thứ 4', 4 => 'Thứ 5', 5 => 'Thứ 6', 6 => 'Thứ 7', 0 => 'Chủ Nhật']; @endphp
                            @foreach($days as $val => $label)
                                <label class="flex items-center space-x-2 cursor-pointer group">
                                    <input type="checkbox" name="days[]" value="{{ $val }}" class="day-checkbox w-5 h-5 text-blue-600 border-gray-300 rounded">
                                    <span class="text-sm font-medium text-gray-600 group-hover:text-blue-600">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        <p id="session-info" class="mt-3 text-xs text-blue-500 italic font-medium"></p>
                    </div>

                    {{-- PHẦN CHỌN ADMIN --}}
                    <div class="bg-indigo-50 p-6 rounded-xl border border-indigo-100">
                        <label class="block text-sm font-bold text-indigo-700 mb-2 italic uppercase text-xs tracking-wider">Xác nhận danh tính người phân công:</label>
                        <select name="admin_id" required class="w-full md:w-1/2 px-4 py-2 border-2 border-indigo-200 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none font-bold text-indigo-800 bg-white">
                            <option value="">-- Chọn Admin thực hiện --</option>
                            @foreach($admins as $admin)
                                <option value="{{ $admin->id }}" {{ (old('admin_id') == $admin->id || session('admin_id') == $admin->id) ? 'selected' : '' }}>
                                    {{ $admin->name }} (Quản trị viên)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex justify-end space-x-4 border-t pt-6">
                        <button type="submit" class="px-12 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 shadow-lg font-bold uppercase tracking-widest transition">
                            Xác nhận phân công
                        </button>
                    </div>
                </div>
            </div>
        </form>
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
                    // 1. Tính toán số giờ học của 1 buổi từ start_time và end_time
                    const [startHours, startMinutes] = startTimeValue.split(':').map(Number);
                    const [endHours, endMinutes] = endTimeValue.split(':').map(Number);

                    let hoursPerSession = (endHours + endMinutes / 60) - (startHours + startMinutes / 60);

                    // Nếu thời gian kết thúc nhỏ hơn bắt đầu (ví dụ học qua đêm), điều chỉnh lại
                    if (hoursPerSession <= 0) {
                        hoursPerSession += 24;
                    }

                    // 2. Tính tổng số buổi học dựa trên số giờ thực tế học được của mỗi buổi
                    const totalSessions = Math.ceil(duration / hoursPerSession);

                    // 3. Vòng lặp tìm ngày kết thúc dựa trên lịch học hàng tuần
                    let currentDate = new Date(startDateValue);
                    let sessionsCount = selectedDays.includes(currentDate.getDay()) ? 1 : 0;

                    while (sessionsCount < totalSessions) {
                        currentDate.setDate(currentDate.getDate() + 1);
                        if (selectedDays.includes(currentDate.getDay())) sessionsCount++;
                    }

                    // 4. Đẩy kết quả hiển thị lên màn hình
                    endDateInput.value = currentDate.toISOString().split('T')[0];
                    sessionInfo.textContent = `* Mỗi buổi học ${hoursPerSession.toFixed(1).replace('.0', '')} tiếng. Hệ thống dự kiến tạo ${totalSessions} buổi học để hoàn thành ${duration} giờ môn học.`;
                } else {
                    endDateInput.value = "";
                    sessionInfo.textContent = "";
                }
            }

            // Gắn sự kiện bắt thay đổi cho tất cả các ô nhập liệu liên quan
            [subjectSelect, startDateInput, startTimeInput, endTimeInput].forEach(el => el.addEventListener('change', calculate));
            dayCheckboxes.forEach(cb => cb.addEventListener('change', calculate));
        });
    </script>
@endsection
