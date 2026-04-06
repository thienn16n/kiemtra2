<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->bigIncrements('id'); 
            $table->string('description', 1000);
            $table->string('model');
            $table->date('produced_on');
            $table->unsignedBigInteger('mf_id'); 
            
            // Khóa ngoại - viết đúng cú pháp
            $table->foreign('mf_id')->references('id')->on('mfs')->onUpdate('cascade')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
