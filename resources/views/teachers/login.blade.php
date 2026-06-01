<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Giảng viên - LTT ĐIỂM DANH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-header { background-color: #BDE5FF; }
        .text-title { color: #E58E26; }
        .input-gray { background-color: #D1D1D1; }
        .btn-blue { background-color: #449CFF; }
        .circle-bg { background-color: #E8D8D8; }

        /* Các icon hình học trang trí */
        .shape { position: absolute; font-size: 20px; font-weight: bold; }
    </style>
</head>
<body class="bg-white min-h-screen flex flex-col font-sans relative overflow-hidden">

<header class="bg-header w-full py-2 px-6 shadow-sm">
    <h1 class="text-blue-500 font-semibold text-xl tracking-wide">LTT ĐIỂM DANH</h1>
</header>

<main class="flex-grow flex items-center justify-center px-4">
    <div class="max-w-4xl w-full flex flex-col md:flex-row items-center justify-around gap-12 relative">

        <div class="relative flex items-center justify-center">
            <div class="circle-bg w-72 h-72 md:w-96 md:h-96 rounded-full flex items-center justify-center">
                <div class="w-48 h-48 md:w-64 md:h-64 border-4 border-black overflow-hidden bg-white">
                    <img src="{{ asset('miku.jpg') }}" alt="avatar" class="w-full h-full object-cover">
                </div>
            </div>

            <div class="shape text-blue-400 top-0 left-0">○</div>
            <div class="shape text-green-400 bottom-10 left-4">△</div>
            <div class="shape text-green-400 top-4 right-10 rotate-12">△</div>
            <div class="shape text-purple-400 top-1/2 -right-8">□</div>
            <div class="shape text-yellow-400 bottom-12 right-0">☆</div>
        </div>

        <div class="w-full max-w-sm">
            <h2 class="text-title text-3xl font-medium mb-8 text-center md:text-left tracking-wide">
                Đăng Nhập Giảng Viên
            </h2>

            @if(session('error'))
                <div class="bg-red-100 text-red-600 p-2 rounded mb-4 text-sm text-center italic">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('teacher.login.post') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <input type="email" name="email" required placeholder="Email"
                           class="input-gray w-full py-3 px-6 rounded-full text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-300 placeholder-gray-500">
                </div>

                <div>
                    <input type="password" name="password" required placeholder="Mật Khẩu"
                           class="input-gray w-full py-3 px-6 rounded-full text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-300 placeholder-gray-500">
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="btn-blue w-full py-3 rounded-full text-black font-bold text-xl shadow-md hover:bg-blue-500 transition-all active:scale-95 border-b-2 border-blue-700 uppercase">
                        <u>LOGIN</u>
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>

<footer class="py-4 text-center">
    <p class="text-gray-500 text-sm">Liên hệ HOTLINE: 0359499506</p>
</footer>

</body>
</html>
