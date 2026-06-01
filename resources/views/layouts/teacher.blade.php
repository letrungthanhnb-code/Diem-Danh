<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giảng Viên - LTT ĐIỂM DANH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar-bg { background-color: #4F46E5; }
        .bg-nav { background-color: #4338CA; }
        .btn-class { background-color: #6366F1; }

        /* Tùy chỉnh thanh cuộn cho các danh sách và vùng cuộn modal */
        .custom-scroll::-webkit-scrollbar { width: 6px; }
        .custom-scroll::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #6366F1; border-radius: 10px; }
        .custom-scroll::-webkit-scrollbar-thumb:hover { background: #4338CA; }
    </style>
</head>
<body class="bg-white min-h-screen flex font-sans overflow-hidden">

<aside class="sidebar-bg w-64 flex flex-col items-center py-6 shadow-lg shrink-0 text-white">
    <div class="mb-4 text-2xl font-black italic">TRANG TEACHER</div>
    <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-white shadow-md cursor-pointer hover:scale-105 transition-transform" onclick="openProfileModal()">
        <img src="{{ asset('miku.jpg') }}" alt="avatar" class="w-full h-full object-cover">
    </div>
    <nav class="w-full px-4 space-y-3 mt-10">
        <a href="{{ Route::has('teacher.dashboard') ? route('teacher.dashboard') : (Route::has('teachers.dashboard') ? route('teachers.dashboard') : '#') }}" class="block bg-white/20 py-2 px-4 rounded font-bold border border-white/50 text-center">Lớp Phân Công</a>
    </nav>
    <div class="mt-auto pb-6 w-full px-8">
        <a href="{{ Route::has('teacher.logout') ? route('teacher.logout') : '#' }}" class="block w-full text-center bg-red-500 py-2 rounded font-bold shadow hover:bg-red-600 transition uppercase">Đăng xuất</a>
    </div>
</aside>

<div class="flex-1 flex flex-col overflow-y-auto">
    <nav class="bg-nav px-6 py-3 flex items-center justify-between shadow-md text-white">
        <span class="font-bold tracking-widest uppercase">LTT ĐIỂM DANH - GIẢNG VIÊN</span>
        <span onclick="openProfileModal()" class="italic uppercase cursor-pointer hover:underline select-none">
            Chào thầy/cô: {{ $teacherProfile->name ?? session('teacher_name') }} <i class="fa-solid fa-circle-user ml-1"></i>
        </span>
    </nav>

    <div class="p-8 max-w-5xl mx-auto w-full">
        <h2 class="text-2xl font-black text-gray-800 mb-8 border-l-8 border-indigo-500 pl-4 uppercase italic">Lớp học được phân công</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($assignments as $item)
                <div onclick="loadSessions({{ $item->subject_id }}, {{ $item->student_class_id }}, '{{ $item->subject_name }}', '{{ $item->class_name }}')"
                     class="btn-class p-6 rounded-2xl text-white shadow-xl hover:scale-105 transition-transform cursor-pointer overflow-hidden">
                    <p class="text-xs font-bold opacity-80 uppercase tracking-tighter">Lớp: {{ $item->class_name }}</p>
                    <h3 class="text-xl font-black uppercase italic">{{ $item->subject_name }}</h3>
                    <p class="mt-4 text-sm font-medium bg-black/20 inline-block px-3 py-1 rounded-full italic">Xem các buổi dạy</p>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div id="profileModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white w-full max-w-md rounded-[30px] overflow-hidden shadow-2xl flex flex-col border border-gray-100">
        <div class="bg-indigo-600 p-6 text-white text-center">
            <h2 class="text-xl font-black uppercase italic tracking-wider">Hồ Sơ Giảng Viên</h2>
        </div>

        <div class="p-6 space-y-4 max-h-[65vh] overflow-y-auto custom-scroll bg-gray-50/30">
            <div class="flex justify-center mb-2">
                <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-indigo-100 shadow-sm">
                    <img src="{{ asset('miku.jpg') }}" alt="avatar" class="w-full h-full object-cover">
                </div>
            </div>

            @if(isset($teacherProfile) && $teacherProfile)
                <div class="bg-white p-3 rounded-xl border border-gray-100 shadow-sm">
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Họ và Tên</p>
                    <p class="text-base font-black text-gray-800 mt-0.5">{{ $teacherProfile->name }}</p>
                </div>

                <div class="bg-white p-3 rounded-xl border border-gray-100 shadow-sm">
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Bộ môn / Chuyên ngành</p>
                    <p class="text-base font-bold text-indigo-600 mt-0.5">{{ $teacherProfile->major_name ?? 'Chưa cập nhật' }}</p>
                </div>

                <div class="bg-white p-3 rounded-xl border border-gray-100 shadow-sm">
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Email tài khoản</p>
                    <p class="text-sm font-medium text-gray-700 mt-0.5 break-all">{{ $teacherProfile->email }}</p>
                </div>

                <div class="bg-white p-3 rounded-xl border border-gray-100 shadow-sm">
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Số điện thoại</p>
                    <p class="text-base font-bold text-gray-800 mt-0.5">{{ $teacherProfile->phone_number ?? 'Chưa cập nhật' }}</p>
                </div>
            @else
                <p class="text-center text-red-500 font-bold italic py-4">Không tìm thấy dữ liệu hồ sơ thầy/cô.</p>
            @endif
        </div>

        <div class="p-4 bg-gray-50 flex justify-center border-t border-gray-100">
            <button type="button" onclick="closeProfileModal()" class="bg-gray-800 text-white px-10 py-2 rounded-full font-bold uppercase text-xs tracking-widest hover:bg-black transition-all active:scale-95 shadow-md">Đóng hồ sơ</button>
        </div>
    </div>
</div>

<div id="sessionModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white w-full max-w-md max-h-[75vh] rounded-3xl overflow-hidden shadow-2xl flex flex-col">
        <div class="bg-indigo-600 p-6 text-white shrink-0">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-black uppercase italic">Chọn Buổi Học</h2>
                <button onclick="closeSessionModal()" class="text-2xl font-bold hover:scale-110 transition-transform">&times;</button>
            </div>
            <div class="bg-white/10 p-3 rounded-xl border border-white/20">
                <div class="flex justify-between text-xs font-bold mb-1">
                    <span>TIẾN ĐỘ MÔN HỌC:</span>
                    <span id="progressText">0%</span>
                </div>
                <div class="w-full bg-white/20 h-2 rounded-full overflow-hidden">
                    <div id="progressBar" class="bg-white h-full transition-all duration-500" style="width: 0%"></div>
                </div>
            </div>
        </div>
        <div id="sessionList" class="p-6 space-y-3 overflow-y-auto flex-1 custom-scroll pr-2 bg-gray-50/50">
        </div>
    </div>
</div>

<div id="attendanceModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white w-full max-w-5xl rounded-3xl overflow-hidden shadow-2xl flex flex-col max-h-[90vh]">
        <div class="bg-indigo-600 p-6 text-white flex justify-between items-center">
            <div>
                <h3 id="modalClassName" class="text-sm font-bold opacity-80 uppercase tracking-widest"></h3>
                <h2 id="modalSubjectName" class="text-2xl font-black uppercase italic"></h2>
            </div>
            <button type="button" onclick="closeAttendanceModal()" class="text-3xl font-light hover:rotate-90 transition-transform">&times;</button>
        </div>

        <form id="attendanceForm" class="flex flex-col flex-1 overflow-hidden">
            @csrf
            <input type="hidden" name="attendance_id" id="currentAttendanceId">

            <div class="p-6 overflow-y-auto flex-1">
                <table class="w-full text-left border-collapse">
                    <thead>
                    <tr class="border-b-2 border-gray-100 text-gray-400 uppercase text-xs">
                        <th class="py-3 px-4">Tên Sinh Viên</th>
                        <th class="py-3 px-4 text-center">Chuyên Cần</th>
                        <th class="py-3 px-4 text-center text-green-600">Có mặt</th>
                        <th class="py-3 px-4 text-center text-red-600">Vắng mặt</th>
                        <th class="py-3 px-4 text-center text-amber-600">Muộn</th>
                        <th class="py-3 px-4">Ghi chú</th>
                    </tr>
                    </thead>
                    <tbody id="studentList"></tbody>
                </table>
            </div>

            <div class="p-6 bg-gray-50 flex justify-end space-x-4 border-t">
                <button type="button" onclick="closeAttendanceModal()" class="px-6 py-2 rounded-full font-bold text-gray-500 uppercase">Hủy</button>
                <button type="submit" id="btnSubmit" class="bg-indigo-600 text-white px-10 py-2 rounded-full font-bold uppercase shadow-lg hover:bg-indigo-700 transition-colors">Lưu Điểm Danh</button>
            </div>
        </form>
    </div>
</div>

<script>
    window.allAttendanceDetailsOfSubject = [];

    // --- CÁC HÀM ĐIỀU KHIỂN ĐÓNG MỞ PROFILE MODAL ---
    function openProfileModal() {
        document.getElementById('profileModal').classList.replace('hidden', 'flex');
    }
    function closeProfileModal() {
        document.getElementById('profileModal').classList.replace('flex', 'hidden');
    }

    // --- LOGIC HỆ THỐNG CŨ GIỮ NGUYÊN HOÀN TOÀN ---
    async function loadSessions(subjectId, classId, subjectName, className) {
        window.currentSubjectName = subjectName;
        window.currentClassName = className;
        window.currentSubjectId = subjectId;
        window.currentClassId = classId;

        const response = await fetch(`/teacher/get-sessions?subject_id=${subjectId}&class_id=${classId}`);
        const sessions = await response.json();

        const statsResponse = await fetch(`/teacher/get-sessions-stats?subject_id=${subjectId}&class_id=${classId}`);
        window.allAttendanceDetailsOfSubject = await statsResponse.json();

        let totalSessions = sessions.length;
        let completedSessions = 0;

        let html = '';
        if (totalSessions === 0) {
            html = '<p class="text-center text-gray-500 italic py-4">Chưa có buổi học nào được tạo.</p>';
        } else {
            sessions.forEach(ss => {
                let sessionDetails = window.allAttendanceDetailsOfSubject.filter(d => d.attendance_id === ss.id);
                let isDone = sessionDetails.length > 0 && sessionDetails.every(d => d.status !== 'Not Checked' && d.status !== '');

                if (isDone) completedSessions++;

                html += `
                    <button type="button" onclick="loadStudents(${ss.id})" class="w-full text-left p-4 bg-indigo-50 hover:bg-indigo-600 hover:text-white rounded-xl transition-all font-bold flex justify-between items-center group shadow-sm border border-indigo-100/50">
                        <span class="flex items-center">
                            <i class="fa-solid ${isDone ? 'fa-circle-check text-green-500 group-hover:text-white' : 'fa-circle-dot text-gray-400'} mr-2.5"></i>
                            ${ss.attendance_date}
                        </span>
                        <span class="text-xs opacity-70 bg-white/50 px-2 py-0.5 rounded group-hover:bg-black/20">${ss.start_time} - ${ss.end_time}</span>
                    </button>
                `;
            });
        }

        let progressPercent = totalSessions > 0 ? Math.round((completedSessions / totalSessions) * 100) : 0;
        document.getElementById('progressText').innerText = progressPercent + '% (' + completedSessions + '/' + totalSessions + ' buổi)';
        document.getElementById('progressBar').style.width = progressPercent + '%';

        document.getElementById('sessionList').innerHTML = html;
        document.getElementById('sessionModal').classList.replace('hidden', 'flex');
    }

    async function loadStudents(attendanceId) {
        document.getElementById('currentAttendanceId').value = attendanceId;

        const response = await fetch(`/teacher/get-attendance-details/${attendanceId}`);
        const students = await response.json();

        document.getElementById('modalClassName').textContent = 'LỚP: ' + window.currentClassName;
        document.getElementById('modalSubjectName').textContent = window.currentSubjectName;

        let html = '';
        students.forEach(st => {
            let historicalRecords = window.allAttendanceDetailsOfSubject.filter(d => d.student_id === st.student_id);
            let totalValid = historicalRecords.filter(d => ['Present', 'Absent', 'Late'].includes(d.status)).length;
            let attendancePercent = 100;

            if (totalValid > 0) {
                let presentCount = historicalRecords.filter(d => d.status === 'Present').length;
                let lateCount = historicalRecords.filter(d => d.status === 'Late').length;
                attendancePercent = Math.round(((presentCount + (lateCount * 0.5)) / totalValid) * 100);
            }

            let badgeClass = 'bg-green-100 text-green-700';
            if (attendancePercent < 70) badgeClass = 'bg-red-100 text-red-700';
            else if (attendancePercent < 80) badgeClass = 'bg-amber-100 text-amber-700';

            html += `
                <tr class="border-b border-gray-50 hover:bg-indigo-50/30 transition-colors">
                    <td class="py-4 px-4 font-bold text-gray-700">${st.student_name}</td>
                    <td class="text-center py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-black shadow-sm ${badgeClass}">
                            ${attendancePercent}%
                        </span>
                    </td>
                    <td class="text-center">
                        <input type="radio" name="students[${st.student_id}][status]" value="Present" ${st.status === 'Present' ? 'checked' : ''} class="w-5 h-5 accent-green-500 cursor-pointer">
                    </td>
                    <td class="text-center">
                        <input type="radio" name="students[${st.student_id}][status]" value="Absent" ${st.status === 'Absent' ? 'checked' : ''} class="w-5 h-5 accent-red-500 cursor-pointer">
                    </td>
                    <td class="text-center">
                        <input type="radio" name="students[${st.student_id}][status]" value="Late" ${st.status === 'Late' ? 'checked' : ''} class="w-5 h-5 accent-yellow-500 cursor-pointer">
                    </td>
                    <td class="py-4 px-4">
                        <input type="text" name="students[${st.student_id}][note]" value="${st.note || ''}" placeholder="..." class="bg-gray-100 border-none rounded-lg px-3 py-1 text-sm w-full focus:ring-2 focus:ring-indigo-300">
                    </td>
                </tr>
            `;
        });
        document.getElementById('studentList').innerHTML = html;

        closeSessionModal();
        document.getElementById('attendanceModal').classList.replace('hidden', 'flex');
    }

    document.getElementById('attendanceForm').onsubmit = async function(e) {
        e.preventDefault();

        const btn = document.getElementById('btnSubmit');
        btn.innerText = 'ĐANG LƯU...';
        btn.disabled = true;

        try {
            const response = await fetch('/teacher/save-attendance', {
                method: 'POST',
                body: new FormData(this),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const result = await response.json();
            if (result.success) {
                alert('Thành công: Đã cập nhật trạng thái điểm danh!');
                closeAttendanceModal();
                loadSessions(window.currentSubjectId, window.currentClassId, window.currentSubjectName, window.currentClassName);
            } else {
                alert('Thất bại: ' + result.message);
            }
        } catch (error) {
            console.error(error);
            alert('Lỗi: Hãy chắc chắn bạn đã tạo Route POST "/teacher/save-attendance" trong web.php');
        } finally {
            btn.innerText = 'LƯU ĐIỂM DANH';
            btn.disabled = false;
        }
    };

    function closeSessionModal() { document.getElementById('sessionModal').classList.replace('flex', 'hidden'); }
    function closeAttendanceModal() { document.getElementById('attendanceModal').classList.replace('flex', 'hidden'); }

    // Xử lý đóng modal khi nhấp chuột ra ngoài vùng chứa nội dung của modal bất kỳ
    window.onclick = function(e) {
        if (e.target == document.getElementById('sessionModal')) closeSessionModal();
        if (e.target == document.getElementById('attendanceModal')) closeAttendanceModal();
        if (e.target == document.getElementById('profileModal')) closeProfileModal();
    }
</script>
</body>
</html>
