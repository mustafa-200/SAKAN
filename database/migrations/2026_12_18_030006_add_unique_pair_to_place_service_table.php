<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // نمسح أي زوج مكرر موجود الأول (نسيب أول سجل) عشان القيد ما يفشلش
        $seen = [];
        $duplicateIds = [];

        foreach (DB::table('place_service')->orderBy('id')->get(['id', 'place_id', 'service_id']) as $row) {
            $key = $row->place_id . '-' . $row->service_id;
            if (isset($seen[$key])) {
                $duplicateIds[] = $row->id;
            } else {
                $seen[$key] = true;
            }
        }

        if ($duplicateIds) {
            DB::table('place_service')->whereIn('id', $duplicateIds)->delete();
        }

        Schema::table('place_service', function (Blueprint $table) {
            $table->unique(['place_id', 'service_id']);
        });
    }

    public function down(): void
    {
        Schema::table('place_service', function (Blueprint $table) {
            $table->dropUnique(['place_id', 'service_id']);
        });
    }
};
