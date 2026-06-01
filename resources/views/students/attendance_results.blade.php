{{--@extends('layouts.student')--}}

{{--@section('content')--}}
{{--    <div class="flex-1 flex flex-col overflow-y-auto bg-white">--}}
{{--        <nav class="bg-[#5591FF] px-6 py-3 flex items-center justify-between shadow-md">--}}
{{--            <div class="flex items-center space-x-4">--}}
{{--                <span class="text-yellow-300 font-bold text-lg tracking-widest uppercase">LTT ĐIỂM DANH</span>--}}
{{--            </div>--}}
{{--            <div class="flex items-center space-x-3 text-white">--}}
{{--                <img src="{{ asset('miku.jpg') }}" alt="User" class="w-9 h-9 rounded-full border-2 border-white object-cover">--}}
{{--                <span class="text-sm font-semibold italic uppercase">Hello {{ session('student_name') }}</span>--}}
{{--            </div>--}}
{{--        </nav>--}}

{{--        <div class="p-8 max-w-6xl mx-auto w-full">--}}
{{--            <h2 class="text-2xl font-black text-gray-800 mb-8 border-l-8 border-blue-500 pl-4 uppercase italic">--}}
{{--                KẾT QUẢ ĐIỂM DANH CỦA BẠN--}}
{{--            </h2>--}}

{{--            <div class="space-y-4">--}}
{{--                @forelse($attendances as $item)--}}
{{--                    @php--}}
{{--                        $status = $item->status ?? 'Chưa điểm danh';--}}
{{--                        $config = [--}}
{{--                            'Có mặt'  => ['bg' => 'bg-emerald-500', 'text' => 'CÓ MẶT'],--}}
{{--                            'Vắng'    => ['bg' => 'bg-red-500', 'text' => 'VẮNG'],--}}
{{--                            'Đi muộn' => ['bg' => 'bg-orange-400', 'text' => 'MUỘN'],--}}
{{--                            'Present' => ['bg' => 'bg-emerald-500', 'text' => 'CÓ MẶT'],--}}
{{--                            'Absent'  => ['bg' => 'bg-red-500', 'text' => 'VẮNG'],--}}
{{--                            'Late'    => ['bg' => 'bg-orange-400', 'text' => 'MUỘN'],--}}
{{--                        ];--}}
{{--                        $res = $config[$status] ?? ['bg' => 'bg-gray-400', 'text' => 'CHƯA CÓ'];--}}
{{--                    @endphp--}}

{{--                    <div class="bg-white rounded-2xl shadow-md border border-gray-100 flex overflow-hidden">--}}
{{--                        <div class="{{ $res['bg'] }} text-white px-8 py-4 flex flex-col items-center justify-center min-w-[140px]">--}}
{{--                            <span class="text-lg font-black italic">{{ $res['text'] }}</span>--}}
{{--                        </div>--}}

{{--                        <div class="p-5 flex-grow grid grid-cols-1 md:grid-cols-3 gap-4 items-center">--}}
{{--                            <div>--}}
{{--                                <p class="text-[10px] text-gray-400 font-bold uppercase">Môn học</p>--}}
{{--                                <p class="font-black text-blue-600 uppercase">{{ $item->subject_name }}</p>--}}
{{--                            </div>--}}
{{--                            <div>--}}
{{--                                <p class="text-[10px] text-gray-400 font-bold uppercase">Ngày học</p>--}}
{{--                                <p class="font-bold text-gray-700">--}}
{{--                                    {{ \Carbon\Carbon::parse($item->attendance_date)->format('d/m/Y') }}--}}
{{--                                </p>--}}
{{--                            </div>--}}
{{--                            <div>--}}
{{--                                <p class="text-[10px] text-gray-400 font-bold uppercase">Giảng viên</p>--}}
{{--                                <p class="font-bold text-gray-600 italic underline">{{ $item->teacher_name }}</p>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                @empty--}}
{{--                    <div class="p-20 text-center bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200">--}}
{{--                        <p class="text-gray-400 font-bold uppercase">Bạn chưa có dữ liệu điểm danh nào!</p>--}}
{{--                    </div>--}}
{{--                @endforelse--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--@endsection--}}
