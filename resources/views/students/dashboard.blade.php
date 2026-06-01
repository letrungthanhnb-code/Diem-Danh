{{--<!DOCTYPE html>--}}
{{--<html lang="vi">--}}
{{--<head>--}}
{{--    <meta charset="UTF-8">--}}
{{--    <meta name="viewport" content="width=device-width, initial-scale=1.0">--}}
{{--    <title>Dashboard Sinh Viên - LTT ĐIỂM DANH</title>--}}
{{--    <script src="https://cdn.tailwindcss.com"></script>--}}
{{--    <style>--}}
{{--        /* Màu sắc theo thiết kế Sidebar */--}}
{{--        .sidebar-bg { background-color: #80DFFF; }--}}
{{--        .sidebar-item { background-color: #55B4F0; }--}}
{{--        .sidebar-header { background-color: #7B9AFF; }--}}

{{--        /* Màu sắc theo thiết kế Dashboard Content */--}}
{{--        .bg-nav { background-color: #5591FF; }--}}
{{--        .bg-banner { background-color: #BDE5FF; }--}}
{{--        .time-box { background-color: #99FFFB; }--}}
{{--        .card-time { background-color: #EBEBEB; }--}}
{{--        .btn-subject { background-color: #61C1FF; }--}}
{{--    </style>--}}
{{--</head>--}}
{{--<body class="bg-white min-h-screen flex font-sans">--}}

{{--<aside class="sidebar-bg w-64 flex flex-col items-center py-6 shadow-lg shrink-0 border-r border-blue-200">--}}
{{--    <div class="mb-4">--}}
{{--        <img src="{{ asset('miku.jpg') }}" alt="Avatar" class="w-20 h-20 rounded shadow-md border-2 border-white object-cover">--}}
{{--    </div>--}}

{{--    <div class="sidebar-header w-full text-center py-2 text-white font-bold mb-6 tracking-wider">--}}
{{--        LTT ĐIỂM DANH--}}
{{--    </div>--}}

{{--    <nav class="w-full px-4 space-y-3 flex-grow">--}}
{{--        <a href="#" class="sidebar-item block text-white py-2 px-4 rounded text-sm font-bold border-2 border-white text-center">--}}
{{--            Dashboard--}}
{{--        </a>--}}
{{--        <a href="#" class="sidebar-item block text-white py-2 px-4 rounded text-sm hover:bg-blue-400 transition text-center">--}}
{{--            Lịch Học--}}
{{--        </a>--}}
{{--        <a href="#" class="sidebar-item block text-white py-2 px-4 rounded text-sm hover:bg-blue-400 transition text-center">--}}
{{--            Kết Quả Điểm Danh--}}
{{--        </a>--}}
{{--        <a href="#" class="sidebar-item block text-white py-2 px-4 rounded text-sm hover:bg-blue-400 transition text-center">--}}
{{--            Thông Tin Cá Nhân--}}
{{--        </a>--}}
{{--    </nav>--}}

{{--    <div class="mt-auto pb-6 w-full px-8">--}}
{{--        <a href="{{ route('student.logout') }}" class="sidebar-header block w-full text-center text-white py-2 rounded text-sm font-bold shadow hover:bg-blue-600 transition underline uppercase">--}}
{{--            Đăng xuất--}}
{{--        </a>--}}
{{--    </div>--}}
{{--</aside>--}}

{{--<div class="flex-1 flex flex-col overflow-y-auto">--}}

{{--    <nav class="bg-nav px-6 py-3 flex items-center justify-between shadow-md">--}}
{{--        <div class="flex items-center space-x-4">--}}
{{--            <button class="text-black hover:scale-110 transition">--}}
{{--                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"></path></svg>--}}
{{--            </button>--}}
{{--            <span class="text-yellow-300 font-bold text-lg tracking-widest uppercase">LTT ĐIỂM DANH</span>--}}
{{--        </div>--}}

{{--        <div class="flex items-center space-x-3 text-white">--}}
{{--            <img src="{{ asset('miku.jpg') }}" alt="User" class="w-9 h-9 rounded-full border-2 border-white object-cover">--}}
{{--            <span class="text-sm font-semibold italic">Hello {{ session('student_name') ?? 'Sinh Viên' }}</span>--}}
{{--        </div>--}}
{{--    </nav>--}}

{{--    <div class="bg-banner py-12 flex justify-center px-4 border-b border-blue-100">--}}
{{--        <div class="card-time px-10 py-5 rounded-[40px] shadow-lg text-center max-w-sm w-full border border-gray-200">--}}
{{--            <div class="flex items-center justify-center space-x-3 mb-3 font-bold text-2xl text-gray-800">--}}
{{--                <span id="hours" class="time-box px-3 py-1 rounded-xl shadow-sm"></span>--}}
{{--                <span class="animate-pulse">:</span>--}}
{{--                <span id="minutes" class="time-box px-3 py-1 rounded-xl shadow-sm"></span>--}}
{{--                <span class="animate-pulse">:</span>--}}
{{--                <span id="seconds" class="time-box px-3 py-1 rounded-xl shadow-sm"></span>--}}
{{--            </div>--}}
{{--            <div id="current-date" class="text-gray-600 font-bold text-sm uppercase tracking-wide">--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    <div class="p-8 max-w-5xl mx-auto w-full">--}}
{{--        <h2 class="text-2xl font-black text-gray-800 mb-8 border-l-8 border-blue-500 pl-4 uppercase italic">--}}
{{--            DANH SÁCH LỚP HỌC--}}
{{--        </h2>--}}

{{--        <div class="grid grid-cols-1 gap-5">--}}
{{--            <a href="#" class="btn-subject group block w-full text-left py-5 px-10 rounded-2xl text-white font-black text-xl shadow-xl hover:translate-x-2 transition-all duration-300 relative overflow-hidden">--}}
{{--                <span class="relative z-10">MÔN PROJECT 2</span>--}}
{{--                <div class="absolute inset-0 bg-white/10 group-hover:bg-white/0 transition-colors"></div>--}}
{{--            </a>--}}

{{--            <a href="#" class="btn-subject group block w-full text-left py-5 px-10 rounded-2xl text-white font-black text-xl shadow-xl hover:translate-x-2 transition-all duration-300 relative overflow-hidden">--}}
{{--                <span class="relative z-10">LẬP TRÌNH WEB </span>--}}
{{--                <div class="absolute inset-0 bg-white/10 group-hover:bg-white/0 transition-colors"></div>--}}
{{--            </a>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}

{{--<script>--}}
{{--    function updateDateTime() {--}}
{{--        const now = new Date();--}}

{{--        document.getElementById('hours').textContent = String(now.getHours()).padStart(2, '0');--}}
{{--        document.getElementById('minutes').textContent = String(now.getMinutes()).padStart(2, '0');--}}
{{--        document.getElementById('seconds').textContent = String(now.getSeconds()).padStart(2, '0');--}}

{{--        const options = { weekday: 'long', year: 'numeric', month: 'long', day: '2-digit' };--}}
{{--        let dateString = now.toLocaleDateString('vi-VN', options);--}}

{{--        dateString = dateString.charAt(0).toUpperCase() + dateString.slice(1);--}}
{{--        document.getElementById('current-date').textContent = dateString;--}}
{{--    }--}}
{{--    updateDateTime();--}}
{{--    setInterval(updateDateTime, 1000);--}}
{{--</script>--}}
{{--</body>--}}
{{--</html>--}}
