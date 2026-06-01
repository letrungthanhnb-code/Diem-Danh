@extends('layouts.admin')

@section('title', 'Thêm Chi tiết Phân công')
@section('header_title', 'Tạo lịch giảng dạy mới')

@section('content')
    <div class="max-w-2xl mx-auto">
        {{-- Quay lại --}}
        <div class="mb-6">
            <a href="{{ route('division_details.index') }}" class="text-blue-500 hover:text-blue-700 font-bold flex items-center transition">
                <i class="fas fa-arrow-left mr-2"></i> Quay lại danh sách
            </a>
        </div>

        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100">
            <div class="sidebar-item py-6 px-8 text-white">
                <h2 class="text-xl font-black uppercase tracking-widest flex items-center">
                    <i class="fas fa-calendar-plus mr-3 text-2xl"></i>
                    Thiết lập buổi dạy
                </h2>
                <p class="text-blue-100 text-xs mt-1 italic">Vui lòng nhập đầy đủ thông tin lịch trình chi tiết</p>
            </div>

            <form action="{{ route('division_details.store') }}" method="POST" class="p-8 space-y-6">
                @csrf

                {{-- Chọn phân công --}}
                <div>
                    <label class="block text-sm font-black text-gray-700 uppercase tracking-tighter mb-2">
                        <i class="fas fa-project-diagram mr-1 text-blue-500"></i> Phân công gốc
                    </label>
                    <select name="division_id" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition outline-none bg-gray-50 font-medium text-gray-700">
                        <option value="">-- Chọn môn học & lớp học --</option>
                        @foreach($divisions as $division)
                            <option value="{{ $division->id }}">
                                ID: {{ $division->id }} - {{ $division->subject->name ?? 'N/A' }} ({{ $division->student_class->name ?? 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Ngày dạy --}}
                    <div>
                        <label class="block text-sm font-black text-gray-700 uppercase tracking-tighter mb-2">
                            <i class="fas fa-calendar-day mr-1 text-blue-500"></i> Ngày giảng dạy
                        </label>
                        <input type="date" name="division_date" required id="division_date"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition outline-none bg-gray-50 font-bold text-gray-700">
                    </div>

                    {{-- Thứ trong tuần --}}
                    <div>
                        <label class="block text-sm font-black text-gray-700 uppercase tracking-tighter mb-2">
                            <i class="fas fa-clock mr-1 text-blue-500"></i> Thứ trong tuần
                        </label>
                        <input type="text" name="day_of_week" id="day_of_week" readonly placeholder="Tự động tính..."
                               class="w-full px-4 py-3 rounded-xl border border-gray-100 bg-gray-200 text-gray-500 font-bold cursor-not-allowed outline-none">
                    </div>
                </div>

                {{-- Nút lưu --}}
                <div class="pt-4">
                    <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-black py-4 rounded-xl shadow-lg shadow-blue-200 transition transform hover:-translate-y-1 active:scale-95 flex items-center justify-center space-x-2 uppercase tracking-widest">
                        <i class="fas fa-save text-lg"></i>
                        <span>Lưu lịch chi tiết</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Script tự động điền "Thứ" khi chọn "Ngày" --}}
    <script>
        document.getElementById('division_date').addEventListener('change', function() {
            const date = new Date(this.value);
            const days = ['Chủ Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
            const dayName = days[date.getDay()];
            document.getElementById('day_of_week').value = this.value ? dayName : '';
        });
    </script>
@endsection
