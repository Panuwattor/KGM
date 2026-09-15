<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_colors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('name');                          // ชื่อสีที่แสดงให้ลูกค้า เช่น "แดง", "กรมท่า"
            $table->string('hex', 7)->nullable();            // รหัสสีสำหรับวาด swatch เช่น #e11d48 (ปล่อยว่างถ้าใช้รูปแทน)
            $table->string('image_path')->nullable();        // รูปหลักของสีนี้ — สลับให้ในหน้าสินค้าเมื่อเลือกสี
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_colors');
    }
};
