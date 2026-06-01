@extends('layouts.admin')

@section('title', 'Danh sách Phân công')
@section('header_title', 'Quản lý Phân công giảng dạy')

@section('content')
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow-sm flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 flex justify-between items-center">
        <h3 class="text-lg font-bold text-gray-600 italic">Bảng phân công hiện tại</h3>
        <a href="{{ route('divisions.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition flex items-center transform hover:-translate-y-1">
            <i class="fas fa-plus-circle mr-2"></i>
            Thêm phân công
        </a>
    </div>

    <div class="overflow-x-auto shadow-2xl rounded-xl border border-gray-100">
        <table class="min-w-full bg-white">
            <thead>
            <tr class="sidebar-item text-white uppercase text-xs tracking-wider">
                <th class="py-4 px-6 text-left rounded-tl-xl w-16">ID</th>
                <th class="py-4 px-6 text-left">Môn học</th>
                <th class="py-4 px-6 text-left">Lớp học</th>
                <th class="py-4 px-6 text-left">Giảng viên</th>
                <th class="py-4 px-6 text-center w-60">Thời gian chi tiết</th>
                <th class="py-4 px-6 text-center">Trạng thái</th>
                <th class="py-4 px-6 text-center rounded-tr-xl">Hành động</th>
            </tr>
            </thead>
            <tbody class="text-gray-600 text-sm">
            @foreach($divisions as $division)
                @php
                    $isClosed = in_array($division->id, session()->get('closed_divisions', []));
                @endphp
                <tr class="border-b border-gray-100 hover:bg-blue-50 transition">
                    <td class="py-4 px-6 text-left whitespace-nowrap font-bold text-gray-400">
                        #{{ $division->id }}
                    </td>
                    <td class="py-4 px-6 text-left">
                        <span class="font-bold text-blue-700">{{ $division->subject->name ?? 'N/A' }}</span>
                    </td>
                    <td class="py-4 px-6 text-left">
                        <span class="bg-blue-100 text-blue-800 py-1 px-3 rounded-full text-[10px] font-black uppercase">
                            {{ $division->student_class->name ?? 'N/A' }}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-left">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center mr-2 border border-gray-200">
                                <i class="fas fa-user-tie text-gray-500 text-xs"></i>
                            </div>
                            <span class="font-medium text-gray-700">{{ $division->teacher->name ?? 'Chưa có giảng viên' }}</span>
                        </div>
                    </td>

                    {{-- HIỂN THỊ THỜI GIAN THEO ĐÚNG GIỜ TẠO LINH HOẠT --}}
                    <td class="py-4 px-6">
                        <div class="flex flex-col space-y-2">
                            <div class="flex items-center justify-between bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-100">
                                <span class="text-[10px] font-black text-emerald-700 uppercase tracking-tighter">Ngày học</span>
                                <div class="text-right">
                                    <p class="font-bold text-gray-800 text-xs leading-none">
                                        {{ $division->start_date ? \Carbon\Carbon::parse($division->start_date)->format('d/m/Y') : '--/--/----' }}
                                        @if($division->end_date && $division->start_date !== $division->end_date)
                                            - {{ \Carbon\Carbon::parse($division->end_date)->format('d/m/Y') }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between bg-blue-50 px-3 py-1.5 rounded-lg border border-blue-100">
                                <span class="text-[10px] font-black text-blue-700 uppercase tracking-tighter">Khung giờ</span>
                                <div class="text-right">
                                    <p class="text-[11px] text-blue-600 font-bold italic leading-none">
                                        <i class="far fa-clock mr-1"></i>
                                        @if(!empty($division->start_time) && !empty($division->end_time))
                                            {{ \Carbon\Carbon::parse($division->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($division->end_time)->format('H:i') }}
                                        @else
                                            Chưa set giờ
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </td>

                    <td class="py-4 px-6 text-center">
                        <button type="button" onclick="toggleStatusFast(this, {{ $division->id }})" class="status-toggle transition transform hover:scale-110 active:scale-95 outline-none">
                            <span class="status-badge inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border shadow-sm cursor-pointer {{ $isClosed ? 'bg-gray-100 text-gray-500 border-gray-200' : 'bg-green-100 text-green-700 border-green-200' }}">
                                <span class="status-dot w-2 h-2 rounded-full mr-2 {{ $isClosed ? 'bg-gray-400' : 'bg-green-500 animate-pulse' }}"></span>
                                <span class="status-text uppercase">{{ $isClosed ? 'Đã đóng' : 'Đang mở' }}</span>
                            </span>
                        </button>
                    </td>

                    <td class="py-4 px-6 text-center">
                        <div class="flex items-center justify-center space-x-4">
                            <a href="{{ route('division_details.index', ['division_id' => $division->id]) }}"
                               class="text-emerald-500 hover:text-emerald-700 font-bold flex items-center transition"
                               title="Chi tiết lịch học">
                                <i class="fas fa-calendar-alt mr-1"></i> Chi tiết
                            </a>

                            <a href="{{ route('divisions.edit', $division->id) }}" class="text-blue-500 hover:text-blue-700 font-bold flex items-center transition" title="Sửa phân công">
                                <i class="fas fa-edit mr-1"></i> Sửa
                            </a>

                            <form action="{{ route('divisions.destroy', $division->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-bold flex items-center transition" onclick="return confirm('Bạn chắc chắn muốn xóa phân công này?')">
                                    <i class="fas fa-trash-alt mr-1"></i> Xóa
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    @if($divisions->isEmpty())
        <div class="text-center py-20 bg-white mt-4 rounded-xl shadow-sm">
            <i class="fas fa-clipboard-list text-gray-200 text-6xl mb-4"></i>
            <p class="text-gray-400 italic">Hiện tại chưa có phân công nào trong danh sách.</p>
        </div>
    @endif

    <script>
        function toggleStatusFast(btn, id) {
            const badge = btn.querySelector('.status-badge');
            const dot = btn.querySelector('.status-dot');
            const text = btn.querySelector('.status-text');

            fetch(`/divisions/toggle-status/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        if (text.innerText === 'ĐANG MỞ') {
                            badge.classList.replace('bg-green-100', 'bg-gray-100');
                            badge.classList.replace('text-green-700', 'text-gray-500');
                            badge.classList.replace('border-green-200', 'border-gray-200');
                            dot.classList.replace('bg-green-500', 'bg-gray-400');
                            dot.classList.remove('animate-pulse');
                            text.innerText = 'ĐÃ ĐÓNG';
                        } else {
                            badge.classList.replace('bg-gray-100', 'bg-green-100');
                            badge.classList.replace('text-gray-500', 'text-green-700');
                            badge.classList.replace('border-gray-200', 'border-green-200');
                            dot.classList.replace('bg-gray-400', 'bg-green-500');
                            dot.classList.add('animate-pulse');
                            text.innerText = 'ĐANG MỞ';
                        }
                    }
                });
        }
    </script>
@endsection
