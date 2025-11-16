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

            // Link to logged-in user
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Optional fields for tracking
            $table->decimal('total', 10, 2)->default(0);
            $table->string('status')->default('pending');

            $table->timestamps(); // created_at and updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
