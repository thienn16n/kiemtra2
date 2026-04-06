<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_food', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // tên món
            $table->text('description')->nullable(); // mô tả
            $table->decimal('price', 10, 2); // giá
            $table->string('image')->nullable(); // hình
            $table->string('category'); // loại
            $table->integer('quantity'); // số lượng
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_food');
    }
};