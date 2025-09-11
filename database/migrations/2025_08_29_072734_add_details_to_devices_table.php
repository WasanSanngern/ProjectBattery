<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            // เพิ่ม 3 บรรทัดนี้เข้าไป
            $table->string('brand')->nullable()->after('uid');    // สร้างคอลัมน์ brand (ยี่ห้อ)
            $table->string('model')->nullable()->after('brand');   // สร้างคอลัมน์ model (รุ่น)
            $table->string('capacity')->nullable()->after('model'); // สร้างคอลัมน์ capacity (ความจุ)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            // สำหรับใช้ในกรณีที่ต้องการยกเลิก migration นี้
            $table->dropColumn(['brand', 'model', 'capacity']);
        });
    }
};