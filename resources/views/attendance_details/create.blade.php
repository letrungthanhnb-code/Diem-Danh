@extends('layouts.admin')

@section('title', 'Thêm sinh viên điểm danh')

@section('content')
    <div class="max-w-4xl mx-auto">
        {{-- Nút quay lại --}}
        <div class="mb-6">
            <a href="{{ route('attendance_details.index') }}" class="text-gray-500 hover:text-blue-600 transition font-bold flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Quay lại danh sách
            </a>
        </div>

        <div class="bg-gray-200 p-8 rounded-[2rem] shadow-inner">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-black text-gray-800 uppercase tracking-tighter">
                    Thêm sinh viên mới
                </h2>
                <i class="fas fa-user-plus text-gray-400 text-3xl"></i>
            </div>

            <form action="{{ route('attendance_details.store') }}" method="POST">
                @csrf

                {{-- Box chính chứa các ô nhập liệu --}}
                <div class="bg-cyan-400 p-6 rounded-2xl shadow-lg border-b-4 border-cyan-500 space-y-6">

                    {{-- Chọn buổi điểm danh --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase text-cyan-900 tracking-widest">Buổi học (ID)</label>
                            <select name="attendance_id" required class="w-full bg-white border-none rounded-xl p-3 text-sm shadow-sm focus:ring-2 focus:ring-blue-500 appearance-none">
                                <option value="">-- Chọn buổi học --</option>
                                @foreach($attendances as $attendance)
                                    <option value="{{ $attendance->id }}">
                                        ID: {{ $attendance->id }} - {{ $attendance->student_class->name ?? 'N/A' }} ({{ $attendance->attendance_date }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Chọn sinh viên --}}
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase text-cyan-900 tracking-widest">Sinh viên</label>
                            <select name="student_id" required class="w-full bg-white border-none rounded-xl p-3 text-sm shadow-sm focus:ring-2 focus:ring-blue-500 appearance-none">
                                <option value="">-- Chọn sinh viên --</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->student_code }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Hàng trạng thái và Ghi chú --}}
                    <div class="flex flex-col md:flex-row space-y-4 md:space-y-0 md:space-x-4 items-end">
                        {{-- Dropdown trạng thái có mũi tên --}}
                        <div class="w-full md:w-1/3 space-y-2">
                            <label class="block text-[10px] font-black uppercase text-cyan-900 tracking-widest">Trạng thái</label>
                            <div class="relative">
                                <select name="status" class="w-full bg-gray-100 border-none rounded-xl p-3 text-sm shadow-sm appearance-none cursor-pointer focus:ring-2 focus:ring-blue-500">
                                    <option value="Present">Đúng giờ</option>
                                    <option value="Late">Muộn</option>
                                    <option value="Absent">Nghỉ</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </div>
                            </div>
                        </div>

                        {{-- Ô Ghi chú --}}
                        <div class="w-full md:flex-1 space-y-2">
                            <label class="block text-[10px] font-black uppercase text-cyan-900 tracking-widest">Ghi chú buổi học</label>
                            <input type="text" name="note" placeholder="Nhập ghi chú tại đây..."
                                   class="w-full bg-gray-100 border-none rounded-xl p-3 text-sm shadow-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                {{-- Nút bấm lưu --}}
                <div class="mt-8 flex justify-end">
                    <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white font-black uppercase tracking-widest py-4 px-10 rounded-2xl shadow-xl transition transform hover:-translate-y-1 active:scale-95 flex items-center">
                        <i class="fas fa-save mr-2"></i> Lưu sinh viên
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        /* Làm đẹp các ô select trên trình duyệt */
        select {
            background-image: none !important;
        }
    </style>
@endsection
