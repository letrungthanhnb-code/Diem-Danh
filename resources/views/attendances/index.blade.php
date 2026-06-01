@extends('layouts.admin')
@section('title', isset($selectedClass) ? (isset($selectedSubject) ? 'Lớp ' . $selectedClass->name . ' - Môn ' . $selectedSubject->name : 'Môn học lớp ' . $selectedClass->name) : 'Danh mục Lớp học')

@section('content')
    {{-- Hiển thị thông báo thành công --}}
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-2xl mb-6 shadow-sm flex items-center">
            <i class="fas fa-check-circle mr-3"></i> <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    {{-- ==========================================
         TRƯỜNG HỢP 3: ĐANG XEM CHI TIẾT CÁC BUỔI HỌC CỦA MỘT MÔN CỤ THỂ
         ========================================== --}}
    @if(isset($selectedClass) && isset($selectedSubject))
        <div class="mb-8 flex justify-between items-end">
            <div>
                <a href="{{ route('attendances.subjects', $selectedClass->id) }}" class="text-blue-600 font-black text-[10px] uppercase tracking-widest hover:underline">
                    <i class="fas fa-chevron-left mr-1"></i> Quay lại danh mục môn học
                </a>
                <h3 class="text-3xl font-black text-gray-700 uppercase mt-2">Lớp: {{ $selectedClass->name }}</h3>
                <p class="text-blue-600 font-bold text-sm uppercase italic mt-1">Môn học: {{ $selectedSubject->name }}</p>
            </div>
            <a href="{{ route('attendances.create', ['student_class_id' => $selectedClass->id, 'subject_id' => $selectedSubject->id]) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-2xl shadow-lg transition transform hover:-translate-y-1">
                <i class="fas fa-plus-circle mr-2"></i> Thêm dạy bù
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($attendances as $attendance)
                <div class="bg-white rounded-[2.5rem] shadow-xl border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-300 group">
                    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-5 flex justify-between items-center">
                        <span class="bg-white/20 text-white text-[9px] font-black px-3 py-1 rounded-full uppercase">ID: #{{ $attendance->id }}</span>
                        <a href="{{ route('attendance_details.index', ['attendance_id' => $attendance->id]) }}" class="text-white hover:scale-110 transition">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                    <div class="p-7">
                        <h4 class="text-blue-800 font-black text-xl uppercase mb-4 truncate">{{ $selectedSubject->name }}</h4>
                        <div class="space-y-3 border-t border-gray-50 pt-5 text-sm font-bold text-gray-600">
                            <p><i class="fas fa-user-tie w-6 text-blue-400"></i> {{ $attendance->teacher->name ?? 'Chưa phân công' }}</p>
                            <p><i class="fas fa-calendar-alt w-6 text-emerald-400"></i> {{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d/m/Y') }}</p>
                            <p class="uppercase tracking-tighter"><i class="fas fa-clock w-6 text-orange-400"></i> {{ substr($attendance->start_time, 0, 5) }} - {{ substr($attendance->end_time, 0, 5) }}</p>
                        </div>
                        <a href="{{ route('attendance_details.index', ['attendance_id' => $attendance->id]) }}" class="mt-6 block w-full bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white py-3.5 rounded-2xl font-black text-xs uppercase tracking-widest transition-all border-2 border-blue-100 text-center">
                            Vào điểm danh
                        </a>
                    </div>
                    <div class="bg-gray-50/50 px-6 py-4 flex justify-between border-t border-gray-100">
                        <a href="{{ route('attendances.edit', $attendance->id) }}" class="flex-1 mr-2 bg-white hover:bg-amber-500 text-amber-500 hover:text-white border border-amber-200 font-black text-[9px] py-2 rounded-xl text-center transition">Sửa</a>
                        <form action="{{ route('attendances.destroy', $attendance->id) }}" method="POST" class="flex-1 ml-2">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full bg-white hover:bg-red-500 text-red-500 hover:text-white border border-red-200 font-black text-[9px] py-2 rounded-xl text-center transition uppercase" onclick="return confirm('Xóa buổi học này?')">Xóa</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center bg-gray-50 rounded-[3rem] border-4 border-dashed border-gray-100">
                    <p class="text-gray-400 font-black uppercase tracking-widest italic">Môn học này của lớp hiện tại chưa có dữ liệu buổi học.</p>
                </div>
            @endforelse
        </div>


        {{-- ==========================================
             TRƯỜNG HỢP 2: ĐANG XEM DANH SÁCH CÁC MÔN HỌC CỦA LỚP ĐƯỢC CHỌN
             ========================================== --}}
    @elseif(isset($selectedClass) && isset($subjects))
        <div class="mb-8">
            <a href="{{ route('attendances.index') }}" class="text-blue-600 font-black text-[10px] uppercase tracking-widest hover:underline">
                <i class="fas fa-chevron-left mr-1"></i> Quay lại danh mục lớp
            </a>
            <h3 class="text-3xl font-black text-gray-700 uppercase mt-2">Lớp: {{ $selectedClass->name }}</h3>
            <p class="text-gray-400 italic font-medium mt-1">Vui lòng chọn môn học bên dưới để xem lịch trình điểm danh chi tiết</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($subjects as $subject)
                <a href="{{ route('attendances.sessions', ['class_id' => $selectedClass->id, 'subject_id' => $subject->id]) }}" class="group">
                    <div class="bg-white p-8 rounded-[3rem] shadow-xl border-2 border-transparent hover:border-indigo-500 hover:shadow-2xl transition-all duration-500 text-center">
                        <div class="w-16 h-16 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 mx-auto group-hover:bg-indigo-600 group-hover:text-white transition-all shadow-sm">
                            <i class="fas fa-book text-2xl"></i>
                        </div>
                        <h4 class="text-2xl font-black text-gray-800 uppercase group-hover:text-indigo-600 transition-colors">{{ $subject->name }}</h4>
                        <div class="mt-4 inline-block bg-gray-100 px-4 py-1 rounded-full text-gray-400 font-bold text-[10px] uppercase tracking-widest group-hover:bg-indigo-50 group-hover:text-indigo-400">
                            Xem các buổi học
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-20 text-center bg-gray-50 rounded-[3rem] border-4 border-dashed border-gray-100">
                    <p class="text-gray-400 font-black uppercase tracking-widest italic">Lớp này hiện tại chưa được tạo lịch hay môn học nào.</p>
                </div>
            @endforelse
        </div>


        {{-- ==========================================
             TRƯỜNG HỢP 1: HIỂN THỊ DANH SÁCH LỚP HỌC (MẶC ĐỊNH KHI VÀO TRANG)
             ========================================== --}}
    @else
        <div class="mb-10 text-center">
            <h3 class="text-3xl font-black text-gray-800 uppercase tracking-widest">
                <i class="fas fa-th-list mr-2 text-blue-500"></i> lớp học có lịch
            </h3>
            <p class="text-gray-400 italic font-medium mt-2">Liệt kê các lớp đang có lịch học để điểm danh</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($classes as $class)
                {{-- Bấm vào lớp sẽ chuyển hướng sang danh sách môn học của lớp đó --}}
                <a href="{{ route('attendances.subjects', ['class_id' => $class->id]) }}" class="group">
                    <div class="bg-white p-8 rounded-[3rem] shadow-xl border-2 border-transparent hover:border-blue-500 hover:shadow-2xl transition-all duration-500 relative overflow-hidden text-center">
                        <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mb-6 mx-auto group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm">
                            <i class="fas fa-users text-2xl"></i>
                        </div>
                        <h4 class="text-2xl font-black text-gray-800 uppercase group-hover:text-blue-600 transition-colors">{{ $class->name }}</h4>
                        <div class="mt-4 inline-block bg-gray-100 px-4 py-1 rounded-full text-gray-400 font-bold text-[10px] uppercase tracking-widest group-hover:bg-blue-50 group-hover:text-blue-400">
                            {{ $class->attendance_count ?? 0 }} môn có lịch
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
@endsection
