<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('table_id')->constrained('restaurant_tables'); // real FK (same database)
            $table->unsignedBigInteger('waiter_id')->index();                 // users.id in the Admin Service (plain id)
            $table->unsignedBigInteger('reservation_id')->nullable();         // reservations.id in the Reservation Service
            $table->string('status', 20)->default('New');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
