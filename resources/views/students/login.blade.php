<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Sinh Viên - LTT ĐIỂM DANH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #BDE5FF; }
        .bg-banner { background-color: #7B9AFF; }
        .header-card { background-color: #F3F4F6; }
        .login-card { background-color: #FFFFFF; }
        .input-blue { background-color: #BDE5FF; }
        .btn-green { background-color: #99FFCC; }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center">

<div class="bg-banner w-full py-8 flex justify-center mt-0 shadow-md">
    <div class="header-card w-full max-w-2xl mx-4 py-6 rounded-[40px] shadow-sm flex flex-col items-center border border-white/50">
        <h1 class="text-xl md:text-2xl font-bold text-black mb-4 uppercase tracking-wide">
            CHÀO MỪNG TỚI LTT ĐIỂM DANH
        </h1>
        <div class="w-24 h-24 border-2 border-black/20 overflow-hidden shadow-lg">
            <img src="{{ asset('miku.jpg') }}" alt="logo" class="w-full h-full object-cover">
        </div>
    </div>
</div>

<div class="mt-12 w-full max-w-md px-4">
    <div class="login-card shadow-2xl rounded-xl p-10 flex flex-col items-center border border-gray-100">
        <h2 class="text-2xl font-bold text-black mb-10 uppercase tracking-[0.2em]">ĐĂNG NHẬP</h2>

        @if(session('error'))
            <div class="w-full bg-red-100 border-l-4 border-red-500 text-red-700 p-3 mb-6 text-sm italic">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('student.login.post') }}" method="POST" class="w-full space-y-6">
            @csrf
            <div class="flex flex-col">
                <label class="text-sm font-bold text-gray-700 mb-2 uppercase">Email</label>
                <input type="email" name="email" required placeholder="nhap-email@sv.com"
                       class="input-blue w-full py-3 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-inner">
            </div>

            <div class="flex flex-col">
                <label class="text-sm font-bold text-gray-700 mb-2 uppercase">Mật khẩu</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="input-blue w-full py-3 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-inner">
            </div>

            <div class="flex justify-center pt-8">
                <button type="submit" class="btn-green text-black font-black py-2 px-12 rounded-full border-2 border-black/10 shadow-md hover:translate-y-[2px] transition-all uppercase tracking-widest text-lg">
                    LOGIN
                </button>
            </div>
        </form>
    </div>
</div>

<div class="mt-8 text-gray-600 text-xs font-medium opacity-70 italic">
    Hệ thống dành riêng cho Sinh viên của LTT
</div>

</body>
</html>
