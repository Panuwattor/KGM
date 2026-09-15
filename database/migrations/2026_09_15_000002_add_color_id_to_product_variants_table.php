<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            // 1 variant = สี + ไซซ์ → สต๊อกนับต่อคู่ (color_id ว่างได้สำหรับสินค้าที่ไม่มีสี)
            $table->foreignId('color_id')->nullable()->after('product_id')
                  ->constrained('product_colors')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropConstrainedForeignId('color_id');
        });
    }
};
