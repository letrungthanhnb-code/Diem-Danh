<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LTT ĐIỂM DANH - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sidebar-bg { background-color: #80DFFF; }
        .sidebar-item { background-color: #55B4F0; }
        .sidebar-header { background-color: #7B9AFF; }
        .btn-logout { background-color: #7B9AFF; }

        .active-menu {
            font-bold: bold;
            border: 2px solid white !important;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">
    <div class="sidebar-bg w-64 flex flex-col items-center py-6 shadow-lg flex-shrink-0">
        <div class="mb-4">
            <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-white shadow-md">
                <img src="{{ asset('miku.jpg') }}" alt="avatar" class="w-full h-full object-cover">
            </div>
        </div>

        <div class="sidebar-header w-full text-center py-2 text-white font-bold mb-6 tracking-widest">
            LTT ĐIỂM DANH
        </div>

        <nav class="w-full px-4 space-y-2 flex-grow">
            <a href="{{ route('admins.dashboard') }}"
               class="sidebar-item block text-white py-2 px-4 rounded text-sm hover:bg-blue-400 transition {{ request()->routeIs('admins.dashboard') ? 'active-menu' : '' }}">
                Thống kê
            </a>

            <a href="{{ route('admins.index') }}"
               class="sidebar-item block text-white py-2 px-4 rounded text-sm hover:bg-blue-400 transition {{ request()->routeIs('admins.*') ? 'active-menu' : '' }}">
                Trang Admin
            </a>

            <a href="{{ route('teachers.index') }}"
               class="sidebar-item block text-white py-2 px-4 rounded text-sm hover:bg-blue-400 transition {{ request()->routeIs('teachers.*') ? 'active-menu' : '' }}">
                Danh sách giảng viên
            </a>

            <a href="{{ route('divisions.index') }}"
               class="sidebar-item block text-white py-2 px-4 rounded text-sm hover:bg-blue-400 transition {{ request()->routeIs('divisions.*') ? 'active-menu' : '' }}">
                Phân công giảng viên
            </a>

            <a href="{{ route('students.index') }}"
               class="sidebar-item block text-white py-2 px-4 rounded text-sm hover:bg-blue-400 transition {{ request()->routeIs('students.*') ? 'active-menu' : '' }}">
                Danh sách sinh viên
            </a>

            <a href="{{ route('majors.index') }}"
               class="sidebar-item block text-white py-2 px-4 rounded text-sm hover:bg-blue-400 transition {{ request()->routeIs('majors.*') ? 'active-menu' : '' }}">
                Quản lý chuyên ngành
            </a>

            <a href="{{ route('subjects.index') }}"
               class="sidebar-item block text-white py-2 px-4 rounded text-sm hover:bg-blue-400 transition {{ request()->routeIs('subjects.*') ? 'active-menu' : '' }}">
                Danh sách môn học
            </a>

            <a href="{{ route('student_classes.index') }}"
               class="sidebar-item block text-white py-2 px-4 rounded text-sm hover:bg-blue-400 transition {{ request()->routeIs('student_classes.*') ? 'active-menu' : '' }}">
                Quản lý lớp
            </a>

            <a href="{{ route('school_years.index') }}"
               class="sidebar-item block text-white py-2 px-4 rounded text-sm hover:bg-blue-400 transition {{ request()->routeIs('school_years.*') ? 'active-menu' : '' }}">
                Quản lý năm học
            </a>

            <a href="{{ route('attendances.index') }}"
               class="sidebar-item block text-white py-2 px-4 rounded text-sm hover:bg-blue-400 transition {{ request()->routeIs('school_years.*') ? 'active-menu' : '' }}">
                Quản lý điểm danh
            </a>
        </nav>

        <div class="mt-auto pb-6 w-full px-8">
            <a href="{{ route('admin.logout') }}" class="btn-logout block text-center text-white py-2 rounded text-sm font-bold shadow hover:bg-blue-600 transition underline">
                ĐĂNG XUẤT
            </a>
        </div>
    </div>

    <div class="flex-1 p-8 bg-white overflow-y-auto">
        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <h2 class="text-2xl font-bold text-gray-700">@yield('header_title')</h2>
            <div class="text-gray-600">
                Xin chào, <span class="font-semibold text-blue-600">{{ session('admin_name', 'Admin') }}</span>
            </div>
        </div>

        @yield('content')
    </div>
</div>

</body>
</html>
