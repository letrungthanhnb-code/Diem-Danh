<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Sinh Viên - LTT ĐIỂM DANH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sidebar-bg { background-color: #80DFFF; }
        .sidebar-item { background-color: #55B4F0; }
        .sidebar-header { background-color: #7B9AFF; }
        .bg-nav { background-color: #5591FF; }
        .bg-banner { background-color: #BDE5FF; }
        .time-box { background-color: #99FFFB; }
        .card-time { background-color: #EBEBEB; }
        .btn-subject { background-color: #61C1FF; }
        /* Tùy chỉnh thanh cuộn cho danh sách điểm danh và hồ sơ */
        .custom-scroll::-webkit-scrollbar { width: 4px; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #5591FF; border-radius: 10px; }
    </style>
</head>
<body class="bg-white min-h-screen flex font-sans overflow-hidden">

<aside class="sidebar-bg w-64 flex flex-col items-center py-6 shadow-lg shrink-0 border-r border-blue-200">
    <div class="mb-4">
        <img src="{{ asset('miku.jpg') }}" alt="Avatar" onclick="openProfileModal()" class="w-20 h-20 rounded shadow-md border-2 border-white object-cover cursor-pointer hover:scale-105 transition-transform">
    </div>
    <div class="sidebar-header w-full text-center py-2 text-white font-bold mb-6 tracking-wider uppercase">LTT ĐIỂM DANH</div>
    <nav class="w-full px-4 space-y-3 flex-grow">
        <a href="{{ route('students.dashboard') }}" class="sidebar-item block text-white py-2 px-4 rounded text-sm font-bold border-2 border-white text-center shadow-inner">Dashboard</a>
    </nav>
    <div class="mt-auto pb-6 w-full px-8">
        <a href="{{ route('student.logout') }}" class="sidebar-header block w-full text-center text-white py-2 rounded text-sm font-bold shadow hover:bg-blue-600 transition uppercase underline">Đăng xuất</a>
    </div>
</aside>

<div class="flex-1 flex flex-col overflow-y-auto">
    <nav class="bg-nav px-6 py-3 flex items-center justify-between shadow-md">
        <div class="flex items-center space-x-4"><span class="text-yellow-300 font-bold text-lg tracking-widest uppercase">LTT ĐIỂM DANH</span></div>

        <div onclick="openProfileModal()" class="flex items-center space-x-3 text-white cursor-pointer hover:opacity-90 transition-all select-none group">
            <img src="{{ asset('miku.jpg') }}" alt="User" class="w-9 h-9 rounded-full border-2 border-white object-cover group-hover:scale-105 transition-transform">
            <span class="text-sm font-semibold italic uppercase group-hover:underline">Hello {{ $studentProfile->name ?? 'Sinh Viên' }}</span>
        </div>
    </nav>

    <div class="bg-banner py-12 flex justify-center px-4">
        <div class="card-time px-10 py-5 rounded-[40px] shadow-lg text-center max-w-sm w-full border border-white/50">
            <div class="flex items-center justify-center space-x-3 mb-3 font-bold text-2xl text-gray-800">
                <span id="hours" class="time-box px-3 py-1 rounded-xl shadow-sm">00</span><span class="animate-pulse">:</span>
                <span id="minutes" class="time-box px-3 py-1 rounded-xl shadow-sm">00</span><span class="animate-pulse">:</span>
                <span id="seconds" class="time-box px-3 py-1 rounded-xl shadow-sm">00</span>
            </div>
            <div id="current-date" class="text-gray-600 font-bold text-sm uppercase tracking-wide"></div>
        </div>
    </div>

    <div class="p-8 max-w-5xl mx-auto w-full">
        <h2 class="text-2xl font-black text-gray-800 mb-8 border-l-8 border-blue-500 pl-4 uppercase italic">DANH SÁCH MÔN HỌC</h2>
        <div class="grid grid-cols-1 gap-5">
            @forelse($subjects as $index => $subject)
                @php
                    $attendanceCount = isset($subject->attendance_history) ? count($subject->attendance_history) : 0;
                    $totalSessions = $subject->total_sessions ?? 15;
                @endphp
                <div onclick="showDetail({{ $index }})" class="btn-subject group flex justify-between items-center py-5 px-10 rounded-2xl text-white shadow-xl hover:translate-x-2 transition-all duration-300 cursor-pointer">
                    <div class="flex flex-col space-y-1">
                        <span class="font-black text-xl uppercase italic tracking-tight">{{ $subject->subject_name }}</span>
                    </div>
                    <div class="flex flex-col items-end">
                        <span class="text-xs opacity-90 font-bold uppercase italic">Giảng viên</span>
                        <span class="text-lg font-bold">{{ $subject->teacher_name }}</span>
                    </div>
                </div>
                <script>
                    window.subjectData = window.subjectData || [];
                    window.subjectData[{{ $index }}] = {!! json_encode($subject) !!};
                </script>
            @empty
                <div class="bg-gray-100 p-8 rounded-2xl text-center border-2 border-dashed border-gray-300">
                    <p class="text-gray-500 font-bold italic uppercase">Chưa có môn học nào được gán.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<div id="subjectModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white w-full max-w-lg rounded-[40px] overflow-hidden shadow-2xl">
        <div class="bg-nav p-6 text-white text-center relative">
            <h3 id="modalSubjectName" class="text-2xl font-black uppercase italic tracking-widest">TÊN MÔN HỌC</h3>
        </div>

        <div class="p-8 space-y-6">
            <div class="grid grid-cols-2 gap-4 bg-blue-50/50 p-4 rounded-3xl border border-blue-100/50">
                <div class="text-center border-r border-blue-100">
                    <p class="text-[10px] text-gray-400 font-black uppercase tracking-wider">Tỷ lệ đi học</p>
                    <p id="attendancePercent" class="text-3xl font-black text-emerald-500 mt-1">0%</p>
                </div>
                <div class="text-center">
                    <p class="text-[10px] text-gray-400 font-black uppercase tracking-wider">Tình trạng phạt</p>
                    <p id="attendanceStatus" class="text-xs font-black mt-3 px-2 py-0.5 rounded-full inline-block uppercase"></p>
                </div>
            </div>

            <div class="flex items-center justify-between border-b pb-4 border-gray-100">
                <div>
                    <p class="text-[10px] text-gray-400 font-black uppercase tracking-tighter">Giảng viên hướng dẫn</p>
                    <p id="modalTeacher" class="text-lg font-bold text-gray-800 italic underline decoration-blue-200"></p>
                </div>
                <div class="text-right">
                    <p class="text-[10px] text-gray-400 font-black uppercase tracking-tighter">Giờ học</p>
                    <p id="modalTime" class="text-sm font-bold text-blue-500"></p>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-3">
                    <p class="text-[10px] text-blue-600 font-black uppercase italic tracking-widest">Lịch sử điểm danh chi tiết</p>
                    <span class="text-[9px] text-gray-400 italic">Tất cả các buổi</span>
                </div>
                <div id="attendanceList" class="space-y-2 max-h-48 overflow-y-auto custom-scroll pr-1">
                </div>
            </div>
        </div>

        <div class="p-6 bg-gray-50 flex justify-center">
            <button onclick="closeModal()" class="bg-gray-800 text-white px-12 py-2 rounded-full font-bold uppercase tracking-widest hover:bg-black transition-all shadow-lg active:scale-95">ĐÓNG</button>
        </div>
    </div>
</div>

<div id="profileModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white w-full max-w-md rounded-[40px] overflow-hidden shadow-2xl border border-gray-100">
        <div class="bg-nav p-6 text-white text-center">
            <h3 class="text-xl font-black uppercase italic tracking-widest">THÔNG TIN SINH VIÊN</h3>
        </div>

        <div class="p-6 space-y-4 max-h-[65vh] overflow-y-auto custom-scroll">
            <div class="flex justify-center mb-2">
                <img src="{{ asset('miku.jpg') }}" alt="Avatar Large" class="w-24 h-24 rounded-full border-4 border-blue-100 object-cover shadow-md">
            </div>

            @if(isset($studentProfile) && $studentProfile)
                <div class="bg-gray-50 p-3 rounded-2xl border border-gray-100">
                    <p class="text-[10px] text-gray-400 font-black uppercase tracking-wider">Họ và Tên</p>
                    <p class="text-base font-bold text-gray-800 mt-0.5">{{ $studentProfile->name }}</p>
                </div>

                <div class="bg-gray-50 p-3 rounded-2xl border border-gray-100">
                    <p class="text-[10px] text-gray-400 font-black uppercase tracking-wider">Lớp hiện tại</p>
                    <p class="text-base font-bold text-blue-600 mt-0.5">{{ $studentProfile->class_name ?? 'Chưa phân lớp' }}</p>
                </div>

                <div class="bg-gray-50 p-3 rounded-2xl border border-gray-100">
                    <p class="text-[10px] text-gray-400 font-black uppercase tracking-wider">Email tài khoản</p>
                    <p class="text-base font-bold text-gray-800 mt-0.5 break-all">{{ $studentProfile->email }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gray-50 p-3 rounded-2xl border border-gray-100">
                        <p class="text-[10px] text-gray-400 font-black uppercase tracking-wider">Số điện thoại</p>
                        <p class="text-base font-bold text-gray-800 mt-0.5">{{ $studentProfile->phone_number ?? 'Chưa cập nhật' }}</p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-2xl border border-gray-100">
                        <p class="text-[10px] text-gray-400 font-black uppercase tracking-wider">Ngày sinh</p>
                        <p class="text-base font-bold text-gray-800 mt-0.5">
                            {{ $studentProfile->birthday ? date('d/m/Y', strtotime($studentProfile->birthday)) : 'Chưa cập nhật' }}
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gray-50 p-3 rounded-2xl border border-gray-100">
                        <p class="text-[10px] text-gray-400 font-black uppercase tracking-wider">Giới tính</p>
                        <p class="text-base font-bold text-gray-800 mt-0.5">{{ $studentProfile->gender ?? 'Chưa cập nhật' }}</p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-2xl border border-gray-100">
                        <p class="text-[10px] text-gray-400 font-black uppercase tracking-wider">Địa chỉ nơi ở</p>
                        <p class="text-base font-bold text-gray-800 mt-0.5 truncate" title="{{ $studentProfile->address }}">{{ $studentProfile->address ?? 'Chưa cập nhật' }}</p>
                    </div>
                </div>
            @else
                <div class="text-center py-6 text-red-500 font-bold italic uppercase">
                    Không tìm thấy dữ liệu hồ sơ sinh viên.
                </div>
            @endif
        </div>

        <div class="p-5 bg-gray-50 flex justify-center border-t border-gray-100">
            <button onclick="closeProfileModal()" class="bg-gray-800 text-white px-10 py-2 rounded-full font-bold uppercase text-xs tracking-widest hover:bg-black transition-all shadow-md active:scale-95">ĐÓNG HỒ SƠ</button>
        </div>
    </div>
</div>

<script>
    function updateDateTime() {
        const now = new Date();
        document.getElementById('hours').textContent = String(now.getHours()).padStart(2, '0');
        document.getElementById('minutes').textContent = String(now.getMinutes()).padStart(2, '0');
        document.getElementById('seconds').textContent = String(now.getSeconds()).padStart(2, '0');
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: '2-digit' };
        document.getElementById('current-date').textContent = now.toLocaleDateString('vi-VN', options);
    }
    setInterval(updateDateTime, 1000); updateDateTime();

    function showDetail(index) {
        const data = window.subjectData[index];
        document.getElementById('modalSubjectName').textContent = data.subject_name;
        document.getElementById('modalTeacher').textContent = data.teacher_name;
        document.getElementById('modalTime').textContent = data.start_time + ' - ' + data.end_time;

        const listContainer = document.getElementById('attendanceList');
        listContainer.innerHTML = '';

        let totalValidSessions = 0;
        let presentCount = 0;
        let lateCount = 0;

        if (data.attendance_history && data.attendance_history.length > 0) {
            totalValidSessions = data.attendance_history.length;

            data.attendance_history.forEach(history => {
                let statusRaw = history.status || 'Chưa điểm danh';
                let statusLabel = 'CHƯA HỌC';
                let colorClass = 'bg-gray-100 text-gray-500';

                const config = {
                    'Present': ['CÓ MẶT', 'bg-emerald-100 text-emerald-600'],
                    'Có mặt': ['CÓ MẶT', 'bg-emerald-100 text-emerald-600'],
                    'Absent': ['VẮNG', 'bg-red-100 text-red-600'],
                    'Vắng': ['VẮNG', 'bg-red-100 text-red-600'],
                    'Late': ['MUỘN', 'bg-orange-100 text-orange-600'],
                    'Đi muộn': ['MUỘN', 'bg-orange-100 text-orange-600']
                };

                if (config[statusRaw]) {
                    [statusLabel, colorClass] = config[statusRaw];
                }

                if (statusRaw === 'Present' || statusRaw === 'Có mặt') presentCount++;
                if (statusRaw === 'Late' || statusRaw === 'Đi muộn') lateCount++;

                const dateDisplay = new Date(history.attendance_date).toLocaleDateString('vi-VN');

                listContainer.innerHTML += `
                    <div class="flex justify-between items-center p-3 rounded-2xl border border-gray-50 bg-white shadow-sm hover:border-blue-100 transition-colors">
                        <span class="font-bold text-gray-700 text-sm italic">${dateDisplay}</span>
                        <span class="px-3 py-1 rounded-lg text-[9px] font-black uppercase ${colorClass}">${statusLabel}</span>
                    </div>
                `;
            });
        } else {
            listContainer.innerHTML = '<div class="text-center py-6 text-gray-400 text-xs italic uppercase">Chưa có dữ liệu điểm danh</div>';
        }

        let attendancePercentage = 100;
        if (totalValidSessions > 0) {
            const effectiveAttendance = presentCount + (lateCount * 0.5);
            attendancePercentage = Math.round((effectiveAttendance / totalValidSessions) * 100);
        }

        const percentEl = document.getElementById('attendancePercent');
        const statusEl = document.getElementById('attendanceStatus');

        percentEl.textContent = attendancePercentage + '%';

        if (attendancePercentage >= 80) {
            percentEl.className = "text-3xl font-black text-emerald-500 mt-1";
            statusEl.textContent = "An Toàn";
            statusEl.className = "text-xs font-black mt-3 px-3 py-1 rounded-full inline-block uppercase bg-emerald-100 text-emerald-600";
        } else if (attendancePercentage >= 75) {
            percentEl.className = "text-3xl font-black text-orange-500 mt-1";
            statusEl.textContent = "Cảnh Báo";
            statusEl.className = "text-xs font-black mt-3 px-3 py-1 rounded-full inline-block uppercase bg-orange-100 text-orange-600";
        } else {
            percentEl.className = "text-3xl font-black text-red-500 mt-1";
            statusEl.textContent = "Cấm Thi (Under 75%)";
            statusEl.className = "text-xs font-black mt-3 px-3 py-1 rounded-full inline-block uppercase bg-red-100 text-red-600";
        }

        const modal = document.getElementById('subjectModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() { document.getElementById('subjectModal').classList.add('hidden'); }

    // --- ĐIỀU KHIỂN BẬT / TẮT MODAL THÔNG TIN THẬT ---
    function openProfileModal() {
        const pModal = document.getElementById('profileModal');
        pModal.classList.remove('hidden');
        pModal.classList.add('flex');
    }

    function closeProfileModal() {
        document.getElementById('profileModal').classList.add('hidden');
    }

    window.onclick = function(e) {
        if (e.target == document.getElementById('subjectModal')) closeModal();
        if (e.target == document.getElementById('profileModal')) closeProfileModal();
    }
</script>
</body>
</html>
