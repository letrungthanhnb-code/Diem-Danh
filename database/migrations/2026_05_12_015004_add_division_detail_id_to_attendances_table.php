<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Thêm cột khóa ngoại liên kết với bảng division_details
            // Cột này phải cùng kiểu dữ liệu với ID của bảng division_details (thường là unsignedBigInteger)
            $table->unsignedBigInteger('division_detail_id')->nullable()->after('id');

            // Nếu bạn muốn ràng buộc khóa ngoại chặt chẽ hơn:
            // $table->foreign('division_detail_id')->references('id')->on('division_details')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Xóa cột nếu cần rollback
            $table->dropColumn('division_detail_id');
        });
    }
};
