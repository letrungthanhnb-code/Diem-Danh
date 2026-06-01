@extends('layouts.admin')

@section('title', 'Danh sách Admin')
@section('header_title', 'Quản lý tài khoản Admin')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between mb-6">
            <h3 class="text-lg font-bold">Danh sách tài khoản</h3>
            <a href="{{ route('admins.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Thêm mới
            </a>
        </div>

        <table class="w-full text-left border-collapse">
            <thead>
            <tr class="bg-gray-100">
                <th class="p-3 border">ID</th>
                <th class="p-3 border">Tên Admin</th>
                <th class="p-3 border">Email</th>
                <th class="p-3 border">Hành động</th>
            </tr>
            </thead>
            <tbody>
            @foreach($admins as $admin)
                <tr>
                    <td class="p-3 border">{{ $admin->id }}</td>
                    <td class="p-3 border">{{ $admin->name }}</td>
                    <td class="p-3 border">{{ $admin->email }}</td>
                    <td class="p-3 border text-center">
                        <a href="{{ route('admins.edit', $admin->id) }}" class="text-500 hover:text-blue-700 mr-4 transition">
                            <i class="fas fa-edit"></i> Sửa
                        </a>

                        <form action="{{ route('admins.destroy', $admin->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-500 hover:text-red-700 transition"
                                    onclick="return confirm('Bạn có chắc chắn muốn xóa Admin này không?')">
                                <i class="fas fa-trash "></i> Xóa
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
