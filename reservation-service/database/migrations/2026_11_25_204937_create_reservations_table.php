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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
         // رقم عادي بدون foreign key لأن الطاولة في قاعدة بيانات خدمة هديل
            $table->unsignedBigInteger('table_id')->nullable();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();

            $table->string('customer_name');
            $table->string('customer_phone');
            $table->unsignedInteger('guests');
            $table->date('reservation_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('status')->default('pending');

        // رقم عادي: id المستخدم من خدمة أسيل
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
            $table->index(['reservation_date', 'table_id', 'room_id']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
