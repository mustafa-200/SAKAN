<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // الشقة هتفضى إمتى، لو صاحبها أو ساكنها أعلن عن ده
            $table->date('vacant_from')->nullable();
            // إقامة ليالي الامتحانات: فاضية معناها الشقة مش معروضة بالليلة
            $table->decimal('nightly_price', 10, 2)->nullable();
            $table->decimal('weekly_price', 10, 2)->nullable();
            // بيانات أمان الأهالي: null معناها لسه ما اتقالتش، مش لأ
            $table->boolean('has_supervisor')->nullable();
            $table->boolean('has_security_gate')->nullable();
            $table->text('house_rules')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn([
                'vacant_from', 'nightly_price', 'weekly_price',
                'has_supervisor', 'has_security_gate', 'house_rules',
            ]);
        });
    }
};
