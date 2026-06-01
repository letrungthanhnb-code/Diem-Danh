<!DOCTYPE html>
<html>
<head>
    <title>Đăng nhập quản trị</title>

    <style>
        body {
            background: #e6e6e6;
            font-family: Arial;
            text-align: center;
        }

        .container {
            margin-top: 40px;
        }

        .logo img {
            width: 100px;
            border-radius: 10px;
        }

        .title-box {
            background: #8fd0d3;
            padding: 20px;
            border-radius: 20px;
            width: 400px;
            margin: 20px auto;
        }

        .title-box h1 {
            margin: 0;
            color: blue;
        }

        .title-box h2 {
            margin: 5px 0 0;
        }

        .login-box {
            background: #7cd65c;
            width: 400px;
            margin: auto;
            padding: 25px;
            border-radius: 20px;
        }

        .login-box h2 {
            color: white;
            margin-bottom: 20px;
        }

        .login-box label {
            display: block;
            text-align: left;
            margin-top: 10px;
            font-weight: bold;
        }

        .login-box input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: none;
        }

        .login-box button {
            margin-top: 20px;
            padding: 10px 20px;
            background: #4aa3df;
            color: white;
            border: none;
            border-radius: 15px;
            cursor: pointer;
            font-size: 16px;
        }

        .login-box button:hover {
            background: #2d89c6;
        }

        .error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- Ảnh -->
    <div class="logo">
        <img src="{{ asset('miku.jpg') }}" alt="avatar" width="100">
    </div>

    <!-- Tiêu đề -->
    <div class="title-box">
        <h1>LTT</h1>
        <h2>ĐIỂM DANH</h2>
    </div>

    <!-- login -->
    <div class="login-box">
        <h2>ĐĂNG NHẬP QUẢN TRỊ</h2>

        @if(session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST">
            @csrf

            <label>TÊN ĐĂNG NHẬP</label>
            <input type="text" name="email" required>

            <label>MẬT KHẨU</label>
            <input type="password" name="password" required>

            <button type="submit">ĐĂNG NHẬP</button>
        </form>
    </div>

</div>

</body>
</html>
