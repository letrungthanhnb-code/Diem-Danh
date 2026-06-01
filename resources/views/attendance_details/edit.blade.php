@extends('layouts.admin')

@section('title', 'Chỉnh sửa điểm danh')

@section('content')
    <div class="max-w-4xl mx-auto">
        {{-- Nút quay lại --}}
        <div class="mb-6">
            <a href="{{ route('attendance_details.index') }}" class="text-gray-500 hover:text-emerald-600 transition font-bold flex items-center">
                <i class="fas fa-chevron-left mr-2"></i> Trở về danh sách
            </a>
        </div>

        <div class="bg-gray-200 p-8 rounded-[2rem] shadow-inner">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-3xl font-black text-gray-800 uppercase tracking-tighter">
                        Cập nhật thông tin
                    </h2>
                    <p class="text-xs text-gray-500 font-bold uppercase italic">Chỉnh sửa trạng thái cho sinh viên</p>
                </div>
                <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center shadow-sm text-emerald-500">
                    <i class="fas fa-user-edit text-2xl"></i>
                </div>
            </div>

            <form action="{{ route('attendance_details.update', $attendance_detail->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Box nội dung chính --}}
                <div class="bg-cyan-400 p-6 rounded-2xl shadow-lg border-b-4 border-cyan-500 space-y-6">

                    {{-- Thông tin cố định (Read-only để tránh nhầm lẫn) --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-[10px] font-black uppercase text-cyan-900 tracking-widest opacity-70">Buổi học hiện tại</label>
                            <div class="w-full bg-white/50 border border-cyan-300 rounded-xl p-3 text-sm font-bold text-gray-700">
                                ID: {{ $attendance_detail->attendance_id }} - {{ $attendance_detail->attendance->student_class->name ?? 'N/A' }}
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-[10px] font-black uppercase text-cyan-900 tracking-widest opacity-70">Tên sinh viên</label>
                            <div class="w-full bg-white/50 border border-cyan-300 rounded-xl p-3 text-sm font-bold text-gray-700">
                                {{ $attendance_detail->student->name ?? 'N/A' }} ({{ $attendance_detail->student->student_code ?? 'MSV' }})
                            </div>
                        </div>
                    </div>

                    {{-- Hàng chỉnh sửa Trạng thái và Ghi chú --}}
                    <div class="flex flex-col md:flex-row space-y-4 md:space-y-0 md:space-x-4 items-end">
                        {{-- Chọn trạng thái mới --}}
                        <div class="w-full md:w-1/3 space-y-2">
                            <label class="block text-[10px] font-black uppercase text-cyan-900 tracking-widest">Thay đổi trạng thái</label>
                            <div class="relative">
                                <select name="status" class="w-full bg-gray-100 border-none rounded-xl p-3 text-sm shadow-sm appearance-none cursor-pointer focus:ring-2 focus:ring-emerald-500 font-bold">
                                    <option value="Present" {{ $attendance_detail->status == 'Present' ? 'selected' : '' }}>Đúng giờ</option>
                                    <option value="Late" {{ $attendance_detail->status == 'Late' ? 'selected' : '' }}>Muộn</option>
                                    <option value="Absent" {{ $attendance_detail->status == 'Absent' ? 'selected' : '' }}>Nghỉ</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                                    <i class="fas fa-caret-down"></i>
                                </div>
                            </div>
                        </div>

                        {{-- Sửa ghi chú --}}
                        <div class="w-full md:flex-1 space-y-2">
                            <label class="block text-[10px] font-black uppercase text-cyan-900 tracking-widest">Ghi chú bổ sung</label>
                            <input type="text" name="note" value="{{ $attendance_detail->note }}" placeholder="Nhập lý do vắng, muộn..."
                                   class="w-full bg-gray-100 border-none rounded-xl p-3 text-sm shadow-sm focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>
                </div>

                {{-- Nút cập nhật --}}
                <div class="mt-8 flex justify-center">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-black uppercase tracking-[0.2em] py-4 px-12 rounded-2xl shadow-xl shadow-emerald-200 transition transform hover:-translate-y-1 active:scale-95 flex items-center">
                        <i class="fas fa-sync-alt mr-3 animate-spin-slow"></i> Xác nhận cập nhật
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        @keyframes spin-slow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-spin-slow {
            animation: spin-slow 3s linear infinite;
        }
    </style>
@endsection
