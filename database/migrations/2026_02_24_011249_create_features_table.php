<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // In database/migrations/2026_02_24_011249_create_features_table.php

    public function up(): void
    {
        Schema::create('features', function (Blueprint $table) {
            $table->timestamps();
            $table->string('id')->primary(); // Define your custom primary key
            $table->string('name');
            $table->string('description');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('features');
    }
};
