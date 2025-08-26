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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // pemesan
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade'); // jenis pijat
            $table->foreignId('therapist_id')->nullable()->constrained('therapists')->onDelete('set null'); // terapis
            $table->date('service_date');
            $table->time('service_time');
            $table->integer('duration_minutes');
            $table->decimal('price', 10, 2);
            $table->string('payment_method'); // BCA, BRI, dll
            $table->enum('payment_status', ['pending', 'lunas'])->default('pending');
            $table->enum('service_status', ['pending', 'selesai', 'batal'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
