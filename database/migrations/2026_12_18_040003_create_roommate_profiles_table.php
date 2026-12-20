<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ملف شريك السكن اختياري بالكامل، وصاحبه يقدر يخفيه أو يمسحه
        Schema::create('roommate_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('gender', 10);
            $table->string('faculty');
            $table->unsignedInteger('budget');
            $table->string('area')->nullable();
            $table->boolean('smoking')->default(false);
            $table->boolean('prefers_quiet')->default(false);
            $table->string('bio', 500)->nullable();
            $table->boolean('is_visible')->default(true);
            // التواصل ما يظهرش إلا باختيار صريح من صاحبه
            $table->boolean('show_contact')->default(false);
            $table->string('contact_phone', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roommate_profiles');
    }
};
