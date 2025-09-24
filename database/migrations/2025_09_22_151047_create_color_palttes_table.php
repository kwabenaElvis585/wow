<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('color_palttes', function (Blueprint $table) {
            $table->id();
            $table->string('color_name');
            $table->string('code');
            $table->timestamps();
        });

        // Insert some default color palettes
        DB::table('color_palttes')->insert([
            
            ['color_name' => 'Dark', 'code' => '#212529', 'created_at' => now(), 'updated_at' => now()],
            ['color_name' => 'White', 'code' => '#ffffff', 'created_at' => now(), 'updated_at' => now()],
            ['color_name' => 'Blue', 'code' => '#007bff', 'created_at' => now(), 'updated_at' => now()],
            ['color_name' => 'Green', 'code' => '#28a745', 'created_at' => now(), 'updated_at' => now()],
            ['color_name' => 'Red', 'code' => '#dc3545', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('color_palttes');
    }
};
