<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vacant_beds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            // اللي نزل الإعلان: ساكن في الشقة أو مالكها أو الإدارة
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('price', 10, 2);
            $table->string('gender')->default('all');
            $table->unsignedInteger('residents_count')->default(1);
            // كليات الساكنين بشكل عام بس، من غير أسماء ولا أرقام
            $table->string('residents_faculties')->nullable();
            $table->date('available_from');
            $table->string('note')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacant_beds');
    }
};
