@extends('layouts.admin') {{-- Hoặc thay bằng tên file layout layout của bạn nếu khác --}}

@section('title', 'Bảng Thống Kê')
@section('header_title', 'Bảng Điều Khiển Thống Kê')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-blue-500 text-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold">Tổng sinh viên</h3>
            <p class="text-3xl font-bold mt-2">{{ $totalStudents }}</p>
        </div>
        <div class="bg-green-500 text-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold">Tổng giảng viên</h3>
            <p class="text-3xl font-bold mt-2">{{ $totalTeachers }}</p>
        </div>
        <div class="bg-yellow-500 text-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold">Tổng số lớp</h3>
            <p class="text-3xl font-bold mt-2">{{ $totalClasses }}</p>
        </div>
        <div class="bg-purple-500 text-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold">Tổng môn học</h3>
            <p class="text-3xl font-bold mt-2">{{ $totalSubjects }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="bg-white p-6 rounded-lg shadow border col-span-1">
            <h3 class="text-xl font-bold text-gray-700 mb-4 border-b pb-2">Tỷ lệ điểm danh hệ thống</h3>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between text-sm mb-1 text-gray-600">
                        <span>Có mặt ({{ $present }} lượt)</span>
                        <span>{{ $totalAttendance > 0 ? round(($present / $totalAttendance) * 100, 1) : 0 }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 h-3 rounded-full overflow-hidden">
                        <div class="bg-green-500 h-full" style="width: {{ $totalAttendance > 0 ? ($present / $totalAttendance) * 100 : 0 }}%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between text-sm mb-1 text-gray-600">
                        <span>Vắng mặt ({{ $absent }} lượt)</span>
                        <span>{{ $totalAttendance > 0 ? round(($absent / $totalAttendance) * 100, 1) : 0 }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 h-3 rounded-full overflow-hidden">
                        <div class="bg-red-500 h-full" style="width: {{ $totalAttendance > 0 ? ($absent / $totalAttendance) * 100 : 0 }}%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between text-sm mb-1 text-gray-600">
                        <span>Đi muộn ({{ $late }} lượt)</span>
                        <span>{{ $totalAttendance > 0 ? round(($late / $totalAttendance) * 100, 1) : 0 }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 h-3 rounded-full overflow-hidden">
                        <div class="bg-yellow-500 h-full" style="width: {{ $totalAttendance > 0 ? ($late / $totalAttendance) * 100 : 0 }}%"></div>
                    </div>
                </div>
            </div>
            <div class="text-center text-xs text-gray-400 mt-6 pt-4 border-t">
                Tổng số lượt ghi nhận: {{ $totalAttendance }}
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow border col-span-2">
            <h3 class="text-xl font-bold text-gray-700 mb-4 border-b pb-2">Top 5 lớp có sĩ số đông nhất</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                    <tr class="bg-gray-100 text-gray-600 text-sm uppercase tracking-wider">
                        <th class="py-3 px-4 border-b">STT</th>
                        <th class="py-3 px-4 border-b">Tên lớp học</th>
                        <th class="py-3 px-4 border-b text-center">Sĩ số sinh viên</th>
                    </tr>
                    </thead>
                    <tbody class="text-gray-700 text-sm divide-y">
                    @forelse($classes as $index => $class)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-3 px-4 font-semibold text-gray-500">{{ $index + 1 }}</td>
                            <td class="py-3 px-4 font-medium text-blue-600">{{ $class->class_name }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="bg-blue-100 text-blue-800 py-1 px-3 rounded-full font-bold">
                                    {{ $class->students_count }} SV
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-6 text-center text-gray-400 italic">Chưa có dữ liệu lớp học nào.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
