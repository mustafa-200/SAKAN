<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // التليفون نص مش رقم، عشان الصفر الأول و+20 ما يضيعوش
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('phone', 20)->change();
        });

        // الأرقام القديمة المخزنة كأعداد فقدت الصفر الأول (10 أرقام بتبدأ بـ 1)
        DB::statement("UPDATE contacts SET phone = CONCAT('0', phone) WHERE phone REGEXP '^1[0-9]{9}$'");
    }

    public function down(): void
    {
        // الرجوع لرقم صحيح بيفقد الصفر الأول و+20 تاني، فهو للطوارئ بس
        Schema::table('contacts', function (Blueprint $table) {
            $table->integer('phone')->change();
        });
    }
};
