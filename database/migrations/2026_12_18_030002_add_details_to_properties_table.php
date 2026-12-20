<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // male / female / all
            $table->string('gender')->default('all');
            // apartment / room / bed / studio
            $table->string('unit_type')->default('apartment');
            $table->boolean('is_available')->default(true);
            $table->boolean('is_furnished')->default(false);
            $table->decimal('deposit', 10, 2)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn([
                'gender', 'unit_type', 'is_available', 'is_furnished',
                'deposit', 'latitude', 'longitude',
            ]);
        });
    }
};
