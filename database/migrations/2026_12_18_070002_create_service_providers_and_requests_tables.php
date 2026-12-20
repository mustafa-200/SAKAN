<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// مقدمو خدمات بعد السكن (نقل وتنظيف ونت وصيانة وأكل) وطلبات الطلبة
// عليهم. خدمات المدينة القديمة دليل أماكن، فالمقدم ممكن يتربط
// بخدمة منها لو هو نفس المكان، من غير ما نكرر الدليل.
// العمولة على مقدم الخدمة حسب الاتفاق، والطالب ما بيدفعش لسكني.
// دي محاسبة وتتبع عملاء، مش دفع إلكتروني.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_providers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('category', 30);
            $table->text('description')->nullable();
            $table->string('phone', 30);
            $table->string('area')->nullable();
            $table->decimal('price_from', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            // percent: نسبة من قيمة الشغلانة، fixed: مبلغ ثابت لكل عميل تم
            $table->string('commission_type', 10)->default('percent');
            $table->decimal('commission_value', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_provider_id')->constrained()->cascadeOnDelete();
            $table->string('phone', 30);
            $table->text('details');
            $table->date('preferred_date')->nullable();
            $table->string('status', 20)->default('new');
            // قيمة الشغلانة الفعلية يدخلها الأدمن لما تتم، والعمولة
            // بتتحسب وتتثبت في نفس اللحظة عشان تغيير الاتفاق بعدين
            // ما يغيرش حسابات قديمة
            $table->decimal('job_value', 10, 2)->nullable();
            $table->decimal('commission_amount', 10, 2)->nullable();
            $table->boolean('commission_collected')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_requests');
        Schema::dropIfExists('service_providers');
    }
};
