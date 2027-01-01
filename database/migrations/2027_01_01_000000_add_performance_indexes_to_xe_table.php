<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Các trang chủ / thuê xe sắp xếp theo created_at (latest) và giá (getHome).
     * Thêm index để tránh full table scan + filesort khi bảng xe lớn dần.
     */
    public function up(): void
    {
        Schema::table('xe', function (Blueprint $table) {
            $table->index('created_at', 'xe_created_at_index');
            $table->index('gia', 'xe_gia_index');
            $table->index('tenxe', 'xe_tenxe_index');
            $table->index('bienso', 'xe_bienso_index');
        });
    }

    public function down(): void
    {
        Schema::table('xe', function (Blueprint $table) {
            $table->dropIndex('xe_created_at_index');
            $table->dropIndex('xe_gia_index');
            $table->dropIndex('xe_tenxe_index');
            $table->dropIndex('xe_bienso_index');
        });
    }
};
