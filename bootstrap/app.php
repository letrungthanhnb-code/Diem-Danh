<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Đăng ký bí danh (alias) cho Middleware của bạn ở đây
        $middleware->alias([
            'student.login' => \App\Http\Middleware\StudentLogin::class,
            'teacher.login' => \App\Http\Middleware\TeacherLogin::class,
            'admin.login'    => \App\Http\Middleware\AdminLogin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
