<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// معاينة موثقة اختيارية: فريق سكني يعاين الشقة مكان الطالب ويرفع
// تقريرًا. السعر بيتثبت في الطلب وقت ما يتبعت، والدفع بره الموقع
// لحد ما تتوصل بوابة دفع. صور التقرير في تخزين خاص مش عام.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspection_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('phone', 30);
            $table->text('notes')->nullable();
            $table->decimal('fee', 10, 2);
            $table->string('status', 20)->default('new');
            // matched: مطابقة للمعروض، notes: فيها ملاحظات
            $table->string('result', 20)->nullable();
            $table->text('report_notes')->nullable();
            $table->json('report_images')->nullable();
            $table->timestamp('reported_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspection_requests');
    }
};
