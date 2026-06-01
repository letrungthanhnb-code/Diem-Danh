@extends('layouts.admin')

@section('title', 'Chi tiết Lịch giảng dạy')

@section('content')
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6 shadow-sm flex items-center">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif

    {{-- CARD TỔNG QUAN - GIAO DIỆN HIỆN ĐẠI --}}
    <div class="bg-gradient-to-br from-indigo-600 via-blue-600 to-blue-400 rounded-[2rem] p-8 mb-10 text-white shadow-2xl relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-center">
            <div class="text-center md:text-left">
                <span class="bg-white/20 px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border border-white/30 mb-4 inline-block">Thông tin lớp học</span>
                <h2 class="text-4xl font-black uppercase tracking-tighter mb-2 italic">
                    {{ $division->subject->name ?? 'Môn học' }}
                </h2>
                <div class="flex flex-wrap justify-center md:justify-start gap-4 text-blue-50 font-medium">
                    <span class="flex items-center"><i class="fas fa-users mr-2"></i> Lớp: {{ $division->student_class->name ?? 'N/A' }}</span>
                    <span class="flex items-center"><i class="fas fa-user-tie mr-2"></i> GV: {{ $division->teacher->name ?? 'N/A' }}</span>
                </div>
            </div>
            <div class="mt-6 md:mt-0 bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/20 text-center min-w-[150px]">
                <p class="text-[10px] opacity-80 uppercase font-black tracking-widest">Tiến độ</p>
                <p class="text-5xl font-black tracking-tighter">{{ $division_details->count() }}</p>
                <p class="text-[10px] uppercase font-bold opacity-60">Buổi dạy</p>
            </div>
        </div>
        <i class="fas fa-layer-group absolute -bottom-10 -left-10 text-white opacity-10 text-[15rem] transform -rotate-12"></i>
    </div>

    {{-- TIÊU ĐỀ DANH SÁCH --}}
    <div class="mb-8 flex justify-between items-end">
        <div>
            <h3 class="text-2xl font-black text-gray-800 uppercase tracking-tight italic">Lịch trình giảng dạy chi tiết</h3>
            <p class="text-gray-400 text-xs font-bold italic">Quản lý các buổi dạy và trạng thái học tập</p>
        </div>
        <a href="{{ route('division_details.create', ['division_id' => $division->id]) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-black py-3 px-8 rounded-2xl shadow-lg transition-all hover:scale-105 flex items-center">
            <i class="fas fa-calendar-plus mr-2"></i> TẠO LỊCH MỚI
        </a>
    </div>

    {{-- BẢNG NỘI DUNG --}}
    <div class="bg-white shadow-xl rounded-[2.5rem] overflow-hidden border border-gray-100">
        <table class="min-w-full">
            <thead class="bg-gray-50/50 text-gray-400 text-[10px] font-black uppercase tracking-widest border-b border-gray-50">
            <tr>
                <th class="px-8 py-5 text-center w-24">STT</th>
                <th class="px-8 py-5 text-left">Ngày & Khung giờ giảng dạy</th>
                <th class="px-8 py-5 text-center">Thứ</th>
                <th class="px-8 py-5 text-center">Trạng thái</th>
                <th class="px-8 py-5 text-center">Hành động</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
            @forelse($division_details as $index => $detail)
                @php
                    $isPast = \Carbon\Carbon::parse($detail->division_date)->isPast() && !\Carbon\Carbon::parse($detail->division_date)->isToday();
                    $isToday = \Carbon\Carbon::parse($detail->division_date)->isToday();
                @endphp
                <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="px-8 py-5 text-center font-bold text-gray-300 italic text-lg">
                        {{ $index + 1 }}
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex items-center">
                            <div class="w-12 h-12 rounded-2xl {{ $isToday ? 'bg-orange-500 text-white shadow-orange-200' : ($isPast ? 'bg-gray-100 text-gray-400' : 'bg-indigo-600 text-white shadow-indigo-200') }} flex flex-col items-center justify-center mr-4 shadow-lg">
                                <span class="text-[9px] font-black uppercase leading-none">{{ \Carbon\Carbon::parse($detail->division_date)->format('M') }}</span>
                                <span class="text-xl font-black leading-none mt-0.5">{{ \Carbon\Carbon::parse($detail->division_date)->format('d') }}</span>
                            </div>
                            <div>
                                <span class="font-black text-gray-700 block uppercase tracking-tighter">{{ \Carbon\Carbon::parse($detail->division_date)->format('d/m/Y') }}</span>

                                {{-- HIỂN THỊ KHUNG GIỜ THỰC TẾ ĐỒNG BỘ TỪ PHÂN CÔNG LỚN --}}
                                <span class="text-[11px] text-orange-600 font-bold uppercase italic flex items-center mt-0.5">
                                    <i class="far fa-clock mr-1"></i>
                                    @if(!empty($division->start_time) && !empty($division->end_time))
                                        {{ \Carbon\Carbon::parse($division->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($division->end_time)->format('H:i') }}
                                    @else
                                        Chưa setup giờ học
                                    @endif
                                </span>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-5 text-center">
                            <span class="px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest {{ $isToday ? 'bg-orange-100 text-orange-600' : 'bg-gray-100 text-gray-500' }}">
                                {{ $detail->day_of_week }}
                            </span>
                    </td>
                    <td class="px-8 py-5 text-center">
                        @if($isToday)
                            <span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-full text-[10px] font-black uppercase animate-pulse">
                                    <i class="fas fa-play-circle mr-1"></i> Đang diễn ra
                                </span>
                        @elseif($isPast)
                            <span class="text-green-500 text-[10px] font-black uppercase">
                                    <i class="fas fa-check-double mr-1"></i> Đã hoàn thành
                                </span>
                        @else
                            <span class="text-blue-400 text-[10px] font-black uppercase italic">
                                    <i class="fas fa-hourglass-half mr-1"></i> Sắp học
                                </span>
                        @endif
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex justify-center items-center space-x-4">
                            {{-- NÚT ĐIỂM DANH --}}
                            <a href="{{ route('attendance_details.index', ['division_detail_id' => $detail->id]) }}"
                               class="bg-emerald-500 hover:bg-emerald-600 text-white text-[10px] font-black py-2 px-5 rounded-xl shadow-lg shadow-emerald-100 transition-all hover:scale-105 uppercase tracking-wider">
                                <i class="fas fa-user-check mr-1"></i> Điểm danh
                            </a>

                            <div class="w-px h-6 bg-gray-100"></div>

                            <a href="{{ route('division_details.edit', $detail->id) }}" class="p-2 text-blue-400 hover:bg-blue-50 rounded-lg transition transform hover:scale-110">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('division_details.destroy', $detail->id) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-red-300 hover:bg-red-50 rounded-lg transition transform hover:scale-110" onclick="return confirm('Xóa buổi học này?')">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-8 py-20 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-calendar-times text-gray-200 text-4xl"></i>
                            </div>
                            <p class="text-gray-400 text-xs font-black uppercase tracking-[0.2em]">Trống lịch trình giảng dạy</p>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
