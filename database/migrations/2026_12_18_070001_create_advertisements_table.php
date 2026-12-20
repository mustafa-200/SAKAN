<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// إعلانات المحلات والمطاعم وعروض الطلبة. المعلن هو اللي بيدفع بره
// الموقع، والطالب والمالك ما بيدفعوش حاجة. مفيش دفع إلكتروني هنا.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('advertisements', function (Blueprint $table) {
            $table->id();
            $table->string('business_name');
            $table->string('offer_text');
            $table->string('student_discount')->nullable();
            $table->string('image_path')->nullable();
            $table->string('link_url')->nullable();
            $table->string('phone', 30)->nullable();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            // قيمة الإعلان المتفق عليها مع المعلن، محاسبة يدخلها الأدمن بس
            $table->decimal('agreed_amount', 10, 2)->nullable();
            $table->unsignedBigInteger('views_count')->default(0);
            $table->unsignedBigInteger('clicks_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('advertisements');
    }
};
