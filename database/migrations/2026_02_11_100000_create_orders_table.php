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
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // employee
            $table->string('item'); // e.g., Tea, Coffee
            $table->string('size')->default('medium'); // small, medium, large
            $table->unsignedTinyInteger('sugar')->default(2); // 0-5
            $table->text('notes')->nullable();
            $table->string('status')->default('pending'); // pending, preparing, ready, delivered
            $table->foreignId('prepared_by')->nullable()->constrained('users')->nullOnDelete(); // waiter/kitchen
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
