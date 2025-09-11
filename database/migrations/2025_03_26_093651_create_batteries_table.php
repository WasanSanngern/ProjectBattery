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
        Schema::create('batteries', function (Blueprint $table) {
            $table->id();
            $table->string('warranty_code')->unique(); // รหัสการรับประกัน
            $table->string('brand'); // ยี่ห้อแบตเตอรี่
            $table->string('model'); // รุ่นแบตเตอรี่
            $table->integer('voltage'); // แรงดันไฟฟ้า (V)
            $table->integer('capacity'); // ความจุ (Ah)
            $table->date('installation_date'); // วันที่ติดตั้ง
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batteries');
    }
};
