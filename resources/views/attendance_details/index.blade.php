@extends('layouts.admin')

@section('title', 'Quản lý Điểm danh')

@section('content')
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6 shadow-sm">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif

    {{-- ==========================================
         TRƯỜNG HỢP 1: ĐANG XEM CHI TIẾT MỘT BUỔI HỌC CỤ THỂ
         ========================================== --}}
    @if(request()->has('attendance_id'))
        @php
            $current_attendance = $attendances->firstWhere('id', request('attendance_id'));
        @endphp

        <div class="mb-6 flex justify-between items-center">
            <h3 class="text-xl font-black text-gray-700 uppercase">
                <i class="fas fa-users mr-2 text-emerald-500"></i> Danh sách Sinh viên
            </h3>
            <a href="{{ route('attendance_details.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-2xl shadow-lg transition">
                <i class="fas fa-arrow-left mr-2"></i> Quay lại danh sách buổi
            </a>
        </div>

        @if($current_attendance)
            @php
                // --- LOGIC TÍNH PHẦN TRĂM TIẾN ĐỘ MÔN HỌC ---
                // Tìm toàn bộ các buổi học của môn này thuộc lớp này
                $allSessions = $attendances->where('subject_id', $current_attendance->subject_id)
                                           ->where('student_class_id', $current_attendance->student_class_id);
                $totalSessions = $allSessions->count();

                // Một buổi được tính là hoàn thành điểm danh nếu không còn bạn nào mang trạng thái 'Not Checked' hoặc để rỗng
                $completedSessions = $allSessions->filter(function($att) {
                    return $att->attendance_details->whereIn('status', ['Not Checked', ''])->count() === 0;
                })->count();

                $subjectProgress = $totalSessions > 0 ? round(($completedSessions / $totalSessions) * 100) : 0;
            @endphp

            <div class="bg-gradient-to-r from-emerald-600 to-teal-500 rounded-3xl p-6 mb-6 text-white shadow-lg">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
                    <div>
                        <h2 class="text-2xl font-black uppercase">{{ $current_attendance->student_class->name ?? 'N/A' }}</h2>
                        <p class="text-sm opacity-90 font-bold">{{ $current_attendance->subject->name ?? 'N/A' }}</p>
                        <p class="text-xs opacity-75 mt-1">Ngày: {{ \Carbon\Carbon::parse($current_attendance->attendance_date)->format('d/m/Y') }}</p>
                    </div>

                    {{-- Thanh hiển thị % tiến độ môn học --}}
                    <div class="bg-white/10 p-4 rounded-2xl border border-white/20">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-xs uppercase font-black tracking-wider"><i class="fas fa-tasks mr-1"></i> Tiến độ môn học</span>
                            <span class="text-sm font-black">{{ $subjectProgress }}%</span>
                        </div>
                        <div class="w-full bg-white/20 rounded-full h-2.5">
                            <div class="bg-white h-2.5 rounded-full shadow-md" style="width: {{ $subjectProgress }}%"></div>
                        </div>
                        <p class="text-[10px] mt-1.5 opacity-80 italic">* Đã hoàn thành điểm danh {{ $completedSessions }}/{{ $totalSessions }} buổi</p>
                    </div>

                    <div class="text-right">
                        <p class="text-[10px] uppercase font-bold tracking-widest opacity-75">Giảng viên</p>
                        <p class="text-lg font-black">{{ $current_attendance->teacher->name ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-xl rounded-[2rem] overflow-hidden">
                <table class="min-w-full">
                    <thead class="bg-gray-50 text-gray-400 text-[10px] uppercase tracking-widest">
                    <tr>
                        <th class="px-6 py-4 text-center">STT</th>
                        <th class="px-6 py-4 text-left">Sinh viên</th>
                        <th class="px-6 py-4 text-center">Chuyên cần môn</th>
                        <th class="px-6 py-4 text-center">Trạng thái điểm danh</th>
                        <th class="px-6 py-4 text-left">Ghi chú</th>
                        <th class="px-6 py-4 text-center">Thao tác</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                    @foreach($current_attendance->attendance_details as $index => $detail)
                        @php
                            // --- LOGIC TÍNH PHẦN TRĂM CHUYÊN CẦN CỦA TỪNG SINH VIÊN ---
                            $studentRecords = isset($attendanceStats) ? $attendanceStats->get($detail->student_id) : null;
                            $attendancePercentage = 100; // Mặc định chưa học buổi nào là 100%

                            if ($studentRecords) {
                                $totalValidSessions = $studentRecords->whereIn('status', ['Present', 'Late', 'Absent'])->count();
                                if ($totalValidSessions > 0) {
                                    $presentCount = $studentRecords->where('status', 'Present')->count();
                                    $lateCount = $studentRecords->where('status', 'Late')->count();

                                    // Muộn tính bằng 0.5 buổi có mặt
                                    $attendancePercentage = round((($presentCount + ($lateCount * 0.5)) / $totalValidSessions) * 100);
                                }
                            }
                        @endphp
                        <tr class="hover:bg-emerald-50/30 transition">
                            <td class="px-6 py-4 text-center text-gray-400 font-bold">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 font-bold text-gray-700">
                                {{ $detail->student->name ?? 'N/A' }}
                            </td>

                            {{-- Cột hiển thị % chuyên cần thay đổi màu sắc theo mức độ --}}
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-black shadow-sm
                                    {{ $attendancePercentage >= 80 ? 'bg-green-100 text-green-700' : '' }}
                                {{ $attendancePercentage >= 70 && $attendancePercentage < 80 ? 'bg-amber-100 text-amber-700' : '' }}
                                {{ $attendancePercentage < 70 ? 'bg-red-100 text-red-700' : '' }}">
                                    {{ $attendancePercentage }}%
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <form action="{{ route('attendance_details.update', $detail->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <select name="status" onchange="this.form.submit()"
                                            class="border-none rounded-lg text-[11px] font-black py-1 px-3 cursor-pointer shadow-sm focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500
                                            {{ $detail->status == 'Present' ? 'bg-green-100 text-green-700' : '' }}
                                            {{ $detail->status == 'Late' ? 'bg-amber-100 text-amber-700' : '' }}
                                            {{ $detail->status == 'Absent' ? 'bg-red-100 text-red-700' : '' }}
                                            {{ $detail->status == 'Not Checked' || empty($detail->status) ? 'bg-gray-100 text-gray-600' : '' }}">
                                        <option value="Not Checked" {{ $detail->status == 'Not Checked' || empty($detail->status) ? 'selected' : '' }}>-- Chưa điểm danh --</option>
                                        <option value="Present" {{ $detail->status == 'Present' ? 'selected' : '' }}>Có mặt</option>
                                        <option value="Late" {{ $detail->status == 'Late' ? 'selected' : '' }}>Đi muộn</option>
                                        <option value="Absent" {{ $detail->status == 'Absent' ? 'selected' : '' }}>Vắng mặt</option>
                                    </select>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-sm italic text-gray-400">{{ $detail->note ?? '---' }}</td>
                            <td class="px-6 py-4 text-center text-blue-400">
                                <a href="{{ route('attendance_details.edit', $detail->id) }}"><i class="fas fa-edit"></i></a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- ==========================================
             TRƯỜNG HỢP 2: HIỂN THỊ DANH SÁCH TỔNG QUÁT CÁC BUỔI ĐÃ TẠO
             ========================================== --}}
    @else
        <div class="mb-6 flex justify-between items-center">
            <h3 class="text-xl font-black text-gray-700 uppercase">Danh sách Buổi điểm danh</h3>
            <a href="{{ route('attendances.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded-2xl shadow-lg transition">
                <i class="fas fa-plus mr-2"></i> Tạo buổi mới
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($attendances as $attendance)
                @php
                    // Đếm số sinh viên chưa được tích điểm danh trong buổi này
                    $notCheckedCount = $attendance->attendance_details->whereIn('status', ['Not Checked', ''])->count();
                @endphp
                <div class="bg-white rounded-[2rem] p-6 shadow-md border border-gray-100 hover:shadow-xl transition transform hover:-translate-y-1">
                    <div class="flex justify-between items-start mb-4">
                        <span class="bg-emerald-100 text-emerald-700 text-[10px] font-black px-3 py-1 rounded-full uppercase">
                            {{ $attendance->student_class->name ?? 'N/A' }}
                        </span>
                        <span class="text-gray-400 text-xs font-bold italic">
                            <i class="far fa-calendar-alt mr-1"></i>{{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d/m/Y') }}
                        </span>
                    </div>

                    <h4 class="text-lg font-black text-gray-800 leading-tight mb-2">{{ $attendance->subject->name ?? 'N/A' }}</h4>
                    <p class="text-gray-500 text-sm mb-2"><i class="fas fa-user-tie mr-2"></i>{{ $attendance->teacher->name ?? 'Chưa có GV' }}</p>

                    {{-- Thông tin tiến trình điểm danh nội bộ của buổi học --}}
                    <div class="mb-4">
                        @if($notCheckedCount > 0)
                            <span class="inline-flex items-center text-[10px] font-bold bg-amber-50 text-amber-600 px-2.5 py-1 rounded-lg">
                                <i class="fas fa-exclamation-circle mr-1.5"></i> Còn {{ $notCheckedCount }} sinh viên chưa điểm danh
                            </span>
                        @else
                            <span class="inline-flex items-center text-[10px] font-bold bg-green-50 text-green-600 px-2.5 py-1 rounded-lg">
                                <i class="fas fa-check-double mr-1.5"></i> Đã hoàn thành điểm danh
                            </span>
                        @endif
                    </div>

                    <div class="flex justify-between items-center pt-4 border-t border-gray-50">
                        <div class="text-gray-400">
                            <span class="text-lg font-black text-emerald-500">{{ $attendance->attendance_details->count() }}</span>
                            <span class="text-[10px] uppercase font-bold">Sinh viên</span>
                        </div>
                        <a href="{{ route('attendance_details.index', ['attendance_id' => $attendance->id]) }}"
                           class="bg-emerald-500 text-white text-xs font-black px-4 py-2 rounded-xl hover:bg-emerald-600 transition shadow-md shadow-emerald-100">
                            ĐIỂM DANH <i class="fas fa-chevron-right ml-1"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-20 rounded-[3rem] text-center border-2 border-dashed border-gray-100">
                    <p class="text-gray-400 font-bold uppercase italic">Chưa có buổi học nào được tạo!</p>
                </div>
            @endforelse
        </div>
    @endif
@endsection
