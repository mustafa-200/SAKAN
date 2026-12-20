<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * إخفاء المحتوى من غير مسحه، ومراجعة لاحقة للأسرة والتقييمات.
     *
     * السرير والتقييم بيظهروا على طول أول ما يتنشروا، وبيستنوا
     * في قائمة مراجعة الأدمن لحد ما يعلّم عليهم أو يخفيهم.
     * اللي موجود أصلًا قبل الهجرة دي بيتحسب متراجع من يوم ما اتنشر،
     * عشان القائمة ما تتفتحش مليانة حاجات قديمة.
     */
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->timestamp('hidden_at')->nullable();
        });

        Schema::table('vacant_beds', function (Blueprint $table) {
            $table->timestamp('hidden_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
        });

        Schema::table('property_reviews', function (Blueprint $table) {
            $table->timestamp('hidden_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
        });

        DB::table('vacant_beds')->whereNull('reviewed_at')
            ->update(['reviewed_at' => DB::raw('created_at')]);
        DB::table('property_reviews')->whereNull('reviewed_at')
            ->update(['reviewed_at' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        Schema::table('properties', fn (Blueprint $table) => $table->dropColumn('hidden_at'));
        Schema::table('vacant_beds', fn (Blueprint $table) => $table->dropColumn(['hidden_at', 'reviewed_at']));
        Schema::table('property_reviews', fn (Blueprint $table) => $table->dropColumn(['hidden_at', 'reviewed_at']));
    }
};
